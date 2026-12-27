# Piattaforma Web di Telemedicina 🇮🇹

> [English version 🇬🇧](README.en.md)

Applicazione web full-stack sviluppata in **PHP** e **Laravel** (con interfaccia in **HTML5**, **CSS3** e **JavaScript**) per la gestione di servizi di telemedicina, cartelle cliniche, terapie, eventi di disturbo e messaggistica tra pazienti, clinici e amministratori.

---

## 📂 Struttura della repo

- `laraProj0/` — Applicazione web **Laravel** (controller, rotte, viste Blade, migrazioni/seeder, configurazione)
- `include/` — Risorse e script di supporto lato server
- `docs/` — Schemi di navigazione, modello E-R e riferimenti di presentazione del progetto

---

## ⚙️ Funzionalità e ruoli principali

- **Area Pubblica (Livello 0):** home, servizi, chi siamo, dove siamo, FAQ e accesso autenticazione.
- **Area Paziente (Livello 1):** gestione dati personali, consultazione cartella clinica, registrazione/gestione eventi di disturbo e messaggistica.
- **Area Clinico (Livello 2):** gestione profilo, visualizzazione pazienti, consultazione cartella clinica, gestione terapie e disturbi, messaggistica.
- **Area Amministratore (Livello 3):** gestione anagrafiche clinici e pazienti, tipologie di disturbi, strumenti terapeutici, FAQ e statistiche.

---

## 🚀 Avvio rapido in locale

1. Spostati nella cartella del progetto Laravel:
   ```bash
   cd laraProj0
   ```
2. Installa le dipendenze PHP e crea il file di configurazione ambiente:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Configura le credenziali del database nel file `.env` ed esegui migrazioni e seeder:
   ```bash
   php artisan migrate --seed
   ```
4. Avvia il server di sviluppo locale:
   ```bash
   php artisan serve
   ```

---

## 📄 Documentazione e Crediti

- **Schema e riferimenti:** [docs/architecture-and-er-overview.pdf](docs/architecture-and-er-overview.pdf) (schemi di navigazione, modello E-R, mockup Figma e riferimento allo spazio di test universitario d'esame; l'URL d'ateneo può non essere più attivo)
- **Contesto:** Progetto sviluppato per il corso di Tecnologie Web (A.A. 2024–2025, Università Politecnica delle Marche — Prof. Alessandro Cucchiarelli).
- **Team:** Sviluppato in collaborazione con [Marg05-DEV](https://github.com/Marg05-DEV) (Giacomo Marcucci), [1104393](https://github.com/1104393) (Davide Acciarri) e [giocar02](https://github.com/giocar02) (Giorgio Carfagna).
- **Note:** Repository vetrina curata su [mattiapraolini/telemedicina](https://github.com/mattiapraolini/telemedicina) a scopo dimostrativo.


