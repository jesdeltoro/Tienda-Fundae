# Tienda FUNDAE

Plugin educativo para WordPress y WooCommerce desarrollado como proyecto personal durante el curso de FUNDAE. No es un plugin oficial de FUNDAE ni cuenta con su aval.

## Aviso de envío gratis personalizado

El plugin muestra un aviso en el carrito clásico que indica cuánto falta para alcanzar el importe mínimo o confirma que ya se ha alcanzado. El umbral inicial está configurado en 60 € y puede cambiarse desde **Ajustes → Aviso de envío gratis**.

### Instalación

1. Copia la carpeta `aviso-envio-gratis-personalizado` en `wp-content/plugins/`.
2. Activa **Aviso de envío gratis - Personalizado** en el panel de WordPress.
3. Configura el umbral en **Ajustes → Aviso de envío gratis**.
4. Comprueba el mensaje en la página del carrito clásico de WooCommerce.

Requiere WordPress y WooCommerce. Este proyecto se ha preparado para aprendizaje y pruebas en un entorno local.

## Estructura

- `aviso-envio-gratis-personalizado/aviso-envio-gratis-personalizado.php`: lógica y ajustes del plugin.
- `aviso-envio-gratis-personalizado/assets/css/aviso-envio-gratis.css`: estilos del aviso.
- `aviso-envio-gratis-personalizado/uninstall.php`: elimina el ajuste guardado al desinstalar.
- `docs/pruebas-carrito.md`: registro del reto de verificación del carrito.

## Licencia

El código se distribuye bajo la licencia **GNU GPL versión 2 o, a elección, cualquier versión posterior**. Consulta el archivo `LICENSE`.

## Estado de verificación

Se verificaron los subtotales de 49,99 €, 50,00 € y 50,01 €, el carrito vacío y el comportamiento con el plugin desactivado. Los resultados detallados están en `docs/pruebas-carrito.md`.
