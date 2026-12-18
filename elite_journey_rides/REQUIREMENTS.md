<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0b0b0b,60:7a3300,100:ff6600&height=260&section=header&text=Elite%20Journey%20Rides&fontSize=64&fontColor=ffffff&fontAlignY=40&desc=Find%20your%20CAR.%20Drive%20in%20ultimate%20comfort.&descSize=22&descAlignY=62&animation=fadeIn" alt="Elite Journey Rides" width="100%"/>

# 📋 Requirements

**Everything you need *before* you hit the gas** 🏎️

![XAMPP](https://img.shields.io/badge/XAMPP-8.x-FF6600?style=for-the-badge&logo=xampp&logoColor=white&labelColor=0b0b0b)
![PHP](https://img.shields.io/badge/PHP-7.4+-FF6600?style=for-the-badge&logo=php&logoColor=white&labelColor=0b0b0b)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-FF6600?style=for-the-badge&logo=mysql&logoColor=white&labelColor=0b0b0b)

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:0b0b0b,50:ff6600,100:0b0b0b&height=4" width="100%"/>

</div>

## 🎯 The Short Version

> Install **XAMPP**. It bundles **Apache + PHP + MySQL + phpMyAdmin** in one installer, so that's all you need.
> 👉 https://www.apachefriends.org

```mermaid
flowchart TD
    X[📦 XAMPP] --> A[🌐 Apache<br/>web server]
    X --> P[🐘 PHP<br/>backend language]
    X --> M[🗄️ MySQL / MariaDB<br/>database]
    X --> PM[🧰 phpMyAdmin<br/>database manager]
    style X fill:#FF6600,color:#fff,stroke:#E65500
    style A fill:#1a1a1a,color:#fff,stroke:#FF6600
    style P fill:#1a1a1a,color:#fff,stroke:#FF6600
    style M fill:#1a1a1a,color:#fff,stroke:#FF6600
    style PM fill:#1a1a1a,color:#fff,stroke:#FF6600
```

<br/>

## 🧰 Software

| | Requirement | Minimum | Recommended | Why you need it |
|:-:|---|:-:|:-:|---|
| 📦 | **XAMPP** | 7.4 | **8.2+** | All-in-one local server |
| 🌐 | **Apache** | 2.4 | 2.4.x | Serves the `.php` pages |
| 🐘 | **PHP** | 7.4 | **8.0 – 8.3** | Backend (`mysqli`, sessions, uploads) |
| 🗄️ | **MySQL / MariaDB** | MySQL 5.7 / MariaDB 10.3 | MariaDB 10.4+ | Stores the `elite_journey` data |
| 🧰 | **phpMyAdmin** | 4.9 | 5.x | Import the database |
| 🌍 | **Browser** | Any modern | Chrome / Edge / Firefox | View the UI |
| ✍️ | **Code editor** *(optional)* | n/a | VS Code | Edit the code |

> 💡 **Not on XAMPP?** WAMP (Windows), MAMP (macOS) and LAMP (Linux) work the same way. Just use their `www` / `htdocs` folder.

<details>
<summary><b>🔌 Required PHP extensions</b> (on by default in XAMPP)</summary>

| Extension | Used for |
|---|---|
| `mysqli` | Database connection (every page) |
| `session` | Admin session check in `Manage cars.php` |
| `json` | JSON endpoints (`get_bookings.php`, `get_payments.php`) |
| `fileinfo` + `file_uploads = On` | Car photo uploads |

</details>

<br/>

## 🌐 Internet Connection

Pages load these from CDNs, so connect to the internet **at least the first time**:

| Library | Version | Used for |
|---|:-:|---|
| 🅱️ Bootstrap | 5.3.x | Layout and components |
| 🎯 Bootstrap Icons | 1.10.5 | Icons |
| ⭐ Font Awesome | 5.15.4 | Icons |

Offline, the site still works but looks unstyled.

<br/>

## 💻 System

| | Minimum | Recommended |
|---|---|---|
| 🖥️ **OS** | Windows 7 / macOS 10.13 / modern Linux | Windows 10/11 · macOS 12+ · Ubuntu 20.04+ |
| 🧠 **RAM** | 2 GB | 4 GB+ |
| 💾 **Disk** | 500 MB (XAMPP) + 20 MB (project) | 1 GB free |
| 🔌 **Free ports** | **80** (Apache) · **3306** (MySQL) | |

> ⚠️ **Port 80 busy?** Skype or IIS is usually the cause. Stop it, or change Apache to `Listen 8080` in *Config → httpd.conf* and open `localhost:8080`.

<br/>

## 🗄️ Database

| Setting | Value |
|---|---|
| **Name** | `elite_journey` |
| **Host** | `localhost` |
| **User** | `root` |
| **Password** | *(empty, XAMPP default)* |
| **Charset** | `utf8mb4` |

These are set in `db.php` (and repeated in a few other files). ✅ All 9 tables are created for you by **`database.sql`**. Just import it.

<br/>

## 📁 Folders & Permissions

- 📌 The project must live inside the web root:

| OS | Location |
|---|---|
| 🪟 Windows | `C:\xampp\htdocs\elite_journey_rides\` |
| 🍎 macOS | `/Applications/XAMPP/htdocs/elite_journey_rides/` |
| 🐧 Linux | `/opt/lampp/htdocs/elite_journey_rides/` |

- 📸 `images/uploads/` must exist and be **writable** (admin car photos are saved here).
  Linux / macOS: `chmod -R 775 images/uploads`

<br/>

## ✅ Pre-flight Checklist

- [ ] XAMPP installed
- [ ] **Apache** and **MySQL** show green *Running* in the Control Panel
- [ ] `http://localhost/phpmyadmin` opens
- [ ] Project copied into `htdocs`
- [ ] `database.sql` imported, so `elite_journey` shows in phpMyAdmin
- [ ] Internet is on (Bootstrap and icons)

<div align="center">

### All ticked? 🎉

**➡️ Head to the [README](README.md) for step-by-step setup.**

<img src="https://capsule-render.vercel.app/api?type=rect&color=0:0b0b0b,50:ff6600,100:0b0b0b&height=4" width="100%"/>

*Elite Journey Rides: drive in style.* 🚘💨

Made by **Rubab Waheed, Lavizah Qazi, Zara Arshad & Laraib Zahoor**

</div>
