# Anexos B y C del Manual de usuario

Transcripción del script de instalación y del código fuente PHP de Kercado (Avance 3). Los valores de conexión se muestran con la copia de ejemplo `app/config.example.php`, sin contraseñas reales.

## Anexo B. Script SQL completo de instalación

Archivo `sql/kercado.sql`. Se ejecuta desde phpMyAdmin con la base de datos ya creada y seleccionada. No crea la base: en InfinityFree se crea desde el panel. Importarlo otra vez deja los datos como al inicio.

```sql
-- hecho por piero. este archivo arma la base de kercado, crea las siete
-- tablas y las llena con los mismos vecinos, productos y pedidos que tenía
-- js/datos.js en el avance 2, no crea la base porque en infinityfree la base
-- se crea desde el panel del hosting y aquí solo se importa, y como borra las
-- tablas antes de crearlas, importarlo otra vez deja todo como al inicio

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS pago;
DROP TABLE IF EXISTS detalle_pedido;
DROP TABLE IF EXISTS pedido;
DROP TABLE IF EXISTS imagen_publicacion;
DROP TABLE IF EXISTS publicacion;
DROP TABLE IF EXISTS residente;
DROP TABLE IF EXISTS categoria;

-- las categorías del catálogo, el id es un texto corto sin tildes porque
-- viaja en la dirección, por ejemplo catalogo.php?categoria=postres
CREATE TABLE categoria (
  idCategoria VARCHAR(30)  NOT NULL,
  nombre      VARCHAR(60)  NOT NULL,
  descripcion VARCHAR(200) NOT NULL DEFAULT '',
  PRIMARY KEY (idCategoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- los vecinos del condominio, cada uno compra y vende con la misma cuenta,
-- la clave se guarda como hash y el rol admin es solo para la administración
CREATE TABLE residente (
  idResidente        INT          NOT NULL AUTO_INCREMENT,
  nombres            VARCHAR(60)  NOT NULL,
  apellidos          VARCHAR(60)  NOT NULL,
  correo             VARCHAR(120) NOT NULL,
  claveHash          VARCHAR(255) NOT NULL,
  telefono           VARCHAR(9)   NOT NULL,
  torre              CHAR(1)      NOT NULL,
  numeroDepartamento VARCHAR(4)   NOT NULL,
  rol                ENUM('residente','admin') NOT NULL DEFAULT 'residente',
  estado             ENUM('Activo','Pendiente','Inactivo') NOT NULL DEFAULT 'Pendiente',
  fechaRegistro      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idResidente),
  UNIQUE KEY uq_residente_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- lo que cada vecino ofrece, si se borra la categoría la publicación se queda
-- sin categoría, y si se borra el vecino se van con él sus publicaciones
CREATE TABLE publicacion (
  idPublicacion    INT          NOT NULL AUTO_INCREMENT,
  titulo           VARCHAR(80)  NOT NULL,
  descripcion      VARCHAR(500) NOT NULL,
  precio           DECIMAL(8,2) NOT NULL,
  stock            INT          NOT NULL,
  horario          VARCHAR(40)  NOT NULL DEFAULT '',
  idCategoria      VARCHAR(30)  NULL,
  idResidente      INT          NOT NULL,
  estado           ENUM('Activa','Baja','Observada') NOT NULL DEFAULT 'Activa',
  fechaPublicacion DATE         NOT NULL,
  PRIMARY KEY (idPublicacion),
  KEY idx_publicacion_categoria (idCategoria),
  KEY idx_publicacion_residente (idResidente),
  CONSTRAINT fk_publicacion_categoria FOREIGN KEY (idCategoria)
    REFERENCES categoria (idCategoria) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_publicacion_residente FOREIGN KEY (idResidente)
    REFERENCES residente (idResidente) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- las fotos de cada publicación van en su propia tabla porque una publicación
-- tiene varias, la de orden 0 es la principal
CREATE TABLE imagen_publicacion (
  idImagen      INT          NOT NULL AUTO_INCREMENT,
  idPublicacion INT          NOT NULL,
  ruta          VARCHAR(255) NOT NULL,
  orden         TINYINT      NOT NULL DEFAULT 0,
  PRIMARY KEY (idImagen),
  KEY idx_imagen_publicacion (idPublicacion),
  CONSTRAINT fk_imagen_publicacion FOREIGN KEY (idPublicacion)
    REFERENCES publicacion (idPublicacion) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- cada pedido es de un comprador a un vendedor, no dejamos borrar a un vecino
-- que tenga pedidos para no perder el historial
CREATE TABLE pedido (
  idPedido          INT           NOT NULL AUTO_INCREMENT,
  codigo            VARCHAR(10)   NOT NULL,
  fechaHora         DATETIME      NOT NULL,
  idComprador       INT           NOT NULL,
  idVendedor        INT           NOT NULL,
  total             DECIMAL(10,2) NOT NULL,
  estado            ENUM('Pendiente','Aceptado','En preparación','Entregado','Cancelado') NOT NULL DEFAULT 'Pendiente',
  motivoCancelacion VARCHAR(200)  NOT NULL DEFAULT '',
  PRIMARY KEY (idPedido),
  UNIQUE KEY uq_pedido_codigo (codigo),
  KEY idx_pedido_comprador (idComprador),
  KEY idx_pedido_vendedor (idVendedor),
  CONSTRAINT fk_pedido_comprador FOREIGN KEY (idComprador)
    REFERENCES residente (idResidente) ON DELETE RESTRICT,
  CONSTRAINT fk_pedido_vendedor FOREIGN KEY (idVendedor)
    REFERENCES residente (idResidente) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- los productos de cada pedido, copiamos el título y el precio del momento
-- de la compra para que el pedido conserve lo que se acordó aunque el
-- vendedor cambie su publicación después
CREATE TABLE detalle_pedido (
  idDetalle      INT           NOT NULL AUTO_INCREMENT,
  idPedido       INT           NOT NULL,
  idPublicacion  INT           NULL,
  titulo         VARCHAR(80)   NOT NULL,
  cantidad       INT           NOT NULL,
  precioUnitario DECIMAL(8,2)  NOT NULL,
  subtotal       DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (idDetalle),
  KEY idx_detalle_pedido (idPedido),
  KEY idx_detalle_publicacion (idPublicacion),
  CONSTRAINT fk_detalle_pedido FOREIGN KEY (idPedido)
    REFERENCES pedido (idPedido) ON DELETE CASCADE,
  CONSTRAINT fk_detalle_publicacion FOREIGN KEY (idPublicacion)
    REFERENCES publicacion (idPublicacion) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- el pago acordado de cada pedido, kercado no cobra, solo anota el método
-- que eligió el comprador y si el vendedor ya recibió el dinero
CREATE TABLE pago (
  idPago   INT           NOT NULL AUTO_INCREMENT,
  idPedido INT           NOT NULL,
  metodo   ENUM('Efectivo contra entrega','Yape','Plin') NOT NULL,
  monto    DECIMAL(10,2) NOT NULL,
  estado   ENUM('Por pagar','Pagado','Anulado') NOT NULL DEFAULT 'Por pagar',
  PRIMARY KEY (idPago),
  UNIQUE KEY uq_pago_pedido (idPedido),
  CONSTRAINT fk_pago_pedido FOREIGN KEY (idPedido)
    REFERENCES pedido (idPedido) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- las cinco categorías del catálogo
INSERT INTO categoria (idCategoria, nombre, descripcion) VALUES
  ('comida-preparada', 'Comida preparada', 'Menús, platos de fondo y comida lista para servir'),
  ('postres', 'Postres', 'Tortas, queques, alfajores y dulces caseros'),
  ('panaderia', 'Panadería', 'Panes, empanadas y galletas horneadas en casa'),
  ('bebidas', 'Bebidas', 'Refrescos, jugos y bebidas heladas'),
  ('abarrotes', 'Abarrotes', 'Arroz, menestras y productos de despensa');

-- los vecinos, el id sigue el orden del avance 2 (R-001 es el 1), todos
-- entran con la clave Kercado2026 guardada como hash, sofía sigue pendiente
-- y la última cuenta es la de la administración del condominio
INSERT INTO residente (idResidente, nombres, apellidos, correo, claveHash, telefono, torre, numeroDepartamento, rol, estado) VALUES
  (1, 'Carmen', 'Rojas', 'carmen.rojas@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '987654321', 'C', '504', 'residente', 'Activo'),
  (2, 'María', 'Torres', 'maria.torres@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '986112233', 'B', '402', 'residente', 'Activo'),
  (3, 'Gregorio', 'Torres', 'gregorio.torres@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '985223344', 'C', '301', 'residente', 'Activo'),
  (4, 'Micaela', 'Jiménez', 'micaela.jimenez@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '984334455', 'A', '111', 'residente', 'Activo'),
  (5, 'Rafael', 'Ramírez', 'rafael.ramirez@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '983445566', 'D', '215', 'residente', 'Activo'),
  (6, 'Luis', 'Castro', 'luis.castro@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '982556677', 'B', '115', 'residente', 'Activo'),
  (7, 'Ana', 'López', 'ana.lopez@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '981667788', 'A', '108', 'residente', 'Activo'),
  (8, 'Nicolás', 'Medina', 'nicolas.medina@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '980778899', 'A', '106', 'residente', 'Activo'),
  (9, 'Nataly', 'Aguirre', 'nataly.aguirre@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '979889900', 'C', '254', 'residente', 'Activo'),
  (10, 'Ernesto', 'Fernández', 'ernesto.fernandez@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '978990011', 'B', '222', 'residente', 'Activo'),
  (11, 'Jorge', 'Salazar', 'jorge.salazar@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '977101112', 'A', '203', 'residente', 'Activo'),
  (12, 'Rosa', 'Quispe', 'rosa.quispe@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '976121314', 'D', '601', 'residente', 'Activo'),
  (13, 'Diego', 'Vargas', 'diego.vargas@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '975141516', 'B', '307', 'residente', 'Activo'),
  (14, 'Lucía', 'Fernández', 'lucia.fernandez@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '974161718', 'C', '110', 'residente', 'Activo'),
  (15, 'Martín', 'Paredes', 'martin.paredes@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '973181920', 'A', '502', 'residente', 'Activo'),
  (16, 'Sofía', 'Mendoza', 'sofia.mendoza@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '972202122', 'D', '410', 'residente', 'Pendiente'),
  (17, 'Administración', 'Kercado', 'administracion@kercado.pe', '$2y$10$/kIHQD6BU1QTr9uiLhoeu.ZkNdIFIG2nFs/NjncZj2v1lETYr2Thy', '912345678', 'A', '101', 'admin', 'Activo');

-- las catorce publicaciones, numeradas en el orden en que estaban en el
-- avance 2, así quedan los ids viejos: PB-0001 es 1, PB-0002 es 2, PB-0003 es 3, PB-0004 es 4, PB-0005 es 5, PB-0006 es 6, PB-0007 es 7, PB-0008 es 8, PB-0009 es 9, PB-0021 es 10, PB-0022 es 11, PB-0025 es 12, PB-0027 es 13, PB-0030 es 14
INSERT INTO publicacion (idPublicacion, titulo, descripcion, precio, stock, horario, idCategoria, idResidente, estado, fechaPublicacion) VALUES
  (1, 'Torta de Chocolate Casera', 'Bizcocho húmedo de chocolate con fudge y pecanas, sale para doce porciones y se entrega en caja.', 24.00, 12, '9:00 a 20:00', 'postres', 2, 'Activa', '2026-08-03'),
  (2, 'Torta de 3 leches', 'Tres leches clásica con canela por encima, se entrega bien fría y alcanza para ocho porciones.', 28.00, 6, '10:00 a 19:00', 'postres', 3, 'Activa', '2026-08-04'),
  (3, 'Pan Baguette', 'Baguette crocante horneado cada mañana, se vende por unidad.', 2.50, 40, '6:30 a 11:00', 'panaderia', 4, 'Activa', '2026-08-05'),
  (4, 'Galletas con Chispas de Chocolate', 'Bolsa de seis galletas grandes con chispas de chocolate, hechas el mismo día.', 6.00, 20, '15:00 a 20:00', 'panaderia', 5, 'Activa', '2026-08-06'),
  (5, 'Refresco Chicha Morada', 'Chicha morada casera de maíz morado con piña y canela, botella de un litro.', 7.50, 15, '11:00 a 18:00', 'bebidas', 6, 'Activa', '2026-08-07'),
  (6, 'Refresco Camu Camu', 'Refresco de camu camu natural, poco dulce, botella de un litro.', 8.00, 10, '11:00 a 18:00', 'bebidas', 7, 'Activa', '2026-08-08'),
  (7, 'Lomo Saltado de Res', 'Lomo saltado al wok con papas fritas y arroz blanco, porción generosa para una persona.', 30.00, 8, '12:00 a 15:00', 'comida-preparada', 8, 'Activa', '2026-08-09'),
  (8, 'Pollo a la Brasa Entero', 'Pollo entero a la brasa con papas fritas, ensalada y cremas, alcanza para cuatro personas.', 75.00, 5, '18:00 a 22:00', 'comida-preparada', 9, 'Activa', '2026-08-10'),
  (9, 'Arroz Superior Blanco de Primera 10 kg', 'Saco de arroz superior de diez kilos, sellado, se entrega en la puerta del departamento.', 25.50, 9, '9:00 a 18:00', 'abarrotes', 10, 'Activa', '2026-08-11'),
  (10, 'Empanadas de Carne', 'Empanadas horneadas rellenas de carne, huevo y aceituna, el precio es por unidad.', 4.50, 18, '16:00 a 20:00', 'panaderia', 1, 'Activa', '2026-08-17'),
  (11, 'Alfajores de Maicena (caja x6)', 'Caja de seis alfajores de maicena con manjar blanco y coco rallado.', 12.00, 7, '10:00 a 20:00', 'postres', 1, 'Activa', '2026-08-18'),
  (12, 'Ají de Gallina con Arroz', 'Ají de gallina cremoso con papa amarilla, huevo y arroz blanco, el precio es por porción.', 16.00, 10, '12:00 a 15:00', 'comida-preparada', 1, 'Activa', '2026-08-21'),
  (13, 'Queque de Naranja', 'Queque entero de naranja con glaseado, esponjoso, alcanza para diez tajadas.', 22.00, 3, '10:00 a 20:00', 'postres', 1, 'Activa', '2026-08-24'),
  (14, 'Limonada Frozen (1 litro)', 'Limonada frozen recién licuada con hierbabuena, botella de un litro.', 9.50, 12, '11:00 a 19:00', 'bebidas', 1, 'Activa', '2026-08-27');

-- las fotos de cada publicación, la de orden 0 es la que sale en el catálogo
INSERT INTO imagen_publicacion (idImagen, idPublicacion, ruta, orden) VALUES
  (1, 1, 'assets/img/catalogos/torta-chocolate.jpg', 0),
  (2, 1, 'assets/img/catalogos/torta-mini-1.jpg', 1),
  (3, 1, 'assets/img/catalogos/torta-mini-2.jpg', 2),
  (4, 1, 'assets/img/catalogos/torta-mini-3.jpg', 3),
  (5, 1, 'assets/img/catalogos/torta-mini-4.jpg', 4),
  (6, 2, 'assets/img/catalogos/torta-tresleches.jpg', 0),
  (7, 2, 'assets/img/catalogos/tortatresleches-mini-1.jpg', 1),
  (8, 2, 'assets/img/catalogos/tortatresleches-mini-2.jpg', 2),
  (9, 2, 'assets/img/catalogos/tortatresleches-mini-3.jpg', 3),
  (10, 3, 'assets/img/catalogos/pan-baguette.jpg', 0),
  (11, 4, 'assets/img/catalogos/galletas-chocolate.jpg', 0),
  (12, 5, 'assets/img/catalogos/chicha-morada.jpg', 0),
  (13, 6, 'assets/img/catalogos/camu-camu.jpg', 0),
  (14, 7, 'assets/img/catalogos/lomo-saltado.jpg', 0),
  (15, 8, 'assets/img/catalogos/pollo-a-la-brasa-entero.jpg', 0),
  (16, 9, 'assets/img/catalogos/arroz-superior-BP-10Kg.jpg', 0),
  (17, 10, 'assets/img/catalogos/empanadas-carne.jpg', 0),
  (18, 11, 'assets/img/catalogos/alfajores-maicena.jpg', 0),
  (19, 12, 'assets/img/catalogos/aji-de-gallina.jpg', 0),
  (20, 13, 'assets/img/catalogos/queque-naranja.jpg', 0),
  (21, 14, 'assets/img/catalogos/limonada-frozen.jpg', 0);

-- los pedidos del avance 2, el id es el número del código, KC-0098 es el 98
INSERT INTO pedido (idPedido, codigo, fechaHora, idComprador, idVendedor, total, estado, motivoCancelacion) VALUES
  (98, 'KC-0098', '2026-08-31 17:20:00', 11, 1, 27.00, 'Entregado', ''),
  (101, 'KC-0101', '2026-09-01 10:15:00', 1, 2, 24.00, 'Entregado', ''),
  (107, 'KC-0107', '2026-09-02 07:40:00', 1, 4, 10.00, 'Entregado', ''),
  (110, 'KC-0110', '2026-09-03 12:05:00', 12, 1, 32.00, 'Entregado', ''),
  (115, 'KC-0115', '2026-09-04 12:30:00', 1, 8, 60.00, 'Cancelado', 'se terminó la carne antes de la hora del almuerzo'),
  (118, 'KC-0118', '2026-09-05 16:45:00', 13, 1, 22.00, 'Cancelado', 'el comprador avisó que ese día no iba a estar en su departamento'),
  (122, 'KC-0122', '2026-09-06 13:10:00', 1, 6, 15.00, 'Entregado', ''),
  (127, 'KC-0127', '2026-09-07 15:30:00', 14, 1, 19.00, 'Pendiente', ''),
  (130, 'KC-0130', '2026-09-08 16:00:00', 1, 5, 12.00, 'Pendiente', ''),
  (133, 'KC-0133', '2026-09-08 19:25:00', 15, 1, 48.00, 'Pendiente', ''),
  (134, 'KC-0134', '2026-09-09 11:50:00', 1, 7, 8.00, 'Pendiente', '');

-- lo que se pidió en cada pedido, con el título y el precio de ese momento
INSERT INTO detalle_pedido (idDetalle, idPedido, idPublicacion, titulo, cantidad, precioUnitario, subtotal) VALUES
  (1, 98, 10, 'Empanadas de carne', 6, 4.50, 27.00),
  (2, 101, 1, 'Torta de Chocolate Casera', 1, 24.00, 24.00),
  (3, 107, 3, 'Pan Baguette', 4, 2.50, 10.00),
  (4, 110, 12, 'Ají de gallina con arroz', 2, 16.00, 32.00),
  (5, 115, 7, 'Lomo Saltado de Res', 2, 30.00, 60.00),
  (6, 118, 13, 'Queque de naranja', 1, 22.00, 22.00),
  (7, 122, 5, 'Refresco Chicha Morada', 2, 7.50, 15.00),
  (8, 127, 14, 'Limonada frozen (1 litro)', 2, 9.50, 19.00),
  (9, 130, 4, 'Galletas con Chispas de Chocolate', 2, 6.00, 12.00),
  (10, 133, 11, 'Alfajores de maicena (caja x6)', 4, 12.00, 48.00),
  (11, 134, 6, 'Refresco Camu Camu', 1, 8.00, 8.00);

-- el pago acordado de cada pedido
INSERT INTO pago (idPago, idPedido, metodo, monto, estado) VALUES
  (1, 98, 'Efectivo contra entrega', 27.00, 'Pagado'),
  (2, 101, 'Yape', 24.00, 'Pagado'),
  (3, 107, 'Efectivo contra entrega', 10.00, 'Pagado'),
  (4, 110, 'Plin', 32.00, 'Pagado'),
  (5, 115, 'Yape', 60.00, 'Anulado'),
  (6, 118, 'Efectivo contra entrega', 22.00, 'Anulado'),
  (7, 122, 'Plin', 15.00, 'Pagado'),
  (8, 127, 'Yape', 19.00, 'Por pagar'),
  (9, 130, 'Efectivo contra entrega', 12.00, 'Por pagar'),
  (10, 133, 'Plin', 48.00, 'Por pagar'),
  (11, 134, 'Yape', 8.00, 'Por pagar');

-- el siguiente pedido que se registre sigue después del mayor código
ALTER TABLE pedido AUTO_INCREMENT = 135;

SET FOREIGN_KEY_CHECKS = 1;
```

## Anexo C. Código fuente PHP

### C.1 Configuración y conexión

#### app/config.example.php

```php
<?php
/*
  hecho por piero. esta es la copia de ejemplo de config.php, sin claves
  reales, para que cualquiera del equipo sepa qué valores poner. para usarla
  se copia como config.php y se completan los datos de su servidor.
*/

// el servidor de mysql, en xampp es localhost y en infinityfree es el que
// sale en el panel, algo como sqlXXX.infinityfree.com
define("BD_SERVIDOR", "localhost");

// el nombre de la base, en xampp la creamos como kercado y en infinityfree
// el panel le pone delante el usuario, queda como if0_XXXXXXXX_kercado
define("BD_NOMBRE", "kercado");

// el usuario y la clave de mysql, en xampp es root sin clave y en
// infinityfree son los que da el panel en la parte de mysql
define("BD_USUARIO", "root");
define("BD_CLAVE", "");

// mientras probamos en xampp lo dejamos en true para ver el error técnico,
// en el hosting va en false para que el vecino no vea detalles de la base
define("MODO_DESARROLLO", true);

```

#### app/conexion.php

```php
<?php
/*
  hecho por piero. abre la conexión con mysql usando pdo, la guardamos en
  una variable static para que en una misma petición se abra una sola vez
  aunque almacen.php llame a conexion() muchas veces
*/

require_once __DIR__ . "/config.php";

function conexion(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = "mysql:host=" . BD_SERVIDOR . ";dbname=" . BD_NOMBRE . ";charset=utf8mb4";

    // con excepciones nos enteramos de cualquier error, las filas llegan
    // como arreglos con el nombre de la columna, y sin emular las
    // sentencias preparadas mysql recibe los datos aparte del sql
    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, BD_USUARIO, BD_CLAVE, $opciones);
    } catch (PDOException $error) {
        // si la base no responde no tiene sentido seguir, avisamos con un
        // 503 que es el código de servicio no disponible
        http_response_code(503);
        header("Content-Type: text/html; charset=utf-8");
        echo "<!DOCTYPE html><html lang=\"es\"><head><meta charset=\"UTF-8\">";
        echo "<title>Kercado no está disponible</title></head><body>";
        echo "<h1>Kercado no está disponible en este momento</h1>";
        echo "<p>No pudimos conectarnos con la base de datos, vuelve a intentarlo en unos minutos.</p>";
        if (MODO_DESARROLLO) {
            echo "<p>" . htmlspecialchars($error->getMessage(), ENT_QUOTES, "UTF-8") . "</p>";
        }
        echo "</body></html>";
        exit;
    }

    return $pdo;
}

```

#### app/.htaccess

```apache
Require all denied

```

#### uploads/.htaccess

```apache
# aquí solo se guardan las fotos que suben los vecinos, así que apagamos
# php para que nadie pueda subir un archivo y hacerlo correr
<IfModule mod_php.c>
  php_flag engine off
</IfModule>
<IfModule mod_php7.c>
  php_flag engine off
</IfModule>
<IfModule mod_php8.c>
  php_flag engine off
</IfModule>
<FilesMatch "\.(php|phtml|phar|php[0-9])$">
  Require all denied
</FilesMatch>

```

### C.2 Funciones comunes y plantilla

#### app/funciones.php

