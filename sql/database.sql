-- ============================================
-- Sistema de Matrículas SEPAE
-- Base de datos MySQL
-- ============================================

CREATE DATABASE IF NOT EXISTS sistema_matriculas_sepae
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sistema_matriculas_sepae;

-- ============================================
-- TABLA: estudiantes
-- ============================================
CREATE TABLE IF NOT EXISTS estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(15) NOT NULL UNIQUE,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    correo VARCHAR(150),
    whatsapp VARCHAR(20),
    estado ENUM('Activo', 'Inactivo', 'Riesgo') DEFAULT 'Activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLA: docentes
-- ============================================
CREATE TABLE IF NOT EXISTS docentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    especialidad VARCHAR(150),
    whatsapp VARCHAR(20),
    correo VARCHAR(150),
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLA: cursos
-- ============================================
CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    horario VARCHAR(100),
    modalidad ENUM('Presencial', 'Virtual', 'Híbrido') DEFAULT 'Presencial',
    duracion VARCHAR(50),
    cupos_total INT DEFAULT 20,
    cupos_disponibles INT DEFAULT 20,
    precio DECIMAL(10,2) NOT NULL,
    color VARCHAR(20) DEFAULT '#2563eb',
    docente_id INT NULL,
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (docente_id) REFERENCES docentes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- TABLA: matriculas
-- ============================================
CREATE TABLE IF NOT EXISTS matriculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    estudiante_id INT NOT NULL,
    curso_id INT NOT NULL,
    fecha DATE NOT NULL,
    estado ENUM('Confirmada', 'Pendiente', 'Nueva', 'Cancelada') DEFAULT 'Nueva',
    modalidad_pago VARCHAR(50),
    metodo_pago VARCHAR(50),
    observaciones TEXT,
    enviar_confirmacion TINYINT(1) DEFAULT 1,
    recordatorio_pago TINYINT(1) DEFAULT 1,
    enviar_ficha_wa TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- TABLA: pagos
-- ============================================
CREATE TABLE IF NOT EXISTS pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_recibo VARCHAR(20) NOT NULL UNIQUE,
    matricula_id INT NOT NULL,
    concepto VARCHAR(200) NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    estado ENUM('Pagado', 'Pendiente', 'Vencido', 'Sin pagar') DEFAULT 'Pendiente',
    metodo VARCHAR(50),
    fecha_pago DATE,
    fecha_vencimiento DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula_id) REFERENCES matriculas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- TABLA: notificaciones_wa
-- ============================================
CREATE TABLE IF NOT EXISTS notificaciones_wa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    tipo ENUM('Confirmacion', 'Recordatorio', 'Nuevo curso', 'Manual') DEFAULT 'Manual',
    mensaje TEXT NOT NULL,
    estado ENUM('Entregado', 'Pendiente', 'Error') DEFAULT 'Pendiente',
    fecha_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- TABLA: alertas_ia
-- ============================================
CREATE TABLE IF NOT EXISTS alertas_ia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT,
    tipo VARCHAR(50) NOT NULL,
    descripcion TEXT NOT NULL,
    nivel ENUM('Alto', 'Medio', 'Bajo', 'IA') DEFAULT 'Medio',
    activa TINYINT(1) DEFAULT 1,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- TABLA: plantillas_wa
-- ============================================
CREATE TABLE IF NOT EXISTS plantillas_wa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    contenido TEXT NOT NULL,
    estado ENUM('Activa', 'Inactiva') DEFAULT 'Activa',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLA: configuracion
-- ============================================
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- DATOS DE EJEMPLO
-- ============================================

