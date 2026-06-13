# Stokira

Landing page y sistema de gestión desarrollado con **Laravel**. Stokira es una plataforma orientada a la gestión de stock/inventario, presentada actualmente a través de una landing institucional con secciones de presentación del producto, funcionalidades, "cómo funciona", módulo de IA (próximamente), sección "Nosotros" y formulario de contacto/solicitud (con envío de email).

## Resumen

Stokira es un sistema pensado para la gestión de stock e inventario, con un panel/maker para administración de productos, reposición y registro de actividad. Este repositorio incluye la landing pública del proyecto construida sobre Laravel, con diseño responsive, animaciones al hacer scroll, modal de solicitud de demo/contacto y envío de notificaciones por email.

## Stack tecnológico

**Backend**
- PHP 8.3
- Laravel 13
- MySQL (configurable, también soporta SQLite para desarrollo)
- Laravel Mail (envío de formularios de contacto)

**Frontend**
- Blade (motor de plantillas de Laravel)
- CSS puro (Design Tokens / variables CSS, sin frameworks)
- JavaScript Vanilla (IntersectionObserver para animaciones, modales, FAQ accordion, menú mobile)
- Vite (compilación de assets)

**Herramientas / Dev**
- Composer
- Laravel Pint (formateo de código)
- PHPUnit / Mockery (testing)
- Faker (datos de prueba)

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev
```

## Configuración

Completar en `.env`:
- Datos de conexión a base de datos (`DB_*`)
- Configuración de correo (`MAIL_*`)
- Datos de contacto Stokira (`STOKIRA_EMAIL`, `STOKIRA_WHATSAPP`, `STOKIRA_WA_MSG`)
