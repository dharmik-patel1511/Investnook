<!-- ========================================================= -->
<!--                  INVESTNOOK • README                       -->
<!-- ========================================================= -->

<div align="center">

<img
  src="https://capsule-render.vercel.app/api?type=waving&height=220&color=0:2563EB,100:0F172A&text=InvestNook&fontColor=FFFFFF&fontSize=54&fontAlignY=38&desc=Connecting%20Startups%20with%20Investors&descAlignY=60&descSize=18&animation=fadeIn"
  width="100%"
  alt="InvestNook Banner"
/>

<img
  src="https://readme-typing-svg.demolab.com?font=Poppins&weight=600&size=20&pause=1500&color=2563EB&center=true&vCenter=true&width=800&lines=Full+Stack+Startup+%26+Investment+Platform;Built+with+PHP+%7C+MySQL+%7C+JavaScript;Academic+%2B+Hackathon+Project"
  alt="Typing Animation"
/>

<br>

<p>
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"/>
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5"/>
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3"/>
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript"/>
</p>

<p>
  <img src="https://img.shields.io/badge/License-MIT-16A34A?style=flat-square" alt="MIT License"/>
  <img src="https://img.shields.io/badge/Academic%20Project-0F766E?style=flat-square" alt="Academic Project"/>
  <img src="https://img.shields.io/badge/Status-Active-2563EB?style=flat-square" alt="Status"/>
</p>

**InvestNook** is a full-stack web platform that connects startups and small businesses with potential investors — enabling business showcase, investor discovery and virtual networking, all in one place.

