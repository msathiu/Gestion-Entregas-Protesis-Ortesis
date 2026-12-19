-- Tabla de asignaciones de dispositivos a pacientes 
CREATE TABLE IF NOT EXISTS asignaciones (
    id_asignacion SERIAL PRIMARY KEY,
    id_paciente INT NOT NULL REFERENCES pacientes(id_paciente),
    id_dispositivo INT NOT NULL REFERENCES dispositivos(id_dispositivo),
    id_usuario INT NOT NULL REFERENCES usuarios(id_usuario),
    fecha_asignacion DATE NOT NULL DEFAULT CURRENT_DATE,
    estado VARCHAR(15) NOT NULL DEFAULT 'asignado' CHECK (estado IN ('asignado', 'entregado', 'devuelto')),
    observaciones VARCHAR(200)
);
