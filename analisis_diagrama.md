# Análisis del Diagrama 3FN - Sistema de Hoteles

## Entidades Identificadas

### 1. categoria (categoria 3FN)
- **Atributos:**
  - estrellasCategoria (PK)
  - ivaCategoria
  - descripcionCategoria

### 2. hotel (hotel 3FN)
- **Atributos:**
  - idHotel (PK)
  - fkeidCategoria (FK → categoria.estrellasCategoria)
  - nombreHotel
  - fechaConstruccionHotel

### 3. detalleDireccionHotel (detalleDireccionHotel 3FN)
- **Atributos:**
  - idDDHotel (PK)
  - fkeidHotel (FK → hotel.idHotel)
  - paisDDHotel
  - estadoDDHotel
  - municipioDDHotel
  - ciudadDDHotel
  - sectorDDHotel
  - numeroDDHotel

### 4. detalleTelefonoHotel (detalleTelefonoHotel 3FN)
- **Atributos:**
  - idDTHotel (PK)
  - fkeidHotel (FK → hotel.idHotel)
  - telefonoDTHotel

### 5. habitacion (habitacion 3FN)
- **Atributos:**
  - idHabitacion (PK)
  - codigoHabitacion
  - tipoHabitacion
  - fkeidHotel (FK → hotel.idHotel)

### 6. cliente (cliente 3FN)
- **Atributos:**
  - identificacion (PK)
  - nombreCliente
  - segundoNombreCliente
  - apellidoCliente
  - segundosApellidosCliente

### 7. detalleDireccionCliente (detalleDireccionCliente 3FN)
- **Atributos:**
  - idDDCliente (PK)
  - fkeidCliente (FK → cliente.identificacion)
  - paisDDCliente
  - estadoDDCliente
  - municipioDDCliente
  - ciudadDDCliente
  - sectorDDCliente
  - numeroDDCliente

### 8. detalleTelefonoCliente (detalleTelefonoCliente 3FN)
- **Atributos:**
  - idDTCliente (PK)
  - fkeidCliente (FK → cliente.identificacion)
  - telefonoDTCliente

### 9. reserva (reserva 3FN)
- **Atributos:**
  - idReserva (PK)
  - fkeidHabitacion (FK → habitacion.idHabitacion)
  - fkeidCliente (FK → cliente.identificacion)
  - numeroReserva
  - precioReserva
  - fechaInicioReserva
  - fechaFinReserva

### 10. particular (particular 3FN)
- **Atributos:**
  - idParticular (PK)
  - fkeidCliente (FK → cliente.identificacion)
  - metodoParticular

### 11. agencia (agencia 3FN)
- **Atributos:**
  - idAgencia (PK)
  - nombreAgencia
  - fkeidCliente (FK → cliente.identificacion)

### 12. detalleDireccionAgencia (detalleDireccionAgencia 3FN)
- **Atributos:**
  - idDDAgencia (PK)
  - fkeidAgencia (FK → agencia.idAgencia)
  - paisDDAgencia
  - estadoDDAgencia
  - municipioDDAgencia
  - ciudadDDAgencia
  - sectorDDAgencia
  - numeroDDAgencia

### 13. detalleTelefonoAgencia (detalleTelefonoAgencia 3FN)
- **Atributos:**
  - idDTAgencia (PK)
  - fkeidAgencia (FK → agencia.idAgencia)
  - telefonoDTAgencia

### 14. detalleTelefono (detalleTelefono 3FN)
- **Atributos:**
  - idTelefono (PK)
  - fkeidEntidad (FK)
  - tipoTelefono
  - telefonoDTAgencia

### 15. detalleDireccion (detalleDireccion 3FN)
- **Atributos:**
  - idDireccion (PK)
  - fkeidEntidad (FK)
  - paisDDireccion
  - estadoDDireccion
  - municipioDDireccion
  - ciudadDDireccion
  - sectorDDireccion
  - numeroDDAgencia

## Relaciones Identificadas

1. **categoria → hotel** (1:N)
   - Una categoría puede tener muchos hoteles
   - Un hotel pertenece a una sola categoría

2. **hotel → detalleDireccionHotel** (1:N)
   - Un hotel puede tener múltiples direcciones
   - Una dirección pertenece a un solo hotel

3. **hotel → detalleTelefonoHotel** (1:N)
   - Un hotel puede tener múltiples teléfonos
   - Un teléfono pertenece a un solo hotel

4. **hotel → habitacion** (1:N)
   - Un hotel puede tener múltiples habitaciones
   - Una habitación pertenece a un solo hotel

5. **cliente → detalleDireccionCliente** (1:N)
   - Un cliente puede tener múltiples direcciones
   - Una dirección pertenece a un solo cliente

6. **cliente → detalleTelefonoCliente** (1:N)
   - Un cliente puede tener múltiples teléfonos
   - Un teléfono pertenece a un solo cliente

7. **habitacion → reserva** (1:N)
   - Una habitación puede tener múltiples reservas
   - Una reserva es para una sola habitación

8. **cliente → reserva** (1:N)
   - Un cliente puede tener múltiples reservas
   - Una reserva pertenece a un solo cliente

9. **cliente → particular** (1:1)
   - Un cliente puede ser un particular
   - Un particular es un cliente

10. **cliente → agencia** (1:1)
    - Un cliente puede ser una agencia
    - Una agencia es un cliente

11. **agencia → detalleDireccionAgencia** (1:N)
    - Una agencia puede tener múltiples direcciones
    - Una dirección pertenece a una sola agencia

12. **agencia → detalleTelefonoAgencia** (1:N)
    - Una agencia puede tener múltiples teléfonos
    - Un teléfono pertenece a una sola agencia

## Tipos de Datos Sugeridos

- **IDs y Claves Primarias:** INT AUTO_INCREMENT
- **Claves Foráneas:** INT
- **Nombres y Descripciones:** VARCHAR(100-255)
- **Fechas:** DATE
- **Precios:** DECIMAL(10,2)
- **Números de teléfono:** VARCHAR(20)
- **Códigos:** VARCHAR(50)
- **Direcciones:** VARCHAR(255)

