# Astra Child — Sastrería

Tema hijo de Astra para **Sastreria.xyz**: portada completa (landing) que vende el
Mega Paquete de **398 patrones de costura en PDF** y, a la vez, funciona como
catálogo de los **73 diseños**. "Mascota de peluche" incluye una ilustración
propia de osito de peluche (no usa la hoja de patrones original).

## Qué incluye

- **Portada automática** (`front-page.php`): hero oscuro con collage de 9 bocetos
  reales, precio en la moneda del visitante y botones de compra.
- **02 - Catálogo**: los 73 diseños con su boceto real, búsqueda, filtros por
  categoría y modal con frente y espalda cuando está disponible. Sin botones
  “Ver catálogo en PDF”: el tema es el catálogo.
- **Menús gestionables** desde Apariencia → Menús: `sastreria_principal`,
  `sastreria_lateral` (menú móvil) y `sastreria_pie`, con respaldo automático si
  no hay un menú asignado.
- **Precio real de WooCommerce**: toma el producto del Mega Paquete (autodetección
  por ID 7652, SKU `SAST-398-PDF` o slug) y lo muestra en la moneda del visitante:
  **COP en Colombia** y **USD fuera de Colombia**.
- **Compra directa**: los botones “Comprar el Mega Paquete” añaden el producto al
  carrito (cantidad 1) y redirigen directamente al formulario de pago, sin pasar
  por la ficha del producto.
- **Compatible con WooPayments Multi-Currency e IPCoin**: si alguno de esos
  módulos está activo, el tema neutraliza su conversión y su cambio automático
  de moneda para evitar la doble conversión (35.000 COP → 10,19 USD → 0,00 USD).
  La única conversión es la del tema.
- **Moneda por país en toda la tienda**: moneda, productos, carrito, pedido,
  envíos y cupones fijos, con tasas Yahoo → er-api → Google, caché, tasa manual y
  moneda de respaldo. País por IP del servidor y respaldo por país del navegador
  (cookie `sastreria_browser_country`, AJAX `sastreria_locate_ip`).
- **Menú de administración Sastrería**: producto del Mega Paquete, moneda por
  país, tasas de cambio, tasa manual y estado de las pasarelas frente a USD.
- **WhatsApp flotante**, barra de compra fija en móvil y menú lateral móvil.
- **Ajuste con la barra de administración de WordPress** en móvil: la navegación
  fija sigue la posición real de la barra para no dejar huecos.
- **Sin dependencias externas**: sin jQuery ni librerías de terceros.

## Requisitos

- WordPress 6.0 o superior.
- PHP 7.4 o superior.
- WooCommerce activo.
- Tema padre **Astra** instalado.

## Instalación

1. Instala **Astra** (puede quedar activo o no; el tema hijo lo usa como plantilla).
2. Copia la carpeta `astra-child-sastreria` en `wp-content/themes/` o sube el ZIP
   desde Apariencia → Temas → Añadir nuevo → Subir tema.
3. Activa **Astra Child — Sastrería**.
4. La portada del sitio (`/`) muestra automáticamente la landing.
5. Crea en WooCommerce el producto del Mega Paquete (SKU `SAST-398-PDF`) con su
   precio. La moneda base del sitio debe ser COP.
6. Revisa el menú **Sastrería** en el administrador para confirmar el producto,
   la moneda para el extranjero (USD), la tasa y las pasarelas activas.

## Estructura

```text
astra-child-sastreria/
├── style.css                    Cabecera del tema hijo
├── functions.php                Carga de módulos y menús
├── front-page.php               Portada completa con navbar, menú lateral y pie
├── page-landing-sastreria.php   Plantilla de página “Sastrería 398 - Landing”
├── screenshot.png               Vista previa del tema (1200 × 900)
├── data/
│   └── catalogo.json            Metadatos de los 73 diseños y sus imágenes
├── inc/
│   ├── helpers.php              URL de compra, WhatsApp, iconos y botones
│   ├── enqueue.php              CSS, JS y fuentes
│   ├── landing.php              Detección de landing, portada y barra fija
│   ├── whatsapp.php             Botón flotante de WhatsApp
│   ├── shortcodes.php           [sastreria_398], [sastreria_boton], [sastreria_whatsapp]
│   ├── sastreria-pricing.php    Precio del Mega Paquete y punto de entrada
│   ├── sastreria-settings.php   Configuración única (opción sastreria_settings)
│   ├── sastreria-rates.php      Motor de tasas y caché
│   ├── sastreria-currency.php   Moneda del visitante y conversión en WooCommerce
│   └── sastreria-admin.php      Pantalla Sastrería en el administrador
├── template-parts/
│   └── landing-398.php          Contenido completo de la landing
└── assets/
    ├── css/                     global.css · sastreria.css
    ├── js/                      catalogo.js · sastreria.js · geo-country.js
    ├── img/                     trama-tecnica.svg
    └── bocetos/                 73 carpetas (una por diseño) con SVG y PNG claro/oscuro
```

## Datos del producto

- 398 PDFs · 73 diseños · 10.480 páginas · 20,93 MB.
- SKU del producto en WooCommerce: `SAST-398-PDF` (ID de referencia en producción: 7652).
- Tallas: XS–XXL en 65 diseños, talla única en 7 y a medida en 1.
- Categorías del catálogo: Prendas, Accesorios, Bloques base, Ropa interior,
  Disfraces, Juguetes, Históricos y Bebé.

## Créditos

- Tema padre: [Astra](https://wpastra.com/).
- Bocetos: arte oficial de [FreeSewing](https://freesewing.org/)
  (`artwork/linedrawings`, repositorio `freesewing/freesewing`), adaptado a la
  paleta claro/oscuro del tema. Los 4 diseños sin line drawing publicado por
  FreeSewing (Lily, Opal, Sasha y Sunny) tienen flats técnicos propios con el
  mismo estilo.
- Licencia del tema: GPL v2 o superior.
