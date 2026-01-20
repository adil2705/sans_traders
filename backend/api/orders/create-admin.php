<?php
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../utils/auth-middleware.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Authenticate admin
authenticateAdmin();

$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($data['items']) || !is_array($data['items']) || empty($data['items'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Order items are required']);
    exit;
}

if (!isset($data['customer_name']) || empty(trim($data['customer_name']))) {
    http_response_code(400);
    echo json_encode(['error' => 'Customer name is required']);
    exit;
}

if (!isset($data['customer_phone']) || empty(trim($data['customer_phone']))) {
    http_response_code(400);
    echo json_encode(['error' => 'Customer phone is required']);
    exit;
}

if (!isset($data['customer_address']) || empty(trim($data['customer_address']))) {
    http_response_code(400);
    echo json_encode(['error' => 'Customer address is required']);
    exit;
}

$items = $data['items'];
$customerName = trim($data['customer_name']);
$customerPhone = trim($data['customer_phone']);
$customerAddress = trim($data['customer_address']);
$customerEmail = isset($data['customer_email']) ? trim($data['customer_email']) : '';
$deliveryAddress = isset($data['delivery_address']) && !empty(trim($data['delivery_address'])) 
    ? trim($data['delivery_address']) 
    : $customerAddress;
$orderNotes = isset($data['order_notes']) ? trim($data['order_notes']) : '';
$discount = isset($data['discount']) ? floatval($data['discount']) : 0;

try {
    $pdo->beginTransaction();
    
    // Calculate order totals
    $grossAmount = 0;
    $orderItems = [];
    
    foreach ($items as $item) {
        if (!isset($item['product_id']) || !isset($item['qty'])) {
            $pdo->rollBack();
            http_response_code(400);
            echo json_encode(['error' => 'Invalid item data']);
            exit;
        }
        
        $productId = intval($item['product_id']);
        $qty = intval($item['qty']);
        
        if ($qty <= 0) {
            $pdo->rollBack();
            http_response_code(400);
            echo json_encode(['error' => 'Invalid quantity']);
            exit;
        }
        
        // Get product details
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND availability = 1");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            $pdo->rollBack();
            http_response_code(404);
            echo json_encode(['error' => 'Product not found: ' . $productId]);
            exit;
        }
        
        $rate = floatval($product['price']);
        $amount = $rate * $qty;
        $grossAmount += $amount;
        
        $orderItems[] = [
            'product_id' => $productId,
            'qty' => $qty,
            'rate' => $rate,
            'amount' => $amount,
            'product_name' => $product['name'] // Stored for email
        ];
    }
    
    // Get company settings for charges
    $stmt = $pdo->prepare("SELECT * FROM company WHERE id = 1");
    $stmt->execute();
    $company = $stmt->fetch();
    
    $serviceChargeRate = floatval($company['service_charge_value']);
    $vatChargeRate = floatval($company['vat_charge_value']);
    
    $serviceCharge = ($grossAmount * $serviceChargeRate) / 100;
    $vatCharge = ($grossAmount * $vatChargeRate) / 100;
    $netAmount = $grossAmount + $serviceCharge + $vatCharge - $discount;
    
    if ($netAmount < 0) $netAmount = 0;

    // Generate bill number
    $billNo = 'BILPR-' . strtoupper(substr(md5(uniqid()), 0, 4));
    
    // Insert order
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            bill_no, customer_name, customer_address, customer_phone, 
            date_time, gross_amount, service_charge_rate, service_charge, 
            vat_charge_rate, vat_charge, net_amount, discount, paid_status, 
            user_id, buyer_id, order_status, delivery_address, order_notes
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $billNo,
        $customerName,
        $customerAddress,
        $customerPhone,
        time(),
        $grossAmount,
        $serviceChargeRate,
        $serviceCharge,
        $vatChargeRate,
        $vatCharge,
        $netAmount,
        $discount,
        0, // paid_status: 0 = unpaid
        1, // default admin user_id
        null, // buyer_id is null for admin-created orders
        'pending',
        $deliveryAddress,
        $orderNotes
    ]);
    
    $orderId = $pdo->lastInsertId();
    
    // Insert order items
    foreach ($orderItems as $orderItem) {
        $stmt = $pdo->prepare("
            INSERT INTO orders_item (order_id, product_id, qty, rate, amount) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $orderId,
            $orderItem['product_id'],
            $orderItem['qty'],
            $orderItem['rate'],
            $orderItem['amount']
        ]);
    }
    
    $pdo->commit();

    // Send Email if customer email provided
    if ($customerEmail) {
        try {
            require_once __DIR__ . '/../../utils/mailer.php';
            $mailer = new Mailer();

            $invoiceLink = getenv('BASE_URL') . "/orders/invoice.php?id=" . $orderId;
            
            $emailBody = "<h1>Thank you for your purchase!</h1>";
            $emailBody .= "<p>Hi " . htmlspecialchars($customerName) . ",</p>";
            $emailBody .= "<p>Your order <strong>" . $billNo . "</strong> has been placed successfully.</p>";
            $emailBody .= "<p><strong>Order Total:</strong> ₹" . number_format($netAmount, 2) . "</p>";

            $emailBody .= "<br><p>Best Regards,<br>SANS Traders</p>";

            $mailer->send($customerEmail, "Order Confirmation - " . $billNo, $emailBody, true);
        } catch (Exception $e) {
            error_log("Failed to send customer email: " . $e->getMessage());
        }
    }
    
    $invoiceLink = getenv('BASE_URL') . "/orders/invoice.php?id=" . $orderId;
    
    http_response_code(201);
    echo json_encode([
        'message' => 'Order created successfully',
        'order' => [
            'id' => $orderId,
            'bill_no' => $billNo,
            'gross_amount' => $grossAmount,
            'net_amount' => $netAmount,
            'order_status' => 'pending',
            'invoice_url' => $invoiceLink
        ]
    ]);
    
} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Failed to create order']);
}
?>