```php
<?php
/*
  hecho por piero. aquí están las funciones que usan todas las páginas del
  lado del servidor, arranca la sesión de forma segura, escapa lo que se
  imprime, protege los formularios con un token, guarda los avisos para la
  siguiente página y revisa las fotos que suben los vecinos
*/

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/conexion.php";

// la cookie de la sesión no la puede leer javascript, no viaja cuando otro
// sitio nos manda un formulario, y si hay https solo viaja cifrada, el path
// vacío hace que valga para la carpeta donde esté el sitio, así funciona
// igual en localhost/kercado/ que en la raíz del hosting
if (session_status() === PHP_SESSION_NONE) {
    $hayHttps = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

    ini_set("session.use_strict_mode", "1");
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "",
        "secure" => $hayHttps,
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();
}


// formatos que se ven en todo el sitio

// todo lo que se imprime en el html pasa por aquí, así un nombre con
// etiquetas se ve como texto y no se ejecuta
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}

// el precio siempre igual, con S/ y dos decimales, 8 sale S/ 8.00
function formatearPrecio($numero): string
{
    return "S/ " . number_format((float) $numero, 2, ".", "");
}

// pasa 2026-10-13 o 2026-10-13 18:42:00 a 13/10/2026, cortamos el texto
// igual que en javascript para no depender de la zona horaria
function formatearFecha($fecha): string
{
    $partes = explode("-", substr((string) $fecha, 0, 10));

    if (count($partes) !== 3) {
        return "";
    }

    return $partes[2] . "/" . $partes[1] . "/" . $partes[0];
}

// el nombre y el apellido juntos, o un texto genérico si no hay residente
function nombreCompleto(?array $residente): string
{
    if ($residente === null) {
        return "Vecino del condominio";
    }

    return $residente["nombres"] . " " . $residente["apellidos"];
}

// la torre y el departamento como salen en todo el sitio
function textoUnidad(?array $residente): string
{
    if ($residente === null) {
        return "";
    }

    return "Torre " . $residente["torre"] . ", Dpto. " . $residente["numeroDepartamento"];
}

// la clase de color de cada estado, sirve para pedidos y publicaciones, es
// la misma lógica que tenía base.js en el avance 2
function claseEstado(string $estado): string
{
    if ($estado === "Aceptado") {
        return "estado estado--aceptado";
    }
    if ($estado === "En preparación") {
        return "estado estado--preparacion";
    }
    if ($estado === "Entregado" || $estado === "Activa") {
        return "estado estado--entregado";
    }
    if ($estado === "Cancelado" || $estado === "Baja") {
        return "estado estado--cancelado";
    }
    return "estado estado--pendiente";
}


// lo que llega de los formularios y de la dirección

function seEnvioFormulario(): bool
{
    return $_SERVER["REQUEST_METHOD"] === "POST";
}

// si el campo no vino o vino como arreglo devolvemos texto vacío, así la
// página nunca recibe algo raro
function textoPost(string $campo): string
{
    if (!isset($_POST[$campo]) || !is_string($_POST[$campo])) {
        return "";
    }

    return trim($_POST[$campo]);
}

function textoGet(string $campo): string
{
    if (!isset($_GET[$campo]) || !is_string($_GET[$campo])) {
        return "";
    }

    return trim($_GET[$campo]);
}

function enteroPost(string $campo): int
{
    return (int) textoPost($campo);
}

function enteroGet(string $campo): int
{
    return (int) textoGet($campo);
}


// protección de los formularios

// cada sesión tiene un token secreto que va escondido en cada formulario,
// otro sitio no lo conoce, así no puede mandar formularios a nombre del vecino
function campoCsrf(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="csrf" value="' . e($_SESSION["csrf"]) . '">';
}

// compara el token del formulario con el de la sesión, hash_equals tarda lo
// mismo aunque fallen los primeros caracteres, así no se puede adivinar
function comprobarCsrf(): void
{
    $enviado = textoPost("csrf");

    if (empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], $enviado)) {
        http_response_code(400);
        header("Content-Type: text/html; charset=utf-8");
        echo "<!DOCTYPE html><html lang=\"es\"><head><meta charset=\"UTF-8\">";
        echo "<title>No pudimos procesar el formulario</title></head><body>";
        echo "<h1>No pudimos procesar el formulario</h1>";
        echo "<p>Puede que la página haya estado abierta mucho tiempo, vuelve atrás, recarga la página y envíalo otra vez.</p>";
        echo "<p><a href=\"index.php\">Volver al inicio</a></p>";
        echo "</body></html>";
        exit;
    }
}


// avisos y redirecciones

// guarda el aviso en la sesión porque después de un formulario siempre
// redirigimos, y la plantilla lo muestra en la página siguiente
function avisar(string $texto, string $tipo = "ok"): void
{
    if ($tipo !== "error") {
        $tipo = "ok";
    }

    $_SESSION["avisos"][] = ["texto" => $texto, "tipo" => $tipo];
}

function redirigir(string $pagina): never
{
    header("Location: " . $pagina);
    exit;
}

// solo deja volver a páginas nuestras, como panel.php o producto.php?id=3,
// si alguien pone la dirección de otro sitio mandamos al inicio
function paginaSegura(string $volver): string
{
    if (preg_match('/^[a-z]+\.php(\?[^:]*)?$/', $volver) === 1) {
        return $volver;
    }

    return "index.php";
}

// la página donde está el vecino con su query, por ejemplo
// producto.php?id=3, para que después de ingresar vuelva ahí mismo
function paginaActual(): string
{
    $pagina = basename(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH) ?? "");
    $query = $_SERVER["QUERY_STRING"] ?? "";

    if ($pagina === "") {
        $pagina = "index.php";
    }
    if ($query !== "") {
        $pagina = $pagina . "?" . $query;
    }

    return $pagina;
}

// las páginas privadas la llaman al empezar, sesionActual() está en
// almacen.php y revisa en la base que la cuenta siga activa
function exigirSesion(): array
{
    $residente = sesionActual();

    if ($residente === null) {
        avisar("primero ingresa con tu cuenta", "error");
        redirigir("registro.php?volver=" . urlencode(paginaActual()));
    }

    return $residente;
}

// como exigirSesion pero además tiene que ser de la administración, si no
// lo es le mostramos una página que explica por qué no puede entrar
function exigirAdmin(): array
{
    $residente = exigirSesion();

    if (!esAdmin($residente)) {
        http_response_code(403);
        abrirPagina("Sin permiso", "Esta parte es solo para la administración del condominio.", "");
        echo '<section class="seccion"><div class="contenedor">';
        echo '<h1 class="titulo-seccion">Esta parte es solo para la administración</h1>';
        echo '<p>Tu cuenta es de vecino, por eso no puedes ver la administración del condominio.</p>';
        echo '<p><a class="boton" href="panel.php">Ir a mi panel</a></p>';
        echo '</div></section>';
        cerrarPagina();
        exit;
    }

    return $residente;
}


// las fotos que suben los vecinos

// revisa la foto por su contenido y no por el nombre, porque el nombre se
// puede cambiar, y la guarda con un nombre al azar para que no se pise con
// otra ni se pueda adivinar
function recibirImagen(string $campo): ?string
{
    $tipos = [
        IMAGETYPE_JPEG => "jpg",
        IMAGETYPE_PNG => "png",
        IMAGETYPE_WEBP => "webp",
    ];

    if (!isset($_FILES[$campo])) {
        return null;
    }

    $archivo = $_FILES[$campo];

    if (is_array($archivo["error"])) {
        throw new RuntimeException("sube una sola foto");
    }
    if ($archivo["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($archivo["error"] === UPLOAD_ERR_INI_SIZE || $archivo["error"] === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException("la foto pesa más de 2 MB, prueba con una más liviana");
    }
    if ($archivo["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("no pudimos recibir la foto, vuelve a intentarlo");
    }
    if ($archivo["size"] > 2 * 1024 * 1024) {
        throw new RuntimeException("la foto pesa más de 2 MB, prueba con una más liviana");
    }

    $info = @getimagesize($archivo["tmp_name"]);
    if ($info === false || !isset($tipos[$info[2]])) {
        throw new RuntimeException("la foto tiene que ser jpg, png o webp");
    }

    $nombre = bin2hex(random_bytes(12)) . "." . $tipos[$info[2]];

    if (!move_uploaded_file($archivo["tmp_name"], __DIR__ . "/../uploads/" . $nombre)) {
        throw new RuntimeException("no pudimos guardar la foto, vuelve a intentarlo");
    }

    return "uploads/" . $nombre;
}

// imprime el error de un campo debajo de él, o nada si ese campo está bien
function pintarErrorCampo(array $errores, string $campo): void
{
    if (isset($errores[$campo])) {
        echo e($errores[$campo]);
    }
}

```

#### app/plantilla.php

```php
<?php
/*
  hecho por piero. esta es la plantilla de todas las páginas, antes la
  copiábamos a mano en cada html y ahora la arma php, así el header y el
  footer están en un solo lugar, abrirPagina() pinta desde el doctype
  hasta el main y cerrarPagina() pinta el pie, el diálogo, los avisos, el
  chat de ayuda y los scripts
*/

require_once __DIR__ . "/funciones.php";
require_once __DIR__ . "/almacen.php";

// devuelve la clase y el aria-current del enlace del menú si es la página
// donde está el vecino, producto cuenta como catálogo y publicar como
// panel porque se llega desde ahí
function marcaDelMenu(string $enlace, string $paginaActual): string
{
    if ($paginaActual === "producto") {
        $paginaActual = "catalogo";
    }
    if ($paginaActual === "publicar") {
        $paginaActual = "panel";
    }

    if ($enlace === $paginaActual) {
        return 'class="menu__enlace menu__enlace--activo" aria-current="page"';
    }

    return 'class="menu__enlace"';
}

function abrirPagina(string $titulo, string $descripcion, string $paginaActual): void
{
    $residente = sesionActual();
    $cantidad = cantidadEnCarrito();
    $buscado = textoGet("q");
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <!-- con esto las tildes y las eñes se ven bien en el navegador -->
  <meta charset="UTF-8">

  <!-- esta línea hace que en el celular la página use el ancho real de la
       pantalla, así el diseño se acomoda bien -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- la descripción y el título los manda cada página al llamar a
       abrirPagina() -->
  <meta name="description" content="<?= e($descripcion) ?>">
  <meta name="author" content="Equipo Kercado, Taller de Programación Web, UTP">
  <title><?= e($titulo) ?> · Kercado</title>

  <!-- enlazamos la misma hoja de estilos que usan todas las páginas -->
  <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

  <!-- este enlace solo se ve al apretar tab, sirve para que quien navega
       con el teclado salte directo al contenido sin pasar por el menú -->
  <a class="saltar" href="#contenido">Saltar al contenido</a>

  <!-- esta es la cabecera, es la misma en todas las páginas del sitio,
       tiene el logo, el buscador, el carrito, la cuenta del vecino y el
       menú -->
  <header class="encabezado">

    <div class="contenedor encabezado__fila">

      <!-- el logo lleva a la página de inicio -->
      <a class="logo" href="index.php">
        <span>Ker<span class="logo__acento">cado</span>
          <span class="logo__bajada">Condominio Las Palmas 357</span>
        </span>
      </a>

      <!-- este botón abre y cierra el menú en el celular, en pantallas
           grandes no se ve, aria-expanded dice si el menú está abierto -->
      <button class="menu-boton" type="button" id="menu-boton"
              aria-expanded="false" aria-controls="menu-principal">
        <span class="menu-boton__icono" aria-hidden="true"></span>
        Menú
      </button>

      <!-- el buscador manda al catálogo lo que se escribió, y php deja
           escrito en el campo lo que se buscó para que se vea qué se está
           filtrando -->
      <form class="buscador" action="catalogo.php" method="get" role="search">
        <!-- este label no se ve en pantalla, pero lo leen los lectores de
             pantalla que usan las personas con discapacidad visual -->
        <label class="solo-lectores" for="q">Buscar productos</label>
        <input class="buscador__campo" type="search" id="q" name="q"
               value="<?= e($buscado) ?>"
               placeholder="Buscar postres, menús, abarrotes...">
        <button class="buscador__boton" type="submit">Buscar</button>
      </form>

      <div class="encabezado__acciones">

        <!-- el enlace al carrito, el globo con la cantidad lo cuenta php
             desde la sesión y se esconde cuando el carrito está vacío -->
        <a class="encabezado__carrito" href="carrito.php">
          Carrito
          <span class="contador" id="contador-carrito"<?= $cantidad === 0 ? " hidden" : "" ?>><?= $cantidad ?></span>
          <span class="solo-lectores">productos en el carrito</span>
        </a>

        <!-- hay un solo botón para ingresar, porque el vecino usa la misma
             cuenta para comprar y para vender, cuando ya entró php pone su
             nombre y un formulario para salir, es un post con el token
             para que nadie pueda cerrarle la sesión con un simple enlace -->
        <div class="cuenta" id="cuenta">
<?php if ($residente === null) { ?>
          <a class="boton boton--sm" href="registro.php">Ingresar</a>
<?php } else { ?>
          <span class="cuenta__saludo">Hola, <?= e($residente["nombres"]) ?></span>
          <form class="cuenta__salir" action="salir.php" method="post">
            <?= campoCsrf() ?>
            <button class="boton boton--claro boton--sm" type="submit">Salir</button>
          </form>
<?php } ?>
        </div>
      </div>
    </div>

    <!-- este es el menú principal, php marca el enlace de la página donde
         está el vecino, registro solo sale si no ha ingresado y
         administración solo si la cuenta es de la administración -->
    <nav class="menu" id="menu-principal" aria-label="Navegación principal">
      <ul class="contenedor menu__lista">
        <li><a <?= marcaDelMenu("inicio", $paginaActual) ?> href="index.php">Inicio</a></li>
        <li><a <?= marcaDelMenu("catalogo", $paginaActual) ?> href="catalogo.php">Catálogo</a></li>
        <li><a <?= marcaDelMenu("panel", $paginaActual) ?> href="panel.php">Mi panel</a></li>
        <li><a <?= marcaDelMenu("carrito", $paginaActual) ?> href="carrito.php">Carrito</a></li>
<?php if ($residente === null) { ?>
        <li><a <?= marcaDelMenu("registro", $paginaActual) ?> href="registro.php">Registro</a></li>
<?php } ?>
<?php if (esAdmin($residente)) { ?>
        <li><a <?= marcaDelMenu("admin", $paginaActual) ?> href="admin.php">Administración</a></li>
<?php } ?>
      </ul>
    </nav>
  </header>


  <!-- aquí dentro va el contenido de cada página, cada parte en su propia
       section, el id es a donde llega el enlace de saltar al contenido -->
  <main id="contenido">
<?php
}

function cerrarPagina(string $scriptDePagina = ""): void
{
    // sacamos los avisos guardados con avisar() y los borramos, así se
    // muestran una sola vez
    $avisos = $_SESSION["avisos"] ?? [];
    unset($_SESSION["avisos"]);
?>
  </main>


  <!-- este es el pie de página, también es el mismo en todas las páginas,
       tiene información de kercado, el contacto de la administración, el
       reglamento y los integrantes del grupo -->
  <footer class="pie">
    <div class="contenedor pie__grilla">

      <!-- aquí contamos qué es kercado, y que no cobra ni hace entregas,
           debajo van las redes, se abren en otra pestaña para que el vecino
           no pierda la página -->
      <div>
        <h3 class="pie__titulo">Kercado</h3>
        <p class="subtexto">
          Marketplace hiperlocal del condominio Las Palmas 357, Chorrillos.
          Los vecinos publican, los vecinos compran.
        </p>
        <p class="subtexto">
          Kercado no cobra comisiones, no procesa pagos y no gestiona la
          entrega: solo conecta al vecino que vende con el que compra.
        </p>
        <ul class="redes">
          <li>
            <a class="redes__enlace" href="https://www.facebook.com/kercado.pe" target="_blank" rel="noopener" aria-label="Kercado en Facebook">
              <svg class="redes__icono" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 8h3V4h-3c-2.8 0-4 1.7-4 4.3V10H7v4h3v8h4v-8h3l1-4h-4V8.5c0-.3.2-.5.5-.5z"/></svg>
            </a>
          </li>
          <li>
            <a class="redes__enlace" href="https://www.instagram.com/kercado.pe" target="_blank" rel="noopener" aria-label="Kercado en Instagram">
              <svg class="redes__icono" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7zm5 3.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm0 2a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM17.5 5.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg>
            </a>
          </li>
          <li>
            <a class="redes__enlace" href="https://wa.me/51912345678" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
              <svg class="redes__icono" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 2a8 8 0 1 1-4.1 14.9l-.3-.2-2.8.7.8-2.7-.2-.3A8 8 0 0 1 12 4zm-3.2 4c-.2 0-.6.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3 2.4.9 2.9.8 3.4.7.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.4l-1.9-.9c-.3-.1-.5-.1-.7.2l-.8 1c-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.5-.6.3-.5v-.5l-.9-2.1c-.2-.5-.4-.5-.6-.5h-.5z"/></svg>
            </a>
          </li>
          <li>
            <a class="redes__enlace" href="https://www.tiktok.com/@kercado.pe" target="_blank" rel="noopener" aria-label="Kercado en TikTok">
              <svg class="redes__icono" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M16.5 2c.3 2.3 1.7 3.9 4 4.1v3.3c-1.4.1-2.7-.3-4-1.1v6.4A6.3 6.3 0 1 1 11 8.4v3.4a3 3 0 1 0 2.2 2.9V2h3.3z"/></svg>
            </a>
          </li>
        </ul>
      </div>

      <!-- los datos de contacto de la administración del condominio -->
      <div>
        <h3 class="pie__titulo">Administración</h3>
        <ul class="pie__lista">
          <li>Av. Las Palmas 357, Chorrillos, Lima</li>
          <li>Oficina: Torre A, primer piso</li>
          <li>Atención: lunes a sábado, 8:00 a 18:00</li>
          <li><a href="mailto:administracion@laspalmas357.pe">administracion@laspalmas357.pe</a></li>
          <li><a href="tel:+5112345678">(01) 234 5678</a></li>
        </ul>
      </div>

      <!-- estos enlaces llevan a partes de la página de inicio, donde
           explicamos cómo funciona kercado y sus reglas -->
      <div>
        <h3 class="pie__titulo">Reglamento</h3>
        <ul class="pie__lista">
          <li><a href="index.php#como-funciona">Cómo funciona Kercado</a></li>
          <li><a href="index.php#reglas">Reglas de convivencia</a></li>
          <li><a href="index.php#pagos">Métodos de pago aceptados</a></li>
          <li><a href="index.php#faq">Preguntas frecuentes</a></li>
          <li><a href="index.php#nosotros">Quiénes somos</a></li>
        </ul>
      </div>

      <!-- nuestros nombres -->
      <div>
        <h3 class="pie__titulo">Integrantes</h3>
        <ul class="pie__lista">
          <li>Piero Alessandro Pérez Izquierdo</li>
          <li>Edgar Paolo Pérez Román</li>
          <li>Francys Diego Yareta Cortez</li>
          <li>Luis Alberto Huánuco Jiménez</li>
        </ul>
      </div>
    </div>

    <!-- el año lo pone php con la fecha del servidor, y javascript lo
         vuelve a escribir con la del navegador -->
    <div class="pie__legal">
      <p class="mb-0">
        Kercado &copy; <span id="anio"><?= date("Y") ?></span> · Proyecto académico, Taller de Programación Web,
        Universidad Tecnológica del Perú.
      </p>
    </div>
  </footer>


  <!-- el diálogo que pregunta antes de hacer algo que no se puede deshacer,
       como dar de baja una publicación o vaciar el carrito, javascript le
       cambia el título y el texto según lo que se esté confirmando -->
  <dialog class="confirmacion" id="confirmacion" aria-labelledby="confirmacion-titulo">
    <form method="dialog">
      <h2 class="confirmacion__titulo" id="confirmacion-titulo">Confirmar</h2>
      <p id="confirmacion-texto">¿Seguro que quieres continuar?</p>
      <div class="confirmacion__acciones">
        <button class="boton boton--linea boton--sm" type="submit" value="no">No, volver</button>
        <button class="boton boton--sm" type="submit" value="si">Sí, continuar</button>
      </div>
    </form>
  </dialog>

  <!-- aquí salen los avisos flotantes, php pone los que dejó la página
       anterior con avisar() y javascript agrega los suyos, con aria-live
       los lectores de pantalla los leen apenas aparecen -->
  <div class="avisos" id="avisos" aria-live="polite">
<?php foreach ($avisos as $aviso) { ?>
    <p class="aviso-flotante aviso-flotante--<?= $aviso["tipo"] === "error" ? "error" : "ok" ?>"><?= e($aviso["texto"]) ?></p>
<?php } ?>
  </div>

  <!-- el chat de ayuda, el botón flotante abre un panel con preguntas
       frecuentes y un campo para escribir, javascript busca palabras clave
       en lo que se escribe y responde, no usa ningún servicio externo -->
  <div class="chat">
    <button class="chat__boton" type="button" id="chat-boton"
            aria-expanded="false" aria-controls="chat-panel">
      <svg class="chat__icono" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H9l-5 4v-4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/></svg>
      <span>Ayuda</span>
    </button>

    <section class="chat__panel" id="chat-panel" aria-labelledby="chat-titulo" hidden>
      <div class="chat__cabecera">
        <h2 class="chat__titulo" id="chat-titulo">¿En qué te ayudamos?</h2>
        <button class="chat__cerrar" type="button" id="chat-cerrar" aria-label="Cerrar la ayuda">&times;</button>
      </div>

      <!-- aquí aparecen las preguntas y las respuestas, con aria-live el
           lector de pantalla lee cada respuesta nueva -->
      <div class="chat__mensajes" id="chat-mensajes" aria-live="polite">
        <p class="chat__mensaje chat__mensaje--asistente">Hola, elige una pregunta o escribe tu duda.</p>
      </div>

      <div class="chat__preguntas">
        <button class="chat__pregunta" type="button" data-pregunta="¿Cómo compro?">¿Cómo compro?</button>
        <button class="chat__pregunta" type="button" data-pregunta="¿Cómo vendo?">¿Cómo vendo?</button>
        <button class="chat__pregunta" type="button" data-pregunta="¿Qué métodos de pago hay?">Métodos de pago</button>
        <button class="chat__pregunta" type="button" data-pregunta="¿Cómo es la entrega?">Entregas</button>
        <button class="chat__pregunta" type="button" data-pregunta="¿Cómo valido mi cuenta?">Validar mi cuenta</button>
      </div>

      <form class="chat__formulario" id="chat-formulario">
        <label class="solo-lectores" for="chat-campo">Escribe tu pregunta</label>
        <input class="chat__campo" type="text" id="chat-campo" maxlength="200"
               placeholder="Escribe tu pregunta..." autocomplete="off">
        <button class="boton boton--sm" type="submit">Enviar</button>
      </form>
    </section>
  </div>


  <!-- primero va lo común a todas las páginas y después el script de cada
       página, que usa las funciones de base.js -->
  <script src="js/base.js"></script>
<?php if ($scriptDePagina !== "") { ?>
  <script src="<?= e($scriptDePagina) ?>"></script>
<?php } ?>
</body>
</html>
<?php
}

```

### C.3 Capa de datos

#### app/almacen.php

