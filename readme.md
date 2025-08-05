# 🎉 Eventra - Event Management System

Eventra is a simple PHP & MySQL-based event management system designed to manage, register, track, and analyze events, participants, and attendance. It supports user logins, registration QR codes, attendance marking, and result management.

## 🚀 Features

- User registration & login system  
- Event creation and management  
- Event registration with unique registration code generation  
- QR code-based attendance marking (live webcam + file upload)  
- Ticket generation with barcode  
- Results declaration and viewing (with modal)  
- Analytics dashboard for event organizers  
- Fully compatible with XAMPP and PHP 8.1+


## 📦 Requirements

- PHP 8.1+  
- MySQL / MariaDB  
- XAMPP or any local server (tested with XAMPP on Windows)  
- Composer (for QR/Barcode generation package)

## 🛠️ Setup Instructions

1. **Clone or download the repo** to your local machine.  
2. **Create the SQL tables** into your MySQL database (from the `CREATE TABLE` statements provided in **sql.txt**).  
3. **Run `composer install`** to get the Picqer Barcode Generator.  
4. **Update `db.php`** with your database credentials.  
5. **Start Apache & MySQL** using XAMPP.  
6. Open the project in browser: `http://localhost/eventra/src/`

## 🔑 QR Attendance

- Navigate to `view_registrations.php?event_id=3`  
- Use `read_qr.php?event_id=3` to mark attendance.  
- Supports both **webcam scanning** and **file upload**.  
- Automatically updates attendance to **PRESENT** and reloads for next scan.

## 📊 Analytics

- Total events created  
- Total registrations received  
- Most popular events  
- Attendance statistics  

## 📄 License

MIT License

---

## 📬 Contact

For questions or support, visit [naveenshankar.in](http://naveenshankar.in)