-- Estudiantes (basados en mockups)
INSERT INTO estudiantes (dni, nombres, apellidos, correo, whatsapp, estado) VALUES
('74523001', 'Luis', 'Paredes Díaz', 'lparedes@gmail.com', '+51 912 345 678', 'Activo'),
('73891204', 'María', 'Torres Cruz', 'mtorres@gmail.com', '+51 945 678 901', 'Activo'),
('70234567', 'José', 'Ríos Soto', 'jrios@gmail.com', '+51 987 654 321', 'Activo'),
('71345621', 'Raúl', 'Medina Quispe', 'rmedina@gmail.com', '+51 922 445 667', 'Riesgo'),
('74523896', 'Andrea', 'Salazar Mendoza', 'andrea.s@gmail.com', '+51 942 312 456', 'Activo'),
('72156890', 'Carmen', 'Vega López', 'cvega@gmail.com', '+51 932 567 890', 'Activo'),
('73456123', 'Diego', 'Fernández Ruiz', 'dfernandez@gmail.com', '+51 956 789 012', 'Activo'),
('74567234', 'Lucía', 'Chávez Morales', 'lchavez@gmail.com', '+51 967 890 123', 'Activo'),
('71234890', 'Carlos', 'Gutiérrez Paz', 'cgutierrez@gmail.com', '+51 978 901 234', 'Activo'),
('72890345', 'Sofía', 'Ramírez Torres', 'sramirez@gmail.com', '+51 989 012 345', 'Activo');

-- Cursos (basados en mockups)
INSERT INTO cursos (nombre, horario, modalidad, duracion, cupos_total, cupos_disponibles, precio, color) VALUES
('Excel Avanzado', 'Sábados 9:00am', 'Presencial', '8 sem. - 24 horas', 20, 2, 290.00, '#2563eb'),
('Python para Datos', 'Mar-Jue 7:00pm', 'Presencial', '8 sem. - 48 horas', 20, 6, 450.00, '#059669'),
('Redes y Servidores', 'Lun-Mié 6:00pm', 'Presencial', '10 sem. - 40 horas', 20, 11, 380.00, '#7c3aed'),
('Ciberseguridad', 'Vie 7:00pm', 'Virtual', '12 sem. - 36 horas', 20, 14, 325.00, '#dc2626'),
('Office 365', 'Sáb 2:00pm', 'Híbrido', '6 sem. - 18 horas', 20, 12, 220.00, '#f59e0b'),
('Power BI para Negocios', 'Mar-Jue 8:00pm', 'Virtual', '8 sem. - 32 horas', 20, 15, 350.00, '#0891b2'),
('Ciberseguridad Básica', 'Lun-Mié 7:00pm', 'Presencial', '6 sem. - 24 horas', 20, 16, 280.00, '#e11d48');

-- Matrículas (basadas en mockups)
INSERT INTO matriculas (codigo, estudiante_id, curso_id, fecha, estado, modalidad_pago, metodo_pago) VALUES
('MAT-001', 1, 1, '2026-05-28', 'Confirmada', '2 cuotas × S/. 145', 'Yape / Plin'),
('MAT-002', 2, 3, '2026-05-27', 'Pendiente', '1 cuota × S/. 380', 'Transferencia'),
('MAT-003', 3, 2, '2026-05-25', 'Confirmada', 'Total × S/. 450', 'Yape / Plin'),
('MAT-004', 6, 5, '2026-05-24', 'Nueva', '2 cuotas × S/. 110', 'Efectivo'),
('MAT-005', 4, 4, '2026-05-22', 'Pendiente', '2 cuotas × S/. 162.50', 'Yape / Plin'),
('MAT-006', 5, 2, '2026-05-20', 'Confirmada', '2 cuotas × S/. 225', 'Yape / Plin'),
('MAT-007', 7, 1, '2026-05-18', 'Confirmada', '1 cuota × S/. 290', 'Transferencia'),
('MAT-008', 8, 3, '2026-05-16', 'Confirmada', 'Total × S/. 380', 'Efectivo'),
('MAT-009', 9, 2, '2026-05-14', 'Confirmada', '2 cuotas × S/. 225', 'Yape / Plin'),
('MAT-010', 10, 5, '2026-05-12', 'Confirmada', '1 cuota × S/. 220', 'Transferencia');

