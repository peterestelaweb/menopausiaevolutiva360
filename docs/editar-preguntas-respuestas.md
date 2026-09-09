# Cómo editar la información del asistente

El archivo que se modifica es **preguntas-respuestas.md**, en la raíz de este proyecto. Es texto, no una base de datos ni un panel de administración.

1. Abre el archivo y cambia la respuesta correspondiente. Cada pregunta empieza por `##` y debajo está su respuesta.
2. Añade preguntas con el mismo formato. Utiliza datos confirmados y conserva las incertidumbres que sigan vigentes.
3. Actualiza la fecha de revisión. No incluyas claves, datos personales ni conversaciones de visitantes: este archivo es público.
4. Publica el cambio mediante el despliegue habitual de la web. Guardarlo en el Mac no actualiza producción por sí solo. Puedes pedírselo a Codex.
5. Inicia una conversación nueva y comprueba una pregunta que hayas modificado.

PHP lee el archivo local del hosting en cada inicio y lo añade al systemPrompt enviado a Ultravox. No descarga contenido externo ni consulta DeepSeek o n8n. El corpus de Ultravox no se utiliza en esta versión. La voz Carolina-Spanish, el modelo y los límites de sesión permanecen iguales.

La base orienta respuestas habladas y reformuladas; no obliga a recitar literalmente el documento. Las sesiones ya iniciadas conservan la información que recibieron al crearse. Si falta el archivo, está vacío o supera 30.000 bytes, se rechaza el inicio: no se mantiene silenciosamente un resumen antiguo.

Las reglas de comportamiento se mantienen separadas en voz-conocimiento.php. No hace falta editar PHP para cambiar precios, fechas o respuestas. La separación no instala otro proveedor ni otro servicio facturado. El contenido sigue formando parte del contexto de cada sesión; no implica entrenamiento de un modelo ni garantiza todas sus respuestas.

Fuente inicial: contenido publicado en index.html y estado confirmado por Mayka. La comunidad no se presenta como abierta, conforme a su decisión de aparcar Skool. No se han reactivado inscripciones, pagos, reservas ni mensajes.
