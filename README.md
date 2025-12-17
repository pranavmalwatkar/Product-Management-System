# 📦 Product Management System (PHP CRUD)

A **responsive web-based CRUD application** built using **PHP, MySQL (PDO), Bootstrap, and Chart.js**.
This system allows users to **Create, Read, Update, and Delete products** and visualize **category-wise product counts** using charts.

---

## 🎯 Project Purpose

This project is designed to:

* Demonstrate **PHP CRUD operations**
* Show **secure database interaction using PDO**
* Provide a **clean and responsive UI**
* Help **clients manage products efficiently**
* Serve as a **learning project / academic submission / portfolio showcase**

---

## 🛠️ Technologies Used

* **Backend:** PHP (PDO)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3
* **UI Framework:** Bootstrap 5
* **Visualization:** Chart.js
* **Server:** Apache (XAMPP / WAMP)

---

## 📂 Project Features

* Add new products
* View product list in table format
* Update product details inline
* Delete products with confirmation
* Category-wise product count chart
* Responsive design (mobile & desktop)
* Secure database access using prepared statements

---

## 🗂️ Project Folder Structure

```
crud-app/
│
├── config/
│   └── database.php
│
├── actions/
│   ├── create.php
│   ├── update.php
│   └── delete.php
│
├── public/
│   ├── header.php
│   └── footer.php
│
├── index.php
├── chart-data.php
└── README.md
```

---

## ⚙️ Step-by-Step Setup Guide (How to Run)

### 1️⃣ Install Required Software

* Download and install **XAMPP**
  👉 [https://www.apachefriends.org](https://www.apachefriends.org)

---

### 2️⃣ Start Server

* Open **XAMPP Control Panel**
* Start:

  * ✅ Apache
  * ✅ MySQL

---

### 3️⃣ Create Database

Open **phpMyAdmin**
👉 [http://localhost/phpmyadmin](http://localhost/phpmyadmin)

Run the following SQL:

```sql
CREATE DATABASE crud_db;
USE crud_db;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

### 4️⃣ Place Project Files

* Copy the project folder into:

```
xampp/htdocs/crud-app
```

---

### 5️⃣ Configure Database Connection

Open:

```
config/database.php
```

Ensure credentials are correct:

```php
$username = "root";
$password = "";
$db_name  = "crud_db";
```

---

### 6️⃣ Run the Project

Open browser and visit:

```
http://localhost/crud-app/index.php
```

✅ Project is now running successfully

---

## 🔄 How the Project Works

### ➕ Create

* User fills product form
* Data is validated and saved to MySQL

### 📄 Read

* Products are fetched using PDO
* Displayed in a responsive table

### ✏️ Update

* Inline editing of product details
* Updates saved instantly

### ❌ Delete

* Product removed with confirmation
* Database updated securely

### 📊 Visualization

* Chart.js displays **total items per category**
* Chart updates automatically after CRUD actions

---

## 👥 Use Case (For Clients)

This system can be used by clients to:

* Manage product inventories
* Track product categories
* Monitor category-wise product counts
* Use as a base for:

  * Inventory systems
  * Admin dashboards
  * Small business management tools

---

## 🔐 Security & Best Practices

* PDO Prepared Statements (SQL Injection safe)
* Server-side validation
* Modular file structure
* Clean and maintainable code

---

## 📈 Future Enhancements

* User authentication (Login / Register)
* Search & filter products
* Export data (Excel / PDF)
* AJAX-based CRUD (no page reload)
* Role-based access (Admin/User)

---

## 👨‍💻 Author

**Pranav Malwatkar**
Final Year MCA Student
GitHub: [https://github.com/pranavmalwatkar](https://github.com/pranavmalwatkar)

---

## ✅ Conclusion

This project demonstrates **core PHP development skills**, database handling, and frontend integration, making it suitable for **academic submission, internships, and job portfolios**.

