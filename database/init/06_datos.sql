-- Datos iniciales de prueba

-- 1. Pacientes (6 registros con estilos variados; Valeria queda sin asignaciones para LEFT JOIN)
INSERT INTO pacientes (tipo_documento, documento, nombre, apellido, fecha_nacimiento, telefono, id_condicion, id_estilo)
SELECT v.tipo_documento, v.documento, v.nombre, v.apellido, v.fecha_nacimiento, v.telefono, c.id_condicion, e.id_estilo
FROM (
    VALUES
        ('V', '12660419', 'Carlos', 'Mendoza', DATE '1968-04-12', '04147213301', 'Amputación transfemoral', 'Sedentario'),
        ('V', '14920311', 'María', 'Quintero', DATE '1975-09-23', '04125589012', 'Escoliosis', 'Moderadamente activo'),
        ('V', '18452310', 'José', 'Rondón', DATE '1984-01-30', '04163304418', 'Amputación transtibial', 'Activo'),
        ('V', '21304985', 'Oriana', 'Salazar', DATE '1991-07-14', '04248120944', 'Lesión de rodilla', 'Deportista'),
        ('V', '25781004', 'Luis', 'Briceño', DATE '1997-11-05', '04149031177', 'Amputación de brazo', 'Sedentario'),
        ('V', '28903412', 'Valeria', 'Paredes', DATE '2003-03-19', '04126642290', 'Amputación de mano', 'Moderadamente activo')
) AS v(tipo_documento, documento, nombre, apellido, fecha_nacimiento, telefono, condicion, estilo)
INNER JOIN condiciones c ON c.nombre = v.condicion
INNER JOIN estilos_vida e ON e.nombre = v.estilo
ON CONFLICT (tipo_documento, documento) DO NOTHING;

-- 2. Dispositivos (8 registros: 1 vencido, 2 próximos a vencer <= 30 días, 5 vigentes > 1 año)
INSERT INTO dispositivos (nombre, tipo, zona_corporal, material, stock, fecha_vencimiento)
SELECT v.nombre, v.tipo, v.zona_corporal, v.material, v.stock, v.fecha_vencimiento
FROM (
    VALUES
        ('Prótesis transtibial modular', 'protesis', 'pierna', 'Fibra de carbono', 3, CURRENT_DATE + 400),
        ('Rodillera articulada estabilizadora', 'ortesis', 'rodilla', 'Neopreno y aluminio', 5, CURRENT_DATE + 420),
        ('Prótesis mioeléctrica de antebrazo', 'protesis', 'brazo', 'Silicona y titanio', 2, CURRENT_DATE + 450),
        ('Corsé ortopédico dorsolumbar', 'ortesis', 'espalda', 'Termoplástico', 4, CURRENT_DATE + 480),
        ('Prótesis transfemoral hidráulica', 'protesis', 'pierna', 'Titanio y carbono', 0, CURRENT_DATE + 500),
        ('Férula rígida de muñeca', 'ortesis', 'mano', 'Polipropileno', 3, CURRENT_DATE + 10),
        ('Prótesis parcial de mano funcional', 'protesis', 'mano', 'Resina y acero', 1, CURRENT_DATE + 25),
        ('Tobillera estabilizadora AFO', 'ortesis', 'tobillo', 'Polietileno', 2, CURRENT_DATE - 10)
) AS v(nombre, tipo, zona_corporal, material, stock, fecha_vencimiento)
WHERE NOT EXISTS (
    SELECT 1 FROM dispositivos d WHERE d.nombre = v.nombre
);

-- 3. Asignaciones (5 registros usando el usuario técnico)
INSERT INTO asignaciones (id_paciente, id_dispositivo, id_usuario, fecha_asignacion, estado, observaciones)
SELECT p.id_paciente, d.id_dispositivo, u.id_usuario, v.fecha_asignacion, v.estado, v.observaciones
FROM (
    VALUES
        ('V', '18452310', 'Prótesis transtibial modular', DATE '2026-12-01', 'entregado', 'Ajuste inicial y prueba de marcha exitosa'),
        ('V', '21304985', 'Rodillera articulada estabilizadora', DATE '2026-12-04', 'entregado', 'Control de flexión configurado a 90 grados'),
        ('V', '14920311', 'Corsé ortopédico dorsolumbar', DATE '2026-12-08', 'asignado', 'Pendiente segunda prueba de postura'),
        ('V', '25781004', 'Prótesis mioeléctrica de antebrazo', DATE '2026-12-10', 'devuelto', 'Devuelta para recalibración de sensores'),
        ('V', '12660419', 'Prótesis transfemoral hidráulica', DATE '2026-12-14', 'asignado', 'En espera de reposición de stock')
) AS v(tipo_documento, documento, nombre_dispositivo, fecha_asignacion, estado, observaciones)
INNER JOIN pacientes p ON p.tipo_documento = v.tipo_documento AND p.documento = v.documento
INNER JOIN dispositivos d ON d.nombre = v.nombre_dispositivo
INNER JOIN usuarios u ON u.email = 'tecnico@protesis.local'
WHERE NOT EXISTS (
    SELECT 1
    FROM asignaciones a
    WHERE a.id_paciente = p.id_paciente
      AND a.id_dispositivo = d.id_dispositivo
      AND a.fecha_asignacion = v.fecha_asignacion
);
