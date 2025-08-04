CREATE DATABASE IF NOT EXISTS hoteles_db;
USE hoteles_db;

-- Tabla categoria
CREATE TABLE IF NOT EXISTS categoria (
    estrellasCategoria INT PRIMARY KEY,
    ivaCategoria DECIMAL(5,2) NOT NULL,
    descripcionCategoria VARCHAR(255)
);

-- Tabla hotel
CREATE TABLE IF NOT EXISTS hotel (
    idHotel INT AUTO_INCREMENT PRIMARY KEY,
    fkeldCategoria INT NOT NULL,
    nombreHotel VARCHAR(100) NOT NULL,
    fechaConstruccionHotel DATE,
    FOREIGN KEY (fkeldCategoria) REFERENCES categoria(estrellasCategoria)
);

-- Tabla detalleDireccionHotel
CREATE TABLE IF NOT EXISTS detalleDireccionHotel (
    idDDHotel INT AUTO_INCREMENT PRIMARY KEY,
    fkeldHotel INT NOT NULL,
    paisDDHotel VARCHAR(100),
    estadoDDHotel VARCHAR(100),
    municipioDDHotel VARCHAR(100),
    ciudadDDHotel VARCHAR(100),
    sectorDDHotel VARCHAR(100),
    numeroDDHotel VARCHAR(50),
    FOREIGN KEY (fkeldHotel) REFERENCES hotel(idHotel)
);

-- Tabla detalleTelefonoHotel
CREATE TABLE IF NOT EXISTS detalleTelefonoHotel (
    idDTHotel INT AUTO_INCREMENT PRIMARY KEY,
    fkeldHotel INT NOT NULL,
    telefonoDTHotel VARCHAR(20),
    FOREIGN KEY (fkeldHotel) REFERENCES hotel(idHotel)
);

-- Tabla habitacion
CREATE TABLE IF NOT EXISTS habitacion (
    idHabitacion INT AUTO_INCREMENT PRIMARY KEY,
    codigoHabitacion VARCHAR(50) NOT NULL UNIQUE,
    tipoHabitacion VARCHAR(100),
    fkeldHotel INT NOT NULL,
    FOREIGN KEY (fkeldHotel) REFERENCES hotel(idHotel)
);

-- Tabla cliente
CREATE TABLE IF NOT EXISTS cliente (
    identificacion VARCHAR(50) PRIMARY KEY,
    nombreCliente VARCHAR(100) NOT NULL,
    segundosNombreCliente VARCHAR(100),
    apellidoCliente VARCHAR(100) NOT NULL,
    segundosApellidosCliente VARCHAR(100)
);

-- Tabla detalleDireccionCliente
CREATE TABLE IF NOT EXISTS detalleDireccionCliente (
    idDDCliente INT AUTO_INCREMENT PRIMARY KEY,
    fkeldCliente VARCHAR(50) NOT NULL,
    paisDDCliente VARCHAR(100),
    estadoDDCliente VARCHAR(100),
    municipioDDCliente VARCHAR(100),
    ciudadDDCliente VARCHAR(100),
    sectorDDCliente VARCHAR(100),
    numeroDDCliente VARCHAR(50),
    FOREIGN KEY (fkeldCliente) REFERENCES cliente(identificacion)
);

-- Tabla detalleTelefonoCliente
CREATE TABLE IF NOT EXISTS detalleTelefonoCliente (
    idDTCliente INT AUTO_INCREMENT PRIMARY KEY,
    fkeldCliente VARCHAR(50) NOT NULL,
    telefonoDTCliente VARCHAR(20),
    FOREIGN KEY (fkeldCliente) REFERENCES cliente(identificacion)
);

-- Tabla reserva
CREATE TABLE IF NOT EXISTS reserva (
    idReserva INT AUTO_INCREMENT PRIMARY KEY,
    fkeldHabitacion INT NOT NULL,
    fkeldCliente VARCHAR(50) NOT NULL,
    numeroReserva VARCHAR(50) NOT NULL UNIQUE,
    precioReserva DECIMAL(10,2) NOT NULL,
    fechaInicioReserva DATE NOT NULL,
    fechaFinReserva DATE NOT NULL,
    FOREIGN KEY (fkeldHabitacion) REFERENCES habitacion(idHabitacion),
    FOREIGN KEY (fkeldCliente) REFERENCES cliente(identificacion)
);

-- Tabla particular
CREATE TABLE IF NOT EXISTS particular (
    idParticular INT AUTO_INCREMENT PRIMARY KEY,
    fkeldCliente VARCHAR(50) NOT NULL UNIQUE,
    metodoParticular VARCHAR(100),
    FOREIGN KEY (fkeldCliente) REFERENCES cliente(identificacion)
);

-- Tabla agencia
CREATE TABLE IF NOT EXISTS agencia (
    idAgencia INT AUTO_INCREMENT PRIMARY KEY,
    nombreAgencia VARCHAR(100) NOT NULL,
    fkeldCliente VARCHAR(50) NOT NULL UNIQUE,
    FOREIGN KEY (fkeldCliente) REFERENCES cliente(identificacion)
);

