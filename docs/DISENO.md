# Diseño visual

La tienda, el backoffice, las pantallas de acceso y los correos siguen el lenguaje visual de Accelera Technologies (proyecto `acceleratechlandingnew`, archivo `src/styles/tokens.css`).

## Dónde vive cada cosa

| Pieza | Archivo |
| --- | --- |
| Fuentes y tokens compartidos (color, tipografía, radios, sombras) | `public/brand/accelera-tokens.css` |
| Fuentes autoalojadas (Inter y Space Grotesk, licencia OFL) | `public/fonts/` |
| Componentes Wolmart compartidos | `public/wolmart/assets/css/custom-brand.css` |
| Tienda: cabecera, pie, botones, tarjetas y formularios | bloque «Capa Accelera» al final del `<style>` de `resources/views/layouts/store.blade.php` |
| Backoffice | bloque «Capa Accelera» al final del `<style>` de `resources/views/layouts/admin.blade.php` |
| Acceso (`/ingresar`, registro, `/admin/login`, `/admin/definir-contrasena`) | bloque «Capa Accelera» de cada vista en `resources/views/store/auth/` y `resources/views/admin/auth/` |
| Correos | estilos en línea y fila de logo `resources/views/emails/partials/logo-row.blade.php` |

## Reglas

- Tipografía: Space Grotesk 600–700 en títulos; Inter 400–600 en texto. Texto base de 16 px.
- Color: tinta `#0e1a2b`, azul `#1673d1` (hover `#0f5fb0`), cian `#3fa9f5` solo en acentos y gráficos, fondo `#f5f9fd`, líneas `#dce4ee`, bordes de control `#6b7d93`. Zonas oscuras («noche»): `#060d18` con halo azul.
- Forma: tarjetas con radio 18 px y sombra azul suave; botones y controles con radio 10 px y 44 px de alto mínimo.
- Foco visible: contorno de 3 px azul (cian claro sobre fondos oscuros).
- Texto azul sobre tinte claro (`#e6f1fc`): usa `#0f5fb0`, no `#1673d1` (no llega a 4,5:1).
- En correos no hay variables CSS: los colores van en línea y las cabeceras oscuras llevan `bgcolor` de respaldo para Outlook.

## Logo

PlacitaMarket: puesto de mercado («la placita») con toldo a rayas, un corazón en el mostrador (hecho en casa) y las líneas de velocidad de Accelera. El nombre va en una sola palabra: «Placita» en tinta y «Market» en azul.

Archivos en `public/brand/`:

- `logo-header.svg`: cabecera y pantallas de acceso (fondo claro).
- `logo-footer.svg`: pie (fondo oscuro), con la línea «Emprendedores locales · Hecho en casa».
- `logo-email.png` (867 × 192, se muestra a 289 × 64) y `logo-email.svg`: correos.
- `mark.svg`, `mark-32.png`, `mark-180.png`, `mark-512.png`: favicon e ícono.

El texto de los SVG está convertido a trazos, así que no depende de fuentes instaladas. Se cambian con `BRAND_LOGO_URL`, `BRAND_LOGO_FOOTER_URL` y `BRAND_LOGO_EMAIL_URL` (ver `.env.example`).
