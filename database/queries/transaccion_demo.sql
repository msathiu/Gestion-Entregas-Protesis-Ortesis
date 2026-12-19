
-- Estado inicial antes de la prueba
SELECT id_dispositivo, nombre, stock
FROM dispositivos
WHERE id_dispositivo = 10;

-- Transacción con ROLLBACK
START TRANSACTION;
CALL sp_asignar_dispositivo(1, 10, 2, 'Prueba temporal con ROLLBACK');

-- Stock descontado dentro de la transacción (visible solo en esta sesión)
SELECT id_dispositivo, nombre, stock
FROM dispositivos
WHERE id_dispositivo = 10;

ROLLBACK;

-- Stock restaurado tras el ROLLBACK (sin registro en asignaciones)
SELECT id_dispositivo, nombre, stock
FROM dispositivos
WHERE id_dispositivo = 10;

-- Transacción con COMMIT
START TRANSACTION;
CALL sp_asignar_dispositivo(1, 10, 2, 'Asignación confirmada con COMMIT');

-- Stock descontado dentro de la transacción
SELECT id_dispositivo, nombre, stock
FROM dispositivos
WHERE id_dispositivo = 10;

COMMIT;

-- Stock definitivo después del COMMIT
SELECT id_dispositivo, nombre, stock
FROM dispositivos
WHERE id_dispositivo = 10;
