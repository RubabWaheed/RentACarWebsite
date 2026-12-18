<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0b0b0b,60:7a3300,100:ff6600&height=260&section=header&text=Elite%20Journey%20Rides&fontSize=64&fontColor=ffffff&fontAlignY=40&desc=Find%20your%20CAR.%20Drive%20in%20ultimate%20comfort.&descSize=22&descAlignY=62&animation=fadeIn" alt="Elite Journey Rides" width="100%"/>

<br/>

![PHP](https://img.shields.io/badge/PHP-8.x-FF6600?style=for-the-badge&logo=php&logoColor=white&labelColor=0b0b0b)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-FF6600?style=for-the-badge&logo=mysql&logoColor=white&labelColor=0b0b0b)
![Apache](https://img.shields.io/badge/Apache-XAMPP-FF6600?style=for-the-badge&logo=apache&logoColor=white&labelColor=0b0b0b)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-FF6600?style=for-the-badge&logo=bootstrap&logoColor=white&labelColor=0b0b0b)
![Status](https://img.shields.io/badge/Status-Ready_to_Ride-22c55e?style=for-the-badge&labelColor=0b0b0b)

**Browse the fleet 🚗 Book your ride 📅 Pay online 💳 Manage it all from one admin panel 🛠️**

[✨ Features](#-features) • [🚗 Fleet](#-the-fleet) • [🚀 Quick Start](#-quick-start-in-2-minutes) • [📖 Full Setup](#-full-setup-guide) • [🗄️ Database](#-database) • [🛠️ Troubleshooting](#️-troubleshooting) • [👩‍💻 Team](#-meet-the-team)

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:0b0b0b,50:ff6600,100:0b0b0b&height=4" width="100%"/>

</div>

## 🏁 About

**Elite Journey Rides** is a car rental web application built with **PHP, MySQL and Bootstrap**. Customers can explore a premium fleet, book a car for any number of days and pay at checkout. Admins get a dedicated dashboard to manage cars, bookings, customers, payments and reports.

The whole UI follows one bold identity: **fiery orange on deep black**, clean cards, big hero sections and smooth hover effects.

<br/>

## 🚗 The Fleet

<div align="center">

<table>
<tr>
<td align="center" width="33%">

<img src="docs/bmw-m5.jpg" width="100%" alt="BMW M5 Competition"/><br/><b>BMW M5 Competition</b><br/><sub>Sport · Luxury</sub>

</td>
<td align="center" width="33%">

<img src="docs/rolls-royce-cullinan.jpg" width="100%" alt="Rolls-Royce Cullinan"/><br/><b>Rolls-Royce Cullinan</b><br/><sub>Ultimate luxury SUV</sub>

</td>
<td align="center" width="33%">

<img src="docs/audi-r8-gt.jpg" width="100%" alt="Audi R8 GT"/><br/><b>Audi R8 GT</b><br/><sub>Supercar</sub>

</td>
</tr>
<tr>
<td align="center" width="33%">

<img src="docs/honda-civic.jpg" width="100%" alt="Honda Civic"/><br/><b>Honda Civic</b><br/><sub>Sporty sedan</sub>

</td>
<td align="center" width="33%">

<img src="docs/toyota-altis.jpg" width="100%" alt="Toyota Corolla Altis"/><br/><b>Toyota Corolla Altis</b><br/><sub>Comfort · Reliable</sub>

</td>
<td align="center" width="33%">

<img src="docs/toyota-fortuner.jpg" width="100%" alt="Toyota Fortuner"/><br/><b>Toyota Fortuner</b><br/><sub>Family SUV</sub>

</td>
</tr>
<tr>
<td align="center" width="33%">

<img src="docs/kia-sportage.jpg" width="100%" alt="Kia Sportage"/><br/><b>Kia Sportage</b><br/><sub>Crossover</sub>

</td>
<td align="center" width="33%">

<img src="docs/toyota-corolla.jpg" width="100%" alt="Toyota Corolla"/><br/><b>Toyota Corolla</b><br/><sub>Everyday ride</sub>

</td>
<td align="center" width="33%">

<img src="docs/suzuki-cultus.jpg" width="100%" alt="Suzuki Cultus"/><br/><b>Suzuki Cultus</b><br/><sub>Budget friendly</sub>

</td>
</tr>
</table>

*Add, edit or remove cars anytime from the admin panel.* 🛠️

</div>

<br/>

## ✨ Features

<table>
<tr>
<td width="50%" valign="top">

### 👤 Customer Side
- 🏠 **Landing page** with hero video and showcase
- 🚗 **Car listing**: the full fleet with photos
- 🔍 **Car details**: model, transmission, fuel, price
- 📅 **Instant booking**: pick a date and number of days
- 💳 **Checkout** with payment form
- ⭐ **Reviews** from real customers
- ✉️ **Contact form**, About and Terms pages

</td>
<td width="50%" valign="top">

### 🛠️ Admin Side
- 🔐 **Admin login** gate on the dashboard
- 🚙 **Manage cars**: add, edit, delete, upload photos
- 📋 **Manage bookings**: Approve / Cancel / Pending
- 👥 **Manage customers** with booking history
- 💰 **Manage payments**: Paid / Pending / Failed
- 📊 **Reports**: all bookings and most-booked cars
- 📨 **Inbox** for contact messages

</td>
</tr>
</table>

### 🗺️ Page Map

| Page | File | Who |
|---|---|---|
| Home | `Homepage.php` | 🌍 Everyone |
| Cars | `Car listing.php` · `Car details.php` | 🌍 Everyone |
| Book | `Booking.php` | 🌍 Everyone |
| Pay | `Payment.php` | 🌍 Everyone |
| Reviews · Contact · About · Terms | `reviews.php` · `contact.php` · `about.php` · `Terms.php` | 🌍 Everyone |
| Admin Dashboard | `Dashboard.php` | 🔒 Admin |
| Cars · Bookings · Customers · Payments | `Manage cars.php` · `Manage Booking.php` · `Manage Customers.php` · `Manage Payment.php` | 🔒 Admin |
| Reports · Messages | `Report.php` · `view_messages.php` | 🔒 Admin |

<br/>

## 🎨 Design System

<div align="center">

| 🟧 Primary | 🟠 Hover | ⬛ Dark | ⬜ Light | 🩶 Muted |
|:---:|:---:|:---:|:---:|:---:|
| ![#FF6600](https://img.shields.io/badge/%20%20%20%20%20%20%20%20-FF6600-FF6600?style=flat-square) | ![#E65500](https://img.shields.io/badge/%20%20%20%20%20%20%20%20-E65500-E65500?style=flat-square) | ![#000000](https://img.shields.io/badge/%20%20%20%20%20%20%20%20-000000-000000?style=flat-square) | ![#FFFFFF](https://img.shields.io/badge/%20%20%20%20%20%20%20%20-FFFFFF-FFFFFF?style=flat-square) | ![#666666](https://img.shields.io/badge/%20%20%20%20%20%20%20%20-666666-666666?style=flat-square) |

**Typography:** Segoe UI / Arial · **UI kit:** Bootstrap 5.3 · **Icons:** Bootstrap Icons + Font Awesome

</div>

<br/>

## 🧱 Tech Stack

<div align="center">

<img src="https://skillicons.dev/icons?i=php,mysql,apache,html,css,js,bootstrap,vscode&theme=dark" alt="Tech stack"/>

</div>

<br/>

## ⚡ Quick Start in 2 Minutes

Already have **XAMPP**? Here is the short version:

```text
1.  Start Apache + MySQL in the XAMPP Control Panel
2.  Copy this folder  →  C:\xampp\htdocs\elite_journey_rides
3.  Open http://localhost/phpmyadmin  →  Import  →  database.sql  →  Go
4.  Open http://localhost/elite_journey_rides/Homepage.php
```

**That's it. Enjoy the ride!** 🏎️💨

> New to all this? Follow the detailed guide below. Check [`REQUIREMENTS.md`](REQUIREMENTS.md) first to see what you need installed.

<br/>

## 📖 Full Setup Guide

```mermaid
flowchart LR
    A[⬇️ Install XAMPP] --> B[▶️ Start Apache + MySQL]
    B --> C[📁 Copy project to htdocs]
    C --> D[🗄️ Import database.sql]
    D --> E[🌐 Open localhost]
    E --> F[🎉 Done!]
    style A fill:#FF6600,color:#fff,stroke:#E65500
    style B fill:#FF6600,color:#fff,stroke:#E65500
    style C fill:#FF6600,color:#fff,stroke:#E65500
    style D fill:#FF6600,color:#fff,stroke:#E65500
    style E fill:#FF6600,color:#fff,stroke:#E65500
    style F fill:#22c55e,color:#fff,stroke:#16a34a
```

### 1️⃣ Install XAMPP
1. Download from **https://www.apachefriends.org**
2. Run the installer and keep **Apache, MySQL, PHP and phpMyAdmin** ticked.
3. Install to the default folder (`C:\xampp` on Windows).

### 2️⃣ Start the servers
1. Open the **XAMPP Control Panel**.
2. Click **Start** beside **Apache** and **MySQL**.
3. Wait until both turn **green** ✅

### 3️⃣ Copy the project
1. Unzip the project.
2. Make sure the folder is named **`elite_journey_rides`** (no spaces, so the URLs stay clean).
3. Paste it into the web root:

| OS | Path |
|---|---|
| 🪟 Windows | `C:\xampp\htdocs\` |
| 🍎 macOS | `/Applications/XAMPP/htdocs/` |
| 🐧 Linux | `/opt/lampp/htdocs/` |

### 4️⃣ Create the database
1. Open **http://localhost/phpmyadmin**
2. Click the **Import** tab.
3. Choose **`database.sql`** from the project folder.
4. Press **Go**. The database `elite_journey` and all its tables are created ✅

<details>
<summary><b>💻 Prefer the terminal?</b></summary>

```bash
mysql -u root < database.sql
```
</details>

### 5️⃣ Check the connection settings
Open `db.php`. XAMPP's defaults already match, so you usually change nothing:

```php
$host     = 'localhost';
$user     = 'root';
$password = '';               // empty on XAMPP
$database = 'elite_journey';
```

> 💡 Some files (`Booking.php`, `add_car.php`, `Report.php`, …) repeat these credentials. If you change the password, search the project for `"root"` and update each one.

### 6️⃣ Allow photo uploads *(Linux / macOS only)*
```bash
chmod -R 775 images/uploads
```
Windows users can skip this.

### 7️⃣ Launch 🚀

<div align="center">

| 🏠 Website | 🛠️ Admin Panel | 🗄️ phpMyAdmin |
|:---:|:---:|:---:|
| [`localhost/elite_journey_rides/Homepage.php`](http://localhost/elite_journey_rides/Homepage.php) | [`localhost/elite_journey_rides/Dashboard.php`](http://localhost/elite_journey_rides/Dashboard.php) | [`localhost/phpmyadmin`](http://localhost/phpmyadmin) |

</div>

> 🧪 **Test the database link:** open `localhost/elite_journey_rides/test_insert.php`. You should see *"Insert successful!"*

<br/>

## 🔑 Admin Login

<div align="center">

| 👤 Username | 🔒 Password |
|:---:|:---:|
| `admin` | `admin123` |

</div>

> ⚠️ Demo credentials only. They live in the JavaScript of `Dashboard.php`, so change them before sharing the project. The small login popup on `Homepage.php` uses `admin` / `1234`.

<br/>

## 🗄️ Database

Database name: **`elite_journey`** · created by [`database.sql`](database.sql)

```mermaid
erDiagram
    car_details {
        int id PK
        varchar name
        varchar model
        varchar price
        varchar transmission
        varchar fuel
        text description
        varchar image
    }
    car_bookings {
        int id PK
        varchar fullname
        varchar email
        varchar phone_number
        varchar car
        date booking_date
        int days
        datetime booking_time
    }
    customer {
        int id PK
        varchar name
        varchar email
        varchar phone
    }
    booking {
        int id PK
        int customer_id FK
        varchar car
        date from_date
        date to_date
        varchar status
    }
    payment {
        int id PK
        varchar customer
        varchar car
        decimal amount
        date date
        varchar status
    }
    contact_messages {
        int id PK
        varchar name
        varchar email
        text message
        timestamp submitted_at
    }
    customer ||--o{ booking : "makes"
```

<details>
<summary><b>📚 All tables at a glance</b></summary>

| Table | Purpose |
|---|---|
| `car_details` | The fleet shown to customers |
| `car_bookings` | Bookings submitted from the booking page |
| `customers` | Customer copy of each booking (used by Reports) |
| `customer` | Customers managed in the admin panel |
| `booking` | Admin approvals: Pending / Approved / Cancelled |
| `payment` | Admin payment tracking: Paid / Pending / Failed |
| `payment_details` | Checkout form submissions |
| `contact_messages` | Contact form inbox + reviews page |
| `car` | Tiny test table for `test_insert.php` |

</details>

<br/>

## 📂 Project Structure

```text
elite_journey_rides/
├── 🏠 Homepage.php · Car listing.php · Car details.php
├── 📅 Booking.php · Payment.php
├── ⭐ reviews.php · contact.php · about.php · Terms.php
│
├── 🛠️ Dashboard.php · Manage cars.php · Manage Booking.php
│   Manage Customers.php · Manage Payment.php · Report.php
│
├── ⚙️ db.php                      ← database settings
├── ⚙️ add_car / update_car / delete_car / get_car .php
├── ⚙️ submit_booking / submit_payment / submit_contact .php
├── ⚙️ get_bookings / get_payments / get_history .php
│
├── 🗄️ database.sql                ← import this
├── 🖼️ images/ (uploads/ for admin car photos)
└── 📸 docs/                       ← README car photos
```

<br/>

## 🛠️ Troubleshooting

<details>
<summary><b>🔴 Apache won't start (port 80 busy)</b></summary>

Close Skype, IIS or any other web server. Or change Apache's port in *XAMPP → Config → httpd.conf* (`Listen 8080`) and use `localhost:8080`.
</details>

<details>
<summary><b>🔴 MySQL won't start (port 3306 busy)</b></summary>

Stop any other MySQL service running on your PC, or change the port in `my.ini`.
</details>

<details>
<summary><b>🔴 "Unknown database 'elite_journey'" or "Table doesn't exist"</b></summary>

You haven't imported the database yet (or it failed). Redo **Step 4** with `database.sql`.
</details>

<details>
<summary><b>🔴 "Access denied for user 'root'"</b></summary>

Your MySQL root user has a password. Put it in `db.php` and the other files that connect to the database.
</details>

<details>
<summary><b>🔴 I see raw PHP code instead of the page</b></summary>

Open it via `http://localhost/...`. Don't double-click the file.
</details>

<details>
<summary><b>🔴 Styles or icons look broken</b></summary>

Bootstrap and the icons load from a CDN, so you need internet.
</details>

<details>
<summary><b>🔴 Car photo upload fails</b></summary>

Make sure `images/uploads/` exists and is writable (Step 6).
</details>

<details>
<summary><b>🔴 Manage cars redirects to admin_login.php</b></summary>

That page checks a session that this project doesn't create yet. See *Known Limitations* below.
</details>

<br/>

## ⚠️ Known Limitations

This is a student/demo project. Before using it for real, know that:

- 🔓 **Admin login is front-end only**, and `Manage cars.php` expects an `admin_login.php` that isn't included.
- 💉 Several forms build SQL from raw input (`Booking.php`, `submit_*.php`, `contact.php`). Use prepared statements, like `add_car.php` does.
- 💳 **Card details are saved in plain text.** Never enter real card numbers. Use a payment gateway for production.
- 🐛 `Booking.php` uses `$stmt1` / `$stmt2` without defining them, so the success popup can show an error even though data is saved.
- 🔗 `submit_payment.php` links to `Payment.html`, but the page is `Payment.php`.

## 🗓️ Roadmap

- [ ] 🔐 Proper admin login with hashed passwords and sessions
- [ ] 🛡️ Prepared statements everywhere
- [ ] 📆 Availability calendar to stop double bookings
- [ ] 💸 Payment gateway (JazzCash / Easypaisa / Stripe)
- [ ] 📧 Email confirmations

<br/>

## 👩‍💻 Meet the Team

<div align="center">

| 👩‍💻 Rubab Waheed | 👩‍💻 Lavizah Qazi | 👩‍💻 Zara Arshad | 👩‍💻 Laraib Zahoor |
|:---:|:---:|:---:|:---:|

*Built together as a group project* 🧡

</div>

<br/>

<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0b0b0b,100:ff6600&height=140&section=footer" width="100%"/>

### 🚘 Elite Journey Rides

**Drive in style. Arrive in luxury.**

Made with ❤️ by **Rubab Waheed, Lavizah Qazi, Zara Arshad & Laraib Zahoor**

⭐ *If you like this project, give it a star!* ⭐

</div>
