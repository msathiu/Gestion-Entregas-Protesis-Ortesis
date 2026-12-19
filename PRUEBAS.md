| 1. Límites `mb_strlen` + `maxlength` (cédula, nombre, apellido, condición, obs, disp.) | Mensaje amigable sin error PDO | Mensajes amigables en todos | OK |
| 2. Stock dispositivo (`-1`, `1.5`, `abc`, vacío) con `ctype_digit` | Rechazar con mensaje claro | Rechazados con mensaje claro | OK |
| 3. Devolución (`trg_asignacion_devolucion`): asignar, devolver y repetir | Sumar 1 solo al pasar a `'devuelto'` | Stock 3 -> 2 -> 3 -> 3 | OK |
| 4. Cookie de sesión (`HttpOnly`, `SameSite=Lax`) en `config/db.php` | Presente en `Set-Cookie` | `HttpOnly; SameSite=Lax` verificado | OK |
| 5. BD detenida (`docker stop protesis_postgres`) en `login.php` e `index.php` | Mensaje genérico sin trazas | `"Error de conexión con la base de datos."` | OK |
