# Guion de demo de extremo a extremo

Recorrido de unos 15 minutos que muestra el ciclo completo del marketplace:

1. Un visitante compra un plan de emprendedor.
2. Se crea su tienda y recibe acceso al backoffice.
3. Carga un producto.
4. Un cliente lo compra y lo paga.
5. La tienda lo despacha.
6. El cliente ve el estado.
7. El superadministrador ve la comisión.

Todo funciona en local, sin ePayco real: los pagos usan el **emulador** y los correos se escriben en el log.

---

## 1. Preparación (5 minutos antes)

### Variables de `.env`

| Variable | Valor para la demo | Para qué |
| --- | --- | --- |
| `APP_ENV` | `local` | `demo:reset` y el emulador no funcionan en `production`. |
| `APP_URL` | `http://127.0.0.1:8000` | Los enlaces de los correos usan esta URL. |
| `EPAYCO_DEMO_MODE` | `true` | Activa el emulador de pagos. |
| `MAIL_MAILER` | `log` | Los correos quedan en `storage/logs/laravel.log`. |
| `QUEUE_CONNECTION` | `database` | Los correos salen por la cola (necesita `queue:work`). |
| `ADMIN_DEFAULT_EMAIL` / `ADMIN_DEFAULT_PASSWORD` | p. ej. `admin@example.com` / una clave tuya | Superadministrador. |
| `DEMO_CUSTOMER_PASSWORD` | una clave tuya | Cliente `cliente.demo@example.com`. |

Si dejas vacías las contraseñas, `demo:reset` genera unas y las muestra en la consola: anótalas.

### Datos limpios

```bash
php artisan demo:reset
```

Este comando borra la base de datos configurada y la vuelve a sembrar con:

- categorías, dos tiendas y sus productos;
- el superadministrador;
- el cliente demo con un pedido de ejemplo.

Al terminar imprime los accesos. Pide confirmación (`--force` para omitirla) y se niega a correr en producción.

### Procesos (una terminal para cada uno)

```bash
php artisan serve
```

```bash
php artisan queue:work
```

```bash
tail -f storage/logs/laravel.log | grep --line-buffered -E "^Subject:|definir-contrasena"
```

La tercera terminal muestra el asunto de cada correo y el enlace para definir la contraseña del emprendedor.

### Navegadores

Cada rol necesita su propia sesión. Usa ventanas separadas: normal, incógnito u otro navegador.

| Ventana | Rol |
| --- | --- |
| A | Visitante que pasa a ser emprendedor (backoffice) |
| B | Cliente que compra (tienda) |
| C | Superadministrador (backoffice) |

> Si usas una sola ventana, cierra la sesión del backoffice antes de cambiar de rol. Ten en cuenta que las cookies de `localhost` se comparten entre puertos.

---

## 2. Recorrido

### Paso 1 · El visitante compra un plan (ventana A)

1. Entra a `http://127.0.0.1:8000` → menú **Quiero ser emprendedor**.
2. En **Plan Inicia** ($150.000) pulsa **Elegir Inicia**.
3. Marca **Acepto los términos y condiciones…** para que aparezca el formulario.
4. Completa el formulario con un correo nuevo, por ejemplo `rosa.demo@example.com`, y la tienda "Dulces de Rosa". El departamento carga las ciudades.
5. Pulsa **Continuar al pago con ePayco**. Se abre el emulador, marcado con la etiqueta **Modo demostración**.
6. Pulsa **Pagar ahora**.

**Se ve:** "Tu pago ha sido aprobado", con la referencia `DEMO-…`, el ID de transacción y la fecha.

**Qué contar:**

- El pago se valida con firma, igual que con ePayco real.
- El estado del pedido no se puede cambiar editando la URL.
- **Simular pago rechazado** muestra el caso contrario.

### Paso 2 · Se crea la tienda y el acceso (ventana A)

1. En la terminal del log aparece `Subject: Acceso al backoffice y condiciones de Plan Inicia` y un enlace `…/admin/definir-contrasena/…`.
2. Abre ese enlace en la ventana A. Si el log lo muestra con `=3D` o `&amp;`, cámbialos por `=` y `&`.
3. Define la contraseña y pulsa **Guardar contraseña**.
4. Ingresa en **/admin/login** con el correo y la contraseña.

**Se ve:**

- El backoffice con el nombre "Dulces de Rosa" en la cabecera.
- El menú muestra **Mi tienda** y solo los datos de esa tienda.

**Qué contar:**