```php
<?php
/*
  hecho por piero. esta es la misma capa de datos del avance 2, la que antes
  era almacen.js, pero ahora lee y escribe en mysql con pdo en vez de
  localStorage, las funciones se llaman igual y devuelven lo mismo, así las
  páginas no cambian su forma de pedir datos, es el único archivo del sitio
  que escribe sql y todas las consultas van con sentencias preparadas
*/
require_once __DIR__ . "/funciones.php";

// la imagen que lleva una publicación cuando no le subieron ninguna
const IMAGEN_POR_DEFECTO = "assets/img/kercado.png";

// los tres métodos de pago que kercado registra, el sitio no cobra
const METODOS_DE_PAGO = ["Efectivo contra entrega", "Yape", "Plin"];

// desde cada estado de un pedido, a cuáles se puede pasar, entregado y
// cancelado no tienen ninguno porque ahí el pedido ya terminó
const TRANSICIONES = [
    "Pendiente" => ["Aceptado", "Cancelado"],
    "Aceptado" => ["En preparación", "Cancelado"],
    "En preparación" => ["Entregado"],
    "Entregado" => [],
    "Cancelado" => []
];

// las columnas del residente que sí pueden salir de este archivo, la
// claveHash nunca se pide en las consultas que devuelven residentes
const COLUMNAS_RESIDENTE = "idResidente, nombres, apellidos, correo, telefono, torre, numeroDepartamento, rol, estado, fechaRegistro";


// ayudas que usan varias funciones de más abajo

// arma "?, ?, ?" con tantos signos como valores, para usar en un IN() sin
// meter los valores dentro del sql
function marcadores(int $cantidad): string
{
    $signos = [];
    for ($i = 0; $i < $cantidad; $i++) {
        $signos[] = "?";
    }
    return implode(", ", $signos);
}

// ejecuta una consulta preparada y devuelve todas las filas
function consultar(string $sql, array $parametros = []): array
{
    $sentencia = conexion()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia->fetchAll();
}

// ejecuta una consulta preparada y devuelve la primera fila o null
function consultarUna(string $sql, array $parametros = []): ?array
{
    $sentencia = conexion()->prepare($sql);
    $sentencia->execute($parametros);
    $fila = $sentencia->fetch();
    if ($fila === false) {
        return null;
    }
    return $fila;
}

// ejecuta un insert, update o delete y devuelve cuántas filas tocó
function ejecutar(string $sql, array $parametros = []): int
{
    $sentencia = conexion()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia->rowCount();
}

// deja un monto con dos decimales, mysql devuelve los decimal como texto y
// al sumarlos así evitamos cosas como 22.499999
function redondear($numero): float
{
    return round((float) $numero, 2);
}

// trae varios residentes de una sola vez, ordenados por su id, así no
// hacemos una consulta por cada publicación o pedido
function residentesPorId(array $ids): array
{
    $resultado = [];
    $ids = array_values(array_unique($ids));
    if (count($ids) === 0) {
        return $resultado;
    }
    $filas = consultar("SELECT " . COLUMNAS_RESIDENTE . " FROM residente WHERE idResidente IN (" . marcadores(count($ids)) . ")", $ids);
    foreach ($filas as $fila) {
        $fila["idResidente"] = (int) $fila["idResidente"];
        $resultado[$fila["idResidente"]] = $fila;
    }
    return $resultado;
}

// arma el mensaje de cuando no alcanza el stock
function mensajeSinStock(array $publicacion): string
{
    if ($publicacion["stock"] === 0) {
        return "ya no queda stock de " . $publicacion["titulo"];
    }
    if ($publicacion["stock"] === 1) {
        return "solo queda 1 unidad de " . $publicacion["titulo"];
    }
    return "solo quedan " . $publicacion["stock"] . " unidades de " . $publicacion["titulo"];
}


// categorías

// todas las categorías ordenadas por nombre, para los filtros y formularios
function listarCategorias(): array
{
    return consultar("SELECT idCategoria, nombre, descripcion FROM categoria ORDER BY nombre");
}

function obtenerCategoria(string $idCategoria): ?array
{
    return consultarUna("SELECT idCategoria, nombre, descripcion FROM categoria WHERE idCategoria = ?", [$idCategoria]);
}

// crea o edita una categoría, solo la administración puede, el id viaja en
// la url por eso lo dejamos en minúsculas, números y guiones
function guardarCategoria(string $idCategoria, string $nombre, string $descripcion, bool $esNueva): array
{
    $idCategoria = trim($idCategoria);
    $nombre = trim($nombre);
    $descripcion = trim($descripcion);

    if (!esAdmin(sesionActual())) {
        return ["ok" => false, "mensaje" => "solo la administración puede cambiar las categorías"];
    }
    if (!preg_match('/^[a-z0-9-]{1,30}$/', $idCategoria)) {
        return ["ok" => false, "mensaje" => "el código de la categoría solo lleva minúsculas, números y guiones"];
    }
    if ($nombre === "" || mb_strlen($nombre) > 60 || mb_strlen($descripcion) > 200) {
        return ["ok" => false, "mensaje" => "escribe un nombre de hasta 60 letras y una descripción de hasta 200"];
    }

    $existe = obtenerCategoria($idCategoria) !== null;

    if ($esNueva) {
        if ($existe) {
            return ["ok" => false, "mensaje" => "ya hay una categoría con ese código"];
        }
        ejecutar("INSERT INTO categoria (idCategoria, nombre, descripcion) VALUES (?, ?, ?)", [$idCategoria, $nombre, $descripcion]);
        return ["ok" => true, "mensaje" => "creaste la categoría " . $nombre];
    }

    if (!$existe) {
        return ["ok" => false, "mensaje" => "no encontramos esa categoría"];
    }
    ejecutar("UPDATE categoria SET nombre = ?, descripcion = ? WHERE idCategoria = ?", [$nombre, $descripcion, $idCategoria]);
    return ["ok" => true, "mensaje" => "guardaste los cambios de " . $nombre];
}

// borra una categoría, la llave foránea deja sus publicaciones sin categoría
// en vez de borrarlas
function eliminarCategoria(string $idCategoria): array
{
    if (!esAdmin(sesionActual())) {
        return ["ok" => false, "mensaje" => "solo la administración puede cambiar las categorías"];
    }
    $categoria = obtenerCategoria($idCategoria);
    if ($categoria === null) {
        return ["ok" => false, "mensaje" => "no encontramos esa categoría"];
    }
    ejecutar("DELETE FROM categoria WHERE idCategoria = ?", [$idCategoria]);
    return ["ok" => true, "mensaje" => "eliminaste la categoría " . $categoria["nombre"] . ", sus publicaciones quedaron sin categoría"];
}


// publicaciones

// la parte común de las consultas de publicaciones, ya trae el nombre de
// la categoría con un left join porque puede haber quedado sin categoría
const SELECT_PUBLICACION = "SELECT p.idPublicacion, p.titulo, p.descripcion, p.precio, p.stock, p.horario, p.idCategoria, p.idResidente, p.estado, p.fechaPublicacion, c.nombre AS nombreCategoria FROM publicacion p LEFT JOIN categoria c ON c.idCategoria = p.idCategoria";

// a cada publicación le agrega sus imágenes y su vendedor, se piden todas
// las imágenes y todos los vendedores en dos consultas y no una por fila
function completarPublicaciones(array $filas): array
{
    $ids = [];
    $idsVendedor = [];
    $imagenes = [];

    foreach ($filas as $fila) {
        $ids[] = (int) $fila["idPublicacion"];
        $idsVendedor[] = (int) $fila["idResidente"];
    }

    if (count($ids) > 0) {
        $rutas = consultar("SELECT idPublicacion, ruta FROM imagen_publicacion WHERE idPublicacion IN (" . marcadores(count($ids)) . ") ORDER BY orden, idImagen", $ids);
        foreach ($rutas as $ruta) {
            $imagenes[(int) $ruta["idPublicacion"]][] = $ruta["ruta"];
        }
    }

    $vendedores = residentesPorId($idsVendedor);

    $resultado = [];
    foreach ($filas as $fila) {
        $fila["idPublicacion"] = (int) $fila["idPublicacion"];
        $fila["idResidente"] = (int) $fila["idResidente"];
        $fila["precio"] = redondear($fila["precio"]);
        $fila["stock"] = (int) $fila["stock"];
        if ($fila["nombreCategoria"] === null) {
            $fila["nombreCategoria"] = "Sin categoría";
        }
        $fila["imagenes"] = $imagenes[$fila["idPublicacion"]] ?? [IMAGEN_POR_DEFECTO];
        $fila["vendedor"] = $vendedores[$fila["idResidente"]] ?? null;
        $resultado[] = $fila;
    }
    return $resultado;
}

// las publicaciones activas de vecinos activos que ve el catálogo, cada
// parte del filtro es opcional, el texto se parte en palabras y cada una
// tiene que aparecer en el título, la descripción o la categoría
function listarPublicaciones(array $filtro = []): array
{
    $sql = SELECT_PUBLICACION . " JOIN residente r ON r.idResidente = p.idResidente WHERE p.estado = 'Activa' AND r.estado = 'Activo'";
    $parametros = [];

    if (!empty($filtro["idCategoria"])) {
        $sql .= " AND p.idCategoria = ?";
        $parametros[] = $filtro["idCategoria"];
    }
    if (isset($filtro["precioMin"]) && is_numeric($filtro["precioMin"])) {
        $sql .= " AND p.precio >= ?";
        $parametros[] = $filtro["precioMin"];
    }
    if (isset($filtro["precioMax"]) && is_numeric($filtro["precioMax"])) {
        $sql .= " AND p.precio <= ?";
        $parametros[] = $filtro["precioMax"];
    }

    // los % y _ que escriba el vecino se escapan para que like los tome
    // como letras normales y no como comodines
    $palabras = explode(" ", trim($filtro["texto"] ?? ""));
    foreach ($palabras as $palabra) {
        if ($palabra === "") {
            continue;
        }
        $patron = "%" . addcslashes($palabra, "%_\\") . "%";
        $sql .= " AND (p.titulo LIKE ? OR p.descripcion LIKE ? OR c.nombre LIKE ?)";
        $parametros[] = $patron;
        $parametros[] = $patron;
        $parametros[] = $patron;
    }

    // el orden sale de una lista fija, nunca de lo que mandó el usuario
    $orden = $filtro["orden"] ?? "recientes";
    if ($orden === "precio-asc") {
        $sql .= " ORDER BY p.precio ASC, p.idPublicacion DESC";
    } elseif ($orden === "precio-desc") {
        $sql .= " ORDER BY p.precio DESC, p.idPublicacion DESC";
    } else {
        $sql .= " ORDER BY p.fechaPublicacion DESC, p.idPublicacion DESC";
    }

    return completarPublicaciones(consultar($sql, $parametros));
}

// una publicación en cualquier estado, la ficha decide qué mostrar
function obtenerPublicacion(int $idPublicacion): ?array
{
    $fila = consultarUna(SELECT_PUBLICACION . " WHERE p.idPublicacion = ?", [$idPublicacion]);
    if ($fila === null) {
        return null;
    }
    return completarPublicaciones([$fila])[0];
}

// todas las publicaciones de un vecino para su panel, también las de baja
function publicacionesDelVendedor(int $idResidente): array
{
    $filas = consultar(SELECT_PUBLICACION . " WHERE p.idResidente = ? ORDER BY p.fechaPublicacion DESC, p.idPublicacion DESC", [$idResidente]);
    return completarPublicaciones($filas);
}

// crea una publicación del vecino que tiene la sesión abierta, la página ya
// valida el formulario pero aquí lo revisamos otra vez para que nunca se
// guarde una publicación a medias, la publicación y sus imágenes entran
// juntas en una transacción
function crearPublicacion(array $datos): array
{
    $residente = sesionActual();
    $titulo = trim((string) ($datos["titulo"] ?? ""));
    $descripcion = trim((string) ($datos["descripcion"] ?? ""));
    $horario = trim((string) ($datos["horario"] ?? ""));
    $idCategoria = (string) ($datos["idCategoria"] ?? "");
    $precio = $datos["precio"] ?? "";
    $stock = $datos["stock"] ?? "";
    $imagenes = $datos["imagenes"] ?? [];

    if ($residente === null) {
        return ["ok" => false, "mensaje" => "inicia sesión para publicar un producto", "idPublicacion" => 0];
    }
    if ($titulo === "" || mb_strlen($titulo) > 80 || $descripcion === "" || mb_strlen($descripcion) > 500 || mb_strlen($horario) > 40) {
        return ["ok" => false, "mensaje" => "revisa el título y la descripción del producto", "idPublicacion" => 0];
    }
    if (!is_numeric($precio) || $precio <= 0 || $precio > 999999) {
        return ["ok" => false, "mensaje" => "el precio tiene que ser mayor que cero", "idPublicacion" => 0];
    }
    if (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
        return ["ok" => false, "mensaje" => "el stock tiene que ser un número entero, 0 o más", "idPublicacion" => 0];
    }
    if (obtenerCategoria($idCategoria) === null) {
        return ["ok" => false, "mensaje" => "elige una categoría de la lista", "idPublicacion" => 0];
    }
    if (!is_array($imagenes)) {
        $imagenes = [];
    }

    $bd = conexion();
    $bd->beginTransaction();
    try {
        ejecutar(
            "INSERT INTO publicacion (titulo, descripcion, precio, stock, horario, idCategoria, idResidente, estado, fechaPublicacion) VALUES (?, ?, ?, ?, ?, ?, ?, 'Activa', CURDATE())",
            [$titulo, $descripcion, redondear($precio), (int) $stock, $horario, $idCategoria, $residente["idResidente"]]
        );
        $idPublicacion = (int) $bd->lastInsertId();

        $orden = 0;
        foreach ($imagenes as $ruta) {
            ejecutar("INSERT INTO imagen_publicacion (idPublicacion, ruta, orden) VALUES (?, ?, ?)", [$idPublicacion, $ruta, $orden]);
            $orden++;
        }
        $bd->commit();
    } catch (Throwable $error) {
        $bd->rollBack();
        throw $error;
    }

    return ["ok" => true, "mensaje" => "publicaste " . $titulo . ", ya aparece en el catálogo", "idPublicacion" => $idPublicacion];
}

// da de baja una publicación, deja de salir en el catálogo pero no se
// borra porque los pedidos antiguos la siguen nombrando, solo su dueño puede
function darDeBajaPublicacion(int $idPublicacion): array
{
    $residente = sesionActual();
    $publicacion = consultarUna("SELECT idResidente, titulo FROM publicacion WHERE idPublicacion = ?", [$idPublicacion]);

    if ($residente === null) {
        return ["ok" => false, "mensaje" => "inicia sesión para dar de baja tus publicaciones"];
    }
    if ($publicacion === null) {
        return ["ok" => false, "mensaje" => "no encontramos esa publicación"];
    }
    if ((int) $publicacion["idResidente"] !== $residente["idResidente"]) {
        return ["ok" => false, "mensaje" => "solo puedes dar de baja tus propias publicaciones"];
    }

    ejecutar("UPDATE publicacion SET estado = 'Baja' WHERE idPublicacion = ?", [$idPublicacion]);
    return ["ok" => true, "mensaje" => "diste de baja " . $publicacion["titulo"] . ", ya no sale en el catálogo"];
}

// todas las publicaciones en cualquier estado, para la administración
function listarTodasLasPublicaciones(): array
{
    if (!esAdmin(sesionActual())) {
        return [];
    }
    return completarPublicaciones(consultar(SELECT_PUBLICACION . " ORDER BY p.fechaPublicacion DESC, p.idPublicacion DESC"));
}

// la administración puede observar una publicación que no corresponde,
// darla de baja o volver a activarla
function cambiarEstadoPublicacion(int $idPublicacion, string $estado): array
{
    if (!esAdmin(sesionActual())) {
        return ["ok" => false, "mensaje" => "solo la administración puede cambiar el estado de una publicación"];
    }
    if (!in_array($estado, ["Activa", "Observada", "Baja"], true)) {
        return ["ok" => false, "mensaje" => "ese estado no existe para una publicación"];
    }
    $publicacion = consultarUna("SELECT titulo FROM publicacion WHERE idPublicacion = ?", [$idPublicacion]);
    if ($publicacion === null) {
        return ["ok" => false, "mensaje" => "no encontramos esa publicación"];
    }

    ejecutar("UPDATE publicacion SET estado = ? WHERE idPublicacion = ?", [$estado, $idPublicacion]);
    return ["ok" => true, "mensaje" => $publicacion["titulo"] . " pasó a " . mb_strtolower($estado)];
}


// residentes y sesión

function obtenerResidente(int $idResidente): ?array
{
    $residentes = residentesPorId([$idResidente]);
    return $residentes[$idResidente] ?? null;
}

// busca a un residente por su correo, sin importar las mayúsculas
function buscarPorCorreo(string $correo): ?array
{
    $fila = consultarUna("SELECT " . COLUMNAS_RESIDENTE . " FROM residente WHERE LOWER(correo) = ?", [mb_strtolower(trim($correo))]);
    if ($fila !== null) {
        $fila["idResidente"] = (int) $fila["idResidente"];
    }
    return $fila;
}

// guarda la solicitud de registro con la clave como hash, la cuenta queda
// pendiente hasta que la administración confirme que la persona vive en el
// condominio
function registrarSolicitud(array $datos): array
{
    $correo = mb_strtolower(trim((string) ($datos["correo"] ?? "")));
    $nombres = trim((string) ($datos["nombres"] ?? ""));
    $apellidos = trim((string) ($datos["apellidos"] ?? ""));
    $clave = (string) ($datos["clave"] ?? "");
    $telefono = trim((string) ($datos["telefono"] ?? ""));
    $torre = trim((string) ($datos["torre"] ?? ""));
    $numeroDepartamento = trim((string) ($datos["numeroDepartamento"] ?? ""));

    if ($correo === "" || $nombres === "" || $apellidos === "" || $clave === "" || $torre === "") {
        return ["ok" => false, "mensaje" => "faltan datos para registrar la solicitud"];
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || !in_array($torre, ["A", "B", "C", "D"], true)
        || !preg_match('/^9[0-9]{8}$/', $telefono) || !preg_match('/^[0-9]{1,4}$/', $numeroDepartamento)) {
        return ["ok" => false, "mensaje" => "revisa el correo, el teléfono, la torre y el departamento"];
    }
    if (buscarPorCorreo($correo) !== null) {
        return ["ok" => false, "mensaje" => "ya hay una cuenta registrada con ese correo"];
    }

    ejecutar(
        "INSERT INTO residente (nombres, apellidos, correo, claveHash, telefono, torre, numeroDepartamento, rol, estado) VALUES (?, ?, ?, ?, ?, ?, ?, 'residente', 'Pendiente')",
        [$nombres, $apellidos, $correo, password_hash($clave, PASSWORD_DEFAULT), $telefono, $torre, $numeroDepartamento]
    );

    return [
        "ok" => true,
        "mensaje" => "recibimos tu solicitud, tu cuenta queda pendiente hasta que la administración confirme que vives en el condominio"
    ];
}

// revisa el correo y la clave, y si la cuenta está activa guarda quién
// entró, el mensaje cambia según qué falló para que el vecino sepa qué
// hacer, el id de sesión se cambia al entrar para que nadie pueda usar uno
// que haya conseguido antes
function iniciarSesion(string $correo, string $clave): array
{
    // aquí sí pedimos la claveHash, pero solo para compararla y no sale
    // de esta función
    $fila = consultarUna("SELECT idResidente, claveHash, estado FROM residente WHERE LOWER(correo) = ?", [mb_strtolower(trim($correo))]);

    if ($fila === null || !password_verify($clave, $fila["claveHash"])) {
        return ["ok" => false, "mensaje" => "el correo o la contraseña no coinciden", "residente" => null];
    }
    if ($fila["estado"] === "Pendiente") {
        return ["ok" => false, "mensaje" => "tu cuenta todavía está pendiente, la administración tiene que validarla", "residente" => null];
    }
    if ($fila["estado"] !== "Activo") {
        return ["ok" => false, "mensaje" => "tu cuenta está inactiva, consulta con la administración", "residente" => null];
    }

    session_regenerate_id(true);
    $_SESSION["idResidente"] = (int) $fila["idResidente"];
    $residente = obtenerResidente((int) $fila["idResidente"]);

    return ["ok" => true, "mensaje" => "hola " . $residente["nombres"] . ", ya entraste a tu cuenta", "residente" => $residente];
}

// borra todo lo de la sesión, también la cookie del navegador, para que
// no quede nada del vecino que salió
function cerrarSesion(): void
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), "", [
            "expires" => time() - 42000,
            "path" => $cookie["path"],
            "domain" => $cookie["domain"],
            "secure" => $cookie["secure"],
            "httponly" => $cookie["httponly"],
            "samesite" => $cookie["samesite"]
        ]);
    }
    session_destroy();
}

// el residente que tiene la sesión abierta, se vuelve a leer de la base en
// cada petición para que si la administración lo desactiva pierda el
// acceso al momento
function sesionActual(): ?array
{
    if (empty($_SESSION["idResidente"])) {
        return null;
    }
    $residente = obtenerResidente((int) $_SESSION["idResidente"]);
    if ($residente === null || $residente["estado"] !== "Activo") {
        return null;
    }
    return $residente;
}

function esAdmin(?array $residente): bool
{
    return $residente !== null && $residente["rol"] === "admin";
}

// los residentes para la administración, si viene un estado solo esos
function listarResidentes(string $estado = ""): array
{
    if (!esAdmin(sesionActual())) {
        return [];
    }
    if ($estado === "") {
        $filas = consultar("SELECT " . COLUMNAS_RESIDENTE . " FROM residente ORDER BY fechaRegistro DESC, idResidente DESC");
    } else {
        $filas = consultar("SELECT " . COLUMNAS_RESIDENTE . " FROM residente WHERE estado = ? ORDER BY fechaRegistro DESC, idResidente DESC", [$estado]);
    }
    foreach ($filas as $i => $fila) {
        $filas[$i]["idResidente"] = (int) $fila["idResidente"];
    }
    return $filas;
}

// la administración valida, activa o desactiva cuentas, pero no la suya,
// para que no se quede afuera sin querer
function cambiarEstadoResidente(int $idResidente, string $estado): array
{
    $admin = sesionActual();
    if (!esAdmin($admin)) {
        return ["ok" => false, "mensaje" => "solo la administración puede cambiar el estado de una cuenta"];
    }
    if (!in_array($estado, ["Activo", "Pendiente", "Inactivo"], true)) {
        return ["ok" => false, "mensaje" => "ese estado no existe para una cuenta"];
    }
    if ($idResidente === $admin["idResidente"]) {
        return ["ok" => false, "mensaje" => "no puedes cambiar el estado de tu propia cuenta"];
    }
    $residente = obtenerResidente($idResidente);
    if ($residente === null) {
        return ["ok" => false, "mensaje" => "no encontramos a ese residente"];
    }

    ejecutar("UPDATE residente SET estado = ? WHERE idResidente = ?", [$estado, $idResidente]);
    return ["ok" => true, "mensaje" => "la cuenta de " . $residente["nombres"] . " " . $residente["apellidos"] . " pasó a " . mb_strtolower($estado)];
}


// carrito

// el carrito vive en la sesión como idPublicacion y cantidad, el precio y
// el stock siempre se leen de la base y nunca del formulario

// el carrito listo para pintar, cada línea trae la publicación completa y
// su subtotal, si un producto ya no está activo se quita solo
function obtenerCarrito(): array
{
    if (sesionActual() === null || empty($_SESSION["carrito"])) {
        return [];
    }

    $resultado = [];
    foreach ($_SESSION["carrito"] as $idPublicacion => $cantidad) {
        $publicacion = obtenerPublicacion((int) $idPublicacion);
        if ($publicacion === null || $publicacion["estado"] !== "Activa") {
            unset($_SESSION["carrito"][$idPublicacion]);
            continue;
        }
        $resultado[] = [
            "idPublicacion" => (int) $idPublicacion,
            "cantidad" => (int) $cantidad,
            "publicacion" => $publicacion,
            "subtotal" => redondear($publicacion["precio"] * $cantidad)
        ];
    }
    return $resultado;
}

// junta las líneas del carrito por vendedor, porque cada vecino recibe su
// propio pedido con su propio código
function carritoPorVendedor(): array
{
    $grupos = [];
    foreach (obtenerCarrito() as $linea) {
        $idVendedor = $linea["publicacion"]["idResidente"];
        if (!isset($grupos[$idVendedor])) {
            $grupos[$idVendedor] = ["vendedor" => $linea["publicacion"]["vendedor"], "lineas" => [], "total" => 0.0];
        }
        $grupos[$idVendedor]["lineas"][] = $linea;
        $grupos[$idVendedor]["total"] = redondear($grupos[$idVendedor]["total"] + $linea["subtotal"]);
    }
    return array_values($grupos);
}

// agrega unidades al carrito revisando que haya sesión, que el producto
// esté activo, que no sea del mismo vecino y que alcance el stock
function agregarAlCarrito(int $idPublicacion, int $cantidad): array
{
    $residente = sesionActual();
    $publicacion = obtenerPublicacion($idPublicacion);

    if ($residente === null) {
        return ["ok" => false, "mensaje" => "inicia sesión para agregar productos a tu carrito"];
    }
    if ($publicacion === null || $publicacion["estado"] !== "Activa") {
        return ["ok" => false, "mensaje" => "ese producto ya no está disponible"];
    }
    if ($publicacion["idResidente"] === $residente["idResidente"]) {
        return ["ok" => false, "mensaje" => "esta publicación es tuya, no la puedes agregar a tu carrito"];
    }
    if ($cantidad < 1) {
        return ["ok" => false, "mensaje" => "la cantidad tiene que ser 1 o más"];
    }

    $yaTiene = (int) ($_SESSION["carrito"][$idPublicacion] ?? 0);
    if ($yaTiene + $cantidad > $publicacion["stock"]) {
        if ($yaTiene > 0) {
            return ["ok" => false, "mensaje" => mensajeSinStock($publicacion) . " y ya tienes " . $yaTiene . " en tu carrito"];
        }
        return ["ok" => false, "mensaje" => mensajeSinStock($publicacion)];
    }

    $_SESSION["carrito"][$idPublicacion] = $yaTiene + $cantidad;

    if ($cantidad === 1) {
        return ["ok" => true, "mensaje" => "agregaste 1 unidad de " . $publicacion["titulo"] . " a tu carrito"];
    }
    return ["ok" => true, "mensaje" => "agregaste " . $cantidad . " unidades de " . $publicacion["titulo"] . " a tu carrito"];
}

// cambia la cantidad de un producto que ya está en el carrito, con 0 se
// quita la línea
function cambiarCantidad(int $idPublicacion, int $cantidad): array
{
    if (!isset($_SESSION["carrito"][$idPublicacion])) {
        return ["ok" => false, "mensaje" => "ese producto no está en tu carrito"];
    }
    if ($cantidad < 0) {
        return ["ok" => false, "mensaje" => "la cantidad no puede ser negativa"];
    }
    if ($cantidad === 0) {
        quitarDelCarrito($idPublicacion);
        return ["ok" => true, "mensaje" => "quitaste el producto de tu carrito"];
    }

    $publicacion = obtenerPublicacion($idPublicacion);
    if ($publicacion === null || $publicacion["estado"] !== "Activa") {
        return ["ok" => false, "mensaje" => "ese producto ya no está disponible"];
    }
    if ($cantidad > $publicacion["stock"]) {
        return ["ok" => false, "mensaje" => mensajeSinStock($publicacion)];
    }

    $_SESSION["carrito"][$idPublicacion] = $cantidad;
    return ["ok" => true, "mensaje" => "actualizamos la cantidad de " . $publicacion["titulo"]];
}

function quitarDelCarrito(int $idPublicacion): void
{
    unset($_SESSION["carrito"][$idPublicacion]);
}

// solo borramos el carrito y no toda la sesión, así el vecino sigue adentro
function vaciarCarrito(): void
{
    unset($_SESSION["carrito"]);
}

function totalCarrito(): float
{
    $total = 0.0;
    foreach (obtenerCarrito() as $linea) {
        $total = $total + $linea["subtotal"];
    }
    return redondear($total);
}

// el total de unidades, es el número que sale en la cabecera
function cantidadEnCarrito(): int
{
    $cantidad = 0;
    foreach (obtenerCarrito() as $linea) {
        $cantidad = $cantidad + $linea["cantidad"];
    }
    return $cantidad;
}


// pedidos

// a cada pedido le agrega sus detalles, su pago, su comprador y su
// vendedor, pidiendo cada cosa una sola vez para todos los pedidos
function completarPedidos(array $filas): array
{
    $ids = [];
    $idsResidente = [];
    $detalles = [];
    $pagos = [];

    foreach ($filas as $fila) {
        $ids[] = (int) $fila["idPedido"];
        $idsResidente[] = (int) $fila["idComprador"];
        $idsResidente[] = (int) $fila["idVendedor"];
    }

    if (count($ids) > 0) {
        $lista = marcadores(count($ids));
        foreach (consultar("SELECT idDetalle, idPedido, idPublicacion, titulo, cantidad, precioUnitario, subtotal FROM detalle_pedido WHERE idPedido IN (" . $lista . ") ORDER BY idDetalle", $ids) as $detalle) {
            $detalle["cantidad"] = (int) $detalle["cantidad"];
            $detalle["precioUnitario"] = redondear($detalle["precioUnitario"]);
            $detalle["subtotal"] = redondear($detalle["subtotal"]);
            if ($detalle["idPublicacion"] !== null) {
                $detalle["idPublicacion"] = (int) $detalle["idPublicacion"];
            }
            $detalles[(int) $detalle["idPedido"]][] = $detalle;
        }
        foreach (consultar("SELECT idPago, idPedido, metodo, monto, estado FROM pago WHERE idPedido IN (" . $lista . ")", $ids) as $pago) {
            $pago["monto"] = redondear($pago["monto"]);
            $pagos[(int) $pago["idPedido"]] = $pago;
        }
    }

    $residentes = residentesPorId($idsResidente);

    $resultado = [];
    foreach ($filas as $fila) {
        $fila["idPedido"] = (int) $fila["idPedido"];
        $fila["idComprador"] = (int) $fila["idComprador"];
        $fila["idVendedor"] = (int) $fila["idVendedor"];
        $fila["total"] = redondear($fila["total"]);
        $fila["detalles"] = $detalles[$fila["idPedido"]] ?? [];
        $fila["pago"] = $pagos[$fila["idPedido"]] ?? null;
        $fila["comprador"] = $residentes[$fila["idComprador"]] ?? null;
        $fila["vendedor"] = $residentes[$fila["idVendedor"]] ?? null;
        $resultado[] = $fila;
    }
    return $resultado;
}

// convierte el carrito en pedidos, uno por cada vendedor porque cada vecino
// entrega lo suyo, todo va en una transacción y cada publicación se bloquea
// con for update, así si dos vecinos compran lo último al mismo tiempo uno
// espera al otro y nadie compra stock que ya no existe
function registrarPedidos(string $metodoPago): array
{
    $residente = sesionActual();

    if ($residente === null) {
        return ["ok" => false, "mensaje" => "inicia sesión para registrar tu pedido", "codigos" => []];
    }
    if (!in_array($metodoPago, METODOS_DE_PAGO, true)) {
        return ["ok" => false, "mensaje" => "elige cómo vas a pagar, efectivo contra entrega, Yape o Plin", "codigos" => []];
    }
    if (obtenerCarrito() === []) {
        return ["ok" => false, "mensaje" => "tu carrito está vacío", "codigos" => []];
    }

    // las bloqueamos ordenadas por id para que dos compras a la vez no se
    // queden esperando una a la otra
    $carrito = $_SESSION["carrito"];
    ksort($carrito);

    $bd = conexion();
    $bd->beginTransaction();
    try {
        $grupos = [];
        foreach ($carrito as $idPublicacion => $cantidad) {
            $publicacion = consultarUna("SELECT idPublicacion, titulo, precio, stock, idResidente, estado FROM publicacion WHERE idPublicacion = ? FOR UPDATE", [(int) $idPublicacion]);
            if ($publicacion === null || $publicacion["estado"] !== "Activa") {
                $bd->rollBack();
                return ["ok" => false, "mensaje" => "un producto de tu carrito ya no está disponible, revisa tu carrito", "codigos" => []];
            }
            $publicacion["stock"] = (int) $publicacion["stock"];
            $idVendedor = (int) $publicacion["idResidente"];

            if ($idVendedor === $residente["idResidente"]) {
                $bd->rollBack();
                return ["ok" => false, "mensaje" => "esta publicación es tuya, no la puedes agregar a tu carrito", "codigos" => []];
            }
            // otro vecino pudo comprar mientras este armaba su carrito
            if ((int) $cantidad > $publicacion["stock"]) {
                $bd->rollBack();
                return ["ok" => false, "mensaje" => mensajeSinStock($publicacion), "codigos" => []];
            }

            $grupos[$idVendedor][] = [
                "publicacion" => $publicacion,
                "cantidad" => (int) $cantidad,
                "subtotal" => redondear($publicacion["precio"] * $cantidad)
            ];
        }

        $codigos = [];
        foreach ($grupos as $idVendedor => $lineas) {
            $total = 0.0;
            foreach ($lineas as $linea) {
                $total = redondear($total + $linea["subtotal"]);
            }

            // el código sale del id, que recién existe después del insert,
            // por eso entra con un código provisional al azar y luego se
            // cambia, al azar para que no choque con otra compra a la vez
            $provisional = "T" . bin2hex(random_bytes(4));
            ejecutar(
                "INSERT INTO pedido (codigo, fechaHora, idComprador, idVendedor, total, estado, motivoCancelacion) VALUES (?, NOW(), ?, ?, ?, 'Pendiente', '')",
                [$provisional, $residente["idResidente"], $idVendedor, $total]
            );
            $idPedido = (int) $bd->lastInsertId();
            $codigo = "KC-" . str_pad((string) $idPedido, 4, "0", STR_PAD_LEFT);
            ejecutar("UPDATE pedido SET codigo = ? WHERE idPedido = ?", [$codigo, $idPedido]);

            foreach ($lineas as $linea) {
                $publicacion = $linea["publicacion"];
                ejecutar(
                    "INSERT INTO detalle_pedido (idPedido, idPublicacion, titulo, cantidad, precioUnitario, subtotal) VALUES (?, ?, ?, ?, ?, ?)",
                    [$idPedido, $publicacion["idPublicacion"], $publicacion["titulo"], $linea["cantidad"], $publicacion["precio"], $linea["subtotal"]]
                );
                ejecutar("UPDATE publicacion SET stock = stock - ? WHERE idPublicacion = ?", [$linea["cantidad"], $publicacion["idPublicacion"]]);
            }

            ejecutar("INSERT INTO pago (idPedido, metodo, monto, estado) VALUES (?, ?, ?, 'Por pagar')", [$idPedido, $metodoPago, $total]);
            $codigos[] = $codigo;
        }

        $bd->commit();
    } catch (Throwable $error) {
        $bd->rollBack();
        throw $error;
    }

    vaciarCarrito();

    if (count($codigos) === 1) {
        return ["ok" => true, "mensaje" => "registramos tu pedido " . $codigos[0], "codigos" => $codigos];
    }
    return ["ok" => true, "mensaje" => "registramos tus " . count($codigos) . " pedidos, uno por cada vendedor", "codigos" => $codigos];
}

// las compras de un vecino, la más nueva arriba
function pedidosDelComprador(int $idResidente): array
{
    return completarPedidos(consultar("SELECT * FROM pedido WHERE idComprador = ? ORDER BY fechaHora DESC, idPedido DESC", [$idResidente]));
}

// las ventas de un vecino, la más nueva arriba
function pedidosDelVendedor(int $idResidente): array
{
    return completarPedidos(consultar("SELECT * FROM pedido WHERE idVendedor = ? ORDER BY fechaHora DESC, idPedido DESC", [$idResidente]));
}

// todos los pedidos del condominio, para la administración
function listarTodosLosPedidos(): array
{
    if (!esAdmin(sesionActual())) {
        return [];
    }
    return completarPedidos(consultar("SELECT * FROM pedido ORDER BY fechaHora DESC, idPedido DESC"));
}

// a qué estados puede pasar un pedido desde el estado en que está, el
// panel la usa para ofrecer solo esas opciones
function estadosSiguientes(string $estado): array
{
    return TRANSICIONES[$estado] ?? [];
}

// cambia el estado de un pedido, solo lo puede hacer el vecino que lo
// vende y solo hacia un estado permitido, si se cancela hay que decir el
// motivo y el stock vuelve a las publicaciones, va en transacción para que
// el pedido, el pago y el stock cambien juntos o no cambie nada
function cambiarEstadoPedido(int $idPedido, string $nuevoEstado, string $motivo = ""): array
{
    $residente = sesionActual();
    $motivo = trim($motivo);

    if ($residente === null) {
        return ["ok" => false, "mensaje" => "inicia sesión para cambiar el estado del pedido"];
    }
    if ($nuevoEstado === "Cancelado" && ($motivo === "" || mb_strlen($motivo) > 200)) {
        return ["ok" => false, "mensaje" => "cuéntale al comprador por qué cancelas el pedido"];
    }

    $bd = conexion();
    $bd->beginTransaction();
    try {
        $pedido = consultarUna("SELECT idPedido, codigo, idVendedor, estado FROM pedido WHERE idPedido = ? FOR UPDATE", [$idPedido]);

        if ($pedido === null) {
            $bd->rollBack();
            return ["ok" => false, "mensaje" => "no encontramos ese pedido"];
        }
        if ((int) $pedido["idVendedor"] !== $residente["idResidente"]) {
            $bd->rollBack();
            return ["ok" => false, "mensaje" => "solo el vecino que vende puede cambiar el estado del pedido"];
        }
        if (!in_array($nuevoEstado, estadosSiguientes($pedido["estado"]), true)) {
            $bd->rollBack();
            return ["ok" => false, "mensaje" => "un pedido " . mb_strtolower($pedido["estado"]) . " no puede pasar a " . mb_strtolower($nuevoEstado)];
        }

        if ($nuevoEstado === "Cancelado") {
            ejecutar("UPDATE pedido SET estado = 'Cancelado', motivoCancelacion = ? WHERE idPedido = ?", [$motivo, $idPedido]);
            ejecutar("UPDATE pago SET estado = 'Anulado' WHERE idPedido = ?", [$idPedido]);

            // devolvemos a cada publicación las unidades que se habían
            // apartado, si alguna ya se borró su detalle quedó sin id
            $detalles = consultar("SELECT idPublicacion, cantidad FROM detalle_pedido WHERE idPedido = ? AND idPublicacion IS NOT NULL ORDER BY idPublicacion", [$idPedido]);
            foreach ($detalles as $detalle) {
                consultarUna("SELECT idPublicacion FROM publicacion WHERE idPublicacion = ? FOR UPDATE", [$detalle["idPublicacion"]]);
                ejecutar("UPDATE publicacion SET stock = stock + ? WHERE idPublicacion = ?", [$detalle["cantidad"], $detalle["idPublicacion"]]);
            }
        } else {
            ejecutar("UPDATE pedido SET estado = ? WHERE idPedido = ?", [$nuevoEstado, $idPedido]);
        }

        // cuando el vendedor entrega también recibe el pago, kercado solo
        // lo deja anotado
        if ($nuevoEstado === "Entregado") {
            ejecutar("UPDATE pago SET estado = 'Pagado' WHERE idPedido = ?", [$idPedido]);
        }

        $bd->commit();
    } catch (Throwable $error) {
        $bd->rollBack();
        throw $error;
    }

    return ["ok" => true, "mensaje" => "el pedido " . $pedido["codigo"] . " pasó a " . mb_strtolower($nuevoEstado)];
}

```

