=== Astra Child — Sastrería ===
Contributors: sastreria
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.10
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: custom-page-template, woocommerce, one-column

Tema hijo de Astra para Sastreria.xyz: landing del Mega Paquete de 398 patrones de costura en PDF y catálogo completo de los 73 diseños.

== Description ==

Incluye:

* Portada automática con hero oscuro, collage de bocetos y precio en la moneda del visitante.
* Sección "02 - Catálogo" con los 73 diseños, búsqueda, filtros por categoría y modal frente/espalda.
* Precio tomado del producto real de WooCommerce (SKU SAST-398-PDF) en COP para Colombia y USD para el resto del mundo.
* Botones "Comprar el Mega Paquete" con compra directa: añaden el producto al carrito y llevan al formulario de pago.
* Compatible con WooPayments Multi-Currency e IPCoin: neutraliza sus conversiones para evitar la doble conversión de precios (35.000 COP -> 0,00 USD).
* Motor de moneda por país en productos, carrito, pedido, envíos y cupones, con tasas automáticas (Yahoo, er-api, Google), caché y tasa manual.
* Menú de administración "Sastrería" para producto, monedas, tasas y estado de pasarelas.
* Menús de WordPress para la navegación principal, lateral móvil y pie.
* Botón flotante de WhatsApp y barra de compra fija en móvil.

== Installation ==

1. Instala el tema Astra.
2. Copia la carpeta astra-child-sastreria en wp-content/themes o sube el ZIP desde Apariencia > Temas > Añadir nuevo > Subir tema.
3. Activa "Astra Child — Sastrería".
4. Crea en WooCommerce el producto del Mega Paquete con SKU SAST-398-PDF y su precio; configura la moneda base COP.
5. Ajusta las monedas y tasas en el menú Sastrería del administrador.

== Changelog ==

= 1.0.10 =
* Catálogo: "Pajarita" se renombró a "Corbatín" (slug y carpeta de boceto `corbatin`).
* Sección 05 - Estructura: se ocultó el árbol de ejemplo de carpetas/PDF y las tres tarjetas informativas quedaron distribuidas en tres columnas (una columna en móvil/tablet).

= 1.0.9 =
* "Mascota de peluche" vuelve al catálogo con una ilustración propia de osito de peluche (SVG/PNG claro y oscuro, vista frente), original y sin usar la hoja de patrones. El catálogo vuelve a mostrar 73 diseños (Todas 73, Juguetes 4).

= 1.0.8 =
* Catálogo: se quitó el texto superpuesto "Frente / Espalda" (y "Frente") de las imágenes de las tarjetas. Los botones "Frente" y "Espalda" del modal se mantienen.

= 1.0.7 =
* Compatibilidad con el plugin IPCoin: se neutraliza su conversión de moneda (`ipcoin_should_convert` en falso) para evitar la doble conversión que mostraba `$ 0,00 USD` en la ficha y el checkout cuando IPCoin y el tema estaban activos a la vez.
* "Mascota de peluche" se oculta por completo del catálogo: se quitó su tarjeta y su texto; el catálogo muestra 72 diseños.

= 1.0.6 =
* Override de país solo para entornos locales de prueba: `?sastreria_pais=US` fuerza USD (cookie 2 h) y `?sastreria_pais=auto` vuelve a la detección normal. En producción no tiene efecto.

= 1.0.5 =
* Detección de país del navegador consultando todas las fuentes en paralelo y prefiriendo un resultado no doméstico (VPN/proxy) cuando el servidor no puede resolver el país.
* Registro de diagnóstico opcional (filtro `sastreria_geo_debug`, desactivado por defecto).

= 1.0.4 =
* Corregida la detección del país del navegador cuando bloqueadores de rastreadores (Opera, Brave, uBlock) bloquean algunas fuentes: se prioriza ipwho.is/geojs.io, se lee correctamente el código ISO-2 (`country_code`) y se evita que el checkout quede en COP fuera de Colombia.

= 1.0.3 =
* Se ocultó la imagen de "Mascota de peluche" en el catálogo; su ficha se mantiene sin imagen.

= 1.0.2 =
* Detección de país del navegador más resistente: más fuentes de geolocalización y revalidación al volver a la pestaña o cambiar de VPN, para que el checkout mantenga la moneda del visitante (USD fuera de Colombia).

= 1.0.1 =
* Corregido el precio $ 0,00 en países distintos de Colombia cuando WooPayments Multi-Currency está activo (doble conversión).
* Los botones "Comprar el Mega Paquete" añaden el producto y redirigen directamente al formulario de pago.

= 1.0.0 =
* Versión inicial: portada con collage de 9 bocetos, catálogo de 73 diseños con sus imágenes, moneda por país COP/USD, menú Sastrería y navegación móvil.
