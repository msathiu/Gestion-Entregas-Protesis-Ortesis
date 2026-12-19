
-- Muestra las asignaciones junto con el nombre del paciente y del dispositivo.
-- 
SELECT
    a.id_asignacion,
    p.nombre,
    p.apellido,
    d.nombre AS dispositivo,
    a.fecha_asignacion,
    a.estado
FROM asignaciones a
INNER JOIN pacientes p ON a.id_paciente = p.id_paciente
INNER JOIN dispositivos d ON a.id_dispositivo = d.id_dispositivo;

--  Lista todos los pacientes y la cantidad de dispositivos asignados (
SELECT
    p.id_paciente,
    p.nombre,
    p.apellido,
    COUNT(a.id_asignacion) AS total_dispositivos
FROM pacientes p
LEFT JOIN asignaciones a ON p.id_paciente = a.id_paciente
GROUP BY p.id_paciente, p.nombre, p.apellido
ORDER BY total_dispositivos ASC, p.id_paciente ASC;

--  Lista todos los dispositivos y el paciente asignado 
SELECT
    d.id_dispositivo,
    d.nombre AS dispositivo,
    d.tipo,
    p.nombre AS nombre_paciente,
    p.apellido AS apellido_paciente,
    a.estado
FROM asignaciones a
INNER JOIN pacientes p ON a.id_paciente = p.id_paciente
RIGHT JOIN dispositivos d ON a.id_dispositivo = d.id_dispositivo
ORDER BY d.id_dispositivo ASC;

-- Busca pacientes cuyo apellido comienza por 'M' o contiene 're'.

SELECT
    p.id_paciente,
    p.tipo_documento || '-' || p.documento AS documento,
    p.nombre,
    p.apellido,
    c.nombre AS condicion
FROM pacientes p
INNER JOIN condiciones c ON p.id_condicion = c.id_condicion
WHERE p.apellido LIKE 'M%'
   OR p.apellido LIKE '%re%';

-- Muestra los tipos de dispositivo que tienen más de 1 asignación.

SELECT
    d.tipo,
    COUNT(a.id_asignacion) AS total_asignaciones
FROM asignaciones a
INNER JOIN dispositivos d ON a.id_dispositivo = d.id_dispositivo
GROUP BY d.tipo
HAVING COUNT(a.id_asignacion) > 1;

--  Obtiene los pacientes que tienen más de una asignación registrada.

WITH conteo_asignaciones AS (
    SELECT
        p.id_paciente,
        p.nombre,
        p.apellido,
        COUNT(a.id_asignacion) AS total_asignaciones
    FROM pacientes p
    INNER JOIN asignaciones a ON p.id_paciente = a.id_paciente
    GROUP BY p.id_paciente, p.nombre, p.apellido
)
SELECT
    id_paciente,
    nombre,
    apellido,
    total_asignaciones
FROM conteo_asignaciones
WHERE total_asignaciones > 1;

-- Cuenta asignaciones no devueltas por tipo de dispositivo.

SELECT
    d.tipo,
    COUNT(a.id_asignacion) AS asignaciones_activas
FROM asignaciones a
INNER JOIN dispositivos d ON a.id_dispositivo = d.id_dispositivo
WHERE a.estado <> 'devuelto'
GROUP BY d.tipo
HAVING COUNT(a.id_asignacion) >= 1
ORDER BY asignaciones_activas DESC, d.tipo ASC
LIMIT 2;

-- Muestra los dispositivos que nunca han sido asignados a ningún paciente.

SELECT
    id_dispositivo,
    nombre,
    tipo,
    zona_corporal,
    stock
FROM dispositivos
WHERE id_dispositivo NOT IN (
    SELECT id_dispositivo
    FROM asignaciones
);
