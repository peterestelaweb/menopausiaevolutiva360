# Comparativa · web actual v1 frente a Menopausia Evolutiva 360 v2

**Revisión:** 19 de agosto de 2026  
**Producción comprobada:** `https://menopausiaevolutiva360.com/`  
**Rama de trabajo:** `feat/menopausia-evolutiva-360-cohorte`  
**Decisión de despliegue:** ninguna. `main` y la web pública permanecen sin cambios.

## Veredicto

La v1 es una buena página editorial y de validación: comunica sensibilidad, rigor y límites sanitarios. No es todavía una página de lanzamiento de Menopausia Evolutiva 360 porque no puede explicar ni convertir la propuesta concreta de cohorte de nueve meses.

La v2 debe ser una landing nueva —no un añadido de secciones a la v1—, pero debe conservar tres activos de la v1: tono adulto y no dramático, fotografía real de Mayka y claridad sobre lo que el programa no es.

## Comprobaciones objetivas

| Comprobación | Resultado | Implicación |
| --- | --- | --- |
| Home HTTPS frente a `main/index.html` | Mismo SHA-256 en esta revisión. | La web publicada coincide exactamente con v1 y no hay cambios accidentales. |
| Workflow de despliegue | Solo responde a `push` en `main` o ejecución manual. | La rama v2 no activa FTP/producción. |
| HTTP | Responde `200 OK`; no redirige a HTTPS. | Requiere configuración de redirección antes del lanzamiento. |
| HTTPS | Responde correctamente. | Mantener canonical HTTPS y comprobar certificado tras despliegue. |
| Datos personales | No hay formulario ni captación activa. | No hay transmisión de datos; la v2 debe conservar este principio hasta configurar proveedor y privacidad. |

## Qué hace bien la v1 y debe permanecer

| Activo v1 | Evidencia actual | Decisión para v2 |
| --- | --- | --- |
| Tono | «Información clara, hábitos posibles y acompañamiento humano». | Conservar el lenguaje sencillo y no catastrofista. |
| Límite sanitario | Declara que no diagnostica, trata ni sustituye una consulta. | Elevarlo a un bloque visible con criterios de derivación y no esconderlo en el pie. |
| Fuente y contexto | Enlaza Ministerio de Sanidad y OMS. | Mantener una biblioteca de fuentes y revisar cualquier claim nuevo. |
| Inclusión de experiencias diversas | Evita convertir la etapa en una lista cerrada de síntomas. | Mantenerlo, sin pedir síntomas para entrar. |
| Fotografía real | Imagen de Mayka y crédito visible. | Usarla como señal de presencia humana, no como prueba de resultado. |
| Accesibilidad inicial | Salto a contenido, navegación móvil, tabs con teclado, reducción de movimiento. | Reutilizar o superar estos patrones en la v2. |

## Brechas respecto al programa acordado

