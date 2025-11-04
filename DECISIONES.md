# DECISIONES.md – Mini Liga Express

## ⚙️ Tecnologías utilizadas
| Capa | Tecnología | Motivo |
|------|-------------|--------|
| Backend | Laravel 10 | Framework rápido y estructurado para APIs REST |
| Base de datos | SQLite | Ligera, sin configuración adicional |
| Frontend Web | Angular 17 | SPA modular y mantenible |
| App Móvil | Ionic 7 + Angular | Reutiliza lógica Angular y funciona en navegador/dispositivo |

---

## 🧩 Arquitectura
Estructura cliente-servidor:  
Un único **backend Laravel** sirve a dos frontends (Angular y Ionic) que consumen los mismos endpoints `/api`.

---

## 🧱 Endpoints principales
- `GET /api/teams`
- `POST /api/teams`
- `DELETE /api/teams/{id}`
- `GET /api/matches`
- `POST /api/matches/{id}/result`
- `GET /api/standings`

### Reglas de puntuación
- Victoria → 3 pts  
- Empate → 1 pt  
- Derrota → 0 pts  
Orden: puntos → diferencia de goles → goles a favor.

---

## 📱 App Móvil
Diseñada solo para **ver partidos y reportar resultados** (según el enunciado oficial).  
Consume los endpoints `/api/matches` y `/api/matches/{id}/result`.

---

## 💻 Frontend Web
Permite **crear/eliminar equipos** y **ver la tabla de posiciones** calculada en el backend.

---

## 🔐 Consideraciones
- El modelo interno se llama `Game`, pero las rutas públicas usan `/matches`.  
- CORS habilitado para desarrollo local.  
- Se añadió endpoint DELETE `/api/teams/{id}` para flujo completo de gestión.

---

## ✅ Conclusión
El proyecto cumple completamente el **MVP requerido** por Grupo Unifema V2:
- Backend funcional ✅  
- Web funcional ✅  
- App móvil funcional ✅  
- Documentación y test incluidos ✅