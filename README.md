# Astra Child — Sastrería

Tema hijo de [Astra](https://wpastra.com/) para [Sastreria.xyz](https://sastreria.xyz/): vende el **Mega Paquete de 398 patrones de costura en PDF** (73 diseños) y funciona como catálogo de los **72 diseños visibles** (Mascota de peluche se oculta por completo de la web).

![Vista previa del tema](astra-child-sastreria/screenshot.png)

## Contenido del repositorio

- `astra-child-sastreria/` — tema hijo listo para usar en WordPress.
- `LICENSE` — licencia del repositorio.

## Características

- **Portada automática** con hero oscuro, collage de 9 bocetos reales, precio en la moneda del visitante y botones de compra.
- **02 - Catálogo**: 72 diseños visibles con su boceto real, búsqueda, filtros por categoría y modal con frente y espalda cuando está disponible.
- **Precio real de WooCommerce**: detecta el producto del Mega Paquete (ID 7652, SKU `SAST-398-PDF` o slug) y lo muestra en **COP para Colombia** y **USD para el resto del mundo**.
- **Compra directa**: los botones “Comprar el Mega Paquete” añaden el producto al carrito y redirigen directamente al formulario de pago.
- **Compatible con WooPayments Multi-Currency e IPCoin**: neutraliza la conversión de ambos plugins para evitar la doble conversión de precios (35.000 COP → 10,19 USD → 0,00 USD).
- **Moneda por país en toda la tienda**: productos, carrito, pedido, envíos y cupones, con tasas Yahoo → er-api → Google, caché, tasa manual y moneda de respaldo.
- **Menú de administración “Sastrería”**: producto, monedas, tasas y estado de pasarelas frente a USD.
- **Menús de WordPress** para navegación principal, lateral móvil y pie.
- **WhatsApp flotante**, barra de compra fija en móvil y navegación compatible con la barra de administración de WordPress.

## Requisitos

- WordPress 6.0+
- PHP 7.4+
- WooCommerce activo
- Tema padre [Astra](https://wpastra.com/) instalado

## Instalación

1. Descarga o clona este repositorio.
2. Copia la carpeta `astra-child-sastreria` dentro de `wp-content/themes/`.
3. Activa **Astra Child — Sastrería** en Apariencia → Temas.
4. Crea en WooCommerce el producto del Mega Paquete con SKU `SAST-398-PDF` y su precio; la moneda base del sitio debe ser COP.
5. Configura monedas, tasas y pasarelas en el menú **Sastrería** del administrador.

La portada del sitio mostrará automáticamente la landing.

## Estructura del tema

```text
astra-child-sastreria/
├── style.css                    Cabecera del tema hijo
├── functions.php                Carga de módulos y menús
├── front-page.php               Portada completa
├── page-landing-sastreria.php   Plantilla de página de la landing
├── screenshot.png               Vista previa (1200 × 900)
├── data/catalogo.json           Metadatos de los 72 diseños visibles
├── inc/                         Módulos: helpers, landing, moneda, tasas, admin, WhatsApp
├── template-parts/              Contenido de la landing
└── assets/                      CSS, JS, imágenes y bocetos (72 carpetas)
```

## Datos del producto

- 398 PDFs · 73 diseños · 10.480 páginas · 20,93 MB.
- Categorías: Prendas, Accesorios, Bloques base, Ropa interior, Disfraces, Juguetes, Históricos y Bebé.
- Tallas: XS–XXL en 65 diseños, talla única en 7 y a medida en 1.

## Créditos

- Tema padre: [Astra](https://wpastra.com/).
- Bocetos: arte oficial de [FreeSewing](https://freesewing.org/) (`artwork/linedrawings`) adaptado a la paleta del tema. Los 4 diseños sin line drawing publicado (Lily, Opal, Sasha y Sunny) incluyen flats técnicos propios con el mismo estilo.
- Licencia del tema: GPL v2 o superior.