| Necesidad v2 | Estado en v1 | Implementación requerida en rama v2 | Riesgo si se deja igual |
| --- | --- | --- | --- |
| Propuesta de cohorte | Solo «educación y acompañamiento» genérico. | Explicar la cohorte fundadora, objetivo y resultado de aprendizaje realista. | No se entiende qué se compra ni para quién. |
| Audiencia | No se especifica. | 12–15 mujeres residentes en España, de 43–60 años, con lenguaje inclusivo y no clínico. | Captación indefinida y expectativas incompatibles. |
| Duración y cadencia | No existe. | Nueve meses; directo semanal, experta acreditada mensual, comunidad moderada y biblioteca grabada. | No se justifica el valor de 900 EUR. |
| Contenido | Cuatro facetas editoriales. | Itinerario con temas, objetivos, formato y límites de cada etapa. | Parece un blog, no un programa. |
| Expertas | No existen personas ni roles. | Roles y criterios de acreditación; no poner nombres hasta confirmación contractual. | Riesgo de atribuir una colaboración inexistente. |
| Precio | No aparece. | 900 EUR, pago único, qué incluye y qué no incluye. | No permite decidir ni filtrar interés real. |
| Micronutrición | No aparece. | Educación alimentaria/micronutrición basada en evidencia; complementos opcionales, fuera de admisión y sin promesa terapéutica. | Riesgo de confusión con venta o prescripción. |
| Bienestar emocional | «Acompañamiento» sin formato. | Psicoeducación y bienestar emocional grupal; no terapia ni apoyo psicológico clínico individual. | Puede inducir expectativa de atención clínica. |
| Recorrido de conversión | CTA lleva a contenido interno. | Reto de Instagram → masterclass → solicitud mínima → aceptación humana → pago externo → alta manual en Skool privado. | No hay siguiente paso ni trazabilidad operativa. |
| Solicitud | No hay formulario. | Formulario no sanitario: nombre, email, localidad/zona si es necesaria, disponibilidad, condiciones y marketing separado. | Si se improvisa, puede pedir datos de salud innecesarios. |
| Legal y privacidad | No hay condiciones, privacidad ni aviso legal final. | Páginas finalizadas tras identificar responsable, proveedores, conservación, derechos, cobro y comunidad. | No puede activarse checkout ni captación. |
| Comunidad y derivación | Hay nota sanitaria breve. | Código de convivencia, moderación, canal de reporte y protocolo de derivación/112. | Riesgo humano y de alcance profesional. |
| Canonical y HTTP→HTTPS | No hay canonical y HTTP devuelve 200. | Canonical `https://menopausiaevolutiva360.com/` y regla de redirección en servidor. | Duplicación, menor consistencia y seguridad percibida. |
| Estado de marca | Se muestran «Identidad provisional», «Marca provisional» y «maqueta». | Retirarlas solo cuando se cierre la validación de marca y los datos legales. | Quitarlas antes daría una falsa apariencia de lanzamiento listo. |

## Arquitectura recomendada para la v2

1. Hero: propuesta, cohorte fundadora, nueve meses y CTA a la masterclass.
2. Encaje: «para quién es / para quién no es» y límites de atención.
3. Método: educación, hábitos, micronutrición con criterio, bienestar emocional y comunidad.
4. Experiencia: ritmo semanal, expertas mensuales, biblioteca y moderación.
5. Itinerario: reto → masterclass → solicitud → pago externo → Skool privado.
6. Calendario: tres tramos de tres meses con objetivos de aprendizaje, no promesas de salud.
7. Precio: 900 EUR, pago único, incluido/no incluido y límite de plazas.
8. Expertas: roles, proceso de verificación y nombres solo confirmados.
9. Preguntas frecuentes: seguridad, ausencia de consejo clínico, privacidad, suplementos y acceso.
10. Solicitud de plaza: solo campos mínimos; nunca salud.
11. Pie: privacidad, condiciones, código de comunidad, derivación y aviso legal finalizados antes de activar el formulario.

## Claims: decisión de copy

| Mensaje | Decisión | Redacción segura |
| --- | --- | --- |
| «Apoyo psicológico» | Reformular. | «Espacios grupales de bienestar emocional y psicoeducación; no psicoterapia ni atención individual». |
| «Micronutrición ortomolecular» | Reformular y acotar. | «Educación sobre alimentación y micronutrición basada en evidencia». |
| «Mejorar/reducir síntomas» | No usar como promesa del programa. | «Comprender la etapa, preparar preguntas y explorar hábitos realistas». |
| «Complementos» | Solo con una política independiente. | «No son necesarios para entrar, no se venden dentro de la cohorte y cualquier revisión se realiza por separado». |
| «Transformar tu menopausia» | Evitar como resultado garantizado. | «Un espacio para comprender y transitar esta etapa con más contexto y compañía». |

## Recomendación de migración

Mantener `archive/v1-editorial` como respaldo. Construir, revisar localmente y abrir pull request de la v2 en la rama actual. Solo tras aprobar contenido, identidad, documentos legales, proveedores y QA se fusionará a `main`.

En el momento de publicar, verificar obligatoriamente el commit en `deploy-marker.txt`, el contenido esperado de la home, la respuesta HTTPS y la redirección HTTP→HTTPS. Una ejecución verde de FTP no basta para dar el cambio por publicado.

## Punto pendiente que bloquea el diseño

La dirección visual propuesta sigue pendiente de confirmación explícita: editorial cálida y sobria; marfil, arcilla, granate y amarillo solar; horizonte/sol y fotografía real de Mayka como apoyo; sin estética clínica ni de venta de suplementos. La aprobación es necesaria antes de construir el hero y la landing completos.