[Overview](#overview) ·
[Features](#core-features) ·
[Tech Stack](#technology-stack) ·
[Architecture](#system-architecture) ·
[Installation](#installation-and-setup) ·
[Contributors](#contributors)

</div>

---

<div align="center">
<img src="https://capsule-render.vercel.app/api?type=soft&color=0:2563EB,100:0F172A&height=3&section=header" width="100%"/>
</div>

## Overview

Startups often struggle to reach the right investors, and investors struggle to find organized, relevant business opportunities. **InvestNook** solves this by bringing both sides onto a single platform — startups can publish business profiles, products and funding needs, while investors can browse, evaluate and connect directly, including via built-in Google Meet / Zoom / Teams integration.

Built as an academic and hackathon project, it demonstrates practical full-stack development using **PHP, MySQL, HTML, CSS and JavaScript**, along with authentication, CRUD workflows and responsive design.

<table>
<tr><td><strong>Frontend</strong></td><td>HTML, CSS, JavaScript</td></tr>
<tr><td><strong>Backend</strong></td><td>PHP</td></tr>
<tr><td><strong>Database</strong></td><td>MySQL</td></tr>
<tr><td><strong>Dev Environment</strong></td><td>XAMPP (Localhost)</td></tr>
<tr><td><strong>Team Size</strong></td><td>3 Members</td></tr>
</table>

---

## Core Features

<div align="center">
<img src="https://readme-typing-svg.demolab.com?font=Poppins&weight=500&size=16&pause=1200&color=0F766E&center=true&vCenter=true&width=650&lines=Startup+Showcase+%2B+Investor+Discovery+%2B+Secure+Auth;One+Platform.+Two+Sides.+Endless+Connections." alt="Features Typing Animation"/>
</div>

| Module | What it does |
|:-------|:-------------|
| **Startup Management** | Create business profiles, showcase products, list funding requirements |
| **Investor Portal** | Browse startups, view details, evaluate investment opportunities |
| **Authentication** | Secure registration, login, session management |
| **Business Discovery** | Organized directory of startups and products |
| **Virtual Meetings** | Connect via Google Meet, Zoom or Microsoft Teams |
| **Learning Resources** | Educational content to support entrepreneurs |
| **Responsive UI** | Consistent experience across devices |

<div align="center">
<img src="https://capsule-render.vercel.app/api?type=rect&color=gradient&customColorList=6,11,20&height=3"/>
</div>

## Technology Stack

| Layer | Technology |
|:------|:-----------|
| Frontend | HTML5 · CSS3 · JavaScript |
| Backend | PHP |
| Database | MySQL |
| Server | Apache (XAMPP) |
| Version Control | Git & GitHub |

---

## System Architecture

<div align="center">

```mermaid
flowchart LR
A["User"] --> B["Frontend<br>HTML • CSS • JS"]
B --> C["PHP Backend"]
C --> D[("MySQL Database")]
D --> C
C --> B
```

</div>

---

## Project Structure

```text
InvestNook
│
├── assets/          # Branding & static assets
├── images/          # Images and resources
├── PAGES/           # Additional pages
│
├── *.php            # Backend logic
├── *.html           # Static pages
├── *.css            # Stylesheets
├── *.js             # Client-side scripts
│
├── README.md
├── LICENSE
├── .gitignore
└── .env.example
```

<div align="center">
<img src="https://capsule-render.vercel.app/api?type=rect&color=gradient&customColorList=6,11,20&height=3"/>
</div>

## Installation and Setup

1. **Install XAMPP** and start Apache + MySQL.
2. **Clone the repository**
   ```bash
   git clone https://github.com/dharmik-patel1511/Investnook.git
   ```
3. **Move the project** into `C:\xampp\htdocs\InvestNook`
4. **Set up the database** — open phpMyAdmin, create a database, and import the SQL file (if provided).
5. **Configure environment variables** — copy `.env.example` to `.env` and fill in:
   ```env
   DB_HOST=localhost
   DB_NAME=your_database_name
   DB_USER=root
   DB_PASSWORD=
   ```
6. **Run it** — visit `http://localhost/InvestNook` in your browser.

> **Requirements:** PHP 8.x+, MySQL 8.x, a modern browser (Chrome/Edge/Firefox)

---

## Future Roadmap

- Admin dashboard & startup/investor verification
- Advanced search, filtering and real-time messaging
- Notification system & analytics dashboard
- Email verification, password recovery
- Cloud deployment and AI-powered recommendations

---

## Contributors

| Name | Responsibilities |
|:-----|:-----------------|
| **Dharmik Patel** | Frontend Development · UI/UX Design · Documentation |
| **Yash Sharma** | Backend Development · Database Integration |
| **Manav Sharma** | Backend Development · Testing |

---

## License

This project is licensed under the **MIT License**.

---

<div align="center">

<img src="https://capsule-render.vercel.app/api?type=rect&color=gradient&height=2"/>

<img src="https://komarev.com/ghpvc/?username=dharmik-patel1511&repo=Investnook&label=Profile%20Views&color=2563EB&style=for-the-badge" alt="Profile Views"/>
<img src="https://img.shields.io/github/stars/dharmik-patel1511/Investnook?style=for-the-badge&color=0F766E" alt="Stars"/>
<img src="https://img.shields.io/github/last-commit/dharmik-patel1511/Investnook?style=for-the-badge&color=2563EB" alt="Last Commit"/>

<br><br>

<img
  src="https://readme-typing-svg.demolab.com?font=Poppins&weight=600&size=18&pause=1500&duration=3000&color=2563EB&center=true&vCenter=true&width=700&lines=Thanks+for+checking+out+InvestNook!;Star+%E2%AD%90+the+repo+if+you+found+it+useful."
  alt="Thanks Animation"
/>

<br>

**Building meaningful connections between startups and investors through technology.**

<p>
<a href="https://github.com/dharmik-patel1511"><img src="https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github"/></a>
<a href="https://www.linkedin.com/in/dharmikpatel-it"><img src="https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin"/></a>
</p>

<img src="https://capsule-render.vercel.app/api?type=waving&section=footer&height=120&color=0:2563EB,100:0F172A"/>

</div>
