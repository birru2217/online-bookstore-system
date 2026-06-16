# 📚 PageNest Online Bookstore System

![Status](https://img.shields.io/badge/Status-Completed-success)
![Version](https://img.shields.io/badge/Version-1.0-blue)
![Tech Stack](https://img.shields.io/badge/Tech_Stack-PHP_|_MySQL_|_Bootstrap-orange)

PageNest is a fully functional, secure e-book and physical bookstore web application. It offers an interactive online shopping experience for readers and a comprehensive management console for administrators, complete with secure PDF paywalls and activity logging.

## 📸 System Screenshots
<img width="382" height="476" alt="Screenshot 2026-06-16 073414" src="https://github.com/user-attachments/assets/83721431-067f-404b-a668-edf3f7841438" />
<img width="619" height="475" alt="Screenshot 2026-06-16 073343" src="https://github.com/user-attachments/assets/fc58dd3b-0528-4db8-bf8c-ba6968d185a0" />
<img width="539" height="473" alt="Screenshot 2026-06-16 073205" src="https://github.com/user-attachments/assets/bb75b2a7-bee1-4c2e-a2dd-94d9fc7e725d" />
<img width="665" height="470" alt="Screenshot 2026-06-16 073141" src="https://github.com/user-attachments/assets/41a83330-11a0-48b4-930f-c01480a7d7a8" />
<img width="607" height="470" alt="Screenshot 2026-06-16 073115" src="https://github.com/user-attachments/assets/71efd146-b798-4952-858c-0ecbf460ef38" />
<img width="731" height="476" alt="Screenshot 2026-06-16 073101" src="https://github.com/user-attachments/assets/9454e25a-13fd-4532-8453-126701e596b9" />
<img width="947" height="473" alt="Screenshot 2026-06-16 073043" src="https://github.com/user-attachments/assets/efee8d6f-a34a-4041-96de-de999455a42a" />

## 📥 Database Download & Quick Setup
To set up this system locally, download the required database SQL schema below:

[![Download SQL Database](https://img.shields.io/badge/Download-MySQL_Database_Schema-blue?style=for-the-badge&logo=mysql&logoColor=white)](https://github.com/birru2217/online-bookstore-system/raw/main/sql/bookstore.sql)

---

## ✨ Features

### 👤 Reader (User) Features:
- **User Authentication:** Secure registration and login system.
- **Interactive Catalog:** Browse books by categories (Afaan Oromo, Amharic, English, Fiction, Programming, etc.).
- **Dynamic Shopping Cart:** Add items to cart, update quantities, and view real-time price updates.
- **Paywall & E-Book Reader:** Secure checkout system allowing readers to read or download PDFs of purchased books.
- **Social Interaction:** Write reviews, rate books (1-5 stars), and manage a personal wishlist.
- **Recently Viewed:** Personalized list of recently browsed books.

### 🔑 Administrator Features:
- **Admin Control Panel:** Manage book listings (CRUD with cover image and PDF file uploads).
- **Category & Subcategory Management:** Dynamically organize books.
- **Activity & Security Logs:** Centralized tracking of admin and user actions.
- **Order & Payment Processing:** Track orders, view transaction references, and process payments.
- **System Settings Console:** Turn on/off key system modules (maintenance mode, registration, telebirr/chapa sandbox testing).

---

## 🛠️ Technologies Used
- **Backend:** PHP (Procedural logic with parameterized SQL queries)
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 4/5
- **Database:** MySQL (Relational schema with cascade deletes)
- **Local Server:** WAMP / XAMPP Server

---

## ⚙️ Installation & Setup

To run this project locally, follow these steps:

1. Clone or download this repository into your local server directory (`wamp64/www/` or `xampp/htdocs/`).
2. Rename the project folder to `bookstores`.
3. Open **phpMyAdmin** and create a new database named **`bookstore`**.
4. Import the **`bookstore.sql`** file (which you can download from the link above) into the `bookstore` database.
5. Open your browser and navigate to: `http://localhost/bookstores`.

---

## 🔑 Admin Login Details
To access the admin dashboard and manage the bookstore:
- **Default Admin Email:** `gemeda@gmail.com`
- **Password:** *(Please check the `super admin.txt` file inside this repository for security credentials).*

---

## 👥 Contributors
- Developed as an Advanced Web Programming Course Project.
- Developed By Biruk Tadesse 
