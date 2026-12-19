-- Lógica en base de datos: Trigger de stock y Procedimiento de asignación


-- Función trigger que valida y descuenta el stock antes de insertar una asignación
CREATE OR REPLACE FUNCTION fn_validar_stock()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
DECLARE
    v_stock INT;
BEGIN
    SELECT stock INTO v_stock
    FROM dispositivos
    WHERE id_dispositivo = NEW.id_dispositivo
    FOR UPDATE;

    IF v_stock IS NULL OR v_stock <= 0 THEN
        RAISE EXCEPTION 'Sin stock';
    END IF;

    UPDATE dispositivos
    SET stock = stock - 1
    WHERE id_dispositivo = NEW.id_dispositivo;

    RETURN NEW;
END;
$$;

-- Trigger BEFORE INSERT sobre asignaciones
DROP TRIGGER IF EXISTS trg_asignacion_stock ON asignaciones;
CREATE TRIGGER trg_asignacion_stock
BEFORE INSERT ON asignaciones
FOR EACH ROW
EXECUTE FUNCTION fn_validar_stock();

-- Función trigger que repone el stock al cambiar el estado a 'devuelto' 
CREATE OR REPLACE FUNCTION fn_devolver_stock()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    IF NEW.estado = 'devuelto' AND OLD.estado <> 'devuelto' THEN
        UPDATE dispositivos
        SET stock = stock + 1
        WHERE id_dispositivo = NEW.id_dispositivo;
    END IF;
    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_asignacion_devolucion ON asignaciones;
CREATE TRIGGER trg_asignacion_devolucion
AFTER UPDATE ON asignaciones
FOR EACH ROW
EXECUTE FUNCTION fn_devolver_stock();

--  Procedimiento almacenado para registrar una asignación 
CREATE OR REPLACE PROCEDURE sp_asignar_dispositivo(
    p_paciente INT,
    p_dispositivo INT,
    p_usuario INT,
    p_obs VARCHAR DEFAULT NULL
)
LANGUAGE plpgsql
AS $$
BEGIN
    INSERT INTO asignaciones (id_paciente, id_dispositivo, id_usuario, observaciones)
    VALUES (p_paciente, p_dispositivo, p_usuario, p_obs);
END;
$$;
