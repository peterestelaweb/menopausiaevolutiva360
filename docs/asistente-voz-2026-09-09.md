# Asistente de voz web — 9 septiembre 2026

Integración autorizada por Mayka en menopausiaevolutiva360.com (el enlace recibido contenía la errata menoapausia).

Botón integrado en la columna de texto de la cabecera, apertura voluntaria, permiso de micrófono, estado de conexión, últimas dos intervenciones y fin de sesión. SDK Ultravox 0.6.0 empaquetado localmente; carga diferida al iniciar. Conserva estilos de la web. El asistente se identifica como IA y usa únicamente la propuesta publicada, indicando que fechas, plazas y comunidad están pendientes. No se reactiva Skool. Sin llamadas telefónicas, reservas, cobros ni automatismos n8n en esta primera versión.

Backend PHP con clave en GitHub Secret ULTRAVOX_API_KEY. El workflow crea voice-secret.php solo al desplegar; gitignore y denegación HTTP por .htaccess. La clave procede de la credencial Ultravox existente, validada por API sin mostrarla. No se guarda en el repositorio ni en JavaScript.

Piloto: máximo 120 segundos por sesión, 20 inicios diarios globales y 6 por conexión/hora. Contadores bajo bloqueo fuera de la raíz pública, conservadores incluso si falla el proveedor. Token de sesión y validación de origen. Son límites de la web, no límites globales de facturación de la cuenta. Recording desactivado; no se afirma que Ultravox no conserve transcripciones. El panel informa del envío de voz a Ultravox y enlaza su privacidad.

Verificación: PHP y JS sin errores de sintaxis; panel, foco, cierre Escape y ancho comprobados en Chrome a 1440 y 390 px; detector Impeccable sin hallazgos en widget; npm audit sin vulnerabilidades. Sin clave devuelve 503. El formulario existente no se modifica.

Construcción SDK: npm ci --prefix docs/voice-build; docs/voice-build/node_modules/.bin/esbuild docs/voice-build/node_modules/ultravox-client/dist/esm/index.js --bundle --minify --format=esm --outfile=assets/ultravox-sdk.js.

Publicación inicial verificada: commit 90177eb, ejecución 34316232818 correcta, marcador y botón públicos, archivo privado HTTP 403. Creación real de sesión aceptada. Chrome con micrófono simulado conectó por WebRTC, recibió estado speaking y la transcripción del saludo, y terminó con el botón. No se declara comprobada la calidad del audio de micrófono humano. Tres inicios de pruebas consumidos; límite por conexión elevado a seis para permitir a Mayka probar inmediatamente, manteniendo el máximo global de veinte.

## Posición corregida a petición de Mayka
Botón y panel dentro de hero-copy, en flujo normal: a la izquierda de la foto en escritorio y antes de ella en móvil. Sin superposición con hero-portrait comprobada con panel abierto y cerrado a 1440, 768 y 390 px.
