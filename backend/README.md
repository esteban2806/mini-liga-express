# Backend – Mini Liga Express

API RESTful desarrollada con **Laravel 10**.

---

## 🚀 Instalación
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

yaml
Copiar código

API disponible en: **http://127.0.0.1:8000/api/**

---

## 🧩 Endpoints
| Método | Ruta | Descripción |
|--------|------|--------------|
| GET | `/api/teams` | Listar equipos |
| POST | `/api/teams` | Crear equipo |
| DELETE | `/api/teams/{id}` | Eliminar equipo |
| GET | `/api/matches` | Listar partidos |
| POST | `/api/matches/{id}/result` | Reportar resultado |
| GET | `/api/standings` | Clasificación actual |

---

## 🧪 Tests
Ejecutar:
php artisan test

go
Copiar código
Archivo de prueba: `tests/Feature/StandingTest.php`
