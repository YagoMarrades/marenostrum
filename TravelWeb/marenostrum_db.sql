-- ============================================================
--  MARE NOSTRUM VIAJES — Base de datos simplificada
--  Versión: 2.0  |  Charset: utf8mb4
--  Uso: importar en phpMyAdmin sobre la BD "marenostrum"
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+01:00';
SET foreign_key_checks = 0;

DROP DATABASE IF EXISTS marenostrum;
CREATE DATABASE marenostrum
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE marenostrum;


-- ════════════════════════════════════════════════════════════
--  TABLA: usuarios
--  Solo dos roles: admin (1) y cliente (2)
--  Sin apellidos, sin activo, sin estado
-- ════════════════════════════════════════════════════════════
CREATE TABLE usuarios (
  id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  nombre        VARCHAR(60)   NOT NULL,
  email         VARCHAR(120)  NOT NULL UNIQUE,
  password_hash VARCHAR(255)  NOT NULL,
  es_admin      TINYINT(1)    NOT NULL DEFAULT 0
                              COMMENT '0 = cliente, 1 = administrador',
  ultimo_login  DATETIME      DEFAULT NULL,
  created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ── Usuarios de demo ─────────────────────────────────────────
-- Las contraseñas se generan con generar_hashes.php
-- admin@marenostrum.es  →  Admin2024!
-- carlos@ejemplo.com    →  1234
-- ana@ejemplo.com       →  abcd
-- rosa@ejemplo.com      →  marrakech
-- javier@ejemplo.com    →  cancun24

INSERT INTO usuarios (nombre, email, password_hash, es_admin) VALUES
('Administrador', 'admin@marenostrum.es',
 '$2y$10$placeholder_run_generar_hashes', 1),

('Carlos Romero',  'carlos@ejemplo.com',
 '$2y$10$placeholder_run_generar_hashes', 0),

('Ana Torres',     'ana@ejemplo.com',
 '$2y$10$placeholder_run_generar_hashes', 0),

('Rosa Moreno',    'rosa@ejemplo.com',
 '$2y$10$placeholder_run_generar_hashes', 0),

('Javier Torres',  'javier@ejemplo.com',
 '$2y$10$placeholder_run_generar_hashes', 0);


-- ════════════════════════════════════════════════════════════
--  TABLA: paises
-- ════════════════════════════════════════════════════════════
CREATE TABLE paises (
  id     SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(60)       NOT NULL UNIQUE,
  iso2   CHAR(2)           NOT NULL UNIQUE,
  emoji  VARCHAR(8)        DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

INSERT INTO paises (nombre, iso2, emoji) VALUES
  ('Grecia',    'GR', '🇬🇷'),
  ('Japón',     'JP', '🇯🇵'),
  ('Marruecos', 'MA', '🇲🇦'),
  ('México',    'MX', '🇲🇽'),
  ('Noruega',   'NO', '🇳🇴'),
  ('Indonesia', 'ID', '🇮🇩'),
  ('Francia',   'FR', '🇫🇷'),
  ('Portugal',  'PT', '🇵🇹'),
  ('Maldivas',  'MV', '🇲🇻'),
  ('Italia',    'IT', '🇮🇹'),
  ('Tailandia', 'TH', '🇹🇭'),
  ('Perú',      'PE', '🇵🇪'),
  ('Turquía',   'TR', '🇹🇷'),
  ('Egipto',    'EG', '🇪🇬');


-- ════════════════════════════════════════════════════════════
--  TABLA: categorias_viaje
-- ════════════════════════════════════════════════════════════
CREATE TABLE categorias_viaje (
  id     TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50)      NOT NULL UNIQUE,
  icono  VARCHAR(8)       DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

INSERT INTO categorias_viaje (nombre, icono) VALUES
  ('Playa y sol',     '🏖️'),
  ('Cultural',        '🏛️'),
  ('Aventura',        '🧗'),
  ('Luna de miel',    '💍'),
  ('Familiar',        '👨‍👩‍👧‍👦'),
  ('Crucero',         '🚢'),
  ('Naturaleza',      '🌿'),
  ('Gastronomía',     '🍽️'),
  ('Ciudad',          '🌆'),
  ('Esquí y montaña', '⛷️');


-- ════════════════════════════════════════════════════════════
--  TABLA: destinos
-- ════════════════════════════════════════════════════════════
CREATE TABLE destinos (
  id          INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  pais_id     SMALLINT UNSIGNED NOT NULL,
  ciudad      VARCHAR(80)       NOT NULL,
  descripcion TEXT              DEFAULT NULL,
  emoji       VARCHAR(8)        DEFAULT NULL,
  color_hex   CHAR(7)           NOT NULL DEFAULT '#1a2e4a',
  PRIMARY KEY (id),
  FOREIGN KEY (pais_id) REFERENCES paises(id) ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO destinos (pais_id, ciudad, descripcion, emoji, color_hex) VALUES
  (1,  'Santorini',   'Isla volcánica con vistas al Egeo, cúpulas azules y atardeceres de ensueño.',        '🇬🇷', '#1a6b8a'),
  (2,  'Kioto',       'Antigua capital imperial repleta de templos zen, geishas y jardines de cerezo.',      '🇯🇵', '#8a3a2a'),
  (3,  'Marrakech',   'Ciudad imperial marroquí con su laberíntica medina, souks y palacios.',              '🇲🇦', '#8a6a1a'),
  (4,  'Cancún',      'Paraíso caribeño con aguas turquesa, playas de arena blanca y vida nocturna.',       '🇲🇽', '#2a8a4a'),
  (5,  'Bergen',      'Puerta de entrada a los fiordos noruegos, coloridas casas y naturaleza salvaje.',    '🇳🇴', '#2a4a8a'),
  (6,  'Bali',        'Isla de los dioses: arrozales en terrazas, templos hinduistas y surf.',              '🇮🇩', '#6a8a2a'),
  (7,  'París',       'La Ciudad de la Luz: arte, moda, gastronomía y la Torre Eiffel.',                   '🗼',  '#4a2a6a'),
  (8,  'Lisboa',      'Capital portuguesa con tranvías, fado, pastéis de nata y el río Tajo.',             '🇵🇹', '#8a4a2a'),
  (9,  'Malé',        'Capital de las Maldivas, punto de partida para los atolones de coral.',             '🏝️', '#1a7a8a'),
  (10, 'Roma',        'La Ciudad Eterna: el Coliseo, la Fontana di Trevi y la mejor pasta del mundo.',     '🏛️', '#8a6a1a'),
  (11, 'Bangkok',     'Templos dorados, mercados flotantes y una gastronomía explosiva.',                   '🇹🇭', '#8a3a6a'),
  (12, 'Machu Picchu','Ciudadela inca perdida en los Andes: historia, misterio y naturaleza exuberante.',  '🇵🇪', '#4a7a2a'),
  (13, 'Capadocia',   'Paisaje lunar con chimeneas de hadas y vuelos en globo al amanecer.',               '🇹🇷', '#8a4a1a'),
  (14, 'Luxor',       'Capital del antiguo Egipto: Templo de Karnak, Valle de los Reyes y el Nilo.',       '🇪🇬', '#8a7a1a');


-- ════════════════════════════════════════════════════════════
--  TABLA: viajes
-- ════════════════════════════════════════════════════════════
CREATE TABLE viajes (
  id                INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  destino_id        INT UNSIGNED     NOT NULL,
  categoria_id      TINYINT UNSIGNED NOT NULL,
  nombre            VARCHAR(120)     NOT NULL,
  descripcion_corta VARCHAR(200)     DEFAULT NULL,
  descripcion_larga TEXT             DEFAULT NULL,
  precio_base       DECIMAL(10,2)    NOT NULL,
  precio_tachado    DECIMAL(10,2)    DEFAULT NULL,
  duracion_noches   TINYINT UNSIGNED NOT NULL,
  rating            DECIMAL(2,1)     NOT NULL DEFAULT 5.0,
  badge             VARCHAR(40)      DEFAULT NULL,
  incluye_vuelo     TINYINT(1)       NOT NULL DEFAULT 1,
  incluye_hotel     TINYINT(1)       NOT NULL DEFAULT 1,
  incluye_traslado  TINYINT(1)       NOT NULL DEFAULT 1,
  regimen           ENUM('AD','MP','PC','AI','SA') NOT NULL DEFAULT 'AD',
  plazas_total      SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  plazas_libres     SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  destacado         TINYINT(1)       NOT NULL DEFAULT 0,
  activo            TINYINT(1)       NOT NULL DEFAULT 1,
  created_at        TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (destino_id)   REFERENCES destinos(id)        ON UPDATE CASCADE,
  FOREIGN KEY (categoria_id) REFERENCES categorias_viaje(id) ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO viajes
  (destino_id, categoria_id, nombre, descripcion_corta,
   precio_base, precio_tachado, duracion_noches, rating, badge,
   incluye_vuelo, incluye_hotel, incluye_traslado, regimen,
   plazas_total, plazas_libres, destacado)
VALUES
  (1, 4, 'Santorini Romántico',
   'El viaje perfecto para parejas: vistas al caldera, vino local y cenas al atardecer.',
   1290.00, 1590.00, 7, 5.0, 'Más vendido', 1,1,1,'AD', 16, 4, 1),

  (2, 2, 'Japón Clásico: Tokio & Kioto',
   'De los rascacielos de Tokio a los templos de Kioto: la esencia japonesa en 10 días.',
   1850.00, 2100.00, 10, 5.0, 'Nuevo', 1,1,1,'AD', 18, 6, 1),

  (3, 2, 'Marruecos Imperial',
   'Casablanca, Rabat, Fez y Marrakech: cuatro ciudades imperiales en un circuito.',
   690.00, 890.00, 5, 4.0, 'Oferta', 1,1,1,'MP', 24, 9, 1),

  (4, 1, 'Caribe Mexicano Todo Incluido',
   'Playa del Carmen, Tulum y Cobá: relax, cultura maya y cenotes cristalinos.',
   1100.00, NULL, 8, 5.0, 'Todo incluido', 1,1,1,'AI', 30,14, 1),

  (5, 7, 'Fiordos Noruegos en Profundidad',
   'Bergen, Flåm, Geiranger y Aurora Boreal: la naturaleza nórdica en estado puro.',
   2100.00, 2450.00, 9, 5.0, 'Especial', 1,1,1,'AD', 15, 7, 1),

  (6, 1, 'Bali & Lombok Paraíso',
   'Ubud, Seminyak y las playas vírgenes de Lombok con traslado en ferry privado.',
   1450.00, 1700.00, 12, 4.0, 'Popular', 1,1,1,'AD', 20,11, 1),

  (7, 9, 'París Fin de Semana Deluxe',
   'Hotel 4* en el Marais, Louvre, Montmartre y cena en brasserie histórica.',
   820.00, NULL, 4, 4.9, NULL, 1,1,1,'AD', 25,18, 0),

  (8, 9, 'Lisboa Esencial',
   'Fado, pastéis de nata, barrio de Alfama y Sintra en un finde largo.',
   490.00, 590.00, 4, 4.7, 'Oferta', 1,1,1,'AD', 22,15, 0),

  (9, 4, 'Maldivas Luna de Miel Overwater',
   'Bungalow sobre el agua, buceo en arrecife de coral y cena privada en la playa.',
   2300.00, 2800.00, 7, 5.0, 'Exclusivo', 1,1,1,'PC', 10, 3, 1),

  (10, 2, 'Roma Eterna 6 días',
   'Coliseo, Vaticano, Trastevere y gelato: la historia de la civilización en tus manos.',
   710.00, NULL, 5, 4.8, NULL, 1,1,1,'AD', 20,20, 0),

  (11, 2, 'Tailandia Completa',
   'Bangkok, Chiang Mai, Ko Samui: templos, elefantes y playas tropicales.',
   1350.00, 1600.00, 14, 4.9, 'Popular', 1,1,1,'AD', 18, 5, 1),

  (13, 7, 'Capadocia en Globo',
   'Vuelo al amanecer en globo, casas cueva y las chimeneas de hadas de Göreme.',
   950.00, 1100.00, 5, 4.8, 'Único', 1,1,1,'AD', 16, 6, 1),

  (14, 2, 'Egipto: Faraones y el Nilo',
   'El Cairo, Luxor, Asuán y crucero por el Nilo: 5.000 años de historia.',
   1150.00, 1400.00, 10, 4.7, 'Histórico', 1,1,1,'PC', 20,10, 1);


-- ════════════════════════════════════════════════════════════
--  TABLA: salidas
-- ════════════════════════════════════════════════════════════
CREATE TABLE salidas (
  id            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  viaje_id      INT UNSIGNED     NOT NULL,
  fecha_salida  DATE             NOT NULL,
  fecha_vuelta  DATE             NOT NULL,
  precio_extra  DECIMAL(8,2)     NOT NULL DEFAULT 0.00,
  plazas_libres SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  estado        ENUM('disponible','pocas_plazas','agotado') NOT NULL DEFAULT 'disponible',
  PRIMARY KEY (id),
  FOREIGN KEY (viaje_id) REFERENCES viajes(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO salidas (viaje_id, fecha_salida, fecha_vuelta, precio_extra, plazas_libres, estado) VALUES
  (1, '2026-06-15', '2026-06-22',   0.00,  4, 'pocas_plazas'),
  (1, '2026-07-01', '2026-07-08',  80.00, 12, 'disponible'),
  (1, '2026-08-10', '2026-08-17', 120.00,  8, 'disponible'),
  (2, '2026-09-01', '2026-09-11',   0.00,  6, 'pocas_plazas'),
  (2, '2026-10-15', '2026-10-25',   0.00, 14, 'disponible'),
  (3, '2026-06-05', '2026-06-10',   0.00,  2, 'pocas_plazas'),
  (3, '2026-07-20', '2026-07-25',   0.00, 15, 'disponible'),
  (4, '2026-07-10', '2026-07-18',   0.00, 14, 'disponible'),
  (4, '2026-08-01', '2026-08-09', 150.00,  5, 'pocas_plazas'),
  (5, '2026-07-05', '2026-07-14',   0.00,  7, 'pocas_plazas'),
  (5, '2026-08-20', '2026-08-29',   0.00, 12, 'disponible'),
  (9, '2026-09-10', '2026-09-17', 200.00,  3, 'pocas_plazas'),
  (9, '2027-01-15', '2027-01-22',   0.00,  8, 'disponible');


-- ════════════════════════════════════════════════════════════
--  TABLA: reservas
-- ════════════════════════════════════════════════════════════
CREATE TABLE reservas (
  id           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  usuario_id   INT UNSIGNED     NOT NULL,
  salida_id    INT UNSIGNED     NOT NULL,
  num_adultos  TINYINT UNSIGNED NOT NULL DEFAULT 1,
  num_ninos    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  precio_total DECIMAL(10,2)    NOT NULL,
  estado       ENUM('pendiente','confirmada','pagada','cancelada','completada')
               NOT NULL DEFAULT 'pendiente',
  localizador  VARCHAR(10)      NOT NULL UNIQUE,
  notas        TEXT             DEFAULT NULL,
  created_at   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON UPDATE CASCADE,
  FOREIGN KEY (salida_id)  REFERENCES salidas(id)  ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO reservas (usuario_id, salida_id, num_adultos, num_ninos, precio_total, estado, localizador) VALUES
  (2, 2, 2, 0, 2580.00, 'pagada',     'MN-240601'),
  (3, 4, 2, 0, 3700.00, 'confirmada', 'MN-240602'),
  (4, 6, 1, 0,  690.00, 'pendiente',  'MN-240603'),
  (5, 8, 2, 0, 2200.00, 'pagada',     'MN-240604');


-- ════════════════════════════════════════════════════════════
--  TABLA: valoraciones
-- ════════════════════════════════════════════════════════════
CREATE TABLE valoraciones (
  id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  viaje_id    INT UNSIGNED     NOT NULL,
  usuario_id  INT UNSIGNED     NOT NULL,
  puntuacion  TINYINT UNSIGNED NOT NULL,
  comentario  TEXT             DEFAULT NULL,
  aprobada    TINYINT(1)       NOT NULL DEFAULT 1,
  created_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuario_viaje (usuario_id, viaje_id),
  CONSTRAINT chk_puntuacion CHECK (puntuacion BETWEEN 1 AND 5),
  FOREIGN KEY (viaje_id)  REFERENCES viajes(id)   ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (usuario_id)REFERENCES usuarios(id)  ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO valoraciones (viaje_id, usuario_id, puntuacion, comentario) VALUES
  (1, 4, 5, 'Santorini superó todas nuestras expectativas. Mare Nostrum se ocupó de absolutamente todo. El hotel era espectacular.'),
  (2, 3, 5, 'Viaje a Japón perfecto. Todo organizado al milímetro, hoteles increíbles y guías muy profesionales. Sin duda repetiremos.'),
  (3, 5, 4, 'Primera vez en Marruecos y gracias a ellos fue una experiencia mágica. Precios muy competitivos.'),
  (4, 2, 5, 'Servicio al cliente excepcional. Cuando surgió un problema con el vuelo lo resolvieron en minutos.');


-- ════════════════════════════════════════════════════════════
--  TABLA: ofertas
-- ════════════════════════════════════════════════════════════
CREATE TABLE ofertas (
  id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  viaje_id      INT UNSIGNED  DEFAULT NULL COMMENT 'NULL = aplica a todos',
  codigo        VARCHAR(20)   DEFAULT NULL UNIQUE,
  descripcion   VARCHAR(200)  NOT NULL,
  descuento_pct DECIMAL(5,2)  DEFAULT NULL,
  descuento_eur DECIMAL(8,2)  DEFAULT NULL,
  fecha_inicio  DATE          NOT NULL,
  fecha_fin     DATE          NOT NULL,
  activa        TINYINT(1)    NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  FOREIGN KEY (viaje_id) REFERENCES viajes(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO ofertas (viaje_id, codigo, descripcion, descuento_pct, descuento_eur, fecha_inicio, fecha_fin) VALUES
  (NULL, 'VERANO25',    'Descuento de verano en todos los paquetes',         25.00, NULL,  '2026-05-01', '2026-06-30'),
  (1,    'SANTORINI10', '10% extra en Santorini Romántico',                  10.00, NULL,  '2026-05-01', '2026-07-31'),
  (4,    'CANCUN50',    '50€ de descuento en Caribe Mexicano Todo Incluido',  NULL, 50.00, '2026-06-01', '2026-08-31');


-- ════════════════════════════════════════════════════════════
--  VISTA: viajes completos (para buscador y portada)
-- ════════════════════════════════════════════════════════════
CREATE OR REPLACE VIEW v_viajes_completos AS
SELECT
  v.id,
  v.nombre            AS viaje_nombre,
  v.descripcion_corta,
  v.precio_base,
  v.precio_tachado,
  v.duracion_noches,
  v.rating,
  v.badge,
  v.regimen,
  v.plazas_libres,
  v.destacado,
  v.activo,
  v.incluye_vuelo,
  v.incluye_hotel,
  v.incluye_traslado,
  d.ciudad,
  d.emoji,
  d.color_hex,
  p.nombre            AS pais,
  p.emoji             AS pais_emoji,
  c.nombre            AS categoria,
  c.icono             AS categoria_icono
FROM viajes v
JOIN destinos d         ON d.id = v.destino_id
JOIN paises   p         ON p.id = d.pais_id
JOIN categorias_viaje c ON c.id = v.categoria_id
WHERE v.activo = 1
ORDER BY v.destacado DESC, v.rating DESC;


-- ════════════════════════════════════════════════════════════
--  VISTA: reservas completas (para panel admin)
-- ════════════════════════════════════════════════════════════
CREATE OR REPLACE VIEW v_reservas_completas AS
SELECT
  r.id            AS reserva_id,
  r.localizador,
  r.estado        AS reserva_estado,
  r.num_adultos,
  r.num_ninos,
  r.precio_total,
  r.created_at    AS fecha_reserva,
  u.nombre        AS cliente_nombre,
  u.email         AS cliente_email,
  v.nombre        AS viaje_nombre,
  d.ciudad,
  p.nombre        AS pais,
  s.fecha_salida,
  s.fecha_vuelta
FROM reservas r
JOIN usuarios u ON u.id = r.usuario_id
JOIN salidas  s ON s.id = r.salida_id
JOIN viajes   v ON v.id = s.viaje_id
JOIN destinos d ON d.id = v.destino_id
JOIN paises   p ON p.id = d.pais_id;


-- ════════════════════════════════════════════════════════════
--  ÍNDICES
-- ════════════════════════════════════════════════════════════
CREATE INDEX idx_viajes_destino   ON viajes   (destino_id);
CREATE INDEX idx_viajes_categoria ON viajes   (categoria_id);
CREATE INDEX idx_viajes_precio    ON viajes   (precio_base);
CREATE INDEX idx_salidas_fecha    ON salidas  (fecha_salida);
CREATE INDEX idx_reservas_usuario ON reservas (usuario_id);
CREATE INDEX idx_usuarios_email   ON usuarios (email);

SET foreign_key_checks = 1;

-- ════════════════════════════════════════════════════════════
--  CREDENCIALES DE DEMO
--  ⚠ Ejecuta generar_hashes.php para actualizar los hashes
-- ════════════════════════════════════════════════════════════
--  ADMIN:
--    admin@marenostrum.es  →  Admin2024!
--
--  CLIENTES:
--    carlos@ejemplo.com    →  1234
--    ana@ejemplo.com       →  abcd
--    rosa@ejemplo.com      →  marrakech
--    javier@ejemplo.com    →  cancun24
-- ════════════════════════════════════════════════════════════
