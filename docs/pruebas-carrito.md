# Registro de pruebas del carrito - Pantalla 8

**Fecha:** 15 de diciembre de 2026  
**Entorno:** WordPress local con WooCommerce.  
**Configuración temporal de la prueba:** carrito clásico y umbral del plugin en 50 €.

Se utilizó un único producto de prueba («Novela») y se ajustó temporalmente su precio para generar los subtotales indicados.

| Caso | Resultado observado | Estado |
|---|---|---|
| 49,99 € | «¡El envío gratis está cerca! Te faltan 0,01 € para conseguirlo.» | Correcto |
| 50,00 € | «¡Has alcanzado el envío gratis! Tu pedido ya puede continuar sin gastos de envío.» | Correcto; el límite se incluye |
| 50,01 € | Se mostró el mensaje de objetivo alcanzado. | Correcto; no se mostró diferencia negativa |
| Carrito vacío | WooCommerce mostró «Tu carrito está vacío.» y el aviso personalizado no apareció. | Correcto |
| Plugin personalizado desactivado | El carrito conservó su funcionamiento, pero el aviso personalizado dejó de aparecer. | Correcto |

## Comprobaciones y restauración

El aviso apareció con el plugin activo en los tres importes, así que el gancho de WooCommerce que muestra el aviso funcionó durante la prueba. No fue necesario cambiar el gancho ni investigar errores en el registro.

Después de las pruebas se volvió a activar el plugin personalizado, se restauró el umbral anterior de 60 €, el precio del producto «Novela» volvió a 12,00 € y se dejó el carrito vacío.

## Alcance

Los cinco casos solicitados en el reto quedaron comprobados. No se repitió la batería con el umbral de 60 € ni se instaló el ZIP en otro entorno; esas actividades no forman parte de esta ronda. El registro recoge observaciones de pantalla, sin capturas adjuntas.
