
-- Roles y usuarios de base de datos


DO $$
BEGIN
    -- Roles de grupo (sin LOGIN)
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'rol_admin') THEN
        CREATE ROLE rol_admin NOLOGIN;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'rol_tecnico') THEN
        CREATE ROLE rol_tecnico NOLOGIN;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'rol_medico') THEN
        CREATE ROLE rol_medico NOLOGIN;
    END IF;

    -- Usuarios de conexión (con LOGIN) asignados a su rol
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'usr_admin') THEN
        CREATE USER usr_admin WITH PASSWORD 'Admin123' IN ROLE rol_admin;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'usr_tecnico') THEN
        CREATE USER usr_tecnico WITH PASSWORD 'Tecnico123' IN ROLE rol_tecnico;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'usr_medico') THEN
        CREATE USER usr_medico WITH PASSWORD 'Medico123' IN ROLE rol_medico;
    END IF;
END
$$;

-- Permiso básico de uso del esquema public
GRANT USAGE ON SCHEMA public TO rol_admin, rol_tecnico, rol_medico;

-- Permisos para rol_admin: acceso total sobre todas las tablas, secuencias y rutinas
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO rol_admin;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO rol_admin;
GRANT EXECUTE ON ALL FUNCTIONS IN SCHEMA public TO rol_admin;
GRANT EXECUTE ON ALL PROCEDURES IN SCHEMA public TO rol_admin;

-- Permisos para rol_tecnico
GRANT SELECT ON pacientes, dispositivos TO rol_tecnico;
GRANT UPDATE ON dispositivos TO rol_tecnico;
GRANT SELECT, INSERT, UPDATE ON asignaciones TO rol_tecnico;
GRANT USAGE ON ALL SEQUENCES IN SCHEMA public TO rol_tecnico;
REVOKE ALL ON PROCEDURE sp_asignar_dispositivo(INT, INT, INT, VARCHAR) FROM PUBLIC;
GRANT EXECUTE ON PROCEDURE sp_asignar_dispositivo(INT, INT, INT, VARCHAR) TO rol_tecnico;

-- Permisos para rol_medico: solo lectura en pacientes, catálogos y vistas, sin escritura
GRANT SELECT ON pacientes, condiciones, estilos_vida, v_asignaciones_detalle, v_stock_bajo TO rol_medico;

-- Permisos de lectura sobre catálogos para rol_tecnico (sin escritura)
GRANT SELECT ON condiciones, estilos_vida TO rol_tecnico;
GRANT SELECT ON SEQUENCE condiciones_id_condicion_seq, estilos_vida_id_estilo_seq TO rol_medico, rol_tecnico;
