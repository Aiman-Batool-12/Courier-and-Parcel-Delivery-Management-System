# Courier and Parcel Delivery Management System

## Project Overview
A web-based system developed to manage courier and parcel delivery operations digitally.

## Technologies Used
- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP
- MySQLi Extension

## Main Features
- Admin and Manager Login
- Dashboard
- Customer Management
- Parcel Booking
- Automatic Tracking Number Generation
- Rider Management
- Rider Assignment
- Parcel Status Updates
- Parcel Tracking
- Payment Management
- Admin Reports

## User Roles

**Admin:** Has full access to the system, including permitted delete operations and reports.

**Manager:** Can manage daily courier operations but cannot delete records or access Admin-only reports.

## Installation and Setup Guide

1. Install XAMPP on your computer.
2. Copy the project folder into `xampp/htdocs/`.
3. Open XAMPP Control Panel.
4. Start Apache and MySQL.
5. Open `http://localhost/phpmyadmin/`.
6. Create a database named `courier_db`.
7. Import the provided SQL database backup into `courier_db`.
8. Check the database connection settings in `database.php`.
9. Open the project in your browser:

   `http://localhost/CourierManagementSystem/`

## Project Database
Database name: `courier_db`

Main tables:
- users
- customers
- parcels
- riders
- assignments
- status_history
- payments

## Project Purpose
The purpose of this project is to reduce manual paperwork and make courier operations easier, faster, and more organized.

## Developed By
**Student Name:** Aiman Batool

**Project Title:** Courier and Parcel Delivery Management System

**Course:** Enterprise Project

**Signature:** __________________

## Future Enhancements
- Live GPS Tracking
- SMS Notifications
- Online Payment Gateway
- Customer Portal
- Mobile Application
