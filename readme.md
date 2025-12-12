# Funding Opportunities Inventory Platform

An internal web platform built to centralize, manage, and explore funding opportunity data for Institutional Advancement (IA) staff and gift officers.

This project redevelops a Google Sheets / Excel–based D-SIP funding inventory into a structured, searchable, and scalable web application.

---

## 🚀 Features

- Full CRUD functionality for funding opportunities
- Advanced search and filtering by:
  - Opportunity name / notes
  - Unit or affiliation
  - Funding readiness status
- Detailed record view for each funding opportunity
- CSV import to migrate data directly from Google Sheets
- Admin-only workflows for adding, editing, and deleting records
- Clean internal-facing UI designed for gift officers and fundraisers

---

## 🛠 Tech Stack

- **Frontend:** HTML, CSS (vanilla)
- **Backend:** PHP
- **Database:** MySQL
- **Server:** Apache (via XAMPP)
- **Architecture:** LAMP stack (Linux/Apache/MySQL/PHP)

---

## 📁 Project Structure
funding-platform/
├── index.php # Main inventory view with search & filters
├── view.php # Detailed record view
├── includes/
│ └── db.php # Database connection
├── admin/
│ ├── add.php # Create new funding opportunity
│ ├── edit.php # Edit existing opportunity
│ ├── delete.php # Delete opportunity
│ └── import.php # CSV import from Google Sheets
└── README.md


---

## 🧩 Database Schema

Primary table: `funding_opportunities`

Stores:
- Program details and funding needs
- Campaign and impact areas
- Unit affiliations
- Readiness and funding status
- Links and article summaries

---

## 🧪 Local Setup Instructions

1. Install **XAMPP**
2. Start **Apache** and **MySQL**
3. Place the project in:
C:\xampp\htdocs\funding-platform

4. Create a MySQL database named:
funding_inventory

5. Import or create the `funding_opportunities` table
6. Update database credentials in:
includes/db.php

7. Visit:
http://localhost/funding-platform/index.php


---

## 📌 Future Enhancements (Planned)

- Role-based authentication
- Student-facing read-only view
- REST API layer
- React frontend rebuild
- Analytics dashboard (Tableau / Power BI)

---

## 👤 Author

Built as an extension of a D-SIP internship project to modernize funding data workflows and reduce manual spreadsheet management.
