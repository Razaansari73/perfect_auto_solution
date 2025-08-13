# Perfect Auto Solution - Complete Management System

A comprehensive automotive service management system built with CodeIgniter 3, featuring customer management, vehicle tracking, transaction history, and financial reporting.

## 🚀 Key Features

### Core Modules
- **Dashboard**: Real-time analytics and financial overview
- **Customer Management**: Complete customer lifecycle management
- **Vehicle Management**: Vehicle registration and tracking
- **Transaction Management**: Payment and charge tracking
- **Reports**: Comprehensive financial and operational reports

### Customer Module Features
- **Customer Registration**: Add customers with contact details
- **Transaction Tracking**: Separate "Add Payment" and "Add Charge" flows
- **Materials Management**: Dynamic materials list with automatic calculations
- **Balance Calculation**: Real-time customer balance tracking
- **Transaction History**: Complete audit trail for all transactions

### Technical Features
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Environment Auto-Detection**: Automatically configures for local/production
- **Security Optimized**: CSRF protection, XSS filtering, SQL injection prevention
- **Performance Optimized**: Gzip compression, caching, optimized queries

## 🚀 Installation

### Local Development
1. Clone the repository to your web server directory
2. Import `database_tables.sql` to create database structure
3. Configure database connection in `application/config/database.php`
4. Access via `http://localhost/perfect_auto_solution/`

### Production Deployment
See `PRODUCTION_DEPLOYMENT_GUIDE.md` for detailed deployment instructions.

## 📱 User Interface

### Responsive Sidebar
- Collapsible sidebar with "Perfect Management" branding
- Submenu support for customer management
- Mobile-optimized hamburger menu
- Auto-hide header on scroll

### Transaction Flows
- **Add Payment**: Customer pays money (Cash default)
- **Add Charge**: Service charges with materials calculation
- **Automatic Calculations**: Real-time total calculations

## 📄 Configuration

### Environment Detection
The system automatically detects environment:
- **Local**: `localhost` or `127.0.0.1` → Development mode
- **Production**: Other domains → Production mode

### Auto-Configuration
- Base URL and assets URL auto-set
- CSRF protection enabled/disabled based on environment
- Error reporting configured per environment

## 📊 Database Schema

### Core Tables
- `users`: System users and authentication
- `customers`: Customer information and contact details
- `vehicles`: Vehicle registration and details
- `transactions`: Financial transactions and history

### Key Relationships
- Customers can have multiple vehicles
- Transactions linked to customers and vehicles
- Complete audit trail maintained

## 🔒 Security Features

- **Input Validation**: All user inputs sanitized
- **SQL Injection Prevention**: Parameterized queries
- **XSS Protection**: Global XSS filtering
- **CSRF Protection**: Cross-site request forgery prevention
- **Session Security**: Enhanced session management
- **File Access Control**: Sensitive files protected

## 🚀 Performance Features

- **Database Optimization**: Indexed queries and efficient operations
- **Output Compression**: Gzip compression enabled
- **Static File Caching**: CSS, JS, and images cached
- **Code Optimization**: Modern PHP syntax and efficient algorithms

## 📝 Recent Updates

### Latest Features (Current Version)
- ✅ Responsive sidebar with "Perfect Management" branding
- ✅ Differentiated "Add Charge" and "Add Payment" flows
- ✅ Materials management with automatic calculations
- ✅ Environment auto-detection and configuration
- ✅ Production-ready security and performance optimizations
- ✅ Mobile-optimized interface with collapsible sidebar
- ✅ Submenu support for customer management

## 📞 Support

For technical support or feature requests, please contact your system administrator.

## 📄 License

This project is proprietary software for Perfect Auto Solution. 