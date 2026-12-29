# 🎟️ WARRITIX — Concert Ticket Booking Platform

**WARRITIX** is a cloud-hosted web application built for online concert ticket reservations. Users can pick ticket categories, check out directly, and get auto-assigned seat numbers once payment succeeds. Developed as a group project for the **Komputasi Awan (Cloud Computing)** course.

🔗 **Live Demo:** [Visit WARRITIX](https://kelompok6rj23b.online/) *(Shared class hosting)*

---

## ✨ Key Features
* **Direct Ticket Checkout:** Fast booking flow from ticket tier selection straight to payment without manual seat-picking bottlenecks.
* **Automated Seat Assignment:** System automatically assigns available seat numbers right after payment verification.
* **Admin & Event Dashboard:** Manage concert schedules, ticket quotas, categories, and order records.
* **Cloud Deployment:** Hosted on a live cloud server environment supporting multi-user access.

## 🛠️ Tech Stack
* **Backend & Framework:** PHP, Laravel
* **Database:** MySQL
* **Frontend:** Blade Templates, Tailwind CSS, HTML5, JavaScript
* **Hosting:** Cloud Web Hosting

## 🚀 Running Locally
1. Clone this repository:
   ```bash
   https://github.com/FaniaFalita/warritix-tiket-konser.git
   ```
2. Install dependencies and set up `.env`:
   ```bash
   cd warritix-tiket-konser
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Configure your MySQL credentials in `.env`, then run migrations and start the server:
   ```bash
   php artisan migrate
   php artisan serve
   ```

## 👥 Team Members
* **[Efania Falita Miyarhadi](https://github.com/FaniaFalita)**
* **Affifah Nurhaliza Putri**
* **Nadya Karina Putri Sukmana**

---
*Developed collaboratively for the Cloud Computing (Komputasi Awan) Course.*
