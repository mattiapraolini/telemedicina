# Web Telemedicine Platform 🇬🇧

> [Italian version 🇮🇹](README.md)

Full-stack web application built with **PHP** and **Laravel** (with **HTML5**, **CSS3**, and **JavaScript** frontend) for managing telemedicine services, medical records, therapies, symptom events, and messaging across patients, clinicians, and administrators.

---

## 📂 Repo Structure

- `laraProj0/` — **Laravel** web application (controllers, routes, Blade views, migrations/seeders, configuration)
- `include/` — Server-side helper/support files
- `docs/` — Technical documentation, navigation flows, and data model (E-R diagram)

---

## ⚙️ Key Features & Roles

- **Public Area (Level 0):** home, services, about us, location, FAQ, and login.
- **Patient Area (Level 1):** personal data management, medical record viewing, symptom event logging/management, and messaging.
- **Clinician Area (Level 2):** profile management, patient list, medical record inspection, therapy and symptom management, and messaging.
- **Administrator Area (Level 3):** clinician and patient management, symptom types, therapeutic tools, FAQ updates, and statistics.

---

## 🚀 Quick Start (Local)

1. Enter the Laravel project folder:
   ```bash
   cd laraProj0
   ```
2. Install PHP dependencies and set up the environment file:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Configure the database credentials in `.env` and run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
4. Start the local development server:
   ```bash
   php artisan serve
   ```

---

## 📄 Documentation & Credits

- **Architecture & References:** [docs/architecture-and-er-overview.pdf](docs/architecture-and-er-overview.pdf) (navigation flows, E-R model, Figma mockups, and historical university exam test URL; hosting may no longer be active)
- **Context:** Developed for the Web Technologies course (A.Y. 2024–2025, Università Politecnica delle Marche — Prof. Alessandro Cucchiarelli).
- **Team:** Built in collaboration with [Marg05-DEV](https://github.com/Marg05-DEV) (Giacomo Marcucci), [1104393](https://github.com/1104393) (Davide Acciarri) and [giocar02](https://github.com/giocar02) (Giorgio Carfagna).
- **Note:** Showcase repository maintained on [mattiapraolini/telemedicina](https://github.com/mattiapraolini/telemedicina) for demonstration purposes.

