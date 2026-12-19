-- Tabla de dispositivos (prótesis y órtesis)
CREATE TABLE IF NOT EXISTS dispositivos (
    id_dispositivo SERIAL PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    tipo VARCHAR(10) NOT NULL CHECK (tipo IN ('protesis', 'ortesis')),
    zona_corporal VARCHAR(30) NOT NULL,
    material VARCHAR(40),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    fecha_vencimiento DATE NOT NULL
);