- El correo no lleva la contraseña.
- El enlace es firmado, de un solo uso y vence a las 72 horas.
- Si se pierde, se genera otro con `php artisan backoffice:enlace-acceso rosa.demo@example.com`.

### Paso 3 · El emprendedor carga un producto (ventana A)

1. Pulsa **Nuevo producto**.
2. Nombre "Torta de chocolate artesanal", categoría **Hogar**, precio `45000`, stock `10`. El SKU se genera solo y la imagen es opcional.
3. Pulsa **Guardar producto**. Aparece el mensaje "Producto creado."

**Se ve:** el producto ya aparece en la tienda pública, en `/product/torta-de-chocolate-artesanal`.

### Paso 4 · El cliente compra y paga (ventana B)

1. Entra a **Acceso clientes** (`/ingresar`) con `cliente.demo@example.com`.
2. Busca la torta y pulsa **Añadir al carrito**. Luego entra a **Finalizar Compra**.
3. Los datos del cliente ya vienen llenos. Elige el departamento y la ciudad, y pulsa **Crear pedido**.
4. En el emulador pulsa **Pagar ahora**.

**Se ve:**

- Pago aprobado por **$60.000**: $45.000 del producto más $15.000 de envío.
- En el log aparece `Subject: Pago aprobado de tu pedido ORD-…`.

**Qué contar:**

- El stock baja de 10 a 9 una sola vez, aunque la pasarela confirme varias veces.
- El carrito no deja comprar más unidades de las que hay en stock.

### Paso 5 · El emprendedor despacha (ventana A)

1. Abre **Pedidos** y luego el pedido nuevo con **Ver**.
2. Rosa solo ve sus productos y el total de su tienda ($45.000).
3. En **Despacho de Torta de chocolate artesanal** elige **Enviado**. En la nota escribe `Guía Servientrega 123456`.
4. Pulsa **Guardar despacho**.

**Se ve:**

- El estado del pedido pasa a **Enviado**.
- En el log aparece `Subject: Tu pedido ORD-…: enviado`.

**Qué contar:** si un pedido tiene productos de varias tiendas, cada una gestiona solo los suyos. El estado general se calcula a partir de todos los ítems.

### Paso 6 · El cliente ve el estado (ventana B)

1. Pulsa **Mis pedidos** en la cabecera.
2. El pedido aparece como **Enviado**. Pulsa **Ver detalle**.

**Se ve:** la tienda "Dulces de Rosa", el despacho **Enviado**, la guía, la fecha de actualización y el resumen con subtotal, envío y total.

### Paso 7 · El superadministrador ve la comisión (ventana C)

1. Entra a **/admin/login** con `ADMIN_DEFAULT_EMAIL`.
2. Abre **Comision por venta**.

**Se ve** la venta de la torta con este desglose:

| Concepto | Valor |
| --- | --- |
| Valor venta | $45.000 |
| Comisión 5 % | $2.250 |
| IVA 19 % sobre la comisión | $428 |
| ePayco 2,68 % | $1.206 |
| ePayco fijo | $900 |
| **Total descuento** | **$4.784** |
| **Neto emprendedor** | **$40.217** |

**Qué más mostrar:**

- **Suscripciones**: el plan Inicia pagado por Rosa.
- **Tiendas**: la tienda creada automáticamente y el botón para invitar a su dueño.

---

## 3. Después de la demo

- Para repetirla desde cero, ejecuta `php artisan demo:reset`.
- Para detener los procesos, pulsa `Ctrl+C` en las terminales de `serve` y `queue:work`.

## 4. Si algo falla

| Síntoma | Causa probable |
| --- | --- |
| No aparecen correos ni enlace en el log | `queue:work` no está corriendo, o `MAIL_MAILER` no es `log`. |
| No aparece el emulador o **Pagar ahora** responde 404 | `EPAYCO_DEMO_MODE=false` o `APP_ENV=production` (el checkout va a ePayco real), o el pedido se creó en otra sesión del navegador. |
| El enlace de contraseña da 403 | El enlace está mal copiado (revisa `=3D` y `&amp;`), venció o ya se usó. Genera otro con `backoffice:enlace-acceso`. |
| Al abrir el enlace entra al panel de otro usuario | Había otra sesión del backoffice abierta en ese navegador. Al guardar la contraseña esa sesión se cierra; usa ventanas separadas por rol. |
| El producto no aparece en la tienda | El producto o su tienda están inactivos. Si aparece sin botón de compra, no tiene stock. |
