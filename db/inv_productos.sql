-- ======================
-- BASE DE DATOS
-- ======================
DROP DATABASE IF EXISTS inv_productos;
CREATE DATABASE inv_productos;
USE inv_productos;

-- ======================
-- TABLA: roles
-- ======================
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    estado TINYINT(1) DEFAULT 1,
	creado_por INT,
    modificado_por INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert inicial de roles
INSERT INTO roles (nombre, descripcion, estado) VALUES
('Superadministrador', 'Puedes gestionar todos los módulos del sistema.', 1),
('Administrador', 'Puedes administrar determinados módulos del sistema con permisos limitados.', 1),
('Supervisor', 'Puedes supervisar y controlar solo algunas entidades del sistema.', 1),
('Almacenero', 'Puedes gestionar el inventario y controlar el stock de productos.', 1),
('Vendedor', 'Puedes gestionar las ventas y la relación con los clientes.', 1),
('Cliente', 'Puedes acceder de forma limitada como cliente dentro del sistema.', 1);

-- ======================
-- TABLA: entidades
-- ======================
CREATE TABLE entidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,   -- ej: 'usuarios', 'productos', 'categorias'
    descripcion TEXT
);

-- Insert inicial de entidades
INSERT INTO entidades (nombre, descripcion) VALUES
('usuario', 'Gestión de usuarios del sistema'),
('producto', 'Gestión de productos'),
('categoria', 'Gestión de categorías'),
('marca', 'Gestión de marcas'),
('auditoria', 'Gestión de auditorias'),
('acceso', 'Gestión de accesos'),
('rol', 'Gestión de roles de usuario'),
('post', 'Gestión de publicaciones o artículos');

-- ======================
-- TABLA: permisos
-- ======================
CREATE TABLE permisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entidad_id INT NOT NULL,
    accion ENUM('ver','crear','editar','eliminar','cambiar_estado','exportar') NOT NULL,
    UNIQUE(entidad_id, accion),
    FOREIGN KEY (entidad_id) REFERENCES entidades(id) ON DELETE CASCADE
);

-- Insert inicial de permisos (Cross Join entre entidades y acciones)
-- Entidades normales
INSERT INTO permisos (entidad_id, accion)
SELECT e.id, a.accion
FROM entidades e
CROSS JOIN (
    SELECT 'ver' AS accion
    UNION SELECT 'crear'
    UNION SELECT 'editar'
    UNION SELECT 'eliminar'
    UNION SELECT 'cambiar_estado'
    UNION SELECT 'exportar'
) a
WHERE e.nombre NOT IN ('auditoria','acceso');
-- Auditoría: solo ver y exportar
INSERT INTO permisos (entidad_id, accion)
SELECT id, 'ver' FROM entidades WHERE nombre='auditoria';
INSERT INTO permisos (entidad_id, accion)
SELECT id, 'exportar' FROM entidades WHERE nombre='auditoria';

-- Acceso: solo ver y exportar
INSERT INTO permisos (entidad_id, accion)
SELECT id, 'ver' FROM entidades WHERE nombre='acceso';
INSERT INTO permisos (entidad_id, accion)
SELECT id, 'exportar' FROM entidades WHERE nombre='acceso';

-- ======================
-- TABLA: rol_permiso
-- ======================
CREATE TABLE rol_permiso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rol_id INT NOT NULL,
    permiso_id INT NOT NULL,
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permiso_id) REFERENCES permisos(id) ON DELETE CASCADE,
    UNIQUE(rol_id, permiso_id)
);

-- Dar permisos solo a Supervisor (ejemplo: ver y editar categorías)
INSERT INTO rol_permiso (rol_id, permiso_id)
VALUES 
(3, 13),  -- Supervisor: ver categorias
(3, 15);  -- Supervisor: editar categorias

-- Dar todos los permisos al Superadmin
INSERT INTO rol_permiso (rol_id, permiso_id)
SELECT 1, id FROM permisos;

-- ======================
-- TABLA: usuarios
-- ======================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol_id INT NOT NULL,
    direccion VARCHAR(255) NULL,
    dni VARCHAR(20) UNIQUE,
    telefono VARCHAR(15) NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_login DATETIME DEFAULT NULL,
    slug VARCHAR(100) UNIQUE,
    creado_por INT,
    modificado_por INT,
    ultima_actualizacion_password DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL DEFAULT NULL,
    intentos_fallidos INT DEFAULT 0,
    bloqueado_hasta DATETIME NULL DEFAULT NULL,
    FOREIGN KEY (rol_id) REFERENCES roles(id),
    FOREIGN KEY (creado_por) REFERENCES usuarios(id),
    FOREIGN KEY (modificado_por) REFERENCES usuarios(id)
);

