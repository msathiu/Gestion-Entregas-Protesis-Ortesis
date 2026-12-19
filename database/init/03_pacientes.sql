-- Catálogo de condiciones médicas
CREATE TABLE IF NOT EXISTS condiciones (
    id_condicion SERIAL PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE
);

INSERT INTO condiciones (nombre)
VALUES
    ('Amputación transtibial'),
    ('Amputación transfemoral'),
    ('Amputación de brazo'),
    ('Amputación de mano'),
    ('Lesión de rodilla'),
    ('Escoliosis'),
    ('Pie caído'),
    ('Fractura compleja')
ON CONFLICT (nombre) DO NOTHING;

-- Catálogo de estilos de vida
CREATE TABLE IF NOT EXISTS estilos_vida (
    id_estilo SERIAL PRIMARY KEY,
    nombre VARCHAR(40) NOT NULL UNIQUE
);

INSERT INTO estilos_vida (nombre)
VALUES
    ('Sedentario'),
    ('Moderadamente activo'),
    ('Activo'),
    ('Deportista')
ON CONFLICT (nombre) DO NOTHING;

-- Tabla de pacientes en su forma final
CREATE TABLE IF NOT EXISTS pacientes (
    id_paciente SERIAL PRIMARY KEY,
    tipo_documento CHAR(1) NOT NULL DEFAULT 'V' CHECK (tipo_documento IN ('V', 'E')),
    documento VARCHAR(15) NOT NULL CHECK (documento ~ '^[0-9]{6,10}$'),
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    telefono VARCHAR(11) CHECK (telefono ~ '^04(12|14|16|22|24|26)[0-9]{7}$'),
    id_condicion INT NOT NULL REFERENCES condiciones(id_condicion),
    id_estilo INT NOT NULL REFERENCES estilos_vida(id_estilo),
    UNIQUE (tipo_documento, documento)
);
