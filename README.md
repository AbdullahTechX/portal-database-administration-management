# portal-database-administration-management
Secure role-based login web application using PHP and Oracle 19c with account lock and password expiry features for Student and Teacher roles.


## 📌 Project Title
**Secure Role-Based Login Web Application**

## 📖 Introduction
This project is a secure role-based login system developed as part of the semester project for the course **Database Administration and Management**. The application uses **PHP** as the backend language and connects to an **Oracle 19c** database for real-time authentication. It supports two user roles: **Student** and **Teacher**.

Security features include:
- Oracle-level user validation
- Account locking after multiple failed login attempts
- Password expiry warnings

This system demonstrates practical implementation of Oracle's user security profiles and role-based access control.

---

## 🛠️ Tools & Technologies

| Layer       | Technology                        |
|-------------|-----------------------------------|
| Frontend    | HTML, CSS (Custom + Responsive)   |
| Backend     | PHP 8+ with OCI8 Extension        |
| Database    | Oracle Database 19c               |
| Web Server  | XAMPP (Apache + PHP)              |
| DB Tools    | SQL\*Plus                         |

---

## 🧩 System Architecture

- **Login Interface**  
  Accepts `username`, `password`, and `role` (Student or Teacher)

- **Authentication Mechanism**  
  Validates user credentials using Oracle’s `oci_connect()` function

- **User Role Mapping**  
  Each Oracle user is mapped to a role using a `users` table in Oracle

- **Dashboard**  
  Displays role-specific options after login

- **Security Features**  
  - Oracle Profile locks account after 3 failed login attempts  
  - Password expiry warning displayed when less than 5 days are remaining

---

## 🗃️ Database Details

- **Real Oracle user accounts** are used for login validation
- `users` table contains:
  - Username
  - Role (Student / Teacher)

- **Security enforced** using Oracle’s user profiles:
  - `FAILED_LOGIN_ATTEMPTS = 3`
  - `PASSWORD_LIFE_TIME` used for password expiry logic

---

## 🔒 Role-Based Access

| Role     | Features                                                                 |
|----------|--------------------------------------------------------------------------|
| Student  | Role-specific dashboard, login validation, password expiry notifications |
| Teacher  | Dedicated dashboard, security feedback, role control                     |

Screenshots included in the project demonstrate each role’s view and behavior under different scenarios.

---

## ✅ How to Run

1. Place the project folder inside `htdocs/` in XAMPP.
2. Start **Apache** from XAMPP Control Panel.
3. Ensure **Oracle 19c** is running and configured.
4. Update database credentials in `login.php`.
5. Access the app via:  
   `http://localhost/PORTAL_FOLDER/`

---

## 👨‍💻 Author

**Abdullah**  
 
GitHub: [AbdullahTechX](https://github.com/AbdullahTechX)

---

## 📄 License

This project is for academic and educational purposes only.  
Please reference appropriately if used or modified.


