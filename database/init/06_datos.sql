-- Datos iniciales de prueba 

-- 1. Pacientes 
INSERT INTO pacientes (cedula, nombre, apellido, fecha_nacimiento, telefono, condicion)
VALUES
    ('V-12660419', 'Carlos', 'Mendoza', '1968-04-12', '0414-7213301', 'Amputación transfemoral izquierda'),
    ('V-14920311', 'María', 'Quintero', '1975-09-23', '0412-5589012', 'Escoliosis dorsal moderada'),
    ('V-18452310', 'José', 'Rondón', '1984-01-30', '0416-3304418', 'Amputación transtibial derecha'),
    ('V-21304985', 'Oriana', 'Salazar', '1991-07-14', '0424-8120944', 'Inestabilidad crónica de rodilla'),
    ('V-25781004', 'Luis', 'Briceño', '1997-11-05', '0414-9031177', 'Amputación transradial derecha'),
    ('V-28903412', 'Valeria', 'Paredes', '2003-03-19', '0412-6642290', 'Síndrome del túnel carpiano')
ON CONFLICT (cedula) DO NOTHING;

-- 2. Dispositivos 
INSERT INTO dispositivos (nombre, tipo, zona_corporal, material, stock)
SELECT v.nombre, v.tipo, v.zona_corporal, v.material, v.stock
FROM (
    VALUES
        ('Prótesis transtibial modular', 'protesis', 'pierna', 'Fibra de carbono', 3),
        ('Rodillera articulada estabilizadora', 'ortesis', 'rodilla', 'Neopreno y aluminio', 5),
        ('Prótesis mioeléctrica de antebrazo', 'protesis', 'brazo', 'Silicona y titanio', 2),
        ('Corsé ortopédico dorsolumbar', 'ortesis', 'espalda', 'Termoplástico', 4),
        ('Prótesis transfemoral hidráulica', 'protesis', 'pierna', 'Titanio y carbono', 0),
        ('Férula rígida de muñeca', 'ortesis', 'mano', 'Polipropileno', 3),
        ('Prótesis parcial de mano funcional', 'protesis', 'mano', 'Resina y acero', 1),
        ('Tobillera estabilizadora AFO', 'ortesis', 'tobillo', 'Polietileno', 2)
) AS v(nombre, tipo, zona_corporal, material, stock)
WHERE NOT EXISTS (
    SELECT 1 FROM dispositivos d WHERE d.nombre = v.nombre
);

-- 3. Asignaciones 
INSERT INTO asignaciones (id_paciente, id_dispositivo, id_usuario, fecha_asignacion, estado, observaciones)
SELECT p.id_paciente, d.id_dispositivo, u.id_usuario, v.fecha_asignacion, v.estado, v.observaciones
FROM (
    VALUES
        ('V-18452310', 'Prótesis transtibial modular', DATE '2026-12-01', 'entregado', 'Ajuste inicial y prueba de marcha exitosa'),
        ('V-21304985', 'Rodillera articulada estabilizadora', DATE '2026-12-04', 'entregado', 'Control de flexión configurado a 90 grados'),
        ('V-14920311', 'Corsé ortopédico dorsolumbar', DATE '2026-12-08', 'asignado', 'Pendiente segunda prueba de postura'),
        ('V-25781004', 'Prótesis mioeléctrica de antebrazo', DATE '2026-12-10', 'devuelto', 'Devuelta para recalibración de sensores'),
        ('V-12660419', 'Prótesis transfemoral hidráulica', DATE '2026-12-14', 'asignado', 'En espera de reposición de stock')
) AS v(cedula, nombre_dispositivo, fecha_asignacion, estado, observaciones)
INNER JOIN pacientes p ON p.cedula = v.cedula
INNER JOIN dispositivos d ON d.nombre = v.nombre_dispositivo
INNER JOIN usuarios u ON u.email = 'tecnico@protesis.local'
WHERE NOT EXISTS (
    SELECT 1
    FROM asignaciones a
    WHERE a.id_paciente = p.id_paciente
      AND a.id_dispositivo = d.id_dispositivo
      AND a.fecha_asignacion = v.fecha_asignacion
);