### C.4 Páginas públicas y del residente

#### index.php

```php
<?php
/*
  hecho por edgar. la página de inicio, cuenta qué es kercado y muestra las
  cuatro publicaciones más nuevas, que ahora salen de la base de datos con
  listarPublicaciones(), y si el vecino ya entró le cambia el botón de la
  portada para llevarlo a su panel
*/
require_once __DIR__ . "/app/plantilla.php";

// cuántas publicaciones mostramos en lo más reciente
const CANTIDAD_RECIENTES = 4;

// listarPublicaciones ya las devuelve de la más nueva a la más antigua, así
// que basta con quedarnos con las primeras
$recientes = array_slice(listarPublicaciones(), 0, CANTIDAD_RECIENTES);
$residente = sesionActual();

abrirPagina("Inicio", "Kercado, el mercado interno del condominio Las Palmas 357, donde los vecinos compran y venden entre ellos.", "inicio");
?>

    <!-- esto es lo primero que ve el vecino al entrar, profesor, la foto del
         condominio ocupa todo el ancho para que reconozca dónde está, y
         encima van el nombre y una frase corta, pusimos un solo botón para
         que vaya directo al catálogo, si ya entró con su cuenta inicio.js php
         lo cambia por uno que lleva a su panel, la portada no lleva la clase
         revelar porque tiene que verse apenas carga la página -->
    <section class="portada">
      <img src="assets/img/condominiofachada.jpg" alt="Fachada del condominio Las Palmas 357" class="portada__imagen">
      <div class="contenedor portada__contenido">
        <h1 class="portada__titulo">Ker<span class="logo__acento">cado</span></h1>
        <p class="portada__frase">El mercado interno de nuestra comunidad, donde comprar y vender es más cercano y seguro.</p>
        <div>
<?php if ($residente !== null) { ?>
          <a href="panel.php" class="boton boton--lg">Hola, <?= e($residente["nombres"]) ?>, ve tu panel</a>
<?php } else { ?>
          <a href="catalogo.php" class="boton boton--lg">Ver el catálogo</a>
<?php } ?>
        </div>
      </div>
    </section>

    <!-- las cuatro publicaciones más nuevas del condominio, ahora las
         imprime php leyendo la base, así lo que un vecino acaba de publicar
         aparece aquí apenas recarga la página -->
    <section class="seccion revelar" aria-labelledby="titulo-recientes">
      <div class="contenedor">
        <div class="fila-titulo">
          <h2 class="titulo-seccion" id="titulo-recientes">Lo más reciente</h2>
          <a class="boton boton--linea boton--sm" href="catalogo.php">Ver todo el catálogo</a>
        </div>
<?php if (count($recientes) === 0) { ?>
        <p class="subtexto">Todavía no hay productos publicados, sé el primero en <a href="publicar.php">publicar uno</a>.</p>
<?php } else { ?>
        <div class="grilla-productos grilla-productos--animada" id="ultimas-publicaciones">
<?php foreach ($recientes as $publicacion) {
          $enlace = "producto.php?id=" . $publicacion["idPublicacion"]; ?>
          <article class="tarjeta">
            <figure class="tarjeta__figura">
              <img class="tarjeta__imagen" src="<?= e($publicacion["imagenes"][0]) ?>" alt="<?= e($publicacion["titulo"]) ?>">
            </figure>
            <div class="tarjeta__cuerpo">
<?php if (!empty($publicacion["nombreCategoria"])) { ?>
              <span class="etiqueta"><?= e($publicacion["nombreCategoria"]) ?></span>
<?php } ?>
              <h3 class="tarjeta__titulo"><a href="<?= e($enlace) ?>"><?= e($publicacion["titulo"]) ?></a></h3>
              <p class="tarjeta__vendedor mb-0">
                Vendido por <strong><?= e(nombreCompleto($publicacion["vendedor"])) ?></strong> · <span><?= e(textoUnidad($publicacion["vendedor"])) ?></span>
              </p>
            </div>
            <div class="tarjeta__pie">
              <span class="tarjeta__precio"><?= e(formatearPrecio($publicacion["precio"])) ?></span>
              <a class="boton boton--sm" href="<?= e($enlace) ?>" aria-label="Ver <?= e($publicacion["titulo"]) ?>">Ver</a>
            </div>
          </article>
<?php } ?>
        </div>
<?php } ?>
      </div>
    </section>

    <!-- estos párrafos cuentan qué es kercado -->
    <section class="seccion revelar">
      <div class="contenedor dos-columnas">
        <div>
          <h2 class="titulo-seccion">Qué es Kercado</h2>
          <p>Kercado es una plataforma digital exclusiva para los residentes, diseñada para fomentar el comercio local dentro de nuestra propia comunidad de forma rápida, práctica y confiable.</p>
          <p>Con una interfaz intuitiva y accesible desde cualquier dispositivo, buscamos fortalecer los lazos vecinales facilitando el intercambio de productos y servicios cotidianos.</p>
          <p class="mb-0">Un vecino compra y vende con la misma cuenta, utilizando el mismo usuario para ambas actividades sin necesidad de registros separados.</p>
        </div>
        <img src="assets/img/kercado.png" alt="Ilustración de una tienda en línea dentro de una laptop" class="imagen-marco dos-columnas__imagen">
      </div>
    </section>

    <!-- los tres pasos para usar kercado -->
    <section class="seccion revelar" id="como-funciona">
      <div class="contenedor">
        <h2 class="titulo-seccion">Cómo funciona</h2>
        <div class="grilla-auto">
          <div class="caja">
            <h3>1. El vecino publica</h3>
            <p>Sube las fotos y los detalles del producto o servicio que deseas ofrecer en pocos minutos.</p>
          </div>
          <div class="caja">
            <h3>2. Otro vecino pide</h3>
            <p>Revisa el catálogo, agrega lo que quiere a su carrito y registra el pedido, el vendedor lo ve al instante en su panel.</p>
          </div>
          <div class="caja">
            <h3>3. Acuerdan pago y entrega entre ellos</h3>
            <p>Definen los detalles finales de manera directa. Kercado no cobra ni reparte.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- para quién es -->
    <section class="seccion seccion--alterna revelar">
      <div class="contenedor">
        <h2 class="titulo-seccion">Para quién es</h2>
        <p class="mb-3">Kercado es solo para los residentes del condominio Las Palmas 357, así cada compra y cada venta queda entre vecinos que se conocen.</p>
        <div class="grilla-auto">
          <div class="caja">
            <span class="etiqueta">Vende</span>
            <h3 class="mt-3">El vecino que prepara o tiene algo</h3>
            <p class="mb-0">Postres, menús caseros, abarrotes o un servicio, lo publica y sus vecinos lo ven al toque.</p>
          </div>
          <div class="caja">
            <span class="etiqueta">Compra</span>
            <h3 class="mt-3">El vecino que busca algo cerca</h3>
            <p class="mb-0">Encuentra lo que necesita sin salir del condominio y lo recoge a unos pasos de su departamento.</p>
          </div>
          <div class="caja">
            <span class="etiqueta">Seguridad</span>
            <h3 class="mt-3">Solo cuentas validadas</h3>
            <p class="mb-0">La administración revisa la torre y el departamento de cada vecino antes de activar su cuenta.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- las formas de pago -->
    <section class="seccion revelar" id="pagos">
      <div class="contenedor">
        <h2 class="titulo-seccion">Métodos de pago</h2>
        <ul>
          <li>Efectivo contra entrega</li>
          <li>Yape</li>
          <li>Plin</li>
        </ul>
        <p>Kercado no procesa pagos, solo registra el método acordado.</p>
      </div>
    </section>

    <!-- las preguntas frecuentes, cada una es un details con su summary, se
         abren y se cierran solas y funcionan con el teclado sin javascript -->
    <section class="seccion revelar" id="faq">
      <div class="contenedor">
        <h2 class="titulo-seccion">Preguntas frecuentes</h2>
        <div class="caja mb-3">
          <details>
            <summary><strong>¿Tiene algún costo publicar en Kercado?</strong></summary>
            <p class="mt-2 mb-0">No, Kercado es totalmente gratuito y creado por la administración para fomentar el comercio interno entre vecinos.</p>
          </details>
        </div>
        <div class="caja mb-3">
          <details>
            <summary><strong>¿Cómo valida la administración mi cuenta?</strong></summary>
            <p class="mt-2 mb-0">Al registrarte indicas tu torre y departamento; la administración corrobora que estés al día con el condominio antes de activar tu acceso.</p>
          </details>
        </div>
        <div class="caja mb-3">
          <details>
            <summary><strong>¿Cómo sé en qué va mi pedido?</strong></summary>
            <p class="mt-2 mb-0">En tu panel, en la pestaña Mis compras, ves cada pedido con su código y su estado: pendiente, aceptado, en preparación, entregado o cancelado. El vendedor lo va cambiando desde su propio panel.</p>
          </details>
        </div>
        <div class="caja mb-3">
          <details>
            <summary><strong>¿Puedo comprar y vender con la misma cuenta?</strong></summary>
            <p class="mt-2 mb-0">Sí, cada vecino tiene una sola cuenta. En tu panel están juntas tus compras y tus ventas, y desde ahí publicas tus productos.</p>
          </details>
        </div>
        <div class="caja mb-3">
          <details>
            <summary><strong>¿Kercado cobra o reparte los pedidos?</strong></summary>
            <p class="mt-2 mb-0">No. Kercado solo registra el pedido y el método de pago que acuerdan, efectivo contra entrega, Yape o Plin. El pago y la entrega los coordinan entre vecinos.</p>
          </details>
        </div>
      </div>
    </section>

    <!-- las reglas de convivencia -->
    <section class="seccion revelar" id="reglas">
      <div class="contenedor">
        <h2 class="titulo-seccion">Reglas de convivencia</h2>
        <ul>
          <li>Mantén un trato respetuoso y cordial en todas las negociaciones con tus vecinos.</li>
          <li>Publica únicamente productos y servicios que cumplan con las normas de seguridad del condominio.</li>
          <li>Sé puntual y claro al acordar los puntos y horarios de entrega.</li>
          <li>Reporta cualquier inconveniente o uso inadecuado de la plataforma a los administradores.</li>
          <li>Verifica el estado del producto antes de concretar la transacción final.</li>
        </ul>
      </div>
    </section>

    <!-- nosotros -->
    <section class="seccion revelar" id="nosotros">
      <div class="contenedor">
        <h2 class="titulo-seccion">Nosotros</h2>
        <div class="grilla-auto">
          <div class="caja">
            <img src="assets/img/integrante1.jpg" alt="Piero Alessandro Pérez Izquierdo" class="imagen-marco">
            <h3>Piero Alessandro Pérez Izquierdo</h3>
            <p>A cargo de la base del sitio, los estilos, la base de datos, el panel con sus pestañas y la integración de todas las páginas.</p>
          </div>
          <div class="caja">
            <img src="assets/img/integrante2.jpg" alt="Edgar Paolo Pérez Román" class="imagen-marco">
            <h3>Edgar Paolo Pérez Román</h3>
            <p>A cargo de la página de inicio, la página para publicar productos con su vista previa y el documento del avance.</p>
          </div>
          <div class="caja">
            <img src="assets/img/integrante3.jpg" alt="Francys Diego Yareta Cortez" class="imagen-marco">
            <h3>Francys Diego Yareta Cortez</h3>
            <p>A cargo del catálogo con sus filtros por categoría, precio y búsqueda, y de la ficha de cada producto con su galería.</p>
          </div>
          <div class="caja">
            <img src="assets/img/integrante4.jpg" alt="Luis Alberto Huánuco Jiménez" class="imagen-marco">
            <h3>Luis Alberto Huánuco Jiménez</h3>
            <p>A cargo del registro y el inicio de sesión, el carrito que arma un pedido por vecino y los archivos multimedia del proyecto.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- el audio de presentación de kercado -->
    <section class="seccion revelar">
      <div class="contenedor">
        <h2 class="titulo-seccion">Presentación en audio</h2>
        <div class="audio-caja">
          <audio controls src="assets/audio/kercado-presentacion.mp3">
            Tu navegador no soporta el elemento de audio.
          </audio>
        </div>
      </div>
    </section>
<?php
cerrarPagina("js/inicio.js");

```

