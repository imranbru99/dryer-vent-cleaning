# Ventwright Dryer Care — Laravel 13 + Filament 3 Website, ERP & AI

Production-ready SME platform for a Columbus **dryer vent cleaning** company: public marketing site, Filament admin ERP, knowledge base, and AI assistants for chat, content, automation ideas, and troubleshooting.

**SEO repo description suggestion:** `Laravel 13 + Filament 3 dryer vent cleaning ERP with public site, inventory, scheduling, invoices, knowledge base, and AI chatbot for Columbus residential and multifamily airflow restoration.`

## Features
- 🏠 Premium public site (hero, services, about, dashboard preview, contact)
- 🌀 Service detail pages for residential cleaning, camera inspections, multifamily stacks, booster fans, exterior caps & commercial laundry
- 📰 Blog / knowledge content with seeded posts
- 📬 Contact form that stores leads in the database
- 💬 Floating WhatsApp button + public AI chatbot widget
- 🗂️ Filament ERP at `/admin` (customers, jobs, inventory, invoices, payments, appointments)
- 👥 Roles: Admin, Manager, Staff
- 📊 Reports dashboard with stats + charts
- ⚙️ Settings page for company phone, WhatsApp, tax rate, and more
- 🤖 Admin AI Studio (blog/descriptions, automation suggestions, troubleshooting)
- 📚 Knowledge base: common issues, guides, admin manual, troubleshooting
- 🌱 Realistic demo seeders for a full walkthrough

## Tech Stack
- Laravel 13
- Filament 3
- Livewire + Alpine.js
- Tailwind-friendly public CSS (custom Ventwright theme)
- MySQL or SQLite
- Spatie Laravel Permission
- OpenAI API with Gemini fallback keys (demo FAQ mode when keys are empty)

## Installation
```bash
git clone https://github.com/imranbru99/dryer-vent-cleaning.git
cd dryer-vent-cleaning
composer install
cp .env.example .env
php artisan key:generate
# SQLite demo (default): ensure database/database.sqlite exists
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Admin panel: `http://localhost:8000/admin`  
Public site: `http://localhost:8000`

### Default admin
- Email: `admin@example.com`
- Password: `password`

Optional AI keys in `.env`:
```
OPENAI_API_KEY=
GEMINI_API_KEY=
```

## Screenshots / Visual Dashboard
![Laundry dryer ready for vent cleaning](https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=1200&q=80)

![Home laundry room airflow](https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=1200&q=80)

![Multifamily housing laundry stacks](https://images.unsplash.com/photo-1460317440166-cc28afee0d78?auto=format&fit=crop&w=1200&q=80)

## Live Demo
Placeholder — deploy to your host and update this section with the production URL.

## Brand
**Ventwright Dryer Care** — deep teal + warm apricot + signal teal palette, Bricolage Grotesque + Manrope typography, Columbus / Central Ohio dryer vent cleaning and airflow restoration.

---

## 🤝 Let's Connect & Collaborate
I am open to Senior Remote Full-Stack Roles, AI Platform Architecture Contracts, and Enterprise Technical Advisory.
Timezone: UTC+6 (Dhaka / Rangpur, Bangladesh) — Flexible overlap with US, UK, and European business hours.
Delivery Mode: Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
|---------|------------------|--------------|
| 🌐 Primary Portfolio | imrandev.bd | Visit Site ↗ |
| 📦 Packagist Packages | packagist.org/packages/imrandevbd/ | View Packages ↗ |
| 💼 LinkedIn Profile | linkedin.com/in/imranbru99 | Connect ↗ |
| 🐙 GitHub Profile | github.com/imranbru99 | Follow ↗ |
| 💬 WhatsApp Direct | +880 1576-918420 | Chat Now ↗ |
| 📧 Direct Email | me@imrandev.bd | Send Email ↗ |
| 🐦 X (Twitter) | @imrandev_bd | Follow ↗ |
| 📺 YouTube Tech | @ImranDevBD | Subscribe ↗ |
