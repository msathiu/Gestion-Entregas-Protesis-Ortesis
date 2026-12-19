| 1. Límites `mb_strlen` + `maxlength` (documento, nombre, apellido, obs, disp.) | Mensaje amigable sin error PDO | Mensajes amigables en todos | OK |
| 2. Stock dispositivo (`-1`, `1.5`, `abc`, vacío) con `ctype_digit` | Rechazar con mensaje claro | Rechazados con mensaje claro | OK |
| 3. Devolución (`trg_asignacion_devolucion`): asignar, devolver y repetir | Sumar 1 solo al pasar a `'devuelto'` | Stock 3 -> 2 -> 3 -> 3 | OK |
| 4. Cookie de sesión (`HttpOnly`, `SameSite=Lax`) en `config/db.php` | Presente en `Set-Cookie` | `HttpOnly; SameSite=Lax` verificado | OK |
| 5. BD detenida (`docker stop protesis_postgres`) en `login.php` e `index.php` | Mensaje genérico sin trazas | `"Error de conexión con la base de datos."` | OK |
| 6. Documento (`V`/`E`, 6-10 dígitos, `UNIQUE(tipo,doc)`) | Rechaza letras/tipo inválido/duplicado; permite `V` y `E` igual nº | Validado en BD y `paciente_form.php` | OK |
| 7. Selects manipulados (`id_condicion`, `id_estilo`, `prefijo`) y teléfono | Rechazar con mensaje amigable sin error PDO | Mensajes amigables en todos los casos | OK |
| 8. Dispositivo vencido y `fecha_vencimiento` pasada al crear | Oculto en select, `asignar.php` dice `'Dispositivo vencido'`; crear pasado rechazado | Ambos validados correctamente | OK |
| 9. `down -v` + re-ejecutar `01..09` sin `10_mejoras.sql` + permisos | Cero errores/duplicados; `usr_medico` solo SELECT; `usr_tecnico` sin escritura en catálogos | Verificado OK | OK |
| 10. Reportes (7 gráficos + 4 tablas + collapse), BD vacía, XSS y `php -l` | Carga 3 roles y BD vacía (`"Sin datos"`); XSS escapado; 16 PHP válidos | Todo verificado OK | OK |
| 11. Landing pública `GET /` sin sesión y botón `"Ir al panel"` con sesión | `200 OK` sin errores/SQL; cambia botón según sesión | Verificado OK | OK |
| 12. Login 3 roles -> `dashboard.php`; logout -> `index.php` y atrás bloqueado | Redirección correcta y rutas protegidas en `302` | Verificado en 3 roles OK | OK |
| 13. Anclas navbar, acordeón FAQ, `grep index.php`, `php -l` | Anclas/collapse presentes, 17/17 PHP válidos | Verificado OK | OK |