#### catalogo.php

```php
<?php
/*
  hecho por francys. el catálogo de productos, lee los filtros que llegan por
  la dirección (búsqueda, categoría, precio y orden), los revisa y le pide a
  almacen.php solo las publicaciones que pasan, así el filtro funciona aunque
  el navegador tenga javascript apagado y se puede compartir el enlace
*/
require_once __DIR__ . "/app/plantilla.php";

// los órdenes que aceptamos, si llega otra cosa por la dirección usamos el
// de más recientes
$ordenes = [
    "recientes" => "Más recientes",
    "precio-asc" => "Precio: menor a mayor",
    "precio-desc" => "Precio: mayor a menor",
];

$texto = textoGet("q");
$idCategoria = textoGet("categoria");
$textoMin = textoGet("min");
$textoMax = textoGet("max");
$orden = textoGet("orden");
$errores = [];
$filtro = [];

if (!array_key_exists($orden, $ordenes)) {
    $orden = "recientes";
}
$filtro["orden"] = $orden;

if ($texto !== "") {
    $filtro["texto"] = $texto;
}

// la categoría solo se usa si de verdad existe, así un enlace viejo no deja
// el catálogo vacío sin explicación
$categoriaElegida = null;
if ($idCategoria !== "") {
    $categoriaElegida = obtenerCategoria($idCategoria);
    if ($categoriaElegida === null) {
        $idCategoria = "";
    } else {
        $filtro["idCategoria"] = $idCategoria;
    }
}

// los precios pueden tener decimales, por eso revisamos con is_numeric en vez
// de enteroGet, y si están mal avisamos y no los usamos
$precioMin = null;
$precioMax = null;
if ($textoMin !== "") {
    if (!is_numeric($textoMin) || (float) $textoMin < 0) {
        $errores["min"] = "el precio mínimo tiene que ser un número de 0 para arriba";
    } else {
        $precioMin = (float) $textoMin;
    }
}
if ($textoMax !== "") {
    if (!is_numeric($textoMax) || (float) $textoMax < 0) {
        $errores["max"] = "el precio máximo tiene que ser un número de 0 para arriba";
    } else {
        $precioMax = (float) $textoMax;
    }
}
if ($precioMin !== null && $precioMax !== null && $precioMin > $precioMax) {
    $errores["min"] = "el precio mínimo no puede ser mayor que el máximo";
    $precioMin = null;
    $precioMax = null;
}
if ($precioMin !== null) {
    $filtro["precioMin"] = $precioMin;
}
if ($precioMax !== null) {
    $filtro["precioMax"] = $precioMax;
}

$publicaciones = listarPublicaciones($filtro);
$categorias = listarCategorias();

// el texto que dice cuántos productos se ven, igual que en el avance 2
$conteo = count($publicaciones) . " producto";
if (count($publicaciones) !== 1) {
    $conteo = $conteo . "s";
}
if ($categoriaElegida !== null) {
    $conteo = $conteo . " en " . $categoriaElegida["nombre"];
}
if ($texto !== "") {
    $conteo = $conteo . " para \"" . $texto . "\"";
}

abrirPagina("Catálogo", "Productos que venden los vecinos del condominio Las Palmas 357, filtrados por categoría y precio.", "catalogo");
?>
    <!-- el catálogo va en dos columnas, las categorías y los filtros a la
         izquierda, y los productos a la derecha -->
    <div class="seccion">
      <div class="contenedor layout-catalogo">
        <aside class="panel-lateral" aria-label="Categorías y filtros">
          <div class="panel-lateral__bloque">
            <h2 class="panel-lateral__titulo">Categorías</h2>
            <!-- la categoría que se está viendo lleva la clase activo y
                 aria-current para el lector de pantalla -->
            <ul class="lista-categorias">
              <li><a href="catalogo.php"<?php if ($idCategoria === "") { ?> class="activo" aria-current="true"<?php } ?>>Todas</a></li>
<?php foreach ($categorias as $categoria) { ?>
              <li><a href="catalogo.php?categoria=<?= e(urlencode($categoria["idCategoria"])) ?>"<?php if ($categoria["idCategoria"] === $idCategoria) { ?> class="activo" aria-current="true"<?php } ?>><?= e($categoria["nombre"]) ?></a></li>
<?php } ?>
            </ul>
          </div>

          <!-- todos los filtros son un solo formulario get, sin javascript se
               aplican con el botón, y catalogo.js lo envía solo al cambiar
               la categoría o el orden -->
          <div class="panel-lateral__bloque">
            <h2 class="panel-lateral__titulo">Filtrar</h2>
            <form id="filtro-catalogo" action="catalogo.php" method="get" novalidate>
              <div class="campo">
                <label for="filtro-q">Buscar</label>
                <input type="search" id="filtro-q" name="q" value="<?= e($texto) ?>" placeholder="Ej. torta">
              </div>
              <div class="campo">
                <label for="filtro-categoria">Categoría</label>
                <select id="filtro-categoria" name="categoria">
                  <option value="">Todas</option>
<?php foreach ($categorias as $categoria) { ?>
                  <option value="<?= e($categoria["idCategoria"]) ?>"<?php if ($categoria["idCategoria"] === $idCategoria) { ?> selected<?php } ?>><?= e($categoria["nombre"]) ?></option>
<?php } ?>
                </select>
              </div>
              <div class="campo">
                <label for="precio-min">Desde (S/)</label>
                <input type="number" id="precio-min" name="min" min="0" step="0.5" placeholder="0" value="<?= e($textoMin) ?>" aria-describedby="e-min"<?php if (isset($errores["min"])) { ?> class="campo-malo" aria-invalid="true"<?php } ?>>
                <small class="campo__error" id="e-min"><?php pintarErrorCampo($errores, "min"); ?></small>
              </div>
              <div class="campo">
                <label for="precio-max">Hasta (S/)</label>
                <input type="number" id="precio-max" name="max" min="0" step="0.5" placeholder="100" value="<?= e($textoMax) ?>" aria-describedby="e-max"<?php if (isset($errores["max"])) { ?> class="campo-malo" aria-invalid="true"<?php } ?>>
                <small class="campo__error" id="e-max"><?php pintarErrorCampo($errores, "max"); ?></small>
              </div>
              <div class="campo">
                <label for="filtro-orden">Ordenar por</label>
                <select id="filtro-orden" name="orden">
<?php foreach ($ordenes as $valor => $nombre) { ?>
                  <option value="<?= e($valor) ?>"<?php if ($valor === $orden) { ?> selected<?php } ?>><?= e($nombre) ?></option>
<?php } ?>
                </select>
              </div>
              <button class="boton boton--linea boton--full boton--sm" type="submit">Aplicar filtros</button>
            </form>
          </div>
        </aside>

        <div>
          <h1>Catálogo de Productos</h1>
<?php if (count($errores) > 0) { ?>
          <!-- si un precio vino mal lo decimos arriba también, y ese filtro no
               se usó -->
          <p class="mensaje mensaje--error" role="alert">Revisa el filtro de precio, no lo aplicamos porque tiene un dato mal escrito.</p>
<?php } ?>
          <p class="subtexto" id="conteo-productos"><?= e($conteo) ?></p>
          <h2 class="solo-lectores">Productos</h2>

<?php if (count($publicaciones) > 0) { ?>
          <div class="grilla-productos grilla-productos--animada" id="grilla-catalogo">
<?php foreach ($publicaciones as $publicacion) { ?>
            <article class="tarjeta">
              <figure class="tarjeta__figura">
                <img class="tarjeta__imagen" src="<?= e($publicacion["imagenes"][0]) ?>" alt="<?= e($publicacion["titulo"]) ?>">
              </figure>
              <div class="tarjeta__cuerpo">
<?php if ($publicacion["nombreCategoria"] !== null && $publicacion["nombreCategoria"] !== "") { ?>
                <span class="etiqueta"><?= e($publicacion["nombreCategoria"]) ?></span>
<?php } ?>
                <h3 class="tarjeta__titulo"><a href="producto.php?id=<?= e($publicacion["idPublicacion"]) ?>"><?= e($publicacion["titulo"]) ?></a></h3>
                <p class="tarjeta__vendedor mb-0">
                  Vendido por <strong><?= e(nombreCompleto($publicacion["vendedor"])) ?></strong> · <span><?= e(textoUnidad($publicacion["vendedor"])) ?></span>
                </p>
              </div>
              <div class="tarjeta__pie">
                <span class="tarjeta__precio"><?= e(formatearPrecio($publicacion["precio"])) ?></span>
                <a class="boton boton--sm" href="producto.php?id=<?= e($publicacion["idPublicacion"]) ?>" aria-label="Ver <?= e($publicacion["titulo"]) ?>">Ver</a>
              </div>
            </article>
<?php } ?>
          </div>
<?php } else { ?>
          <!-- cuando el filtro no deja ningún producto, el enlace vuelve al
               catálogo completo -->
          <div class="vacio">
            <h2 class="vacio__titulo">No encontramos productos</h2>
            <p>Prueba con otra búsqueda o cambia los filtros.</p>
            <a class="boton" href="catalogo.php">Quitar filtros</a>
          </div>
<?php } ?>
        </div>
      </div>
    </div>
<?php
cerrarPagina("js/catalogo.js");

```

#### producto.php

```php
<?php
/*
  hecho por francys. la ficha de un producto, lee el id de la dirección, pinta
  la galería, el precio, el stock y el vendedor, y recibe el formulario para
  agregar al carrito, si el producto no existe o ya no está activo mostramos
  un mensaje con el código 404
*/
require_once __DIR__ . "/app/plantilla.php";

// cuántos productos parecidos mostramos debajo de la ficha
const CANTIDAD_RELACIONADOS = 3;

// si llegó el formulario de agregar lo procesamos antes de pintar nada,
// porque redirigir() solo funciona si todavía no salió html
if (seEnvioFormulario() && textoPost("accion") === "agregar") {
    comprobarCsrf();
    $idPublicacion = enteroPost("idPublicacion");

    // sin sesión exigirSesion lo manda a registro y después vuelve aquí
    exigirSesion();

    // el precio y el stock los revisa almacen.php con la base, nunca los
    // tomamos del formulario
    $resultado = agregarAlCarrito($idPublicacion, enteroPost("cantidad"));
    if ($resultado["ok"]) {
        avisar($resultado["mensaje"], "ok");
    } else {
        avisar($resultado["mensaje"], "error");
    }
    redirigir("producto.php?id=" . $idPublicacion);
}

$publicacion = obtenerPublicacion(enteroGet("id"));

if ($publicacion === null || $publicacion["estado"] !== "Activa") {
    http_response_code(404);
    abrirPagina("Producto no encontrado", "El producto que buscas no existe o ya no está disponible.", "producto");
?>
    <section class="seccion">
      <div class="contenedor">
        <div class="vacio">
          <h1 class="vacio__titulo">Producto no encontrado</h1>
          <p>El producto que buscas no existe o ya no está disponible.</p>
          <a class="boton" href="catalogo.php">Ir al catálogo</a>
        </div>
      </div>
    </section>
<?php
    cerrarPagina();
    exit;
}

$residente = sesionActual();
$esPropia = $residente !== null && (int) $residente["idResidente"] === (int) $publicacion["idResidente"];
$stock = (int) $publicacion["stock"];
$imagenes = $publicacion["imagenes"];

// hasta tres productos activos de la misma categoría, sin contar este
$relacionados = [];
if ($publicacion["idCategoria"] !== null) {
    $mismaCategoria = listarPublicaciones(["idCategoria" => $publicacion["idCategoria"]]);
    foreach ($mismaCategoria as $otra) {
        if ((int) $otra["idPublicacion"] !== (int) $publicacion["idPublicacion"] && count($relacionados) < CANTIDAD_RELACIONADOS) {
            $relacionados[] = $otra;
        }
    }
}

abrirPagina($publicacion["titulo"], $publicacion["descripcion"], "producto");
?>
    <section class="seccion">
      <div class="contenedor">

        <!-- la ficha va en dos columnas, la galería a la izquierda y los datos
             con el botón de compra a la derecha -->
        <div class="ficha">
          <div class="galeria">
            <figure class="galeria__principal">
              <img id="imagen-principal" src="<?= e($imagenes[0]) ?>" alt="<?= e($publicacion["titulo"]) ?>">
            </figure>
<?php if (count($imagenes) > 1) { ?>
            <!-- una miniatura por foto, son botones reales para que funcionen
                 con el teclado, producto.js cambia la foto grande y marca
                 aria-pressed, sin javascript quedan escondidas -->
            <div class="galeria__miniaturas" id="galeria-miniaturas" hidden>
<?php foreach ($imagenes as $posicion => $ruta) { ?>
              <button class="galeria__boton" type="button" data-ruta="<?= e($ruta) ?>" aria-pressed="<?= $posicion === 0 ? "true" : "false" ?>" aria-label="Ver la foto <?= $posicion + 1 ?> de <?= count($imagenes) ?>">
                <img src="<?= e($ruta) ?>" alt="">
              </button>
<?php } ?>
            </div>
<?php } ?>
          </div>

          <div class="ficha__datos">
            <h1 class="ficha__titulo"><?= e($publicacion["titulo"]) ?></h1>
            <p class="ficha__precio"><?= e(formatearPrecio($publicacion["precio"])) ?></p>
            <p class="ficha__descripcion"><?= e($publicacion["descripcion"]) ?></p>

            <!-- th con scope="row" porque cada fila tiene su propio encabezado -->
            <h2 class="mt-3">Ficha del producto</h2>
            <div class="tabla-scroll mb-3">
              <table class="tabla tabla--ficha">
                <caption>Información de la publicación</caption>
                <tbody>
                  <tr><th scope="row">Stock disponible</th><td><?= e($stock) ?> unidades</td></tr>
                  <tr><th scope="row">Horario de atención</th><td><?= e($publicacion["horario"]) ?></td></tr>
                  <tr><th scope="row">Categoría</th><td><?= e($publicacion["nombreCategoria"] ?? "Sin categoría") ?></td></tr>
                  <tr><th scope="row">Vendido por</th><td><?= e(nombreCompleto($publicacion["vendedor"])) ?> (<?= e(textoUnidad($publicacion["vendedor"])) ?>)</td></tr>
                </tbody>
              </table>
            </div>

<?php if ($esPropia) { ?>
            <!-- un vecino no se compra a sí mismo, le mostramos el camino a
                 su panel donde administra esta publicación -->
            <div class="ficha__acciones">
              <p class="mensaje">Esta es tu publicación. <a href="panel.php?pestana=publicaciones">Ver mis publicaciones en el panel</a></p>
            </div>
<?php } elseif ($stock < 1) { ?>
            <div class="ficha__acciones">
              <button class="boton boton--lg" type="button" disabled>Agotado</button>
            </div>
<?php } else { ?>
            <!-- el formulario de compra, el vecino elige la cantidad y el
                 servidor revisa el stock otra vez al recibirlo -->
            <form id="form-agregar" action="producto.php?id=<?= e($publicacion["idPublicacion"]) ?>" method="post">
              <?= campoCsrf() ?>
              <input type="hidden" name="accion" value="agregar">
              <input type="hidden" name="idPublicacion" value="<?= e($publicacion["idPublicacion"]) ?>">
              <div class="selector-cantidad mb-3">
                <button class="selector-cantidad__boton" type="button" id="btn-menos" aria-label="Quitar una unidad">−</button>
                <input class="selector-cantidad__numero" type="number" id="input-cantidad" name="cantidad" value="1" min="1" max="<?= e($stock) ?>" aria-label="Cantidad">
                <button class="selector-cantidad__boton" type="button" id="btn-mas" aria-label="Agregar una unidad">+</button>
              </div>
              <div class="ficha__acciones">
                <button class="boton boton--lg" type="submit">Agregar al carrito</button>
              </div>
            </form>
<?php } ?>
          </div>
        </div>

<?php if (count($relacionados) > 0) { ?>
        <section class="mt-4" aria-labelledby="titulo-relacionados">
          <h2 class="titulo-seccion" id="titulo-relacionados">También te puede interesar</h2>
          <div class="grilla-productos">
<?php foreach ($relacionados as $otra) { ?>
            <article class="tarjeta">
              <figure class="tarjeta__figura">
                <img class="tarjeta__imagen" src="<?= e($otra["imagenes"][0]) ?>" alt="<?= e($otra["titulo"]) ?>">
              </figure>
              <div class="tarjeta__cuerpo">
                <span class="etiqueta"><?= e($otra["nombreCategoria"]) ?></span>
                <h3 class="tarjeta__titulo"><a href="producto.php?id=<?= e($otra["idPublicacion"]) ?>"><?= e($otra["titulo"]) ?></a></h3>
                <p class="tarjeta__vendedor mb-0">
                  Vendido por <strong><?= e(nombreCompleto($otra["vendedor"])) ?></strong> · <span><?= e(textoUnidad($otra["vendedor"])) ?></span>
                </p>
              </div>
              <div class="tarjeta__pie">
                <span class="tarjeta__precio"><?= e(formatearPrecio($otra["precio"])) ?></span>
                <a class="boton boton--sm" href="producto.php?id=<?= e($otra["idPublicacion"]) ?>" aria-label="Ver <?= e($otra["titulo"]) ?>">Ver</a>
              </div>
            </article>
<?php } ?>
          </div>
        </section>
<?php } ?>

      </div>
    </section>
<?php
cerrarPagina("js/producto.js");

```

#### registro.php