-- Pagos (basados en mockups)
INSERT INTO pagos (codigo_recibo, matricula_id, concepto, monto, estado, metodo, fecha_pago, fecha_vencimiento) VALUES
('REC-001', 1, 'Cuota 1 - Excel Avanzado', 145.00, 'Pagado', 'Yape', '2026-05-28', '2026-05-28'),
('REC-002', 1, 'Cuota 2 - Excel Avanzado', 145.00, 'Pendiente', 'Yape', NULL, '2026-06-28'),
('REC-003', 2, 'Cuota 1 - Redes y Servidores', 290.00, 'Pendiente', 'Transferencia', NULL, '2026-06-10'),
('REC-004', 3, 'Total - Python para Datos', 450.00, 'Pagado', 'Yape', '2026-05-25', '2026-05-25'),
('REC-005', 5, 'Cuota 1 - Ciberseguridad', 325.00, 'Vencido', 'Yape', NULL, '2026-05-20'),
('REC-006', 4, 'Cuota 1 - Office 365', 110.00, 'Sin pagar', 'Efectivo', NULL, '2026-06-01'),
('REC-007', 6, 'Cuota 1 - Python para Datos', 225.00, 'Pagado', 'Yape', '2026-05-20', '2026-05-20'),
('REC-008', 6, 'Cuota 2 - Python para Datos', 225.00, 'Pendiente', 'Yape', NULL, '2026-06-20'),
('REC-009', 7, 'Total - Excel Avanzado', 290.00, 'Pagado', 'Transferencia', '2026-05-18', '2026-05-18'),
('REC-010', 8, 'Total - Redes y Servidores', 380.00, 'Pagado', 'Efectivo', '2026-05-16', '2026-05-16');

-- Notificaciones WhatsApp
INSERT INTO notificaciones_wa (estudiante_id, tipo, mensaje, estado) VALUES
(1, 'Confirmacion', 'Hola Luis, tu matrícula en Excel Avanzado fue confirmada. Código: MAT-001. Inicio: 28/05/2026. ¡Bienvenido a SEPAE!', 'Entregado'),
(2, 'Recordatorio', 'Hola María, tienes una cuota pendiente de S/. 290.00 con vencimiento el 10/06/2026. Evita recargos pagando a tiempo.', 'Pendiente'),
(6, 'Confirmacion', 'Hola Carmen, tu matrícula en Office 365 fue confirmada. Código: MAT-004. Inicio: 24/05/2026. ¡Bienvenido a SEPAE!', 'Entregado'),
(3, 'Confirmacion', 'Hola José, tu matrícula en Python para Datos fue confirmada. Código: MAT-003. ¡Bienvenido a SEPAE!', 'Entregado'),
(4, 'Recordatorio', 'Hola Raúl, tienes una cuota pendiente de S/. 325.00. Evita recargos pagando a tiempo.', 'Entregado');

-- Alertas IA
INSERT INTO alertas_ia (estudiante_id, tipo, descripcion, nivel) VALUES
(4, 'Riesgo deserción', 'Raúl Medina – riesgo de deserción. 2 pagos atrasados. Sin asistencia 3 semanas.', 'Alto'),
(NULL, 'Recomendación', '5 alumnos listos para nuevo curso', 'IA'),
(NULL, 'Recordatorio WA', '3 recordatorios WA programados', 'IA'),
(2, 'Riesgo deserción', 'María Torres Cruz - 1 cuota pendiente. Asistencia irregular.', 'Medio');

-- Plantillas WhatsApp
INSERT INTO plantillas_wa (nombre, contenido, estado) VALUES
('Confirmación de matrícula', 'Hola *[nombre]*, tu matrícula en *[curso]* fue confirmada. Código: *[codigo]*. Inicio: *[fecha]*. ¡Bienvenido a SEPAE!', 'Activa'),
('Recordatorio de pago', 'Hola *[nombre]*, tienes una cuota pendiente de *S/. [monto]* con vencimiento el *[fecha]*. Evita recargos pagando a tiempo.', 'Activa'),
('Nuevo curso disponible', '*[nombre]*, tenemos un nuevo curso de *[curso]* que podría interesarte. Cupos limitados – inicia *[fecha]*. Escribe Sí para reservar tu lugar.', 'Activa');

-- Configuración
INSERT INTO configuracion (clave, valor) VALUES
('nombre_institucion', 'SEPAE'),
('subtitulo', 'Centro de Certificación en TI'),
('direccion', 'Av. España 1520, Trujillo – La Libertad'),
('color_principal', '#1a3a5c'),
('incluir_qr', 'Si - verificación'),
('pie_pagina', 'SEPAE – Centro de Certificación en TI'),
('enviar_pdf_whatsapp', '1'),
('enviar_copia_correo', '1'),
('incluir_firma_admin', '0'),
('admin_nombre', 'Ana Flores'),
('admin_rol', 'Administradora');
