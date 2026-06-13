# Práctica 13: API Versioning y Swagger

# Descripción

Implementación de documentación interactiva mediante L5-Swagger (OpenAPI 3.0) y estrategia de versionado de API (/api/v1, /api/v2) en una aplicación Laravel. Este proyecto permite a los clientes consumir versiones específicas de la API manteniendo la compatibilidad retroactiva.  

# Tecnologías utilizadas

- **Backend:** Laravel 10/11
- **Documentación:** L5-Swagger / OpenAPI 3.0
- **Autenticación:** Laravel Sanctum
- **Frontend:** Vue.js (con cliente Axios centralizado)
- **Búsqueda:** MySQL Full-Text Search (en v2)

# Funcionalidades implementadas

- **Versionado:** Rutas organizadas bajo /api/v1 y /api/v2.
- **Documentación interactiva:** Disponible en /api/documentation.
- **Seguridad:** Autenticación vía tokens Bearer (Sanctum) integrada en Swagger. 
- **CRUD Completo:** Documentación de productos (index, store, show, update, destroy). 
- **Frontend:** Consumo de API centralizado mediante src/services/api.js


# Instrucciones de instalación

- Clonar el repositorio.
- Ejecutar composer install y npm install.
- Configurar el archivo .env (asegurar VITE_API_VERSION=v1).
- Generar la documentación:
```bash
php artisan l5-swagger:generate
```

**Desarrollado por:** Jesús Jared Hernández González - Universidad Politécnica de Texcoco (UPTex) 