```php
<?php
/*
  hecho por luis. esta página tiene los dos formularios de la cuenta, uno
  para ingresar y otro para pedir una cuenta nueva, los dos se procesan aquí
  arriba antes de pintar nada, y si el registro tiene errores se vuelve a
  pintar con lo que el vecino ya había escrito
*/
require_once __DIR__ . "/app/plantilla.php";

// si ya entró no tiene sentido que vea el ingreso, lo mandamos a su panel
if (sesionActual() !== null) {
    redirigir("panel.php");
}

// los errores y lo escrito empiezan vacíos, solo se llenan si llega un
// formulario que no pasa la validación
$erroresIngreso = [];
$mensajeIngreso = "";
$erroresRegistro = [];
$datos = [
    "nombres" => "",
    "apellidos" => "",
    "correo" => "",
    "telefono" => "",
    "torre" => "",
    "numeroDepartamento" => "",
];
$aceptoTerminos = false;

// el correo recordado viene de la cookie, si existe lo dejamos escrito y el
// checkbox marcado
$correoRecordado = "";
if (isset($_COOKIE["kercado_correo"])) {
    $correoRecordado = (string) $_COOKIE["kercado_correo"];
}
$volver = textoGet("volver");

// la cookie del correo dura treinta días, no la lee javascript y no viaja
// cuando otro sitio nos manda un formulario, la clave nunca se guarda aquí
function guardarCorreoRecordado(string $correo, int $vence): void
{
    setcookie("kercado_correo", $correo, [
        "expires" => $vence,
        "path" => "",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

// revisa los datos del registro igual que registro.js, porque el javascript
// se puede saltar y el servidor tiene que volver a mirar todo
function validarRegistro(array $datos, string $clave, string $confirmar, bool $terminos): array
{
    $errores = [];

    if ($datos["nombres"] === "") {
        $errores["nombres"] = "escribe tus nombres";
    }
    if ($datos["apellidos"] === "") {
        $errores["apellidos"] = "escribe tus apellidos";
    }
    if ($datos["correo"] === "") {
        $errores["correo"] = "escribe tu correo";
    } elseif (!filter_var($datos["correo"], FILTER_VALIDATE_EMAIL)) {
        $errores["correo"] = "ese correo no tiene la forma vecino@correo.com";
    }
    if (!preg_match('/^9[0-9]{8}$/', $datos["telefono"])) {
        $errores["telefono"] = "el celular tiene nueve dígitos y empieza con 9, por ejemplo 987654321";
    }
    if (!in_array($datos["torre"], ["A", "B", "C", "D"], true)) {
        $errores["torre"] = "elige la torre donde vives";
    }
    $numero = (int) $datos["numeroDepartamento"];
    if (!preg_match('/^[0-9]{3,4}$/', $datos["numeroDepartamento"]) || $numero < 101 || $numero > 1204) {
        $errores["numeroDepartamento"] = "los departamentos van del 101 al 1204";
    }
    if (strlen($clave) < 8 || !preg_match('/[A-Za-z]/', $clave) || !preg_match('/[0-9]/', $clave)) {
        $errores["clave"] = "la contraseña necesita ocho caracteres o más, con letras y números";
    }
    if ($confirmar !== $clave) {
        $errores["confirmar"] = "las dos contraseñas tienen que ser iguales";
    }
    if (!$terminos) {
        $errores["terminos"] = "para crear la cuenta hay que aceptar el reglamento";
    }

    return $errores;
}

if (seEnvioFormulario()) {
    comprobarCsrf();
    $accion = textoPost("accion");

    if ($accion === "ingresar") {
        $correo = textoPost("correo");
        $clave = (string) ($_POST["clave"] ?? "");
        $volver = textoPost("volver");
        $correoRecordado = $correo;

        if ($correo === "") {
            $erroresIngreso["correo"] = "escribe el correo con el que te registraste";
        }
        if ($clave === "") {
            $erroresIngreso["clave"] = "escribe tu contraseña";
        }

        if (count($erroresIngreso) === 0) {
            $resultado = iniciarSesion($correo, $clave);

            if ($resultado["ok"]) {
                // si marcó recordar guardamos el correo, si no borramos el
                // que hubiera poniéndole una fecha que ya pasó
                if (isset($_POST["recordar"])) {
                    guardarCorreoRecordado($correo, time() + 86400 * 30);
                } else {
                    guardarCorreoRecordado("", time() - 3600);
                }
                avisar("hola, " . $resultado["residente"]["nombres"] . ", qué bueno verte de nuevo");
                redirigir(paginaSegura($volver));
            }
            $mensajeIngreso = $resultado["mensaje"];
        } else {
            $mensajeIngreso = "revisa los datos marcados para poder entrar";
        }
    }

    if ($accion === "registrar") {
        $datos = [
            "nombres" => textoPost("nombres"),
            "apellidos" => textoPost("apellidos"),
            "correo" => textoPost("correo"),
            "telefono" => str_replace(" ", "", textoPost("telefono")),
            "torre" => textoPost("torre"),
            "numeroDepartamento" => textoPost("numeroDepartamento"),
        ];
        $clave = (string) ($_POST["clave"] ?? "");
        $aceptoTerminos = isset($_POST["terminos"]);
        $erroresRegistro = validarRegistro($datos, $clave, (string) ($_POST["confirmar"] ?? ""), $aceptoTerminos);

        if (count($erroresRegistro) === 0) {
            $datos["clave"] = $clave;
            $resultado = registrarSolicitud($datos);

            if ($resultado["ok"]) {
                avisar("tu solicitud quedó registrada, la administración tiene que validar que vives en el condominio antes de que puedas entrar");
                redirigir("registro.php");
            }
            // si el almacén la rechaza es porque el correo ya tiene cuenta
            $erroresRegistro["correo"] = $resultado["mensaje"];
        }
    }
}

// pone aria-invalid en el campo que tiene error, así el lector de pantalla
// avisa que hay algo que corregir
function marcaInvalido(array $errores, string $campo): string
{
    if (isset($errores[$campo])) {
        return ' aria-invalid="true"';
    }
    return "";
}

// deja elegida la torre que el vecino ya había marcado
function torreElegida(string $torre, string $opcion): string
{
    if ($torre === $opcion) {
        return " selected";
    }
    return "";
}

abrirPagina("Ingresar o registrarse", "Ingresa a tu cuenta de Kercado o pide una nueva para comprar y vender en tu condominio.", "registro");
?>
      <section class="seccion">
        <div class="contenedor">
          <h1 class="titulo-seccion">Iniciar Sesión</h1>

          <!-- el ingreso va primero porque es lo que más se usa, novalidate
               deja que los errores los muestre registro.js con nuestros
               mensajes, y si el javascript no corre los revisa php igual -->
          <form class="formulario" id="form-sesion" action="registro.php" method="post" novalidate>
            <?= campoCsrf() ?>
            <input type="hidden" name="accion" value="ingresar" />
            <input type="hidden" name="volver" value="<?= e($volver) ?>" />

            <!-- aquí sale el mensaje del servidor si la cuenta no existe o
                 está pendiente, aria-live hace que el lector lo lea -->
<?php if ($mensajeIngreso !== ""): ?>
            <p class="mensaje mensaje--error" id="aviso-sesion" aria-live="polite"><?= e($mensajeIngreso) ?></p>
<?php else: ?>
            <p class="mensaje" id="aviso-sesion" aria-live="polite"></p>
<?php endif; ?>

            <fieldset>
              <legend>¿Ya tienes cuenta?</legend>

              <div class="campo">
                <label for="s-correo">Correo electrónico<span class="obligatorio">*</span></label>
                <input type="email" id="s-correo" name="correo" required
                       value="<?= e($correoRecordado) ?>"
                       autocomplete="email" aria-describedby="e-scorreo"<?= marcaInvalido($erroresIngreso, "correo") ?> />
                <small class="campo__error" id="e-scorreo"><?php pintarErrorCampo($erroresIngreso, "correo"); ?></small>
              </div>

              <div class="campo">
                <label for="s-clave">Contraseña <span class="obligatorio">*</span></label>
                <input type="password" id="s-clave" name="clave" required
                       autocomplete="current-password" aria-describedby="e-sclave"<?= marcaInvalido($erroresIngreso, "clave") ?> />
                <button class="boton boton--texto boton--sm" type="button"
                        data-mostrar="s-clave" aria-label="Mostrar contraseña">Mostrar</button>
                <small class="campo__error" id="e-sclave"><?php pintarErrorCampo($erroresIngreso, "clave"); ?></small>
              </div>

              <!-- recordar guarda solo el correo en una cookie, nunca la
                   contraseña -->
              <div class="campo">
                <label class="checkbox">
                  <input type="checkbox" id="s-recordar" name="recordar" value="1"<?= isset($_COOKIE["kercado_correo"]) ? " checked" : "" ?> />
                  Recordar mi correo en este equipo
                </label>
              </div>

              <button class="boton boton--linea boton--full" type="submit">
                Ingresar
              </button>
            </fieldset>
          </form>

          <div class="aviso mt-3">
            <p><strong>Cuentas de prueba</strong> (la contraseña de todas es <code>Kercado2026</code>):</p>
            <p>Cuenta activa: <code>carmen.rojas@kercado.pe</code></p>
            <p>Cuenta pendiente: <code>sofia.mendoza@kercado.pe</code>, no puede entrar hasta que la administración la active.</p>
          </div>
        </div>
      </section>

      <section class="seccion seccion--alterna">
        <div class="contenedor">
          <h2 class="titulo-seccion">Formulario de Registro</h2>

          <form class="formulario" id="form-registro" action="registro.php" method="post" novalidate>
            <?= campoCsrf() ?>
            <input type="hidden" name="accion" value="registrar" />

<?php if (count($erroresRegistro) > 0): ?>
            <p class="mensaje mensaje--error" id="aviso-registro" aria-live="polite">revisa los datos marcados para poder registrarte</p>
<?php else: ?>
            <p class="mensaje" id="aviso-registro" aria-live="polite"></p>
<?php endif; ?>

            <!-- el fieldset agrupa los campos que van juntos, cada campo tiene
                 su label y aria-describedby lo une con el small de su error -->
            <fieldset>
              <legend>Datos Personales</legend>

              <div class="campo">
                <label for="c-nombre">Nombres<span class="obligatorio">*</span></label>
                <input type="text" id="c-nombre" name="nombres" required maxlength="60"
                       value="<?= e($datos["nombres"]) ?>"
                       autocomplete="given-name" aria-describedby="e-nombre"<?= marcaInvalido($erroresRegistro, "nombres") ?> />
                <small class="campo__error" id="e-nombre"><?php pintarErrorCampo($erroresRegistro, "nombres"); ?></small>
              </div>

              <div class="campo">
                <label for="c-apellidos">Apellidos<span class="obligatorio">*</span></label>
                <input type="text" id="c-apellidos" name="apellidos" required maxlength="60"
                       value="<?= e($datos["apellidos"]) ?>"
                       autocomplete="family-name" aria-describedby="e-apellidos"<?= marcaInvalido($erroresRegistro, "apellidos") ?> />
                <small class="campo__error" id="e-apellidos"><?php pintarErrorCampo($erroresRegistro, "apellidos"); ?></small>
              </div>

              <div class="campo">
                <label for="c-correo">Correo electrónico<span class="obligatorio">*</span></label>
                <input type="email" id="c-correo" name="correo" required maxlength="120"
                       value="<?= e($datos["correo"]) ?>"
                       autocomplete="email" aria-describedby="e-correo"<?= marcaInvalido($erroresRegistro, "correo") ?> />
                <small class="campo__error" id="e-correo"><?php pintarErrorCampo($erroresRegistro, "correo"); ?></small>
              </div>

              <div class="campo">
                <label for="c-tel">Celular<span class="obligatorio">*</span></label>
                <input type="tel" id="c-tel" name="telefono" required placeholder="987 654 321"
                       value="<?= e($datos["telefono"]) ?>"
                       autocomplete="tel" aria-describedby="e-tel"<?= marcaInvalido($erroresRegistro, "telefono") ?> />
                <small class="campo__error" id="e-tel"><?php pintarErrorCampo($erroresRegistro, "telefono"); ?></small>
              </div>
            </fieldset>

            <fieldset>
              <legend>Datos de tu Unidad</legend>

              <div class="campo">
                <label for="c-torre">Torre <span class="obligatorio">*</span></label>
                <select id="c-torre" name="torre" required aria-describedby="e-torre"<?= marcaInvalido($erroresRegistro, "torre") ?>>
                  <option value="">Selecciona tu torre</option>
                  <option value="A"<?= torreElegida($datos["torre"], "A") ?>>Torre A</option>
                  <option value="B"<?= torreElegida($datos["torre"], "B") ?>>Torre B</option>
                  <option value="C"<?= torreElegida($datos["torre"], "C") ?>>Torre C</option>
                  <option value="D"<?= torreElegida($datos["torre"], "D") ?>>Torre D</option>
                </select>
                <small class="campo__error" id="e-torre"><?php pintarErrorCampo($erroresRegistro, "torre"); ?></small>
              </div>

              <div class="campo">
                <label for="c-depa">Número de departamento<span class="obligatorio">*</span></label>
                <input type="number" id="c-depa" name="numeroDepartamento" required min="101" max="1204"
                       value="<?= e($datos["numeroDepartamento"]) ?>"
                       aria-describedby="e-depa"<?= marcaInvalido($erroresRegistro, "numeroDepartamento") ?> />
                <small class="campo__error" id="e-depa"><?php pintarErrorCampo($erroresRegistro, "numeroDepartamento"); ?></small>
              </div>
            </fieldset>

            <fieldset>
              <legend>Tu Cuenta</legend>

              <!-- las contraseñas nunca se vuelven a escribir en la página,
                   si hubo un error el vecino las teclea otra vez -->
              <div class="campo">
                <label for="c-clave">Contraseña <span class="obligatorio">*</span></label>
                <input type="password" id="c-clave" name="clave" required
                       autocomplete="new-password" aria-describedby="e-clave a-clave"<?= marcaInvalido($erroresRegistro, "clave") ?> />
                <button class="boton boton--texto boton--sm" type="button"
                        data-mostrar="c-clave" aria-label="Mostrar contraseña">Mostrar</button>
                <small class="campo__error" id="e-clave"><?php pintarErrorCampo($erroresRegistro, "clave"); ?></small>
                <small class="campo__ayuda" id="a-clave">Mínimo 8 caracteres, con letras y números.</small>
              </div>

              <div class="campo">
                <label for="c-repetirclave">Repetir Contraseña <span class="obligatorio">*</span></label>
                <input type="password" id="c-repetirclave" name="confirmar" required
                       autocomplete="new-password" aria-describedby="e-repetirclave"<?= marcaInvalido($erroresRegistro, "confirmar") ?> />
                <small class="campo__error" id="e-repetirclave"><?php pintarErrorCampo($erroresRegistro, "confirmar"); ?></small>
              </div>

              <div class="campo">
                <label class="checkbox">
                  <input type="checkbox" id="c-terminos" name="terminos" value="1" required
                         aria-describedby="e-terminos"<?= $aceptoTerminos ? " checked" : "" ?><?= marcaInvalido($erroresRegistro, "terminos") ?> />
                  Acepto el reglamento de convivencia del condominio.
                </label>
                <small class="campo__error" id="e-terminos"><?php pintarErrorCampo($erroresRegistro, "terminos"); ?></small>
              </div>

              <button class="boton boton--full" type="submit">
                Crear Cuenta
              </button>
            </fieldset>
          </form>

          <div class="aviso mt-3">
            <p>
              <strong>Para pedir necesitas una cuenta.</strong> Regístrate
              con tu torre y departamento, la administración valida que seas
              residente antes de habilitarte.
            </p>
          </div>
        </div>
      </section>
<?php
cerrarPagina("js/registro.js");

```

#### carrito.php

```php
<?php
/*
  hecho por luis. el carrito del vecino, vive en la sesión y aquí se pinta
  agrupado por el vecino que vende cada producto, porque cada vendedor
  recibe su propio pedido con su propio código, desde aquí se cambian
  cantidades, se quitan productos y se confirma el pedido con el método de
  pago que acordaron
*/
require_once __DIR__ . "/app/plantilla.php";

// el carrito es solo para vecinos que ingresaron
$residente = exigirSesion();

// cada botón de la página manda su propio formulario con una accion, lo
// procesamos aquí arriba y volvemos a cargar la página para que recargar no
// repita lo que se hizo
if (seEnvioFormulario()) {
    comprobarCsrf();
    $accion = textoPost("accion");

    if ($accion === "cambiar") {
        $resultado = cambiarCantidad(enteroPost("idPublicacion"), enteroPost("cantidad"));
        if ($resultado["ok"]) {
            avisar($resultado["mensaje"]);
        } else {
            avisar($resultado["mensaje"], "error");
        }
        redirigir("carrito.php");
    }

    if ($accion === "quitar") {
        quitarDelCarrito(enteroPost("idPublicacion"));
        avisar("quitaste el producto de tu carrito");
        redirigir("carrito.php");
    }

    if ($accion === "vaciar") {
        vaciarCarrito();
        avisar("vaciaste tu carrito");
        redirigir("carrito.php");
    }

    if ($accion === "confirmar") {
        $resultado = registrarPedidos(textoPost("metodoPago"));
        if ($resultado["ok"]) {
            // el mensaje del almacén ya trae los códigos, si no los trajera
            // se los agregamos para que el vecino sepa cuáles son
            $mensaje = $resultado["mensaje"];
            if (!str_contains($mensaje, $resultado["codigos"][0])) {
                $mensaje = $mensaje . ", tus códigos son " . implode(", ", $resultado["codigos"]);
            }
            avisar($mensaje);
            redirigir("panel.php?pestana=compras");
        }
        avisar($resultado["mensaje"], "error");
        redirigir("carrito.php");
    }

    redirigir("carrito.php");
}

$grupos = carritoPorVendedor();
$total = totalCarrito();

abrirPagina("Mi carrito", "Los productos que elegiste en Kercado, agrupados por el vecino que los vende.", "carrito");
?>
    <section class="seccion">
      <div class="contenedor">
        <h1 class="titulo-seccion">Mi carrito</h1>

<?php if (count($grupos) === 0): ?>
        <!-- el carrito vacío, con un botón que lleva al catálogo -->
        <div class="vacio">
          <h2 class="vacio__titulo">Tu carrito está vacío</h2>
          <p>Agrega productos desde el catálogo y van a aparecer aquí.</p>
          <a class="boton" href="catalogo.php">Ver el catálogo</a>
        </div>
<?php else: ?>
        <p>Los productos que elegiste, agrupados por el vecino que los vende.</p>

        <!-- a la izquierda una caja por vendedor y a la derecha el resumen -->
        <div class="carrito">
          <div>
<?php foreach ($grupos as $grupo): ?>
            <section class="carrito__grupo">
              <h2 class="carrito__vendedor">Vendido por <?= e(nombreCompleto($grupo["vendedor"])) ?> · <?= e(textoUnidad($grupo["vendedor"])) ?></h2>

<?php foreach ($grupo["lineas"] as $linea): ?>
<?php $publicacion = $linea["publicacion"]; ?>
              <article class="linea-carrito">
                <img class="linea-carrito__imagen" src="<?= e($publicacion["imagenes"][0]) ?>" alt="<?= e($publicacion["titulo"]) ?>">
                <div class="linea-carrito__datos">
                  <h3 class="linea-carrito__titulo"><a href="producto.php?id=<?= e($linea["idPublicacion"]) ?>"><?= e($publicacion["titulo"]) ?></a></h3>
                  <p class="subtexto mb-0"><?= e(formatearPrecio($publicacion["precio"])) ?> cada uno</p>
                </div>

                <!-- el selector de cantidad es un formulario, los botones
                     menos y más los maneja carrito.js, que cambia el número
                     y lo envía, y sin javascript basta escribir el número y
                     presionar enter -->
                <form class="selector-cantidad linea-carrito__cantidad" action="carrito.php" method="post">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="accion" value="cambiar">
                  <input type="hidden" name="idPublicacion" value="<?= e($linea["idPublicacion"]) ?>">
                  <button class="selector-cantidad__boton" type="button" data-paso="-1"
                          aria-label="Quitar una unidad de <?= e($publicacion["titulo"]) ?>">−</button>
                  <input class="selector-cantidad__numero" type="number" name="cantidad"
                         min="1" max="<?= e($publicacion["stock"]) ?>" value="<?= e($linea["cantidad"]) ?>"
                         aria-label="Cantidad de <?= e($publicacion["titulo"]) ?>">
                  <button class="selector-cantidad__boton" type="button" data-paso="1"
                          aria-label="Agregar una unidad de <?= e($publicacion["titulo"]) ?>">+</button>
                </form>

                <span class="linea-carrito__subtotal"><?= e(formatearPrecio($linea["subtotal"])) ?></span>

                <form class="linea-carrito__quitar" action="carrito.php" method="post"
                      data-confirmar="¿Quitar <?= e($publicacion["titulo"]) ?> de tu carrito?" data-titulo="Quitar producto">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="accion" value="quitar">
                  <input type="hidden" name="idPublicacion" value="<?= e($linea["idPublicacion"]) ?>">
                  <button class="boton boton--texto boton--sm" type="submit"
                          aria-label="Quitar <?= e($publicacion["titulo"]) ?> del carrito">Quitar</button>
                </form>
              </article>
<?php endforeach; ?>
              <p class="subtexto mb-0">Subtotal con este vecino: <?= e(formatearPrecio($grupo["total"])) ?></p>
            </section>
<?php endforeach; ?>
          </div>

          <aside class="carrito__resumen" aria-label="Resumen del pedido">
            <h2>Resumen</h2>
            <p class="carrito__total">
              <span>Total</span>
              <span class="carrito__monto"><?= e(formatearPrecio($total)) ?></span>
            </p>

            <!-- kercado no cobra, solo deja anotado cómo van a pagarle al
                 vecino cuando reciban el producto -->
            <form id="form-confirmar" action="carrito.php" method="post" novalidate>
              <?= campoCsrf() ?>
              <input type="hidden" name="accion" value="confirmar">
              <div class="campo">
                <label for="metodo-pago">Método de pago acordado<span class="obligatorio">*</span></label>
                <select id="metodo-pago" name="metodoPago" required aria-describedby="e-metodo a-metodo">
                  <option value="">Elige cómo vas a pagar</option>
                  <option value="Efectivo contra entrega">Efectivo contra entrega</option>
                  <option value="Yape">Yape</option>
                  <option value="Plin">Plin</option>
                </select>
                <small class="campo__error" id="e-metodo"></small>
                <small class="campo__ayuda" id="a-metodo">Kercado no cobra nada, solo registra tu pedido y el método que acuerdas con cada vecino, el pago se lo haces a él cuando te entregue.</small>
              </div>
              <button class="boton boton--full" type="submit">Confirmar pedido</button>
            </form>

            <form action="carrito.php" method="post"
                  data-confirmar="Se van a quitar todos los productos de tu carrito." data-titulo="Vaciar carrito">
              <?= campoCsrf() ?>
              <input type="hidden" name="accion" value="vaciar">
              <button class="boton boton--texto boton--full" type="submit">Vaciar carrito</button>
            </form>
          </aside>
        </div>
<?php endif; ?>
      </div>
    </section>
<?php
cerrarPagina("js/carrito.js");

```

#### publicar.php

