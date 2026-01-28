# 🌐 FutureStarr — Enterprise Talent Network Platform

## ⚙️ FutureStarr Platform Operations

FutureStarr is a modern, scalable talent-commerce platform built to support creators, digital products, live interactions, and marketplace growth at scale.  
This repository represents the **active Laravel + Vite + Inertia + Vue (app-v2)** codebase currently undergoing stabilization and modernization.

---

## 🧩 Platform Purpose

FutureStarr enables creators to:
- Publish and sell digital products (music, video, writing, photography)
- Build public talent profiles
- Engage fans through content, livestreams, and social discovery
- Monetize directly without traditional gatekeepers

---

## 🛠️ Core Stack (2026)

- **Backend:** Laravel (Production-hardened)
- **Frontend:** Vite + Inertia + Vue (app-v2)
- **Realtime:** WebSockets / WebRTC (modularized)
- **Database:** MySQL
- **Caching:** File (Redis optional)
- **Mail:** SMTP (Brevo)
- **Hosting:** Vultr (Linux)
- **Auth:** Session + JWT (API)

---

## 🚀 Operational Commands

### Standard maintenance
```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

