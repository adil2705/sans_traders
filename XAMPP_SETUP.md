# Running E-commerce Platform with XAMPP

## Step-by-Step Setup Guide

### Step 1: Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP (default location: `C:\xampp`)
3. Open XAMPP Control Panel

### Step 2: Start Required Services

1. Open **XAMPP Control Panel**
2. Click **Start** for:
   - ✅ Apache (for PHP)
   - ✅ MySQL (for database)

![XAMPP Control Panel](https://via.placeholder.com/600x200/4CAF50/white?text=Start+Apache+and+MySQL)

### Step 3: Setup Database

#### Option A: Using phpMyAdmin (Recommended)

1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **New** in the left sidebar
3. Create database:
   - Database name: `u545525854_sanstraders`
   - Collation: `utf8mb4_general_ci`
   - Click **Create**

4. Import the original schema:
   - Select the database you just created
   - Click **Import** tab
   - Click **Choose File**
   - Navigate to: `C:\Users\allam\OneDrive\Desktop\mycode\hello.sql`
   - Click **Go** at the bottom

5. Import the updates:
   - Click **Import** tab again
   - Click **Choose File**
   - Navigate to: `C:\Users\allam\OneDrive\Desktop\mycode\database_updates.sql`
   - Click **Go**

#### Option B: Using MySQL Command Line

```bash
# Open Command Prompt and navigate to XAMPP MySQL bin
cd C:\xampp\mysql\bin

# Login to MySQL
mysql -u root -p
# (Press Enter when asked for password - default is no password)

# Create database
CREATE DATABASE u545525854_sanstraders;
USE u545525854_sanstraders;

# Import files
SOURCE C:/Users/allam/OneDrive/Desktop/mycode/hello.sql;
SOURCE C:/Users/allam/OneDrive/Desktop/mycode/database_updates.sql;

# Exit
exit;
```

### Step 4: Setup Backend (PHP)

1. **Copy backend folder to XAMPP:**
   - Copy the entire `backend` folder from:
     ```
     C:\Users\allam\OneDrive\Desktop\mycode\backend
     ```
   - Paste it to:
     ```
     C:\xampp\htdocs\mycode\backend
     ```

2. **Verify backend is accessible:**
   - Open browser: `http://localhost/mycode/backend/api/products/filters.php`
   - You should see JSON response with categories and brands

3. **No configuration changes needed!**
   - The backend is already configured for XAMPP defaults:
     - Host: `localhost`
     - User: `root`
     - Password: `` (empty)
     - Database: `u545525854_sanstraders`

### Step 5: Setup Frontend (Buyer App)

1. **Open Command Prompt or PowerShell**

2. **Navigate to frontend folder:**
   ```bash
   cd C:\Users\allam\OneDrive\Desktop\mycode\frontend
   ```

3. **Install dependencies:**
   ```bash
   npm install
   ```
   *(This will take 2-3 minutes)*

4. **Start development server:**
   ```bash
   npm run dev
   ```

5. **Access the app:**
   - Open browser: `http://localhost:3000`
   - You should see the login page

### Step 6: Setup Admin Panel

1. **Open a NEW Command Prompt or PowerShell window**

2. **Navigate to admin folder:**
   ```bash
   cd C:\Users\allam\OneDrive\Desktop\mycode\admin
   ```

3. **Install dependencies:**
   ```bash
   npm install
   ```

4. **Start development server:**
   ```bash
   npm run dev
   ```

5. **Access admin panel:**
   - Open browser: `http://localhost:3001`
   - You should see the admin login page

---

## Testing the Application

### Test Buyer Flow

1. **Go to:** `http://localhost:3000`

2. **Create an account:**
   - Click "Sign up"
   - Fill in the form:
     - Name: Your Name
     - Email: test@example.com
     - Phone: 9876543210
     - Password: password123
   - Click "Sign Up"

3. **Browse products:**
   - You'll be redirected to the products page
   - Try searching and filtering

4. **Place an order:**
   - Click on a product
   - Add to cart
   - Go to cart (cart icon in navbar)
   - Click "Proceed to Checkout"
   - Enter delivery address
   - Click "Place Order"

5. **View orders:**
   - Click "My Orders" in navbar
   - See your order with status

### Test Admin Flow

1. **Go to:** `http://localhost:3001`

2. **Login with:**
   - Username: `admin`
   - Password: `admin123`

3. **View Dashboard:**
   - See today's statistics
   - View recent orders

4. **Manage Orders:**
   - Click "Orders" in sidebar
   - See all orders
   - Click "Update Status" on any order
   - Change status (e.g., from "pending" to "confirmed")

---

## Troubleshooting

### Problem: "Database connection failed"

**Solution:**
1. Make sure MySQL is running in XAMPP Control Panel
2. Verify database exists in phpMyAdmin
3. Check `backend/config/database.php` has correct credentials

### Problem: "CORS error" in browser console

**Solution:**
1. Make sure Apache is running in XAMPP
2. Verify backend URL is correct: `http://localhost/mycode/backend/api`
3. Clear browser cache and reload

### Problem: "Port 3000 already in use"

**Solution:**
```bash
# Kill the process using port 3000
netstat -ano | findstr :3000
taskkill /PID <PID_NUMBER> /F

# Or use a different port
# Edit frontend/vite.config.js and change port to 3002
```

### Problem: "npm: command not found"

**Solution:**
1. Install Node.js from [https://nodejs.org/](https://nodejs.org/)
2. Restart Command Prompt
3. Verify: `node --version` and `npm --version`

### Problem: Apache won't start (Port 80 in use)

**Solution:**
1. Check if Skype or other apps are using port 80
2. Or change Apache port:
   - In XAMPP, click "Config" next to Apache
   - Select "httpd.conf"
   - Find `Listen 80` and change to `Listen 8080`
   - Restart Apache
   - Access backend at: `http://localhost:8080/mycode/backend/api`

---

## Quick Reference

### URLs
- **Backend API:** `http://localhost/mycode/backend/api`
- **Buyer Frontend:** `http://localhost:3000`
- **Admin Panel:** `http://localhost:3001`
- **phpMyAdmin:** `http://localhost/phpmyadmin`

### Default Credentials
- **Admin:** username: `admin`, password: `admin123`
- **Test Buyer:** email: `buyer@test.com`, password: `admin123`

### Important Folders
- **XAMPP htdocs:** `C:\xampp\htdocs\mycode\backend`
- **Frontend:** `C:\Users\allam\OneDrive\Desktop\mycode\frontend`
- **Admin:** `C:\Users\allam\OneDrive\Desktop\mycode\admin`

---

## Running in Production

When ready to deploy:

1. **Build frontend:**
   ```bash
   cd frontend
   npm run build
   # Copy 'dist' folder to C:\xampp\htdocs\mycode\frontend
   ```

2. **Build admin:**
   ```bash
   cd admin
   npm run build
   # Copy 'dist' folder to C:\xampp\htdocs\mycode\admin
   ```

3. **Access production builds:**
   - Frontend: `http://localhost/mycode/frontend`
   - Admin: `http://localhost/mycode/admin`

---

## Need Help?

If you encounter any issues:
1. Check XAMPP Control Panel - both Apache and MySQL should be green
2. Check browser console (F12) for errors
3. Check XAMPP error logs in `C:\xampp\apache\logs\error.log`
4. Verify all npm packages installed successfully
