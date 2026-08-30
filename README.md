# 🍔 Food Ordering System

A web-based **Food Ordering System** that allows users to browse food items, search for food, view categories, and place orders online. The system also provides an **Admin Panel** to manage food items, categories, orders, and admin users.

## 📌 Problem Statement

Traditional food ordering methods can be time-consuming and inconvenient for both customers and restaurant administrators. Customers may have difficulty browsing available food items and placing orders efficiently, while administrators need an organized way to manage food items, categories, and customer orders.

This project provides a web-based food ordering platform that simplifies the ordering process and provides administrators with an easy-to-use management system.

## 🎯 Objectives

* To provide an easy-to-use online platform for browsing food items.
* To allow users to search and order food conveniently.
* To organize food items into different categories.
* To provide administrators with a dashboard for managing food items, categories, and orders.
* To maintain food and order information using a MySQL database.

## ✨ Features

### 👤 User Side

* View available food items
* Browse food by category
* Search for food items
* View food details and prices
* Place food orders
* Contact page

### 🔐 Admin Side

* Secure admin login
* Admin dashboard
* Add, update, and delete food items
* Add, update, and delete food categories
* Manage customer orders
* Add and manage admin users
* Update admin password
* Admin logout

## 🛠️ Technologies Used

* **Frontend:** HTML, CSS, JavaScript
* **Backend:** PHP
* **Database:** MySQL
* **Server:** XAMPP
* **Database Management:** phpMyAdmin

## 📂 Project Structure

```text
Food-Ordering-System/
│
├── admin/
├── config/
├── database/
├── css/
├── images/
├── partials-front/
├── index.php
├── categories.php
├── category-foods.php
├── foods.php
├── food-search.php
├── order.php
└── contact.php
```

## ⚙️ Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/food-ordering-system.git
```

### 2. Move the Project to XAMPP

Copy the project folder into:

```text
C:\xampp\htdocs\
```

### 3. Start XAMPP

Open the XAMPP Control Panel and start:

* Apache
* MySQL

### 4. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database and import the SQL file:

```text
database/food-order.sql
```

### 5. Configure the Database

Update the database configuration in:

```text
config/constants.php
```

Make sure the database name, username, and password match your MySQL configuration.

### 6. Run the Project

Open your browser and visit:

```text
http://localhost/food-ordering-system/
```

## 👨‍💼 Admin Panel

The admin panel allows administrators to manage:

* Food categories
* Food items
* Customer orders
* Admin users
* Admin password

## 🗄️ Database

The project uses **MySQL** to store:

* Admin information
* Food categories
* Food items
* Customer orders

The database SQL file is available in:

```text
database/food-order.sql
```

## 🚀 Future Enhancements

* Online payment integration
* User registration and login
* Order tracking
* Order history
* Email/SMS order notifications
* Responsive mobile interface
* Customer reviews and ratings

## 📄 License

This project is developed for educational purposes.
