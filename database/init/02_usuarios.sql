-- Tabla de usuarios 
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario SERIAL PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    id_rol INT NOT NULL REFERENCES roles(id_rol),
    activo BOOLEAN NOT NULL DEFAULT TRUE
);

-- Inserción de usuarios iniciales 
INSERT INTO usuarios (nombre, email, password_hash, id_rol, activo)
VALUES
    (
        'Administrador General',
        'admin@protesis.local',
        '$2y$10$KOw78w7HH.XuJsl55G7ClePdE8c28t0SVI.uZO6nX4eCuui.Denpe',
        (SELECT id_rol FROM roles WHERE nombre = 'administrador'),
        TRUE
    ),
    (
        'Técnico Ortopédico',
        'tecnico@protesis.local',
        '$2y$10$/inluccQcxvnpMsf2TQN8eQjbYAl4vGslFNEqzVSghDFAWlN0dRFy',
        (SELECT id_rol FROM roles WHERE nombre = 'tecnico'),
        TRUE
    ),
    (
        'Médico Evaluador',
        'medico@protesis.local',
        '$2y$10$.1n2oGI9yH1Kr1IDHLJOK.Ojow.mLWETC/Q8RhrapaKlyHXIxprMm',
        (SELECT id_rol FROM roles WHERE nombre = 'medico'),
        TRUE
    )
ON CONFLICT (email) DO NOTHING;
