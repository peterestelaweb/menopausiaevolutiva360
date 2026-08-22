# Menopausia Evolutiva 360 · cumplimiento y checklist de lanzamiento

**Estado:** borrador operativo para completar antes de activar formulario, cobro o comunidad.  
**No es asesoramiento jurídico ni sanitario.** Debe revisarlo una persona profesional competente antes de publicar o contratar.

## Decisiones incorporadas a la v2

- Programa grupal de educación, hábitos, bienestar emocional y psicoeducación; no consulta, diagnóstico, tratamiento ni psicoterapia individual.
- Solicitud mínima: nombre, correo, zona/localidad opcional, disponibilidad y aceptación de condiciones. No hay campos de diagnósticos, síntomas, analíticas, tratamientos ni medicación.
- Formulario de esta rama: demostrativo y sin envío. No transmite ni conserva datos.
- Pago: posterior a la aceptación de plaza y por proveedor externo pendiente de seleccionar/configurar.
- Acceso: alta manual a un Skool privado, después del pago confirmado.
- Micronutrición: educación alimentaria; cualquier complemento es opcional, se revisa fuera de la cohorte, sin comisión no declarada y sin promesa terapéutica.

## Bloqueadores antes de producción

| Elemento | Dato/acción pendiente | Responsable |
| --- | --- | --- |
| Identidad legal | Titular (persona o sociedad), NIF, domicilio, correo de contacto y, si corresponde, datos registrales. | Dirección / asesoría |
| Nombre | Búsqueda de disponibilidad y decisión registral de «Menopausia Evolutiva 360». | Dirección / propiedad industrial |
| Expertas | Nombre, titulación verificable, colegiación si aplica, alcance, contrato, retribución y conflictos de interés. | Dirección |
| Política de privacidad | Finalidades, base jurídica, conservación, derechos, DPO si aplica, destinatarios/proveedores y transferencias. | Asesoría privacidad |
| Formulario | Proveedor, acuerdo de encargo/DPA, ubicación de datos, doble opt-in si se activa marketing y prueba sin datos reales. | Operaciones / privacidad |
| Checkout | Proveedor, condiciones, impuestos, factura, desistimiento/cancelación, confirmación de compra y circuito de incidencias. | Dirección / asesoría |
| Skool | Comunidad privada creada, rol de moderación, configuración de privacidad, alta/baja manual y política de conservación. | Operaciones |
| Comunicación | Revisión de todos los claims y de cualquier publicación, enlace o afiliación de complementos. | Dirección / revisión experta |
| Cookies | Inventario de cookies y consentimiento cuando se añadan analítica, píxeles o servicios no esenciales. | Web / privacidad |

## Documentos de la web

La rama incorpora borradores de condiciones, privacidad, código de comunidad y criterios de derivación. No se deben considerar vigentes ni enlazar en una campaña hasta sustituir los marcadores de identidad y que hayan sido revisados.

La [LSSI-CE](https://boe.es/buscar/act.php?id=BOE-A-2002-13758) exige información accesible del prestador y contempla información previa para contratación electrónica. Para correos comerciales, la misma norma requiere autorización previa, salvo excepciones limitadas. El RGPD se aplica al tratamiento de datos personales; la información de salud tiene protección reforzada. Consultar las [guías de la AEPD](https://www.aepd.es/guias-y-herramientas/guias) y asesoría especializada para la configuración concreta.

## Reglas de contenido sanitario

### Permitido con fuente y contexto

- Explicar de forma general que la perimenopausia y menopausia son etapas vitales y que pueden vivirse de forma diversa.
- Educar sobre alimentación, fuerza, descanso, autocuidado, relaciones y bienestar emocional, sin convertirlo en pauta individual.
- Invitar a consultar con profesionales sanitarios para decisiones clínicas o síntomas preocupantes.

### Reformular o no publicar

- Cualquier resultado garantizado («elimina», «reverte», «equilibra», «cura», «previene»).
- Recomendaciones de dosis, suplementos, pruebas, fármacos o retirada de tratamientos.
- Diagnósticos, interpretación de analíticas o selección de participantes por condición de salud.
- «Apoyo psicológico» si puede entenderse como servicio clínico. Usar «bienestar emocional y psicoeducación grupal» y sus límites.

Los complementos alimenticios no pueden anunciarse como preventivos, terapéuticos o curativos. Revisar cada mención comercial contra la información de [AESAN](https://www.aesan.gob.es/AECOSAN/web/para_el_consumidor/ampliacion/complementos_alimenticios.htm) y su [buscador de declaraciones autorizadas](https://www.aesan.gob.es/AECOSAN/web/seguridad_alimentaria/detalle/buscador_declaraciones.htm).

## Protocolo de derivación para facilitación y moderación

1. No evaluar, diagnosticar ni responder con recomendaciones clínicas individualizadas.
2. Acoger de forma breve, recordar el límite del grupo y orientar a la red sanitaria, profesional correspondiente o urgencias según proceda.
3. Si hay peligro inmediato, ideas de autolesión, violencia o inseguridad, pedir que contacte con emergencias/112 o con los recursos de urgencia disponibles; no gestionar una crisis desde el chat.
4. Si aparece sangrado intenso o inesperado, dolor fuerte, dolor torácico, falta de aire, síntomas neurológicos nuevos, reacción adversa o una duda sobre medicación, recomendar valoración sanitaria o urgente según la gravedad y no debatirlo en el grupo.
5. Registrar solo lo imprescindible para gestionar la moderación, sin historiales clínicos. Escalar al responsable designado y revisar si procede pausar o retirar una publicación.

## Pruebas antes de abrir inscripciones

- [ ] Navegación con teclado, foco visible, contraste, zoom al 200 %, encabezados, enlaces y etiquetas de formulario.
- [ ] Móvil en iOS/Android y navegador de escritorio; menú y CTA accesibles sin tapar contenido.
- [ ] Formulario con datos ficticios: no se envía ni registra nada hasta terminar su configuración de privacidad.
- [ ] Enlaces de condiciones, privacidad, código y derivación revisados con datos finales.
- [ ] Copy revisado por la skill `menopausia-evolutiva-360` y una persona profesional competente si contiene información sanitaria.
- [ ] Checkout: importe de 900 EUR, impuestos, condiciones, confirmación y cancelación visibles antes de pagar.
- [ ] Onboarding: lista de alta manual, mensaje de bienvenida, código de comunidad, moderación y acceso probado en Skool.
- [ ] Dominio: HTTP redirige a `https://menopausiaevolutiva360.com/`, canonical HTTPS, certificado válido y sin contenido mixto.
- [ ] Tras despliegue: verificar `deploy-marker.txt` con el commit, HTML esperado en la home y respuesta HTTPS antes de anunciar el cambio.
