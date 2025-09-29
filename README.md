# 🍫 Chocolate Shop POS System

A comprehensive, enterprise-level Point of Sale system built for chocolate shops and retail businesses.

## 🎯 Project Overview

**Technology Stack:**
- **Backend:** Laravel 10+ with MySQL
- **Frontend:** Vue.js 3 (SPA)
- **Desktop:** Electron wrapper
- **Styling:** Tailwind CSS
- **Authentication:** Laravel Sanctum
- **Real-time:** Laravel WebSockets

## ✨ Features

### 🔐 Authentication & Authorization
- Role-based access control (Developer, Manager, Cashier)
- Secure token-based authentication
- Session management and tracking

### 📦 Product Management
- Support for 1000+ product categories
- Barcode scanning integration
- Stock tracking and alerts
- Expiry date management

### 💰 Sales & Transactions
- Multi-payment method support
- Receipt generation and printing
- Transaction history and tracking
- Real-time inventory updates

### 📊 Reporting & Analytics
- Daily/weekly/monthly sales reports
- Best-selling products analysis
- Category performance tracking
- Profit margin calculations

### 🖥️ Hardware Integration
- Receipt printer support
- Barcode scanner integration
- Offline capability with synchronization

## 🚀 Getting Started

### Prerequisites
- PHP 8.1+
- Composer
- Node.js 16+
- MySQL/XAMPP
- Git

### Installation

1. **Clone the repository:**
```bash
git clone https://github.com/YOUR_USERNAME/chocolate-shop-pos.git
cd chocolate-shop-pos
```

2. **Backend Setup:**
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

3. **Database Setup:**
```bash
# Create database: pos_chocolate_shop
php artisan migrate:fresh --seed
```

4. **Start Development Server:**
```bash
php artisan serve
```

### 🧪 Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Developer | developer@chocolateshop.com | developer123 |
| Manager | manager@chocolateshop.com | manager123 |
| Cashier | cashier1@chocolateshop.com | cashier123 |

## 📚 API Documentation

### Authentication Endpoints
- `POST /api/auth/login` - User login
- `POST /api/auth/logout` - User logout  
- `GET /api/auth/user` - Get user info

### Product Management
- `GET /api/products` - List products
- `POST /api/products` - Create product
- `GET /api/products/{id}` - Get product
- `PUT /api/products/{id}` - Update product
- `DELETE /api/products/{id}` - Delete product

### Access phpMyAdmin
- URL: `http://localhost/phpmyadmin`
- Username: `root`
- Password: *(empty)*
- Database: `pos_chocolate_shop`

## 🏗️ Project Structure

```
pos-system/
├── backend/           # Laravel API
│   ├── app/
│   ├── database/
│   └── routes/
├── frontend/          # Vue.js SPA
├── desktop/           # Electron wrapper
└── docs/              # Documentation
```

## 🔄 Development Workflow

### Completed Tasks
- ✅ **Task 1:** Initial project structure
- ✅ **Task 2:** Laravel backend setup & database design
- ✅ **Task 3:** User authentication & authorization system

### In Progress
- 🚧 **Task 4:** Product & category management API

### Upcoming
- ⏳ **Task 5:** Vue.js frontend setup
- ⏳ **Task 6:** POS sales interface
- ⏳ **Task 7:** Hardware integration
- ⏳ **Task 8:** Electron desktop app

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

- **Database Issues:** Check phpMyAdmin at `localhost/phpmyadmin`
- **API Testing:** Use the provided test credentials
- **Documentation:** See `/docs` folder for detailed guides

---

**Made with ❤️ for chocolate shop businesses**
