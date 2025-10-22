# 🌾 Agrosys - Agriculture Management System

**Agrosys** is a web-based platform built with **PHP, MySQL, HTML, CSS, and JavaScript**.  
It enables farmers to offer their land for leasing, hire labor for field work, and purchase fertilizers.  
Suppliers can provide labor and sell fertilizers, while an admin oversees all user activities and transactions.

---

## 🛠️ Key Features

### 👨‍🌾 Farmer Portal
- Offer their land for leasing to other farmers or users.
- Hire labor for field work.
- Purchase fertilizers directly from suppliers.
- View transaction and booking history.

### 🧑‍🔧 Supplier Portal
- List fertilizers and labor availability.
- Manage inventory and pricing.
- View and process farmer orders.

### 🧑‍💼 Admin Panel
- Manage farmers, consumers, and suppliers.
- Monitor orders, feedback, and user activities.
- Generate reports and system statistics.

---

## 🧰 Tech Stack

| Layer       | Technology                       |
|------------|----------------------------------|
| Frontend   | HTML5, CSS3, JavaScript           |
| Backend    | PHP                               |
| Database   | MySQL                             |
| Server     | Apache / XAMPP                    |
| Versioning | Git & GitHub                       |

---

## 📁 Folder Structure

Agrosys/
├─ admin/ # Admin dashboard, templates, docs, assets
├─ agrikol/ # Frontend templates, CSS, JS, images
├─ app/ # Core application logic
├─ attach/ # Attachments
├─ bootstrap/ # Bootstrap and SCSS files
├─ consumer/ # Consumer portal templates and assets
├─ controller/ # PHP controllers for images, fertilizers, info, etc.
├─ css/ # Project CSS files
├─ hts-cache/ # Cache files
├─ img/ # Images
├─ js/ # JavaScript files
├─ lib/ # Libraries: counterup, easing, owlcarousel, waypoints
├─ register/ # Registration pages
├─ scss/ # SCSS styles
└─ supervisor/ # Supervisor portal templates, docs, assets


*(Each folder has subfolders for `css`, `js`, `images`, `fonts`, `vendors`, etc.)*

---

## ⚙️ Installation Guide

1. Clone the repository:
```bash
git clone https://github.com/Nimesh-sh07/Agrosys.git

Move the project folder to your XAMPP htdocs directory:
C:\xampp\htdocs\
Import the database using phpMyAdmin:

Create a database (e.g., agrosys)

Import agrosys (1).sql

Run the project in a browser:

http://localhost/Agrosys
```

🎯 Project Purpose

Agrosys digitizes agricultural workflows, connecting farmers, suppliers, and admins on a single platform.
It allows farmers to lease out their land, hire labor, purchase fertilizers, and manage their farm activities efficiently.