```php
<?php
/*
  hecho por edgar. la página para publicar un producto, el vecino llena el
  formulario con una foto propia, php revisa todo otra vez aunque el
  javascript ya lo haya revisado, guarda la foto en uploads y crea la
  publicación con crearPublicacion(), si algo está mal vuelve a pintar el
  formulario con lo que el vecino escribió y el error debajo de cada campo
*/
require_once __DIR__ . "/app/plantilla.php";

// sin sesión no se puede publicar, exigirSesion lo manda al registro y
// anota que vuelva aquí después de entrar
$residente = exigirSesion();
$categorias = listarCategorias();

// los valores empiezan vacíos y el stock en 1, si llega un formulario con
// errores se llenan con lo que escribió el vecino para no hacerle repetir
$valores = [
    "titulo" => "",
    "descripcion" => "",
    "precio" => "",
    "stock" => "1",
    "horario" => "",
    "idCategoria" => ""
];
$errores = [];

// revisa que la categoría elegida exista de verdad en la base, porque el
// select se puede cambiar desde las herramientas del navegador
function categoriaExiste(array $categorias, string $idCategoria): bool
{
    foreach ($categorias as $categoria) {
        if ($categoria["idCategoria"] === $idCategoria) {
            return true;
        }
    }
    return false;
}

// revisa cada campo con las mismas reglas que publicar.js y devuelve los
// errores con el nombre del campo como clave
function validarPublicacion(array $valores, array $categorias): array
{
    $errores = [];
    $largoTitulo = mb_strlen($valores["titulo"]);
    $largoDescripcion = mb_strlen($valores["descripcion"]);

    if ($largoTitulo < 3 || $largoTitulo > 80) {
        $errores["titulo"] = "el nombre tiene que tener entre 3 y 80 letras";
    }

    if ($largoDescripcion < 10 || $largoDescripcion > 500) {
        $errores["descripcion"] = "la descripción tiene que tener entre 10 y 500 letras";
    }

    // is_numeric evita que pase un texto como "abc", que con (float) sería 0
    if (!is_numeric($valores["precio"]) || (float) $valores["precio"] <= 0 || (float) $valores["precio"] > 9999) {
        $errores["precio"] = "el precio tiene que ser mayor a 0 y hasta S/ 9999";
    }

    // ctype_digit solo acepta números enteros sin signo ni punto, no se
    // venden media torta
    if (!ctype_digit($valores["stock"]) || (int) $valores["stock"] < 1 || (int) $valores["stock"] > 999) {
        $errores["stock"] = "escribe cuántas unidades tienes, un número entero de 1 a 999";
    }

    if ($valores["horario"] === "") {
        $errores["horario"] = "escribe en qué horario entregas";
    } elseif (mb_strlen($valores["horario"]) > 40) {
        $errores["horario"] = "el horario puede tener hasta 40 letras";
    }

    if (!categoriaExiste($categorias, $valores["idCategoria"])) {
        $errores["idCategoria"] = "elige en qué categoría sale tu producto";
    }

    return $errores;
}

// devuelve el atributo aria-invalid si ese campo tiene error, así el
// lector de pantalla avisa que el dato está mal
function marcaInvalido(array $errores, string $campo): string
{
    if (isset($errores[$campo])) {
        return ' aria-invalid="true"';
    }
    return "";
}

// la clase campo-malo es la misma que pone marcarError en javascript, para
// que el error del servidor se vea igual que el del navegador
function claseInvalido(array $errores, string $campo): string
{
    if (isset($errores[$campo])) {
        return ' class="campo-malo"';
    }
    return "";
}

if (seEnvioFormulario()) {
    comprobarCsrf();

    foreach ($valores as $campo => $valor) {
        $valores[$campo] = textoPost($campo);
    }

    $errores = validarPublicacion($valores, $categorias);
    $rutaImagen = null;

    // la foto solo se guarda si lo demás está bien, así no quedan archivos
    // sueltos en uploads por un formulario que igual se va a rechazar
    if (count($errores) === 0) {
        try {
            $rutaImagen = recibirImagen("imagen");
            if ($rutaImagen === null) {
                $errores["imagen"] = "sube una foto de tu producto";
            }
        } catch (RuntimeException $error) {
            $errores["imagen"] = $error->getMessage();
        }
    }

    if (count($errores) === 0) {
        $resultado = crearPublicacion([
            "titulo" => $valores["titulo"],
            "descripcion" => $valores["descripcion"],
            "precio" => (float) $valores["precio"],
            "stock" => (int) $valores["stock"],
            "horario" => $valores["horario"],
            "idCategoria" => $valores["idCategoria"],
            "imagenes" => [$rutaImagen]
        ]);

        if ($resultado["ok"]) {
            avisar("publicaste " . $valores["titulo"] . ", tus vecinos ya lo ven en el catálogo");
            redirigir("producto.php?id=" . $resultado["idPublicacion"]);
        }

        avisar($resultado["mensaje"], "error");
        redirigir("publicar.php");
    }
}

abrirPagina("Publicar producto", "Publica un producto para que tus vecinos del condominio lo vean en el catálogo de Kercado.", "publicar");
?>
    <section class="seccion">
      <div class="contenedor">
        <h1 class="titulo-seccion">Publicar producto</h1>
        <p class="subtexto">Cuéntales a tus vecinos qué vendes, cuánto cuesta y en qué horario lo entregas.</p>

        <!-- el formulario va a la izquierda y la vista previa a la derecha,
             así el vecino ve cómo va a quedar su tarjeta en el catálogo
             mientras escribe -->
        <div class="layout-publicar mt-3">

          <!-- novalidate para que los errores los muestre publicar.js debajo
               de cada campo, y multipart porque el formulario lleva la foto -->
          <form class="formulario" id="form-publicar" action="publicar.php" method="post" enctype="multipart/form-data" novalidate>
            <?= campoCsrf() ?>
            <!-- aquí se escribe cuántos datos faltan corregir -->
<?php if (count($errores) > 0) { ?>
            <p class="mensaje mensaje--error" id="aviso-publicar" aria-live="polite">Revisa los datos marcados más abajo, hay <?= count($errores) ?> por corregir.</p>
<?php } else { ?>
            <p class="mensaje" id="aviso-publicar" aria-live="polite"></p>
<?php } ?>

            <fieldset>
              <legend>Detalles de la publicación</legend>

              <div class="campo">
                <label for="p-titulo">Nombre del producto <span class="obligatorio">*</span></label>
                <input type="text" id="p-titulo" name="titulo" maxlength="80" required
                       value="<?= e($valores["titulo"]) ?>"<?= claseInvalido($errores, "titulo") ?><?= marcaInvalido($errores, "titulo") ?>
                       aria-describedby="e-titulo a-titulo">
                <small class="campo__error" id="e-titulo"><?php pintarErrorCampo($errores, "titulo"); ?></small>
                <small class="campo__ayuda" id="a-titulo">Por ejemplo, Torta de chocolate casera. De 3 a 80 letras.</small>
              </div>

              <div class="campo">
                <label for="p-categoria">Categoría <span class="obligatorio">*</span></label>
                <select id="p-categoria" name="idCategoria" required<?= claseInvalido($errores, "idCategoria") ?><?= marcaInvalido($errores, "idCategoria") ?> aria-describedby="e-categoria">
                  <option value="">Elige una categoría</option>
<?php foreach ($categorias as $categoria) { ?>
                  <option value="<?= e($categoria["idCategoria"]) ?>"<?= $categoria["idCategoria"] === $valores["idCategoria"] ? " selected" : "" ?>><?= e($categoria["nombre"]) ?></option>
<?php } ?>
                </select>
                <small class="campo__error" id="e-categoria"><?php pintarErrorCampo($errores, "idCategoria"); ?></small>
              </div>

              <div class="campo-fila">
                <div class="campo">
                  <label for="p-precio">Precio en soles <span class="obligatorio">*</span></label>
                  <input type="number" id="p-precio" name="precio" min="0.1" max="9999" step="0.01" required
                         value="<?= e($valores["precio"]) ?>"<?= claseInvalido($errores, "precio") ?><?= marcaInvalido($errores, "precio") ?>
                         aria-describedby="e-precio">
                  <small class="campo__error" id="e-precio"><?php pintarErrorCampo($errores, "precio"); ?></small>
                </div>
                <div class="campo">
                  <label for="p-stock">Unidades disponibles <span class="obligatorio">*</span></label>
                  <input type="number" id="p-stock" name="stock" min="1" max="999" step="1" required
                         value="<?= e($valores["stock"]) ?>"<?= claseInvalido($errores, "stock") ?><?= marcaInvalido($errores, "stock") ?>
                         aria-describedby="e-stock">
                  <small class="campo__error" id="e-stock"><?php pintarErrorCampo($errores, "stock"); ?></small>
                </div>
              </div>

              <div class="campo">
                <label for="p-horario">Horario de entrega <span class="obligatorio">*</span></label>
                <input type="text" id="p-horario" name="horario" maxlength="40" required
                       value="<?= e($valores["horario"]) ?>"<?= claseInvalido($errores, "horario") ?><?= marcaInvalido($errores, "horario") ?>
                       aria-describedby="e-horario a-horario">
                <small class="campo__error" id="e-horario"><?php pintarErrorCampo($errores, "horario"); ?></small>
                <small class="campo__ayuda" id="a-horario">Por ejemplo, 10:00 a 18:00.</small>
              </div>

              <!-- la foto ahora la sube el vecino, el navegador no puede
                   dejarla escrita si el formulario vuelve con errores, por
                   eso hay que elegirla otra vez -->
              <div class="campo">
                <label for="p-imagen">Foto del producto <span class="obligatorio">*</span></label>
                <input type="file" id="p-imagen" name="imagen" accept="image/jpeg,image/png,image/webp" required<?= claseInvalido($errores, "imagen") ?><?= marcaInvalido($errores, "imagen") ?>
                       aria-describedby="e-imagen a-imagen">
                <small class="campo__error" id="e-imagen"><?php pintarErrorCampo($errores, "imagen"); ?></small>
                <small class="campo__ayuda" id="a-imagen">JPG, PNG o WEBP de hasta 2 MB.</small>
              </div>

              <div class="campo">
                <label for="p-descripcion">Descripción <span class="obligatorio">*</span></label>
                <textarea id="p-descripcion" name="descripcion" maxlength="500" required<?= claseInvalido($errores, "descripcion") ?><?= marcaInvalido($errores, "descripcion") ?>
                          aria-describedby="e-descripcion"><?= e($valores["descripcion"]) ?></textarea>
                <small class="campo__error" id="e-descripcion"><?php pintarErrorCampo($errores, "descripcion"); ?></small>
              </div>
            </fieldset>

            <button class="boton boton--full mt-3" type="submit">Publicar producto</button>
          </form>

          <!-- la vista previa es una tarjeta igual a la del catálogo, la
               cambia publicar.js con cada letra que escribe el vecino -->
          <aside class="panel-lateral" aria-labelledby="titulo-vista-previa">
            <h2 class="panel-lateral__titulo" id="titulo-vista-previa">Así se verá en el catálogo</h2>
            <article class="tarjeta">
              <figure class="tarjeta__figura">
                <img class="tarjeta__imagen" id="prev-imagen" src="assets/img/kercado.png"
                     alt="Foto de ejemplo para la vista previa">
              </figure>
              <div class="tarjeta__cuerpo">
                <span class="etiqueta" id="prev-categoria">Categoría</span>
                <h3 class="tarjeta__titulo" id="prev-titulo">Nombre del producto</h3>
                <p class="tarjeta__vendedor mb-0">
                  Vendido por <strong><?= e(nombreCompleto($residente)) ?></strong> · <span><?= e(textoUnidad($residente)) ?></span>
                </p>
              </div>
              <div class="tarjeta__pie">
                <span class="tarjeta__precio" id="prev-precio">S/ 0.00</span>
              </div>
            </article>
          </aside>
        </div>
      </div>
    </section>
<?php
cerrarPagina("js/publicar.js");

```

#### panel.php

```php
<?php
/*
  hecho por piero. este es el panel del vecino, en una sola página ve lo que
  le compró a otros vecinos, los pedidos que le llegaron y lo que tiene
  publicado, porque comprar y vender son parte de la misma cuenta, desde
  aquí el vendedor cambia el estado de sus pedidos y da de baja lo que ya no
  vende
*/
require_once __DIR__ . "/app/plantilla.php";

$vecino = exigirSesion();

// los dos formularios del panel llegan aquí, los procesamos antes de pintar
// nada y volvemos a la misma pestaña para que el vecino vea cómo quedó
if (seEnvioFormulario()) {
    comprobarCsrf();
    $accion = textoPost("accion");

    if ($accion === "estado-pedido") {
        $estado = textoPost("estado");
        $motivo = textoPost("motivo");

        // el motivo lo pide también javascript, pero lo volvemos a revisar
        // aquí porque el comprador lo va a leer en sus compras
        if ($estado === "Cancelado" && $motivo === "") {
            avisar("escribe por qué cancelas el pedido", "error");
        } else {
            $resultado = cambiarEstadoPedido(enteroPost("idPedido"), $estado, $motivo);
            avisar($resultado["mensaje"], $resultado["ok"] ? "ok" : "error");
        }
        redirigir("panel.php?pestana=ventas");
    }

    if ($accion === "baja") {
        $resultado = darDeBajaPublicacion(enteroPost("idPublicacion"));
        avisar($resultado["mensaje"], $resultado["ok"] ? "ok" : "error");
        redirigir("panel.php?pestana=publicaciones");
    }

    redirigir("panel.php");
}

$compras = pedidosDelComprador($vecino["idResidente"]);
$ventas = pedidosDelVendedor($vecino["idResidente"]);
$publicaciones = publicacionesDelVendedor($vecino["idResidente"]);

// la pestaña abierta viene en la dirección, así funciona aunque no haya
// javascript y se puede compartir el enlace, si viene otra cosa van las compras
$pestanas = [
    "compras" => "Mis compras",
    "ventas" => "Mis ventas",
    "publicaciones" => "Mis publicaciones",
];
$pestanaActiva = pestanaPedida($pestanas);

function pestanaPedida(array $pestanas): string
{
    $pedida = textoGet("pestana");

    if (isset($pestanas[$pedida])) {
        return $pedida;
    }
    return "compras";
}

// el método y el estado del pago juntos, como efectivo contra entrega ·
// por pagar, si el pedido no tuviera pago no se rompe la tabla
function textoPago(?array $pago): string
{
    if ($pago === null) {
        return "";
    }
    return $pago["metodo"] . " · " . $pago["estado"];
}

function textoStock(int $stock): string
{
    if ($stock === 0) {
        return "sin stock";
    }
    if ($stock === 1) {
        return "1 unidad";
    }
    return $stock . " unidades";
}

// imprime la fila que va debajo de un pedido con los productos, el pago y
// con quién coordinar, empieza visible para que sin javascript se pueda leer,
// panel.js la esconde y la abre con el botón ver detalle
function pintarDetalle(array $pedido, string $idFila, int $columnas, string $contacto): void
{
    ?>
            <tr class="tabla__detalle" id="<?= e($idFila) ?>" data-detalle>
              <td colspan="<?= $columnas ?>">
                <ul class="detalle-pedido">
                  <?php foreach ($pedido["detalles"] as $linea): ?>
                  <li>
                    <span><?= e($linea["cantidad"] . " × " . $linea["titulo"]) ?></span>
                    <strong><?= e(formatearPrecio($linea["subtotal"])) ?></strong>
                  </li>
                  <?php endforeach; ?>
                </ul>
                <p class="subtexto mb-0"><?= e($contacto) ?></p>
                <?php if ($pedido["estado"] === "Cancelado" && $pedido["motivoCancelacion"] !== ""): ?>
                <p class="subtexto mb-0">El vendedor canceló el pedido porque <?= e($pedido["motivoCancelacion"]) ?></p>
                <?php endif; ?>
              </td>
            </tr>
    <?php
}

// el botón que abre el detalle, nace escondido porque sin javascript no
// haría nada y el detalle ya se ve abierto
function pintarBotonDetalle(array $pedido, string $idFila): void
{
    ?>
                <button class="boton boton--texto boton--sm" type="button" hidden
                        data-ver aria-expanded="true" aria-controls="<?= e($idFila) ?>"
                        aria-label="<?= e("Ver detalle del pedido " . $pedido["codigo"]) ?>">Ocultar detalle</button>
    <?php
}

abrirPagina("Mi panel", "Tus compras, tus ventas y tus publicaciones en Kercado.", "panel");
?>

    <!-- primero saludamos al vecino para que sepa con qué cuenta entró, con
         su unidad y cuántos pedidos y publicaciones tiene -->
    <section class="seccion">
      <div class="contenedor">
        <div class="fila-titulo">
          <h1 class="titulo-seccion">Mi panel</h1>
          <a class="boton" href="publicar.php">Publicar producto</a>
        </div>
        <p>
          Hola, <strong><?= e(nombreCompleto($vecino)) ?></strong> · <?= e(textoUnidad($vecino)) ?>.
          Tienes <?= count($compras) ?> <?= count($compras) === 1 ? "compra" : "compras" ?>,
          <?= count($ventas) ?> <?= count($ventas) === 1 ? "pedido recibido" : "pedidos recibidos" ?>
          y <?= count($publicaciones) ?> <?= count($publicaciones) === 1 ? "publicación" : "publicaciones" ?>.
        </p>

        <!-- este aviso le explica al vecino que el pago y la entrega los
             coordina él mismo con la otra persona, porque kercado solo guarda
             el registro del pedido -->
        <div class="aviso">
          <p>
            Kercado registra tus pedidos y el método de pago que acordaste
            (efectivo contra entrega, Yape o Plin), pero no cobra ni hace la
            entrega. Eso lo coordinas directamente con tu vecino.
          </p>
        </div>

        <!-- las tres pestañas del panel, profesor, cada una es un enlace a
             panel.php?pestana=... para que funcione sin javascript, y
             panel.js las cambia sin recargar, aria-selected dice cuál está
             elegida y aria-controls qué parte muestra -->
        <div class="pestanas" role="tablist" aria-label="Secciones del panel">
          <?php foreach ($pestanas as $clave => $texto): ?>
          <a class="pestanas__boton" role="tab" id="pestana-<?= $clave ?>"
             href="panel.php?pestana=<?= $clave ?>" data-pestana="<?= $clave ?>"
             aria-controls="mis-<?= $clave ?>"
             aria-selected="<?= $clave === $pestanaActiva ? "true" : "false" ?>"
             <?= $clave === $pestanaActiva ? "" : 'tabindex="-1"' ?>><?= e($texto) ?></a>
          <?php endforeach; ?>
        </div>


        <!-- en esta pestaña van las compras del vecino, cada fila es un
             pedido que hizo, con la fecha, a quién le compró, cuánto fue,
             cómo acordó pagar y cómo va -->
        <div class="pestanas__panel" id="mis-compras" role="tabpanel"
             aria-labelledby="pestana-compras" tabindex="0" <?= $pestanaActiva === "compras" ? "" : "hidden" ?>>
          <h2 class="titulo-seccion">Mis compras</h2>
          <p class="subtexto">Los pedidos que hiciste a otros vecinos del condominio.</p>

          <?php if (count($compras) === 0): ?>
          <div class="vacio">
            <h3 class="vacio__titulo">Todavía no hiciste ningún pedido</h3>
            <p>Cuando registres un pedido desde tu carrito lo vas a ver aquí.</p>
            <a class="boton" href="catalogo.php">Ver el catálogo</a>
          </div>
          <?php else: ?>
          <!-- la tabla va dentro de este div para que en el celular se
               pueda deslizar hacia los lados, porque tantas columnas no
               entran en una pantalla pequeña -->
          <div class="tabla-scroll">
            <table class="tabla">
              <caption>Pedidos realizados</caption>
              <thead>
                <tr>
                  <th scope="col">Código</th>
                  <th scope="col">Fecha</th>
                  <th scope="col">Vendedor</th>
                  <th scope="col" class="col-monto">Total</th>
                  <th scope="col">Pago</th>
                  <th scope="col">Estado</th>
                  <th scope="col">Detalle</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($compras as $pedido):
                    $vendedor = $pedido["vendedor"];
                    $idFila = "detalle-compra-" . $pedido["idPedido"];
                    $contacto = "Coordina el pago y la entrega con " . nombreCompleto($vendedor);
                    if ($vendedor !== null && $vendedor["telefono"] !== "") {
                        $contacto .= ", su celular es " . $vendedor["telefono"];
                    }
                ?>
                <tr>
                  <th scope="row"><?= e($pedido["codigo"]) ?></th>
                  <td><?= e(formatearFecha($pedido["fechaHora"])) ?></td>
                  <td><?= e(nombreCompleto($vendedor) . " · " . textoUnidad($vendedor)) ?></td>
                  <td class="col-monto"><?= e(formatearPrecio($pedido["total"])) ?></td>
                  <td><?= e(textoPago($pedido["pago"])) ?></td>
                  <td><span class="<?= e(claseEstado($pedido["estado"])) ?>"><?= e($pedido["estado"]) ?></span></td>
                  <td><?php pintarBotonDetalle($pedido, $idFila); ?></td>
                </tr>
                <?php pintarDetalle($pedido, $idFila, 7, $contacto); ?>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>
        </div>


        <!-- en esta pestaña van los pedidos que le hicieron al vecino, en la
             columna cambiar estado el vendedor avisa cómo va el pedido, la
             lista solo ofrece los pasos que siguen y el comprador lo ve en
             sus compras -->
        <div class="pestanas__panel" id="mis-ventas" role="tabpanel"
             aria-labelledby="pestana-ventas" tabindex="0" <?= $pestanaActiva === "ventas" ? "" : "hidden" ?>>
          <h2 class="titulo-seccion">Mis ventas</h2>
          <p class="subtexto">Los pedidos que te hicieron tus vecinos.</p>

          <?php if (count($ventas) === 0): ?>
          <div class="vacio">
            <h3 class="vacio__titulo">Todavía no te llegó ningún pedido</h3>
            <p class="mb-0">Cuando un vecino te compre algo, su pedido va a aparecer aquí.</p>
          </div>
          <?php else: ?>
          <div class="tabla-scroll">
            <table class="tabla">
              <caption>Pedidos recibidos</caption>
              <thead>
                <tr>
                  <th scope="col">Código</th>
                  <th scope="col">Fecha</th>
                  <th scope="col">Comprador</th>
                  <th scope="col" class="col-monto">Total</th>
                  <th scope="col">Pago</th>
                  <th scope="col">Estado</th>
                  <th scope="col">Cambiar estado</th>
                  <th scope="col">Detalle</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($ventas as $pedido):
                    $comprador = $pedido["comprador"];
                    $idFila = "detalle-venta-" . $pedido["idPedido"];
                    $siguientes = estadosSiguientes($pedido["estado"]);
                    $contacto = "Se entrega en " . textoUnidad($comprador);
                    if ($comprador !== null && $comprador["telefono"] !== "") {
                        $contacto .= ", el celular de " . nombreCompleto($comprador) . " es " . $comprador["telefono"];
                    }
                ?>
                <tr>
                  <th scope="row"><?= e($pedido["codigo"]) ?></th>
                  <td><?= e(formatearFecha($pedido["fechaHora"])) ?></td>
                  <td><?= e(nombreCompleto($comprador) . " · " . textoUnidad($comprador)) ?></td>
                  <td class="col-monto"><?= e(formatearPrecio($pedido["total"])) ?></td>
                  <td><?= e(textoPago($pedido["pago"])) ?></td>
                  <td><span class="<?= e(claseEstado($pedido["estado"])) ?>"><?= e($pedido["estado"]) ?></span></td>
                  <td>
                    <?php if (count($siguientes) === 0): ?>
                    <span class="subtexto">Pedido cerrado</span>
                    <?php else: ?>
                    <!-- el motivo se ve siempre si no hay javascript, panel.js
                         lo muestra solo cuando eligen cancelado -->
                    <form method="post" action="panel.php" data-estado-pedido>
                      <?= campoCsrf() ?>
                      <input type="hidden" name="accion" value="estado-pedido">
                      <input type="hidden" name="idPedido" value="<?= (int) $pedido["idPedido"] ?>">
                      <select class="tabla__control" name="estado" required
                              aria-label="<?= e("Nuevo estado del pedido " . $pedido["codigo"]) ?>">
                        <?php foreach ($siguientes as $siguiente): ?>
                        <option value="<?= e($siguiente) ?>"><?= e($siguiente) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php if (in_array("Cancelado", $siguientes, true)): ?>
                      <input class="tabla__control" type="text" name="motivo" maxlength="200"
                             data-motivo placeholder="Motivo si lo cancelas"
                             aria-label="<?= e("Motivo de la cancelación del pedido " . $pedido["codigo"]) ?>">
                      <?php endif; ?>
                      <button class="boton boton--sm" type="submit">Guardar</button>
                    </form>
                    <?php endif; ?>
                  </td>
                  <td><?php pintarBotonDetalle($pedido, $idFila); ?></td>
                </tr>
                <?php pintarDetalle($pedido, $idFila, 8, $contacto); ?>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>
        </div>


        <!-- en esta pestaña van los productos del vecino, con su precio y
             cuántas unidades le quedan, con el botón de la última columna da
             de baja el que ya no vende, antes base.js le pregunta si está
             seguro por el data-confirmar -->
        <div class="pestanas__panel" id="mis-publicaciones" role="tabpanel"
             aria-labelledby="pestana-publicaciones" tabindex="0" <?= $pestanaActiva === "publicaciones" ? "" : "hidden" ?>>
          <div class="fila-titulo">
            <h2 class="titulo-seccion">Mis publicaciones</h2>
            <a class="boton boton--linea" href="publicar.php">Publicar producto</a>
          </div>
          <p class="subtexto">Lo que tienes publicado en el catálogo.</p>

          <?php if (count($publicaciones) === 0): ?>
          <div class="vacio">
            <h3 class="vacio__titulo">Todavía no publicaste ningún producto</h3>
            <p>Publica lo que preparas o vendes y tus vecinos lo van a ver en el catálogo.</p>
            <a class="boton boton--linea" href="publicar.php">Publicar mi primer producto</a>
          </div>
          <?php else: ?>
          <div class="tabla-scroll">
            <table class="tabla">
              <caption>Mis publicaciones</caption>
              <thead>
                <tr>
                  <th scope="col">Código</th>
                  <th scope="col">Producto</th>
                  <th scope="col">Categoría</th>
                  <th scope="col" class="col-monto">Precio</th>
                  <th scope="col">Stock</th>
                  <th scope="col">Estado</th>
                  <th scope="col">Acción</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($publicaciones as $publicacion): ?>
                <tr>
                  <th scope="row"><?= (int) $publicacion["idPublicacion"] ?></th>
                  <td><a href="producto.php?id=<?= (int) $publicacion["idPublicacion"] ?>"><?= e($publicacion["titulo"]) ?></a></td>
                  <td><?= e($publicacion["nombreCategoria"] ?? "") ?></td>
                  <td class="col-monto"><?= e(formatearPrecio($publicacion["precio"])) ?></td>
                  <td><?= e(textoStock((int) $publicacion["stock"])) ?></td>
                  <td><span class="<?= e(claseEstado($publicacion["estado"])) ?>"><?= e($publicacion["estado"]) ?></span></td>
                  <td>
                    <?php if ($publicacion["estado"] === "Activa"): ?>
                    <form method="post" action="panel.php"
                          data-titulo="¿Dar de baja esta publicación?"
                          data-confirmar="<?= e($publicacion["titulo"] . " va a dejar de aparecer en el catálogo. Los pedidos que ya te hicieron no cambian.") ?>">
                      <?= campoCsrf() ?>
                      <input type="hidden" name="accion" value="baja">
                      <input type="hidden" name="idPublicacion" value="<?= (int) $publicacion["idPublicacion"] ?>">
                      <button class="boton boton--linea boton--sm" type="submit"
                              aria-label="<?= e("Dar de baja " . $publicacion["titulo"]) ?>">Dar de baja</button>
                    </form>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>
        </div>

      </div>
    </section>

<?php
cerrarPagina("js/panel.js");

```

#### salir.php

```php
<?php
/*
  hecho por piero. cierra la sesión del vecino, solo acepta el formulario
  del botón salir con su token, así nadie puede sacarlo de su cuenta con un
  enlace o una imagen puesta en otra página
*/
require_once __DIR__ . "/app/funciones.php";
require_once __DIR__ . "/app/almacen.php";

// si alguien abre salir.php escribiendo la dirección no cerramos nada,
// 405 es el código de método no permitido
if (!seEnvioFormulario()) {
    http_response_code(405);
    header("Allow: POST");
    header("Content-Type: text/html; charset=utf-8");
    echo "<!DOCTYPE html><html lang=\"es\"><head><meta charset=\"UTF-8\">";
    echo "<title>Salir de Kercado</title></head><body>";
    echo "<h1>Para salir usa el botón Salir de la cabecera</h1>";
    echo "<p><a href=\"index.php\">Volver al inicio</a></p>";
    echo "</body></html>";
    exit;
}

comprobarCsrf();
cerrarSesion();

// cerrarSesion() destruyó la sesión, abrimos una nueva vacía solo para
// dejarle el aviso al inicio
session_start();
avisar("cerraste tu sesión");
redirigir("index.php");

```

### C.5 Administración

#### admin.php

