# Core PHP Product Management System

A comprehensive e-commerce product management system built with Core PHP, featuring admin dashboard, user authentication, cart/wishlist functionality, and order management.

## Features

### Admin Dashboard
- ✅ Secure admin login with encrypted passwords
- ✅ Category management (Add, Edit, Delete)
- ✅ Product management with image upload
- ✅ Order management with status updates
- ✅ Stock management and inventory tracking

### Public Frontend
- ✅ Product listing with search and sort functionality
- ✅ Product detail pages with full information
- ✅ Stock availability checks
- ✅ Responsive design for all devices

### User Authentication
- ✅ Google OAuth integration for user login
- ✅ User registration and session management
- ✅ Secure logout functionality

### Cart & Wishlist
- ✅ Add/remove products from cart
- ✅ Quantity management with +/- controls
- ✅ Add/remove products from wishlist
- ✅ Stock validation and availability checks

### Checkout Flow
- ✅ Address management (Add, Edit, Delete multiple addresses)
- ✅ Order creation with stock reduction
- ✅ Mock payment processing (always succeeds)
- ✅ Order confirmation and tracking

### User Dashboard
- ✅ Order history with detailed view
- ✅ Wishlist management
- ✅ Address management
- ✅ Order status tracking

### Order Management
- ✅ Admin order listing with customer details
- ✅ Order status updates (On Process → Shipped → Delivered)
- ✅ User order tracking with real-time status updates
- ✅ Stock reduction on order placement

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (optional, for future enhancements)

### Setup Instructions

1. **Clone/Download the project**
   ```bash
   # Extract the project to your web server directory
   # For XAMPP: C:\xampp\htdocs\
   # For WAMP: C:\wamp\www\
   # For LAMP: /var/www/html/
   ```

2. **Database Setup**
   - Open phpMyAdmin or MySQL command line
   - Import the database schema:
   ```sql
   -- Run the SQL file: sql/database.sql
   -- This will create the database and all required tables
   ```

3. **Configuration**
   - Update database credentials in `config/database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'product_management';
   private $username = 'root';
   private $password = ''; // Your MySQL password
   ```

4. **Google OAuth Setup**
   - Go to [Google Cloud Console](https://console.cloud.google.com/)
   - Create a new project or select existing one
   - Enable Google+ API
   - Create OAuth 2.0 credentials
   - Update `config/config.php`:
   ```php
   define('GOOGLE_CLIENT_ID', 'your-google-client-id');
   define('GOOGLE_CLIENT_SECRET', 'your-google-client-secret');
   define('GOOGLE_REDIRECT_URI', 'http://localhost/Sample%20Product%20management/user/login.php');
   ```

5. **File Permissions**
   - Ensure `assets/images/products/` directory is writable
   - Set appropriate permissions for file uploads

6. **Web Server Configuration**
   - Ensure mod_rewrite is enabled (for Apache)
   - Set document root to project directory

## Default Login Credentials

### Admin Access
- **URL**: `http://localhost/Sample%20Product%20management/admin/`
- **Credentials**: Contact administrator for login details

### User Access
- Users must login via Google OAuth
- No manual registration required

## Project Structure

```
Sample Product management/
├── config/                 # Configuration files
│   ├── database.php       # Database connection
│   └── config.php         # Site configuration
├── includes/              # Core functionality
│   └── functions.php      # Main functions class
├── admin/                 # Admin dashboard
│   ├── login.php         # Admin login
│   ├── dashboard.php     # Admin dashboard
│   ├── categories/       # Category management
│   ├── products/         # Product management
│   └── orders/           # Order management
├── user/                 # User area
│   ├── login.php         # User login (Google OAuth)
│   ├── dashboard.php     # User dashboard
│   ├── cart.php          # Shopping cart
│   ├── wishlist.php      # Wishlist
│   ├── checkout.php      # Checkout process
│   ├── orders.php        # Order history
│   └── addresses.php     # Address management
├── public/               # Public pages
│   ├── index.php         # Product listing
│   └── product-detail.php # Product details
├── assets/               # Static assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   └── images/           # Images
├── sql/                  # Database files
│   └── database.sql      # Database schema
└── index.php             # Homepage
```

## Key Features Explained

### Stock Management
- Products with stock = 0 are automatically hidden from frontend
- Stock reduces when orders are placed
- Out of stock products show "Out of Stock" badge
- Cart/wishlist actions disabled for out of stock products

### Order Status Workflow
1. **On Process** - Default status when order is placed
2. **Shipped** - Admin can update to shipped
3. **Delivered** - Admin can mark as delivered
4. Users can track status in their dashboard

### Search & Sort
- Search by product name or description
- Sort by price (low to high, high to low) - Prices in INR (₹)
- Sort by newest products
- Filter by category

### Address Management
- Users can add multiple delivery addresses
- First address becomes default
- Addresses can be edited or deleted
- Required for checkout process

## Web Application Features

This is a pure web application that uses standard HTML forms for all operations:

### Cart Operations
- Add products to cart via form submission
- Update cart quantities with +/- buttons
- Remove items from cart with confirmation
- All operations redirect back to cart page

### Wishlist Operations
- Add products to wishlist via form submission
- Remove products from wishlist via form submission
- All operations redirect back to wishlist page

### Order Management
- Order details displayed on dedicated pages
- No AJAX calls - all data loaded server-side

## Security Features

- Password encryption using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- XSS protection with `htmlspecialchars()`
- CSRF protection on forms
- File upload validation
- Session management

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `config/database.php`
   - Ensure MySQL service is running
   - Verify database exists

2. **Google OAuth Not Working**
   - Check client ID and secret in `config/config.php`
   - Verify redirect URI matches exactly
   - Ensure Google+ API is enabled

3. **File Upload Issues**
   - Check `assets/images/products/` directory permissions
   - Verify PHP upload settings in php.ini
   - Check file size limits

4. **Session Issues**
   - Ensure sessions are enabled in PHP
   - Check session save path permissions
   - Clear browser cookies

### Error Logs
- Check PHP error logs for detailed error messages
- Enable error reporting in development
- Check web server error logs

## Future Enhancements

- Payment gateway integration (Stripe, PayPal)
- Email notifications
- Product reviews and ratings
- Advanced search filters
- Bulk product import/export
- Analytics dashboard
- Multi-language support
- Mobile app API

## Support

For support and questions:
1. Check the troubleshooting section
2. Review error logs
3. Verify all configuration settings
4. Test with default credentials

## License

This project is open source and available under the MIT License.

---

**Note**: This is a demo application. For production use, implement additional security measures, error handling, and performance optimizations.
