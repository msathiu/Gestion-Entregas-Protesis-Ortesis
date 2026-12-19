-- 1. Índices para acelerar búsquedas y uniones frecuentes
-- Índice sobre apellido para optimizar búsquedas de pacientes
CREATE INDEX IF NOT EXISTS idx_pacientes_apellido ON pacientes (apellido);

-- Índice sobre la clave foránea id_paciente 
CREATE INDEX IF NOT EXISTS idx_asignaciones_paciente ON asignaciones (id_paciente);

-- Índice sobre la clave foránea id_dispositivo 
CREATE INDEX IF NOT EXISTS idx_asignaciones_dispositivo ON asignaciones (id_dispositivo);

-- 2. Función para calcular la edad en años a partir de la fecha de nacimiento
CREATE OR REPLACE FUNCTION fn_edad(fecha DATE)
RETURNS INT
LANGUAGE plpgsql
AS $$
BEGIN
    RETURN EXTRACT(YEAR FROM AGE(CURRENT_DATE, fecha))::INT;
END;
$$;

-- 3. Vista de detalle completo de asignaciones
CREATE OR REPLACE VIEW v_asignaciones_detalle AS
SELECT
    a.id_asignacion,
    p.nombre || ' ' || p.apellido AS paciente,
    d.nombre AS dispositivo,
    d.tipo,
    u.nombre AS tecnico,
    a.fecha_asignacion AS fecha,
    a.estado
FROM asignaciones a
INNER JOIN pacientes p ON a.id_paciente = p.id_paciente
INNER JOIN dispositivos d ON a.id_dispositivo = d.id_dispositivo
INNER JOIN usuarios u ON a.id_usuario = u.id_usuario;

-- 4. Vista de dispositivos con stock crítico o agotado 
CREATE OR REPLACE VIEW v_stock_bajo AS
SELECT
    id_dispositivo,
    nombre,
    tipo,
    zona_corporal,
    stock
FROM dispositivos
WHERE stock <= 1;
