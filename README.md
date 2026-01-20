# E-commerce Platform - SANS Traders

A mobile-first e-commerce web application built with PHP MySQL backend and React with Tailwind CSS frontend.

## 🚀 Features

### Buyer Features
- User authentication (signup/login)
- Product browsing with search and filters
- Shopping cart management
- Order placement
- Order history tracking with status updates

### Admin Features
- Admin authentication
- Dashboard with daily statistics
- Order management with status updates
- Real-time order tracking

## 📁 Project Structure

```
mycode/
├── backend/              # PHP Backend APIs
│   ├── api/
│   │   ├── auth/        # Authentication endpoints
│   │   ├── products/    # Product endpoints
│   │   ├── orders/      # Order endpoints
│   │   └── admin/       # Admin endpoints
│   ├── config/          # Database and CORS configuration
│   ├── utils/           # JWT and middleware utilities
│   └── scripts/         # Product import script
├── frontend/            # React Buyer Application
│   ├── src/
│   │   ├── components/  # Reusable components
│   │   ├── context/     # Auth and Cart context
│   │   ├── pages/       # Page components
│   │   └── utils/       # API client
│   └── package.json
├── admin/               # React Admin Panel
│   ├── src/
│   │   ├── components/  # Admin components
│   │   ├── pages/       # Admin pages
│   │   └── utils/       # API client
│   └── package.json
├── hello.sql            # Original database schema
└── database_updates.sql # Schema updates for this project
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.2 or higher
- MySQL/MariaDB
- Node.js 18+ and npm
- XAMPP/WAMP or any PHP server

### 1. Database Setup

1. Start your MySQL server (via XAMPP/WAMP)
2. Create a database named `u545525854_sanstraders`
3. Import the original schema:
   ```sql
   mysql -u root -p u545525854_sanstraders < hello.sql
   ```
4. Run the database updates:
   ```sql
   mysql -u root -p u545525854_sanstraders < database_updates.sql
   ```

### 2. Backend Setup

1. Update database credentials in `backend/config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'u545525854_sanstraders');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

2. Update JWT secret in `backend/config/database.php`:
   ```php
   define('JWT_SECRET', 'your-secure-secret-key-here');
   ```

3. Place the `backend` folder in your web server directory:
   - XAMPP: `C:\xampp\htdocs\mycode\backend`
   - WAMP: `C:\wamp64\www\mycode\backend`

4. Ensure PHP is running and accessible at `http://localhost/mycode/backend`

### 3. Frontend Setup (Buyer App)

1. Navigate to frontend directory:
   ```bash
   cd frontend
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Update API base URL in `src/utils/api.js` if needed:
   ```javascript
   const API_BASE_URL = 'http://localhost/mycode/backend/api';
   ```

4. Start development server:
   ```bash
   npm run dev
   ```

5. Access at `http://localhost:3000`

### 4. Admin Panel Setup

1. Navigate to admin directory:
   ```bash
   cd admin
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Update API base URL in `src/utils/api.js` if needed:
   ```javascript
   const API_BASE_URL = 'http://localhost/mycode/backend/api';
   ```

4. Start development server:
   ```bash
   npm run dev
   ```

5. Access at `http://localhost:3001`

## 🔑 Default Credentials

### Admin Login
- Username: `admin`
- Password: `admin123`

### Test Buyer Account
- Email: `buyer@test.com`
- Password: `admin123`

## 📦 Product Import

To import products from `item.xlsx`:

1. The sample import script is at `backend/scripts/import-products.php`
2. Run it via browser: `http://localhost/mycode/backend/scripts/import-products.php`
3. Or via CLI: `php backend/scripts/import-products.php`

**Note:** The script contains sample data. To import all 197 products, you'll need to:
- Convert `item.xlsx` to CSV
- Modify the script to read from the CSV file

## 🎨 Tech Stack

### Backend
- PHP 7.2+
- MySQL/MariaDB
- PDO for database operations
- Custom JWT implementation
- RESTful API architecture

### Frontend (Buyer)
- React 18
- Vite
- React Router DOM
- Axios
- Tailwind CSS
- Context API for state management

### Admin Panel
- React 18
- Vite
- React Router DOM
- Axios
- Tailwind CSS

## 📱 Mobile-First Design

The application is optimized for mobile devices with:
- Responsive layouts
- Touch-friendly interfaces
- Mobile navigation patterns
- Optimized performance

## 🔒 Security Features

- Password hashing with bcrypt
- JWT token authentication
- SQL injection prevention with prepared statements
- CORS configuration
- Input validation and sanitization

## 🚀 Production Deployment

### Backend
1. Update database credentials for production
2. Change JWT secret to a strong random string
3. Enable HTTPS
4. Update CORS to allow only your frontend domain

### Frontend & Admin
1. Build for production:
   ```bash
   npm run build
   ```
2. Deploy the `dist` folder to your hosting service
3. Update API base URL to your production backend URL

## 📝 API Endpoints

### Authentication
- `POST /auth/signup.php` - Buyer registration
- `POST /auth/login.php` - Buyer login
- `POST /auth/admin-login.php` - Admin login

### Products
- `GET /products/list.php` - List products with pagination
- `GET /products/detail.php?id={id}` - Get product details
- `GET /products/filters.php` - Get categories and brands

### Orders
- `POST /orders/create.php` - Create new order
- `GET /orders/buyer-orders.php` - Get buyer's orders

### Admin
- `GET /admin/dashboard.php` - Dashboard statistics
- `GET /admin/orders.php` - List all orders
- `PUT /admin/orders.php` - Update order status

## 🐛 Troubleshooting

### CORS Issues
- Ensure `backend/config/cors.php` is included in all API files
- Check browser console for specific CORS errors

### Database Connection Failed
- Verify MySQL is running
- Check database credentials in `backend/config/database.php`
- Ensure database exists and is accessible

### JWT Token Errors
- Clear browser localStorage
- Re-login to get a fresh token

## 📄 License

This project is for educational and small business use.

## 👨‍💻 Support

For issues or questions, please check the code comments or create an issue in the repository.