-- Insert inicial de usuarios
INSERT INTO usuarios (nombre, apellido, correo, dni, contrasena, imagen, rol_id, estado, slug)
VALUES ('Luis', 'Osorio', 'luis@correo.com', '70098517', '$2y$10$VBgczt9UPgxhRgeglwytzeWuaa7C7fTT3Dfwc3Sj2k4O6NMrFunkm', 'pikachu.jpg', 1, 1,'luis-osorio');

INSERT INTO usuarios (nombre, apellido, correo, contrasena, imagen, rol_id, estado, slug, creado_por, modificado_por)
VALUES ('Eucladiana', 'Paucar Rosas', 'eucladiana@correo.com', '$2y$10$VBgczt9UPgxhRgeglwytzeWuaa7C7fTT3Dfwc3Sj2k4O6NMrFunkm', 'roku.png', 2, 1,'eucladiana-paucar-rosas', 1, 1);

-- Actualizar creador/modificador de Luis (Superadmin)
UPDATE usuarios
SET creado_por = 1, modificado_por = 1
WHERE id = 1;

-- ======================
-- TABLA: auditoria
-- ======================
CREATE TABLE auditoria (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    entidad_id INT NOT NULL,            -- FK a entidades
    registro_id INT NULL,               -- ID del registro afectado
    accion ENUM('crear','editar','eliminar','cambiar_estado','exportar') NOT NULL,
    descripcion TEXT,                   -- detalle del cambio
    ip VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (entidad_id) REFERENCES entidades(id) ON DELETE RESTRICT
);

-- ======================
-- TABLA: accesos
-- ======================
CREATE TABLE accesos (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    correo VARCHAR(150),           -- útil para intentos fallidos
    accion ENUM('login','logout') NOT NULL,
    exito TINYINT(1) DEFAULT 1,    -- 1 = exitoso, 0 = fallido
    ip VARCHAR(45),
    user_agent TEXT,
    intentos_fallidos INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    contenido TEXT NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    estado ENUM('borrador','pendiente','publicado','rechazado') DEFAULT 'pendiente',
    slug VARCHAR(255) UNIQUE,
    visitas INT DEFAULT 0,
    creado_por INT NOT NULL,
    modificado_por INT,
    revisado_por INT DEFAULT NULL, -- antes aprobado_por y rechazado_por
    revisado_en TIMESTAMP NULL DEFAULT NULL, -- fecha de revisión (aprobación/rechazo)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL DEFAULT NULL,
    FOREIGN KEY (creado_por) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (revisado_por) REFERENCES usuarios(id) ON DELETE SET NULL
);
-- ======================
-- POSTS
-- ======================
INSERT INTO posts (titulo, contenido, imagen, estado, slug, visitas, creado_por, revisado_por, revisado_en)
VALUES
('Novedades en Inventario 2025',
 'Presentamos las nuevas funciones de control de stock inteligente y alertas en tiempo real.',
 'inventario.jpg', 'pendiente', 'novedades-inventario-2025', 120, 1, NULL, NULL),

('Consejos para Vendedores',
 'Guía práctica para mejorar tus ventas utilizando estrategias digitales y analíticas.',
 'ventas.jpg', 'pendiente', 'consejos-para-vendedores', 85, 1, NULL, NULL),

('Actualización de Seguridad',
 'Implementamos nuevas medidas de seguridad para proteger los datos de nuestros usuarios.',
 'seguridad.jpg', 'publicado', 'actualizacion-de-seguridad', 65, 2, 2, NOW()),

('Cómo Organizar tu Almacén',
 'Aprende técnicas para organizar tu almacén y reducir pérdidas en inventario.',
 'almacen.jpg', 'rechazado', 'como-organizar-tu-almacen', 95, 1, 2, NOW()),

('Próximas Funcionalidades del Sistema',
 'Un vistazo a las próximas mejoras que llegarán en la siguiente actualización.',
 'funcionalidades.jpg', 'pendiente', 'proximas-funcionalidades-del-sistema', 40, 1, NULL, NULL);


