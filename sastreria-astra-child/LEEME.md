# Sastrería 398 — Tema hijo de Astra

Landing para vender el pack de **398 patrones de costura en PDF** de
Sastreria.xyz. Todos los botones de compra llevan a la ficha del producto.
**No se muestra ni se escribe ningún precio.**

## Qué incluye

- **Portada automática**: al activar el tema, `https://sastreria.xyz/` muestra la landing. No hay que crear página ni cambiar Ajustes → Lectura.
- **Plantilla de página** `Sastrería 398 — Landing` (ancho completo, sin barra lateral).
- **Shortcode** `[sastreria_398]` para insertar la landing dentro de una página normal.
- **Botones de compra** en 4 puntos de la página + barra fija en móvil.
- **Botón flotante de WhatsApp** con el mismo efecto del sitio: pulso cada 2,5 s
  y anillo expansivo cada 2 s. Respeta `prefers-reduced-motion`.
- **Diagramas de patrón propios** en SVG (camisa, pantalón, manga y bolso).
- **Sin dependencias**: nada de jQuery, nada de librerías externas.

## Instalación

1. Ten **Astra** instalado y actualizado.
2. En WordPress: **Apariencia → Temas → Añadir nuevo → Subir tema**.
3. Sube `sastreria-astra-child.zip` y activa **Sastrería 398 — Astra Child**.
4. Abre `https://sastreria.xyz/`. La portada ya muestra la landing.

> **Astra debe quedar instalado pero no activo.** Al activar el tema hijo,
> Astra pasa a ser el tema padre y su tarjeta mostrará “Activar”. Eso es
> normal: no pulses ese botón, porque desactiva el tema hijo.

> La página de inicio anterior (por ejemplo, la `Home` de Elementor) deja de
> mostrarse en `/`, pero sigue publicada y puedes conservarla como respaldo.

> Los botones **no** agregan al carrito: abren la ficha del producto en
> `sastreria.xyz`. No hay ningún precio escrito en el tema.

> También puedes pegar `[sastreria_398]` en el editor de bloques de cualquier
> página. En ese caso la landing se adapta al ancho del contenedor.

## Desactivar la portada automática

Si más adelante quieres que `/` vuelva a ser otra página (Elementor, blog o
tienda), añade este filtro en un plugin de fragmentos o en `functions.php`
del tema hijo:

```php
add_filter( 'sastreria_landing_en_inicio', '__return_false' );
```

También puedes borrar el archivo `front-page.php` del tema hijo.

## Configuración

Todo se cambia en `functions.php` o con un plugin de fragmentos de código:

```php
// Cambiar la URL de compra (por defecto la ficha del producto).
define( 'SASTRERIA_PRODUCTO_URL', 'https://sastreria.xyz/producto/...' );

// Cambiar el número de WhatsApp (formato internacional, sin + ni espacios).
define( 'SASTRERIA_WHATSAPP', '573117379576' );
```

Filtros disponibles:

| Filtro | Para qué sirve |
|---|---|
| `sastreria_url_producto` | URL de todos los botones de compra. |
| `sastreria_numero_whatsapp` | Número del botón flotante. |
| `sastreria_mensaje_whatsapp` | Texto prellenado del mensaje. |
| `sastreria_mostrar_whatsapp` | Mostrar u ocultar el botón flotante. |
| `sastreria_mostrar_barra_compra` | Mostrar u ocultar la barra fija. |
| `sastreria_cargar_fuentes` | Cargar o no Fraunces e Inter desde Google Fonts. |
| `sastreria_landing_en_inicio` | Usar o no la landing como portada del sitio. |
| `sastreria_titulo_inicio` | Título del documento en la portada. |

## Shortcodes

```text
[sastreria_398]                 Landing completa (embebida).
[sastreria_398 embedded="no"]   Landing sin el estilo embebido.
[sastreria_boton texto="Comprar el pack" estilo="primary"]
[sastreria_whatsapp texto="¿Tienes dudas? Escríbenos"]
```

## Estructura

```text
sastreria-astra-child/
├─ style.css                    Cabecera del tema hijo
├─ functions.php                Carga de módulos
├─ front-page.php               Portada automática del sitio
├─ inc/
│  ├─ helpers.php               URL, WhatsApp, iconos y botones
│  ├─ enqueue.php               CSS, JS y fuentes
│  ├─ landing.php               Detección, body class y barra fija
│  ├─ whatsapp.php              Botón flotante
│  └─ shortcodes.php            Shortcodes
├─ template-parts/
│  └─ landing-398.php           Contenido completo de la landing
├─ page-landing-sastreria.php   Plantilla de página
└─ assets/
   ├─ css/global.css            Botón de WhatsApp
   ├─ css/sastreria.css         Estilos de la landing
   ├─ js/sastreria.js           Barra de compra
   └─ img/                      Diagramas de patrón en SVG
```

## Notas

- Los botones usan la URL de la ficha; no hay precios ni lógica de carrito.
- La barra fija solo aparece en pantallas de hasta 860 px.
- El botón de WhatsApp se muestra en todo el sitio; se puede limitar con el
  filtro `sastreria_mostrar_whatsapp`.
- La lista larga de nombres de diseños se retiró de la landing para acortarla; los conteos siguen en “Contenido exacto”.

## Vista previa

En la carpeta `tema` (junto al ZIP) hay un archivo `preview/index.html` que
abre la landing sin necesidad de instalar WordPress. Sirve para revisar el
diseño antes de subir el tema.

## Créditos

- Tema padre: [Astra](https://wpastra.com/).
- Diagramas SVG: elaboración propia para Sastreria.xyz.
