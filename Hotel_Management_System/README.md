# Hotel Management System

A complete Hotel Management System built with Native PHP, MySQL, HTML, CSS, JavaScript, Bootstrap 5, and PDO.

## Features

### Authentication Module
- User Registration
- Login/Logout
- Password Hashing (using password_hash())
- Session-based Authentication
- Role-based Access Control

### Roles
- **Admin**: Full system access
- **Receptionist**: Booking management, check-in/out, walk-in bookings
- **Guest**: View rooms, search, book rooms, view booking history

### Admin Features
- **Dashboard**: Analytics with charts (total rooms, available, occupied, bookings, users, revenue)
- **Room Management**: Add, edit, delete rooms with images, types, bed capacity, price, status
- **Service Management**: Add, edit, delete hotel services
- **User Management**: View, edit, delete users, change roles
- **Booking Management**: View all bookings, confirm, cancel, assign rooms
- **Reports**: Booking reports, check-in/out reports, revenue reports, print/export

### Guest Features
- Register Account
- Login
- View Available Rooms
- Search Rooms (by date, type, beds)
- Select Additional Services
- Book Rooms
- Cancel Bookings
- View Booking History
- Profile Management

### Receptionist Features
- Dashboard with quick stats
- View All Bookings
- Create Walk-In Bookings
- Check Room Availability
- Assign Rooms
- Confirm Bookings
- Check-In Guests
- Check-Out Guests
- Update Booking Status

### Booking Rules
- Prevent Double Booking
- Check room availability before saving
- Automatic room status update
- Calculate total price automatically (room + services × days)

## Technology Stack

- **Backend**: Native PHP
- **Database**: MySQL with PDO
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Bootstrap 5
- **Icons**: Bootstrap Icons
- **Tables**: DataTables
- **Notifications**: SweetAlert2
- **Charts**: Chart.js
- **Security**: PDO Prepared Statements, XSS Protection, CSRF Protection, Session Validation, Input Sanitization

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web Server (Apache/Nginx)
- XAMPP/WAMP (for local development)

### Steps

1. **Clone or Download the Project**
   ```bash
   cd xampp/htdocs
   git clone <repository-url> hotel_management
   # or extract the zip file
   ```

2. **Import Database**
   - Open phpMyAdmin
   - Create a new database named `hotel_management`
   - Import the `database.sql` file

3. **Configure Database Connection**
   - Edit `config/database.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'hotel_management');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Set Permissions**
   - Ensure the `uploads` directory is writable:
   ```bash
   chmod 755 uploads
   ```

5. **Access the Application**
   - Open your browser and navigate to: `http://localhost/hotel_management`




## how to run? go to terminal and command this " php -S localhost:8000 "  and you will see the http://localhost:8000  click it or copy it to browser

## Default Credentials

### Admin User
- **Email**: admin@hotel.com
- **Password**: admin123

### Receptionist User
- **Email**: reception@hotel.com
- **Password**: reception123

## Folder Structure

```
hotel_management/
├── admin/                  # Admin pages
│   ├── dashboard.php
│   ├── rooms.php
│   ├── services.php
│   ├── users.php
│   ├── bookings.php
│   └── reports.php
├── guest/                  # Guest pages
│   ├── dashboard.php
│   ├── rooms.php
│   └── bookings.php
├── receptionist/           # Receptionist pages
│   ├── dashboard.php
│   ├── bookings.php
│   ├── walkin.php
│   ├── checkin.php
│   └── checkout.php
├── config/                 # Configuration files
│   ├── config.php
│   └── database.php
├── controllers/            # Controllers
│   ├── AuthController.php
│   ├── RoomController.php
│   ├── ServiceController.php
│   ├── UserController.php
│   └── BookingController.php
├── models/                 # Models
│   ├── User.php
│   ├── Room.php
│   ├── RoomType.php
│   ├── Service.php
│   ├── Booking.php
│   └── Payment.php
├── views/                  # Views
│   ├── layouts/
│   │   ├── admin.php
│   │   ├── guest.php
│   │   └── receptionist.php
│   ├── admin/
│   ├── guest/
│   └── receptionist/
├── includes/               # Include files
│   ├── session.php
│   └── functions.php
├── uploads/                # Uploaded files
├── assets/                 # Static assets
│   ├── css/
│   ├── js/
│   └── img/
├── index.php               # Landing page
├── login.php               # Login page
├── register.php            # Registration page
├── logout.php              # Logout handler
├── profile.php             # Profile page
├── unauthorized.php        # Unauthorized access page
├── database.sql            # Database script
└── README.md               # This file
```

## Database Schema

### Tables
- **users**: User accounts with roles
- **room_types**: Room type categories
- **rooms**: Room information
- **services**: Hotel services
- **bookings**: Booking records
- **booking_services**: Many-to-many relationship between bookings and services
- **payments**: Payment records

## Security Features

- **PDO Prepared Statements**: Prevent SQL injection
- **XSS Protection**: Input sanitization and output encoding
- **CSRF Protection**: Token-based validation
- **Session Validation**: Secure session management
- **Password Hashing**: Using PHP's password_hash()
- **Input Sanitization**: Trim, stripslashes, htmlspecialchars

## Usage Guide

### For Admins
1. Login with admin credentials
2. Access dashboard to view statistics
3. Manage rooms (add, edit, delete)
4. Manage services
5. Manage users and their roles
6. View and manage all bookings
7. Generate reports

### For Receptionists
1. Login with receptionist credentials
2. View dashboard with quick stats
3. Manage bookings
4. Create walk-in bookings
5. Check-in guests
6. Check-out guests
7. Update booking status

### For Guests
1. Register an account or login
2. Browse available rooms
3. Search/filter rooms by type, beds, dates
4. Select additional services
5. Book rooms
6. View booking history
7. Cancel bookings (if not checked-in/out)
8. Update profile

## Support

For issues or questions, please refer to the documentation or contact the development team.

## License

This project is for educational purposes.
