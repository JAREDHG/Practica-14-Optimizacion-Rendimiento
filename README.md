# Práctica 14: Optimización y Rendimiento

# Descripción

Implementación de estrategias de optimización de rendimiento en una aplicación Full-Stack (Vue.js + Laravel). Se abordaron cuellos de botella en consultas SQL (N+1), gestión de caché mediante Redis, y optimización de la carga del frontend mediante code splitting y lazy loading.  

# Tecnologías utilizadas

- **Backend:** Laravel 11, Redis (Caché), Laravel Reverb (WebSockets).
- **Frontend:** Vue 3, Vite, Axios (cliente centralizado).
- **Optimización:** Rollup Plugin Visualizer, Lighthouse, Laravel Telescope.
- **Autenticación:** Laravel Sanctum.

# Funcionalidades implementadas

- **Backend:** - Resolución de N+1 mediante Eager Loading (with()).
    - Caché de endpoints de bajo cambio con Cache::remember y Redis.
    - Índices compuestos en base de datos para optimizar filtrado.
- **Frontend:**
    - Lazy Loading de rutas y componentes (defineAsyncComponent) para reducción de bundle inicial.
    - Comunicación en tiempo real vía WebSockets (Reverb) para alertas de stock y pedidos.
    - Auditoría de rendimiento mediante rollup-plugin-visualizer y Lighthouse.


# Instrucciones de instalación

- Clonar el repositorio.
- Ejecutar composer install y npm install.
- Configurar archivo .env: CACHE_DRIVER=redis.
- Iniciar servicios:
```bash
php artisan reverb:start
php artisan serve
npm run dev
```
- Medir rendimiento:
```bash
npm run build
```

**Desarrollado por:** Jesús Jared Hernández González - Universidad Politécnica de Texcoco (UPTex) 