CREATE TABLE post_imagenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    ruta VARCHAR(255) NOT NULL,
    descripcion VARCHAR(255) DEFAULT NULL,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);


-- ======================
-- POST IMAGENES
-- ======================
INSERT INTO post_imagenes (post_id, ruta, descripcion, orden)
VALUES
-- Post 1
(1, 'inventario_1.jpg', 'Vista del nuevo dashboard de inventario', 1),
(1, 'inventario_2.jpg', 'Detalle de alertas automáticas', 2),
(1, 'inventario_3.jpg', 'Detalle de alertas automáticas', 3),
(1, 'inventario_4.jpg', 'Detalle de alertas automáticas', 4),

-- Post 2
(2, 'ventas_1.jpg', 'Estrategias digitales para vendedores', 1),
(2, 'ventas_2.jpg', 'Infografía de procesos de venta', 2),

-- Post 3
(3, 'seguridad_1.jpg', 'Sistema de seguridad reforzado', 1),
(3, 'seguridad_2.jpg', 'Gráfico de niveles de protección', 2),

-- Post 4
(4, 'almacen_1.jpg', 'Organización de estanterías', 1),
(4, 'almacen_2.jpg', 'Sistema de etiquetas de inventario', 2),

-- Post 5
(5, 'funcionalidades_1.jpg', 'Preview de nuevas funciones', 1),
(5, 'funcionalidades_2.jpg', 'Prototipo del sistema en desarrollo', 2);

CREATE TABLE comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    usuario_id INT NULL, -- si el visitante está registrado
    nombre VARCHAR(100) NULL, -- si es visitante anónimo
    email VARCHAR(150) NULL,  -- opcional, para visitantes
    contenido TEXT NOT NULL,
    estado ENUM('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
    ip VARCHAR(45) NULL, -- registrar IP del visitante
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);


CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    estado TINYINT(1) DEFAULT 1,
    imagen VARCHAR(255) DEFAULT NULL,
    slug VARCHAR(100) UNIQUE,
    creado_por INT,
    modificado_por INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL DEFAULT NULL,
    parent_id INT DEFAULT NULL,
    FOREIGN KEY (creado_por) REFERENCES usuarios(id),
    FOREIGN KEY (modificado_por) REFERENCES usuarios(id),
    FOREIGN KEY (parent_id) REFERENCES categorias(id) ON DELETE RESTRICT
);

INSERT INTO categorias (nombre, descripcion, estado, imagen, slug, creado_por, modificado_por, parent_id) 
VALUES
('Ropa para Hombre', 'Categoría que agrupa prendas para caballeros.', 1, 'imagen.jpg', 'ropa-para-hombre', 2, NULL, NULL),
('Ropa para Niñas', 'Categoría de vestimenta infantil femenina.', 1, 'imagen.jpg', 'ropa-para-ninas', 2, NULL, NULL),
('Ropa para Adolescentes', 'Moda juvenil para adolescentes en tendencia.', 1, 'imagen.jpg', 'ropa-para-adolescentes', 2, NULL, NULL),
('Ropa para Ancianos', 'Categoría enfocada en vestimenta cómoda y funcional para personas mayores.', 1, 'imagen.jpg', 'ropa-para-ancianos', 2, NULL, NULL),
('Ropa para Mascotas', 'Ropa y accesorios diseñados para mascotas.', 1, 'imagen.jpg', 'ropa-para-mascotas', 2, NULL, NULL),

-- Subcategorías ejemplo bajo "Ropa para Hombre" (id = 1)
('Polos para Hombre', 'Polos cómodos y frescos para caballeros.', 1, 'imagen.jpg', 'polos-para-hombre', 1, NULL, 1),
('Pantalones para Hombre', 'Pantalones formales y casuales para hombres.', 1, 'imagen.jpg', 'pantalones-para-hombre', 1, NULL, 1),

-- Subcategorías bajo "Ropa para Mascotas" (id = 5)
('Ropa para Perros', 'Ropa y accesorios diseñados para perros.', 1, 'imagen.jpg', 'ropa-para-perros', 1, NULL, 5),
('Ropa para Gatos', 'Ropa y complementos pensados para gatos.', 1, 'imagen.jpg', 'ropa-para-gatos', 1, NULL, 5),
('Ropa para Conejos', 'Prendas y accesorios para conejos como mascotas.', 1, 'imagen.jpg', 'ropa-para-conejos', 1, NULL, 5);