```php
<?php
/*
  hecho por piero. esta es la vista de la administración del condominio
  las palmas 357, aquí se valida que quien se registra de verdad vive en el
  condominio, se moderan las publicaciones, se supervisan los pedidos y se
  ordenan las categorías, el administrador no compra ni vende, solo cuida
  que el marketplace funcione bien entre vecinos
*/
require_once __DIR__ . "/app/plantilla.php";

// lo primero es revisar que quien entra sea de la administración, si es un
// vecino normal exigirAdmin() le muestra una página 403 y no sigue
$admin = exigirAdmin();

// las cuatro pestañas posibles, las usamos para validar lo que llega por la
// dirección y para saber a dónde volver después de cada formulario
$pestanas = ["residentes", "publicaciones", "pedidos", "categorias"];

$estadosResidente = ["Activo", "Pendiente", "Inactivo"];
$estadosPublicacion = ["Activa", "Observada", "Baja"];

// si llegó un formulario lo procesamos antes de pintar nada, porque
// redirigir() solo funciona si todavía no salió html
if (seEnvioFormulario()) {
    comprobarCsrf();
    $accion = textoPost("accion");
    $volver = "residentes";

    if ($accion === "estado-residente") {
        $idResidente = enteroPost("idResidente");
        $estado = textoPost("estado");

        // la propia cuenta no se toca desde aquí, así la administración no
        // se puede dejar afuera sin querer
        if ($idResidente === (int) $admin["idResidente"]) {
            avisar("no puedes cambiar el estado de tu propia cuenta", "error");
        } elseif ($idResidente <= 0 || !in_array($estado, $estadosResidente, true)) {
            avisar("no entendimos qué cambio querías hacer en la cuenta", "error");
        } else {
            $resultado = cambiarEstadoResidente($idResidente, $estado);
            avisar($resultado["mensaje"], $resultado["ok"] ? "ok" : "error");
        }
    } elseif ($accion === "estado-publicacion") {
        $volver = "publicaciones";
        $idPublicacion = enteroPost("idPublicacion");
        $estado = textoPost("estado");

        if ($idPublicacion <= 0 || !in_array($estado, $estadosPublicacion, true)) {
            avisar("no entendimos qué cambio querías hacer en la publicación", "error");
        } else {
            $resultado = cambiarEstadoPublicacion($idPublicacion, $estado);
            avisar($resultado["mensaje"], $resultado["ok"] ? "ok" : "error");
        }
    } elseif ($accion === "guardar-categoria") {
        $volver = "categorias";
        $idCategoria = textoPost("idCategoria");
        $nombre = textoPost("nombre");
        $descripcion = textoPost("descripcion");
        $esNueva = textoPost("esNueva") === "1";

        // el código viaja en la dirección del catálogo, por eso solo dejamos
        // letras minúsculas sin tilde y guiones, como "comida-casera"
        if (!preg_match('/^[a-z]+(-[a-z]+)*$/', $idCategoria) || mb_strlen($idCategoria) > 30) {
            avisar("el código de la categoría solo puede tener letras minúsculas sin tilde y guiones, hasta 30", "error");
        } elseif ($nombre === "" || mb_strlen($nombre) > 60) {
            avisar("escribe el nombre de la categoría, hasta 60 caracteres", "error");
        } elseif (mb_strlen($descripcion) > 200) {
            avisar("la descripción de la categoría puede tener hasta 200 caracteres", "error");
        } else {
            $resultado = guardarCategoria($idCategoria, $nombre, $descripcion, $esNueva);
            avisar($resultado["mensaje"], $resultado["ok"] ? "ok" : "error");
        }
    } elseif ($accion === "eliminar-categoria") {
        $volver = "categorias";
        $idCategoria = textoPost("idCategoria");

        if (!preg_match('/^[a-z]+(-[a-z]+)*$/', $idCategoria)) {
            avisar("no encontramos esa categoría", "error");
        } else {
            $resultado = eliminarCategoria($idCategoria);
            avisar($resultado["mensaje"], $resultado["ok"] ? "ok" : "error");
        }
    } else {
        avisar("no entendimos qué querías hacer", "error");
    }

    redirigir("admin.php?pestana=" . $volver);
}

// qué pestaña se abre, si la dirección no dice nada o dice algo raro
// empezamos por los residentes
$pestana = textoGet("pestana");
if (!in_array($pestana, $pestanas, true)) {
    $pestana = "residentes";
}

// el filtro de residentes por estado, solo aceptamos los tres que existen
$filtroEstado = textoGet("estado");
if (!in_array($filtroEstado, $estadosResidente, true)) {
    $filtroEstado = "";
}

$residentes = listarResidentes($filtroEstado);
$publicaciones = listarTodasLasPublicaciones();
$pedidos = listarTodosLosPedidos();
$categorias = listarCategorias();

// los números del resumen se cuentan recorriendo las listas, los
// pendientes se cuentan aparte porque la lista de arriba puede venir filtrada
$residentesPendientes = count(listarResidentes("Pendiente"));

$publicacionesActivas = 0;
foreach ($publicaciones as $publicacion) {
    if ($publicacion["estado"] === "Activa") {
        $publicacionesActivas++;
    }
}

// cuántas publicaciones tiene cada categoría, para que la administración
// sepa cuántas se quedarían sin categoría si la elimina
$publicacionesPorCategoria = [];
foreach ($publicaciones as $publicacion) {
    $idCategoria = $publicacion["idCategoria"] ?? "";
    if ($idCategoria !== "") {
        $publicacionesPorCategoria[$idCategoria] = ($publicacionesPorCategoria[$idCategoria] ?? 0) + 1;
    }
}

$pedidosPorEstado = ["Pendiente" => 0, "Aceptado" => 0, "En preparación" => 0, "Entregado" => 0, "Cancelado" => 0];
foreach ($pedidos as $pedido) {
    if (isset($pedidosPorEstado[$pedido["estado"]])) {
        $pedidosPorEstado[$pedido["estado"]]++;
    }
}

// devuelve los atributos de una pestaña según esté elegida o no, la que no
// está elegida sale del recorrido del tab y se llega a ella con las flechas
function atributosPestana(string $nombre, string $elegida): string
{
    if ($nombre === $elegida) {
        return 'aria-selected="true"';
    }
    return 'aria-selected="false" tabindex="-1"';
}

// las cuentas usan Activo e Inactivo, que claseEstado() no conoce, así que
// les damos el mismo color que a una publicación activa o de baja
function claseEstadoResidente(string $estado): string
{
    if ($estado === "Activo") {
        return claseEstado("Activa");
    }
    if ($estado === "Inactivo") {
        return claseEstado("Baja");
    }
    return claseEstado("Pendiente");
}

abrirPagina("Administración", "Administración del condominio Las Palmas 357 en Kercado.", "admin");
?>

  <!-- arriba saludamos a la administración y le recordamos qué le toca
       hacer, debajo van los números que más importan para revisar rápido -->
  <section class="seccion">
    <div class="contenedor">
      <h1 class="titulo-seccion">Administración del condominio</h1>
      <p>
        Hola, <strong><?= e(nombreCompleto($admin)) ?></strong>. Desde aquí validas
        que quien se registra vive en Las Palmas 357, revisas las publicaciones y
        supervisas los pedidos entre vecinos.
      </p>

      <div class="aviso">
        <p>
          Kercado no cobra ni hace entregas, los pedidos solo registran lo que
          acordaron los vecinos, por eso aquí los pedidos se ven pero no se cambian.
        </p>
      </div>

      <!-- el resumen con números, cada caja dice cuántos hay de algo, el
           número va grande para que se lea de un vistazo -->
      <h2 class="solo-lectores">Resumen</h2>
      <div class="grilla-auto mt-3 mb-3">
        <div class="caja">
          <p class="resumen__numero mb-0"><?= e($residentesPendientes) ?></p>
          <p class="subtexto mb-0">Residentes por validar</p>
        </div>
        <div class="caja">
          <p class="resumen__numero mb-0"><?= e($publicacionesActivas) ?></p>
          <p class="subtexto mb-0">Publicaciones activas</p>
        </div>
        <div class="caja">
          <p class="resumen__numero mb-0"><?= e(count($pedidos)) ?></p>
          <p class="subtexto mb-0">Pedidos registrados</p>
          <ul class="detalle-pedido mb-0">
            <?php foreach ($pedidosPorEstado as $estado => $cantidad): ?>
              <li><span class="<?= e(claseEstado($estado)) ?>"><?= e($estado) ?></span> <strong><?= e($cantidad) ?></strong></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- las pestañas son enlaces de verdad, así sin javascript cada una
           abre la página con su ?pestana= y php muestra la parte que toca,
           con javascript se cambian sin recargar y también con las flechas -->
      <div class="pestanas" role="tablist" aria-label="Secciones de la administración">
        <a class="pestanas__boton" role="tab" id="pestana-residentes" href="admin.php?pestana=residentes"
           aria-controls="parte-residentes" <?= atributosPestana("residentes", $pestana) ?>>Residentes</a>
        <a class="pestanas__boton" role="tab" id="pestana-publicaciones" href="admin.php?pestana=publicaciones"
           aria-controls="parte-publicaciones" <?= atributosPestana("publicaciones", $pestana) ?>>Publicaciones</a>
        <a class="pestanas__boton" role="tab" id="pestana-pedidos" href="admin.php?pestana=pedidos"
           aria-controls="parte-pedidos" <?= atributosPestana("pedidos", $pestana) ?>>Pedidos</a>
        <a class="pestanas__boton" role="tab" id="pestana-categorias" href="admin.php?pestana=categorias"
           aria-controls="parte-categorias" <?= atributosPestana("categorias", $pestana) ?>>Categorías</a>
      </div>


      <!-- los residentes, aquí la administración revisa que cada cuenta
           nueva sea de alguien que vive en el condominio y la activa, o
           desactiva la de alguien que ya se mudó -->
      <div class="pestanas__panel" id="parte-residentes" role="tabpanel"
           aria-labelledby="pestana-residentes" tabindex="0" <?= $pestana === "residentes" ? "" : "hidden" ?>>
        <h2 class="titulo-seccion">Residentes</h2>
        <p class="subtexto">Compara la torre y el departamento con el padrón del condominio antes de activar una cuenta.</p>

        <!-- el filtro va por get para que la dirección se pueda compartir y
             funcione sin javascript -->
        <form class="opciones mb-3" method="get" action="admin.php">
          <input type="hidden" name="pestana" value="residentes">
          <div class="campo mb-0">
            <label for="filtro-estado">Mostrar cuentas</label>
            <select id="filtro-estado" name="estado">
              <option value="">Todas</option>
              <?php foreach ($estadosResidente as $estado): ?>
                <option value="<?= e($estado) ?>" <?= $estado === $filtroEstado ? "selected" : "" ?>><?= e($estado) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <button class="boton boton--linea boton--sm" type="submit">Filtrar</button>
          </div>
        </form>

        <?php if (count($residentes) === 0): ?>
          <div class="vacio">
            <h3 class="vacio__titulo">No hay cuentas con ese estado</h3>
            <p class="mb-0">Elige otro estado en el filtro para ver más residentes.</p>
          </div>
        <?php else: ?>
          <div class="tabla-scroll">
            <table class="tabla">
              <caption>Residentes registrados</caption>
              <thead>
                <tr>
                  <th scope="col">Nombre</th>
                  <th scope="col">Correo</th>
                  <th scope="col">Unidad</th>
                  <th scope="col">Teléfono</th>
                  <th scope="col">Registro</th>
                  <th scope="col">Rol</th>
                  <th scope="col">Estado</th>
                  <th scope="col">Acción</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($residentes as $residente): ?>
                  <tr>
                    <th scope="row"><?= e(nombreCompleto($residente)) ?></th>
                    <td><?= e($residente["correo"]) ?></td>
                    <td><?= e(textoUnidad($residente)) ?></td>
                    <td><?= e($residente["telefono"]) ?></td>
                    <td><?= e(formatearFecha($residente["fechaRegistro"])) ?></td>
                    <td><?= $residente["rol"] === "admin" ? "Administración" : "Residente" ?></td>
                    <td><span class="<?= e(claseEstadoResidente($residente["estado"])) ?>"><?= e($residente["estado"]) ?></span></td>
                    <td>
                      <?php if ((int) $residente["idResidente"] === (int) $admin["idResidente"]): ?>
                        <span class="subtexto">Tu cuenta</span>
                      <?php elseif ($residente["estado"] === "Activo"): ?>
                        <!-- desactivar deja a la persona sin acceso, por eso pide confirmación -->
                        <form method="post" action="admin.php"
                              data-confirmar="¿Desactivar la cuenta de <?= e(nombreCompleto($residente)) ?>? Ya no podrá ingresar a Kercado."
                              data-titulo="Desactivar cuenta">
                          <?= campoCsrf() ?>
                          <input type="hidden" name="accion" value="estado-residente">
                          <input type="hidden" name="idResidente" value="<?= e($residente["idResidente"]) ?>">
                          <input type="hidden" name="estado" value="Inactivo">
                          <button class="boton boton--linea boton--sm" type="submit"
                                  aria-label="Desactivar la cuenta de <?= e(nombreCompleto($residente)) ?>">Desactivar</button>
                        </form>
                      <?php else: ?>
                        <form method="post" action="admin.php">
                          <?= campoCsrf() ?>
                          <input type="hidden" name="accion" value="estado-residente">
                          <input type="hidden" name="idResidente" value="<?= e($residente["idResidente"]) ?>">
                          <input type="hidden" name="estado" value="Activo">
                          <button class="boton boton--sm" type="submit"
                                  aria-label="Activar la cuenta de <?= e(nombreCompleto($residente)) ?>">Activar</button>
                        </form>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>


      <!-- las publicaciones de todos los vecinos en cualquier estado, la
           administración puede observar una que no corresponde, darla de
           baja o volver a activarla -->
      <div class="pestanas__panel" id="parte-publicaciones" role="tabpanel"
           aria-labelledby="pestana-publicaciones" tabindex="0" <?= $pestana === "publicaciones" ? "" : "hidden" ?>>
        <h2 class="titulo-seccion">Publicaciones</h2>
        <p class="subtexto">Una publicación observada o de baja deja de verse en el catálogo.</p>

        <?php if (count($publicaciones) === 0): ?>
          <div class="vacio">
            <h3 class="vacio__titulo">Todavía no hay publicaciones</h3>
            <p class="mb-0">Cuando un vecino publique un producto lo vas a ver aquí.</p>
          </div>
        <?php else: ?>
          <div class="tabla-scroll">
            <table class="tabla">
              <caption>Publicaciones de los vecinos</caption>
              <thead>
                <tr>
                  <th scope="col">Foto</th>
                  <th scope="col">Producto</th>
                  <th scope="col">Vendedor</th>
                  <th scope="col" class="col-monto">Precio</th>
                  <th scope="col">Stock</th>
                  <th scope="col">Estado</th>
                  <th scope="col">Cambiar estado</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($publicaciones as $publicacion): ?>
                  <tr>
                    <td>
                      <img class="tabla__miniatura" src="<?= e($publicacion["imagenes"][0]) ?>"
                           alt="<?= e($publicacion["titulo"]) ?>" width="72" height="72" loading="lazy">
                    </td>
                    <th scope="row">
                      <a href="producto.php?id=<?= e($publicacion["idPublicacion"]) ?>"><?= e($publicacion["titulo"]) ?></a>
                    </th>
                    <td><?= e(nombreCompleto($publicacion["vendedor"])) ?></td>
                    <td class="col-monto"><?= e(formatearPrecio($publicacion["precio"])) ?></td>
                    <td><?= e($publicacion["stock"]) ?></td>
                    <td><span class="<?= e(claseEstado($publicacion["estado"])) ?>"><?= e($publicacion["estado"]) ?></span></td>
                    <td>
                      <!-- un formulario por cada estado al que se puede pasar,
                           dar de baja pide confirmación porque el vendedor
                           deja de vender ese producto -->
                      <div class="opciones">
                        <?php foreach ($estadosPublicacion as $estado): ?>
                          <?php if ($estado !== $publicacion["estado"]): ?>
                            <form method="post" action="admin.php"
                              <?php if ($estado === "Baja"): ?>
                                  data-confirmar="¿Dar de baja «<?= e($publicacion["titulo"]) ?>»? Dejará de verse en el catálogo."
                                  data-titulo="Dar de baja la publicación"
                              <?php endif; ?>>
                              <?= campoCsrf() ?>
                              <input type="hidden" name="accion" value="estado-publicacion">
                              <input type="hidden" name="idPublicacion" value="<?= e($publicacion["idPublicacion"]) ?>">
                              <input type="hidden" name="estado" value="<?= e($estado) ?>">
                              <button class="boton boton--linea boton--sm" type="submit"
                                      aria-label="Marcar «<?= e($publicacion["titulo"]) ?>» como <?= e($estado) ?>"><?= $estado === "Activa" ? "Activar" : ($estado === "Observada" ? "Observar" : "Dar de baja") ?></button>
                            </form>
                          <?php endif; ?>
                        <?php endforeach; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>


      <!-- todos los pedidos del condominio, solo para mirar, quien cambia el
           estado es el vendedor desde su panel, el detalle se abre con
           details y summary, que funcionan sin javascript y con el teclado -->
      <div class="pestanas__panel" id="parte-pedidos" role="tabpanel"
           aria-labelledby="pestana-pedidos" tabindex="0" <?= $pestana === "pedidos" ? "" : "hidden" ?>>
        <h2 class="titulo-seccion">Pedidos</h2>
        <p class="subtexto">Los pedidos entre vecinos, el pago y la entrega los coordinan ellos mismos.</p>

        <?php if (count($pedidos) === 0): ?>
          <div class="vacio">
            <h3 class="vacio__titulo">Todavía no hay pedidos</h3>
            <p class="mb-0">Cuando un vecino confirme su carrito, el pedido va a aparecer aquí.</p>
          </div>
        <?php else: ?>
          <div class="tabla-scroll">
            <table class="tabla">
              <caption>Pedidos del condominio</caption>
              <thead>
                <tr>
                  <th scope="col">Código</th>
                  <th scope="col">Fecha</th>
                  <th scope="col">Comprador</th>
                  <th scope="col">Vendedor</th>
                  <th scope="col" class="col-monto">Total</th>
                  <th scope="col">Pago</th>
                  <th scope="col">Estado</th>
                  <th scope="col">Detalle</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pedidos as $pedido): ?>
                  <tr>
                    <th scope="row"><?= e($pedido["codigo"]) ?></th>
                    <td><?= e(formatearFecha($pedido["fechaHora"])) ?></td>
                    <td><?= e(nombreCompleto($pedido["comprador"] ?? null)) ?></td>
                    <td><?= e(nombreCompleto($pedido["vendedor"] ?? null)) ?></td>
                    <td class="col-monto"><?= e(formatearPrecio($pedido["total"])) ?></td>
                    <td>
                      <?php if (isset($pedido["pago"])): ?>
                        <?= e($pedido["pago"]["metodo"]) ?>, <?= e(mb_strtolower($pedido["pago"]["estado"])) ?>
                      <?php endif; ?>
                    </td>
                    <td><span class="<?= e(claseEstado($pedido["estado"])) ?>"><?= e($pedido["estado"]) ?></span></td>
                    <td>
                      <details>
                        <summary>Ver detalle</summary>
                        <ul class="detalle-pedido">
                          <?php foreach ($pedido["detalles"] ?? [] as $detalle): ?>
                            <li>
                              <span><?= e($detalle["cantidad"]) ?> × <?= e($detalle["titulo"]) ?></span>
                              <strong><?= e(formatearPrecio($detalle["subtotal"])) ?></strong>
                            </li>
                          <?php endforeach; ?>
                        </ul>
                        <?php if ($pedido["estado"] === "Cancelado" && $pedido["motivoCancelacion"] !== ""): ?>
                          <p class="subtexto mb-0">Motivo de la cancelación: <?= e($pedido["motivoCancelacion"]) ?></p>
                        <?php endif; ?>
                      </details>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>


      <!-- las categorías del catálogo, arriba un formulario para crear una
           nueva y abajo la tabla donde cada fila se edita ahí mismo, los
           campos de la fila usan el atributo form para pertenecer al
           formulario de su última celda, porque un form no puede abarcar
           varias celdas de una tabla -->
      <div class="pestanas__panel" id="parte-categorias" role="tabpanel"
           aria-labelledby="pestana-categorias" tabindex="0" <?= $pestana === "categorias" ? "" : "hidden" ?>>
        <h2 class="titulo-seccion">Categorías</h2>
        <p class="subtexto">Si eliminas una categoría, sus publicaciones se quedan sin categoría pero no se borran.</p>

        <form class="formulario caja mb-3" method="post" action="admin.php" id="form-nueva-categoria" novalidate>
          <?= campoCsrf() ?>
          <input type="hidden" name="accion" value="guardar-categoria">
          <input type="hidden" name="esNueva" value="1">
          <h3 class="mt-0">Nueva categoría</h3>

          <div class="campo-fila">
            <div class="campo">
              <label for="nueva-id">Código <span class="obligatorio">*</span></label>
              <input type="text" id="nueva-id" name="idCategoria" maxlength="30"
                     pattern="[a-z]+(-[a-z]+)*" aria-describedby="ayuda-nueva-id" required>
              <small class="campo__ayuda" id="ayuda-nueva-id">Minúsculas sin tilde y guiones, por ejemplo comida-casera. Va en la dirección del catálogo.</small>
              <small class="campo__error" id="e-nueva-id"></small>
            </div>
            <div class="campo">
              <label for="nueva-nombre">Nombre <span class="obligatorio">*</span></label>
              <input type="text" id="nueva-nombre" name="nombre" maxlength="60" required>
              <small class="campo__error" id="e-nueva-nombre"></small>
            </div>
          </div>
          <div class="campo">
            <label for="nueva-descripcion">Descripción</label>
            <input type="text" id="nueva-descripcion" name="descripcion" maxlength="200">
          </div>
          <button class="boton" type="submit">Crear categoría</button>
        </form>

        <div class="tabla-scroll">
          <table class="tabla">
            <caption>Categorías del catálogo</caption>
            <thead>
              <tr>
                <th scope="col">Código</th>
                <th scope="col">Nombre</th>
                <th scope="col">Descripción</th>
                <th scope="col">Publicaciones</th>
                <th scope="col">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categorias as $categoria): ?>
                <?php $idForm = "categoria-" . $categoria["idCategoria"]; ?>
                <tr>
                  <th scope="row"><?= e($categoria["idCategoria"]) ?></th>
                  <td>
                    <input class="tabla__control" type="text" name="nombre" form="<?= e($idForm) ?>"
                           value="<?= e($categoria["nombre"]) ?>" maxlength="60" required
                           aria-label="Nombre de la categoría <?= e($categoria["idCategoria"]) ?>">
                  </td>
                  <td>
                    <input class="tabla__control" type="text" name="descripcion" form="<?= e($idForm) ?>"
                           value="<?= e($categoria["descripcion"]) ?>" maxlength="200"
                           aria-label="Descripción de la categoría <?= e($categoria["idCategoria"]) ?>">
                  </td>
                  <td><?= e($publicacionesPorCategoria[$categoria["idCategoria"]] ?? 0) ?></td>
                  <td>
                    <div class="opciones">
                      <form method="post" action="admin.php" id="<?= e($idForm) ?>">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="accion" value="guardar-categoria">
                        <input type="hidden" name="idCategoria" value="<?= e($categoria["idCategoria"]) ?>">
                        <input type="hidden" name="esNueva" value="0">
                        <button class="boton boton--sm" type="submit"
                                aria-label="Guardar la categoría <?= e($categoria["nombre"]) ?>">Guardar</button>
                      </form>
                      <form method="post" action="admin.php"
                            data-confirmar="¿Eliminar la categoría <?= e($categoria["nombre"]) ?>? Sus publicaciones se quedan sin categoría."
                            data-titulo="Eliminar categoría">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="accion" value="eliminar-categoria">
                        <input type="hidden" name="idCategoria" value="<?= e($categoria["idCategoria"]) ?>">
                        <button class="boton boton--linea boton--sm" type="submit"
                                aria-label="Eliminar la categoría <?= e($categoria["nombre"]) ?>">Eliminar</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>

<?php
cerrarPagina("js/admin.js");

```
