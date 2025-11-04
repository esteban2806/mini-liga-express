1️⃣ mini-liga-express/README.md
# Mini Liga Express  
Prueba técnica – Grupo Unifema (Versión 2)

Proyecto completo compuesto por tres capas:
1. **Backend (Laravel 10)** – API REST.
2. **Frontend Web (Angular 17)** – gestión de equipos y tabla de posiciones.
3. **App Móvil (Ionic 7 + Angular)** – visualización de partidos y reporte de resultados.

---

## 📦 Estructura del proyecto


mini-liga-express/
├── backend/ → Laravel API
├── mobile/ → App móvil Ionic
frontend-angular/ → App Angular (fuera del directorio principal)


---

## 🚀 Cómo ejecutar

### Backend (Laravel)


cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

API disponible en: **http://127.0.0.1:8000/api/**

### Frontend (Angular)
cd ../frontend-angular
npm install
ng serve

nginx
Copiar código
Abrir en: **http://localhost:4200**

### Mobile (Ionic)
cd ../mini-liga-express/mobile
npm install
ionic serve

yaml
Copiar código
Abrir en: **http://localhost:8100**

---

## 🧠 Decisiones técnicas
Ver [DECISIONES.md](./DECISIONES.md)
