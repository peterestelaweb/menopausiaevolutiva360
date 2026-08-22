# Activación de FTP cautivo · Menopausia Evolutiva 360

**Estado:** preparado en la rama `feat/menopausia-evolutiva-360-cohorte`; no activado y sin despliegue ejecutado.

Este procedimiento conecta GitHub Actions con la raíz pública de `menopausiaevolutiva360.com` mediante FTPS explícito. La configuración se activa al guardar los secretos de producción; el despliegue solo se ejecuta al actualizar `main` o al lanzar manualmente el workflow.

## Regla de raíz pública

Primero, en cPanel/BanaHosting crea o revisa una cuenta FTP **cautiva** cuya carpeta inicial sea exactamente el document root público de `menopausiaevolutiva360.com`.

Con una cuenta cautiva correcta, el valor de GitHub debe ser:

```text
FTP_SERVER_DIR=/
```

No usar una ruta `/home/...`, no añadir el usuario de cPanel ni crear una subcarpeta con el nombre de la cuenta. Si cPanel muestra una carpeta inicial distinta, detenerse y corregir la cuenta antes de guardar los secretos: subir a una raíz equivocada puede dejar el deploy verde sin cambiar la web visible.

## Secretos de GitHub que hay que crear

En `peterestelaweb/menopausiaevolutiva360` abre **Settings → Environments → production → Environment secrets** y añade estos cinco secretos. No se guardan en el repositorio ni se comparten por correo o chat.

| Secreto | Valor |
| --- | --- |
| `FTP_SERVER` | Host FTP indicado por BanaHosting/cPanel, sin `https://`. |
| `FTP_USERNAME` | Usuario de la cuenta FTP cautiva. |
| `FTP_PASSWORD` | Contraseña de esa cuenta. |
| `FTP_PORT` | `21` para FTPS explícito, salvo que BanaHosting indique otro. |
| `FTP_SERVER_DIR` | `/` tras confirmar que la cuenta empieza en la raíz pública. |

El workflow valida que los cinco existen y rechaza una ruta distinta de `/`. Así no puede publicar accidentalmente en una carpeta anidada.

## Qué queda preparado en el workflow

- Se usa `SamKirkland/FTP-Deploy-Action@v4.3.5` con protocolo `ftps`.
- Se genera `deploy-marker.txt` con commit, ejecución y hora.
- La comprobación toma el identificador esperado de `index.html`, de modo que valida la versión publicada y no un texto fijo de la v1.
- Se comprueba la raíz de hosting, el marcador, la home, HTTPS y la redirección HTTP → HTTPS.
- No se suben `docs/`, `references/`, configuraciones de agentes ni el mockup interno.

## Orden seguro de activación

1. Confirmar en cPanel que la cuenta FTP es cautiva y que su carpeta inicial es el document root del dominio.
2. Guardar los cinco secretos en el entorno `production` de GitHub.
3. No ejecutar todavía `workflow_dispatch`: desde `main` publicaría la v1 actual. La PR #1 sigue en borrador y `main` no ha cambiado.
4. Tras revisar y aprobar la PR #1, fusionarla en `main`. Ese push iniciará el despliegue.
5. No dar por terminado el cambio hasta comprobar que `https://menopausiaevolutiva360.com/deploy-marker.txt` contiene el commit de `main`, que la home contiene el identificador de la v2 y que HTTP redirige a HTTPS.

## Si falla la primera publicación

- Marcador 404, HTML antiguo o fecha antigua: comprobar la carpeta inicial de la cuenta y `FTP_SERVER_DIR=/`; no asumir que una ejecución verde publicó en el document root.
- `Home directory not available`: la carpeta inicial de la cuenta FTP no existe o se creó de forma incorrecta en cPanel.
- Error de conexión: contrastar host, usuario, puerto 21 y FTPS explícito con BanaHosting; no cambiar a FTP plano sin confirmación del proveedor.
