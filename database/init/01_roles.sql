-- Tabla de roles
CREATE TABLE IF NOT EXISTS roles (
    id_rol SERIAL PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL UNIQUE,
    descripcion VARCHAR(150)
);

-- Roles iniciales 
INSERT INTO roles (nombre, descripcion)
VALUES
    ('administrador', 'Gestiona usuarios y todos los registros del sistema.'),
    ('tecnico', 'Gestiona dispositivos y asignaciones.'),
    ('medico', 'Realiza evaluaciones y registra diagnósticos.')
ON CONFLICT (nombre) DO NOTHING;