CREATE TABLE marcas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    estado TINYINT(1) DEFAULT 1,
    imagen VARCHAR(255) DEFAULT NULL,
    slug VARCHAR(100) UNIQUE,
    creado_por INT,
    modificado_por INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL DEFAULT NULL,
    FOREIGN KEY (creado_por) REFERENCES usuarios(id),
    FOREIGN KEY (modificado_por) REFERENCES usuarios(id)
);

INSERT INTO marcas (nombre, descripcion, estado, imagen, slug, creado_por, modificado_por)
VALUES 
('Nike', 'Marca líder en ropa y calzado deportivo', 1, 'nike.png', 'nike', 1, NULL),
('Adidas', 'Marca reconocida mundialmente por calzado y ropa deportiva', 1, 'adidas.png', 'adidas', 1, NULL),
('Puma', 'Marca deportiva con estilo urbano', 1, 'puma.png', 'puma', 1, NULL),
('Reebok', 'Marca especializada en fitness y deportes de alto rendimiento', 1, 'reebok.png', 'reebok', 1, NULL),
('Under Armour', 'Marca de ropa deportiva con tecnología avanzada', 1, 'underarmour.png', 'under-armour', 1, NULL),
('Zara', 'Marca de moda rápida con estilo contemporáneo', 1, 'zara.png', 'zara', 1, NULL),
('H&M', 'Marca sueca de moda asequible y sostenible', 1, 'hm.png', 'hm', 1, NULL),
('Levi\'s', 'Marca icónica de jeans y ropa casual', 1, 'levis.png', 'levis', 1, NULL),
('Tommy Hilfiger', 'Marca de moda americana con estilo clásico y moderno', 1, 'tommy.png', 'tommy-hilfiger', 1, NULL),
('Calvin Klein', 'Marca de lujo conocida por su ropa interior y perfumes', 1, 'calvinklein.png', 'calvin-klein', 1, NULL),
('Bershka', 'Marca de moda juvenil con tendencias actuales', 1, 'bershka.png', 'bershka', 1, NULL),
('Pull&Bear', 'Marca de moda casual y urbana para jóvenes', 1, 'pullandbear.png', 'pull-and-bear', 1, NULL),
('Stradivarius', 'Marca femenina con estilo elegante y moderno', 1, 'stradivarius.png', 'stradivarius', 1, NULL),
('Massimo Dutti', 'Marca de moda premium con enfoque en calidad y elegancia', 1, 'massimodutti.png', 'massimo-dutti', 1, NULL);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    estado TINYINT(1) DEFAULT 1,
    categoria_id INT NOT NULL,
    marca_id INT,
    creado_por INT,
    modificado_por INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	deleted_at DATETIME NULL DEFAULT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT,
    FOREIGN KEY (marca_id) REFERENCES marcas(id),
    FOREIGN KEY (creado_por) REFERENCES usuarios(id),
    FOREIGN KEY (modificado_por) REFERENCES usuarios(id)
);

-- Índices recomendados
CREATE INDEX idx_nombre ON productos(nombre);
CREATE INDEX idx_categoria_id ON productos(categoria_id);
CREATE INDEX idx_marca_id ON productos(marca_id);
CREATE INDEX idx_estado ON productos(estado);
CREATE INDEX idx_precio ON productos(precio);

CREATE TABLE colores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    codigo_hex VARCHAR(10), -- opcional
    estado TINYINT(1) DEFAULT 1
);

CREATE TABLE tallas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(20) NOT NULL, -- Ej: S, M, L, XL
    descripcion VARCHAR(50),     -- Ej: "Small", "Medium"
    estado TINYINT(1) DEFAULT 1
);

CREATE TABLE producto_variantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    color_id INT NOT NULL,
    talla_id INT NOT NULL,
    stock INT DEFAULT 0,
    sku VARCHAR(100), -- código interno opcional para variante
    estado TINYINT(1) DEFAULT 1,
	deleted_at DATETIME NULL DEFAULT NULL,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    FOREIGN KEY (color_id) REFERENCES colores(id),
    FOREIGN KEY (talla_id) REFERENCES tallas(id)
);

-- Índices
CREATE INDEX idx_producto_color_talla ON producto_variantes(producto_id, color_id, talla_id);
CREATE INDEX idx_producto_id ON producto_variantes(producto_id);