-- Tabla detalleDireccionAgencia
CREATE TABLE IF NOT EXISTS detalleDireccionAgencia (
    idDDAgencia INT AUTO_INCREMENT PRIMARY KEY,
    fkeldAgencia INT NOT NULL,
    paisDDAgencia VARCHAR(100),
    estadoDDAgencia VARCHAR(100),
    municipioDDAgencia VARCHAR(100),
    ciudadDDAgencia VARCHAR(100),
    sectorDDAgencia VARCHAR(100),
    numeroDDAgencia VARCHAR(50),
    FOREIGN KEY (fkeldAgencia) REFERENCES agencia(idAgencia)
);

-- Tabla detalleTelefonoAgencia
CREATE TABLE IF NOT EXISTS detalleTelefonoAgencia (
    idDTAgencia INT AUTO_INCREMENT PRIMARY KEY,
    fkeldAgencia INT NOT NULL,
    telefonoDTAgencia VARCHAR(20),
    FOREIGN KEY (fkeldAgencia) REFERENCES agencia(idAgencia)
);

-- Datos de ejemplo

INSERT INTO categoria (estrellasCategoria, ivaCategoria, descripcionCategoria) VALUES
(3, 0.10, 'Hoteles de tres estrellas'),
(4, 0.12, 'Hoteles de cuatro estrellas'),
(5, 0.15, 'Hoteles de cinco estrellas');

INSERT INTO hotel (fkeldCategoria, nombreHotel, fechaConstruccionHotel) VALUES
(3, 'Hotel Gran Vista', '2000-01-15'),
(4, 'Resort Sol y Arena', '2010-06-20'),
(5, 'Luxury Suites', '2018-03-10');

INSERT INTO detalleDireccionHotel (fkeldHotel, paisDDHotel, estadoDDHotel, municipioDDHotel, ciudadDDHotel, sectorDDHotel, numeroDDHotel) VALUES
(1, 'España', 'Madrid', 'Madrid', 'Madrid', 'Centro', '123'),
(2, 'México', 'Quintana Roo', 'Cancún', 'Cancún', 'Zona Hotelera', '456'),
(3, 'Estados Unidos', 'Florida', 'Miami', 'Miami Beach', 'Ocean Drive', '789');

INSERT INTO detalleTelefonoHotel (fkeldHotel, telefonoDTHotel) VALUES
(1, '+34912345678'),
(2, '+529981234567'),
(3, '+13051234567');

INSERT INTO habitacion (codigoHabitacion, tipoHabitacion, fkeldHotel) VALUES
('H101', 'Doble', 1),
('H102', 'Suite', 1),
('H201', 'Doble', 2),
('H301', 'Presidencial', 3);

INSERT INTO cliente (identificacion, nombreCliente, segundosNombreCliente, apellidoCliente, segundosApellidosCliente) VALUES
('12345678A', 'Juan', 'Carlos', 'Pérez', 'Gómez'),
('98765432B', 'María', NULL, 'López', 'Fernández'),
('11223344C', 'Pedro', NULL, 'García', NULL);

INSERT INTO detalleDireccionCliente (fkeldCliente, paisDDCliente, estadoDDCliente, municipioDDCliente, ciudadDDCliente, sectorDDCliente, numeroDDCliente) VALUES
('12345678A', 'España', 'Cataluña', 'Barcelona', 'Barcelona', 'Eixample', '10'),
('98765432B', 'Argentina', 'Buenos Aires', 'CABA', 'Buenos Aires', 'Palermo', '20');

INSERT INTO detalleTelefonoCliente (fkeldCliente, telefonoDTCliente) VALUES
('12345678A', '+34600112233'),
('98765432B', '+5491144556677');

INSERT INTO reserva (fkeldHabitacion, fkeldCliente, numeroReserva, precioReserva, fechaInicioReserva, fechaFinReserva) VALUES
(1, '12345678A', 'RES001', 150.00, '2025-09-01', '2025-09-05'),
(3, '98765432B', 'RES002', 200.00, '2025-10-10', '2025-10-15');

INSERT INTO particular (fkeldCliente, metodoParticular) VALUES
('12345678A', 'Tarjeta de Crédito');

INSERT INTO agencia (nombreAgencia, fkeldCliente) VALUES
('Viajes El Corte Inglés', '11223344C');

INSERT INTO detalleDireccionAgencia (fkeldAgencia, paisDDAgencia, estadoDDAgencia, municipioDDAgencia, ciudadDDAgencia, sectorDDAgencia, numeroDDAgencia) VALUES
(1, 'España', 'Madrid', 'Madrid', 'Madrid', 'Salamanca', '50');

INSERT INTO detalleTelefonoAgencia (fkeldAgencia, telefonoDTAgencia) VALUES
(1, '+34917778899');


