# PROJECT DOCUMENTATION
# Courier and Parcel Delivery Management System

## 1. Project Information

**Project Title:** Courier and Parcel Delivery Management System

**Student Name:** Aiman Batool

**Course:** Enterprise Project

**Project Type:** Web-Based Application

## 2. Introduction

The Courier and Parcel Delivery Management System is a web-based application developed to manage courier and parcel delivery operations.

It provides a digital platform for managing customers, parcel bookings, riders, assignments, delivery status, tracking, payments, and reports.

The system reduces manual paperwork and makes courier operations more organized and efficient.

## 3. Problem Statement

Traditional courier services may use manual registers and paperwork to maintain customer and parcel records. Managing these records manually can be time-consuming and may lead to errors.

This project provides a computerized solution to manage courier operations and store information in a database.

## 4. Project Objectives

- Manage customer information.
- Book parcels digitally.
- Generate unique tracking numbers.
- Manage rider information.
- Assign parcels to riders.
- Update parcel delivery status.
- Track parcels using tracking numbers.
- Maintain payment records.
- Generate administrative reports.
- Provide separate Admin and Manager access.

## 5. Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Webpage structure |
| CSS | Website design and styling |
| JavaScript | Client-side calculations |
| PHP | Backend processing |
| MySQL | Database management |
| MySQLi | PHP and MySQL connection |
| XAMPP | Local development server |

## 6. System Modules

### 6.1 Login Module
Allows registered users to log in using their email and password. PHP Sessions maintain login information and user roles.

### 6.2 Dashboard Module
Displays an overview of courier operations, including parcel and rider information.

### 6.3 Customer Management
Allows Admin and Manager to add and view customer records. Only Admin can delete eligible customer records.

### 6.4 Parcel Booking
Allows users to book parcels by entering customer, receiver, destination, weight, and other required information.

The system generates a tracking number for each parcel. Charges are calculated at Rs. 200 per kilogram.

### 6.5 Rider Management
Allows users to add and view rider information. Admin has additional delete permissions.

### 6.6 Rider Assignment
Allows users to assign parcels to available riders. The system manages rider availability and prevents duplicate assignments.

### 6.7 Status Update
Allows users to update parcel delivery progress. Status information is stored in the status history table.

### 6.8 Parcel Tracking
Allows parcel information and delivery progress to be checked using a tracking number.

### 6.9 Payment Management
Allows users to record payment amount, payment method, and payment status.

### 6.10 Reports
Provides administrative summaries of customers, parcels, riders, deliveries, and payments. This module is restricted to Admin.

## 7. User Roles

### Admin
- Full access to system modules.
- Manage customers and riders.
- Delete permitted records.
- Manage parcel bookings and assignments.
- Update parcel status.
- Manage payments.
- View reports.

### Manager
- Manage daily courier operations.
- Add and view customer records.
- Book parcels.
- Manage riders and assignments.
- Update parcel status.
- Manage payments.
- Cannot delete records or access Admin-only reports.

## 8. Database Design

**Database Name:** courier_db

The project uses the following database tables:

| Table | Description |
|---|---|
| users | Stores user login details and roles. |
| customers | Stores customer information. |
| parcels | Stores parcel booking details. |
| riders | Stores rider information. |
| assignments | Stores rider and parcel assignments. |
| status_history | Stores parcel status updates. |
| payments | Stores payment information. |

Primary keys identify individual records, while foreign keys connect related records between tables.

## 9. Working Process

1. Admin or Manager logs into the system.
2. Customer information is added.
3. A parcel is booked.
4. A unique tracking number is generated.
5. The parcel is assigned to an available rider.
6. Parcel delivery status is updated.
7. Payment information is recorded.
8. The parcel reaches its final delivery status.
9. Admin can view reports.

## 10. Security Features

- Login authentication.
- Password verification.
- PHP Session management.
- Role-based access control.
- Admin-only delete permissions.
- Prepared SQL statements for database operations.

## 11. Installation and Setup

### Requirements
- Windows computer.
- XAMPP.
- Web browser.
- Project source code.
- MySQL database backup file.

### Installation Steps

1. Install XAMPP.
2. Copy the project folder into `xampp/htdocs/`.
3. Open XAMPP Control Panel.
4. Start Apache and MySQL.
5. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
6. Create a database named `courier_db`.
7. Import the project's SQL backup file.
8. Check the database connection settings in `database.php`.
9. Open the project using:

`http://localhost/CourierManagementSystem/`

## 12. Advantages

- Reduces manual paperwork.
- Saves time.
- Organizes customer records.
- Makes parcel tracking easier.
- Improves rider management.
- Maintains payment records.
- Provides separate access permissions.

## 13. Limitations

The current project is designed for local use through XAMPP.

It does not currently include live GPS tracking, automatic SMS notifications, an online payment gateway, or a separate customer portal.

## 14. Future Enhancements

- Live GPS tracking.
- SMS and email notifications.
- Online payment integration.
- Customer registration portal.
- Mobile application.
- Online hosting.

## 15. Conclusion

The Courier and Parcel Delivery Management System provides a digital solution for managing courier operations. It helps organize customer information, parcel bookings, rider assignments, delivery status, tracking, payments, and reports.

The project demonstrates the use of PHP, MySQL, HTML, CSS, JavaScript, and XAMPP in developing a database-driven web application.

## 16. Student Information and Signature

**Student Name:** Aiman Batool

**Project:** Courier and Parcel Delivery Management System

**Signature:** Aiman

**Date:** 13 Dec 2026
