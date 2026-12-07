# La Tienda de Mi Abue — Marketplace Laravel 12

Marketplace para emprendedores con:

1. **Portal de venta**: catálogo, tiendas, favoritos, carrito, checkout y pago con ePayco.
2. **Planes para emprendedores**: el emprendedor paga un plan y al aprobarse se crean su tienda y su acceso al backoffice.
3. **Backoffice**: superadmin (todo el marketplace) y emprendedores (solo su tienda). Productos, categorías, tiendas, pedidos, clientes y comisiones.

## Requisitos

- PHP 8.3+ con la extensión `gd`
- Composer 2+
- MySQL 8+

## Puesta en marcha

```bash
cp .env.example .env          # ajusta DB_* y ADMIN_DEFAULT_*
composer install
php artisan key:generate
php artisan migrate --seed    # el seeder se puede correr varias veces sin duplicar datos
php artisan serve
```

`vendor/` no se versiona: las dependencias salen de `composer.lock` con `composer install`.

> **Copias anteriores al cambio:** si ya tenías el repositorio clonado cuando `vendor/` se versionaba, al hacer `git pull` git borrará esos archivos. Ejecuta `composer install` justo después (también en cualquier servidor que se despliegue con `git pull`).

Si `ADMIN_DEFAULT_PASSWORD` está vacío, el seeder genera una contraseña aleatoria para el superadmin y la muestra en la consola.

Para empezar de cero: `php artisan demo:reset` (borra la base y la vuelve a sembrar, con el cliente `cliente.demo@example.com`; su contraseña sale de `DEMO_CUSTOMER_PASSWORD` o se genera).

**Demo de extremo a extremo**: sigue [docs/GUION_DEMO.md](docs/GUION_DEMO.md) (plan de emprendedor → producto → compra → despacho → "Mis pedidos" → comisión).

## Pagos: emulador y ePayco

Con `EPAYCO_DEMO_MODE=true` (valor por defecto en `.env.example`) el checkout muestra un **emulador de pagos** con los botones aprobar o rechazar. No necesita llaves de ePayco. El resultado pasa por la misma validación que un pago real: firma, monto y moneda. Así el pedido, el inventario, las comisiones y los correos se comportan igual que con ePayco.

- El emulador nunca se activa con `APP_ENV=production`.
- Solo puede usarlo quien creó el pedido, en su misma sesión.

Para pagos reales: `EPAYCO_DEMO_MODE=false`, las llaves `EPAYCO_PUBLIC_KEY` y `EPAYCO_PRIVATE_KEY`, y una URL pública en `EPAYCO_CONFIRMATION_URL` (ePayco no puede notificar a `localhost`).

Reglas de seguridad del pago:

- El estado de un pedido solo cambia con datos firmados con la llave privada o consultados directamente a ePayco. Los parámetros que llegan en la URL de respuesta no se aceptan por sí solos.
- El inventario se descuenta una sola vez cuando el pago se aprueba y se devuelve si el pedido se cancela.

## Correos y cola

Todos los correos se encolan (`QUEUE_CONNECTION=database`) y se envían con reintentos: 5 intentos, espaciados hasta 1 hora. Deja un worker corriendo junto al servidor:

```bash
php artisan queue:work --tries=5
```

- Si un correo agota sus reintentos queda en `failed_jobs`: revísalo con `php artisan queue:failed` y reintenta con `php artisan queue:retry all`.
- Con `QUEUE_CONNECTION=sync` los correos se envían en la misma petición, sin worker y sin reintentos.

Con `MAIL_MAILER=log` los correos se escriben en `storage/logs/laravel.log` (útil para demos). Ahí aparece el enlace para que el emprendedor defina su contraseña.

Si un emprendedor perdió o no recibió el enlace, genera uno nuevo:

```bash
php artisan backoffice:enlace-acceso correo@emprendedor.com
```

## Pruebas automatizadas

```bash
composer test
```

Usan SQLite en memoria (no tocan tu base MySQL) y recorren los flujos críticos con el emulador de pagos:

- compra aprobada o rechazada;
- pagos falsificados y notificaciones repetidas;
- stock y productos inactivos;
- alta de emprendedores y enlace de contraseña;
- permisos del backoffice, despacho por tienda y cancelaciones;
- "Mis pedidos" y seeder repetible.

## URLs

- Tienda: `/`, `/shop`, `/stores`, `/cart`, `/checkout`
- Planes para emprendedores: `/quiero-ser-emprendedor`
- Clientes: `/ingresar`, `/registro`, `/mis-pedidos`
- Backoffice: `/admin`
