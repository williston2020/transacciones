# Sistema de Gestión de Hoteles - Base de Datos 3FN

Este proyecto implementa un sistema completo de gestión de hoteles basado en un diagrama de base de datos en Tercera Forma Normal (3FN). Incluye la base de datos MySQL y una aplicación web PHP para probar todas las funcionalidades.

## 📋 Contenido del Proyecto

### Archivos de Base de Datos
- `hoteles_db.sql` - Script SQL completo para crear la base de datos y tablas
- `analisis_diagrama.md` - Análisis detallado del diagrama 3FN

### Aplicación Web
- `hoteles_web/` - Carpeta con la aplicación web PHP completa
  - `index.php` - Página principal con dashboard
  - `config.php` - Configuración de conexión a la base de datos
  - `hoteles.php` - Gestión de hoteles
  - `clientes.php` - Gestión de clientes
  - `habitaciones.php` - Gestión de habitaciones
  - `reservas.php` - Gestión de reservas

### Documentación
- `INSTRUCCIONES_XAMPP.md` - Guía completa para configurar en XAMPP
- `README.md` - Este archivo

## 🏗️ Estructura de la Base de Datos

### Entidades Principales
- **categoria** - Categorías de hoteles (3, 4, 5 estrellas)
- **hotel** - Información básica de hoteles
- **habitacion** - Habitaciones de cada hotel
- **cliente** - Clientes del sistema
- **reserva** - Reservas realizadas

### Entidades de Detalle
- **detalleDireccionHotel** - Direcciones de hoteles
- **detalleTelefonoHotel** - Teléfonos de hoteles
- **detalleDireccionCliente** - Direcciones de clientes
- **detalleTelefonoCliente** - Teléfonos de clientes
- **particular** - Clientes particulares
- **agencia** - Agencias de viajes
- **detalleDireccionAgencia** - Direcciones de agencias
- **detalleTelefonoAgencia** - Teléfonos de agencias

## 🚀 Instalación Rápida

1. **Instalar XAMPP** si no lo tienes
2. **Iniciar Apache y MySQL** en el panel de XAMPP
3. **Crear la base de datos:**
   - Ir a `http://localhost/phpmyadmin`
   - Crear base de datos `hoteles_db`
   - Importar el archivo `hoteles_db.sql`
4. **Copiar archivos web:**
   - Copiar carpeta `hoteles_web` a `xampp/htdocs/`
5. **Acceder a la aplicación:**
   - Ir a `http://localhost/hoteles_web/`

## ✨ Características

### Funcionalidades de la Aplicación Web
- 📊 Dashboard con estadísticas en tiempo real
- 🏨 Gestión completa de hoteles
- 👥 Gestión de clientes (particulares y agencias)
- 🛏️ Gestión de habitaciones con estado de ocupación
- 📅 Sistema de reservas con validaciones
- 📱 Interfaz responsive (Bootstrap 5)

### Características de la Base de Datos
- ✅ Diseño en Tercera Forma Normal (3FN)
- ✅ Relaciones completas con claves foráneas
- ✅ Datos de ejemplo incluidos
- ✅ Soporte para múltiples direcciones y teléfonos
- ✅ Diferenciación entre clientes particulares y agencias

## 🎯 Casos de Uso

### Gestión de Hoteles
- Registrar nuevos hoteles con su categoría
- Asociar direcciones y teléfonos múltiples
- Ver estadísticas de ocupación

### Gestión de Clientes
- Registrar clientes particulares con método de pago
- Registrar agencias de viajes
- Gestionar direcciones y contactos

### Sistema de Reservas
- Crear reservas para habitaciones disponibles
- Seguimiento de estado (pendiente, activa, finalizada)
- Cálculo de ingresos por hotel

## 📊 Datos de Ejemplo

El sistema incluye datos de prueba:
- 3 hoteles de diferentes categorías
- 3 clientes (2 particulares, 1 agencia)
- 4 habitaciones de diferentes tipos
- 2 reservas de ejemplo

## 🔧 Tecnologías Utilizadas

- **Base de Datos:** MySQL
- **Backend:** PHP 7+
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework CSS:** Bootstrap 5
- **Servidor:** Apache (XAMPP)

## 📝 Notas Técnicas

### Normalización
- El diseño sigue estrictamente la Tercera Forma Normal
- Eliminación de dependencias transitivas
- Separación de entidades de detalle para evitar redundancia

### Seguridad
- Uso de PDO con prepared statements
- Validaciones de formularios
- Manejo de errores de base de datos

### Escalabilidad
- Estructura modular de archivos PHP
- Separación de configuración
- Código reutilizable y mantenible

## 🐛 Solución de Problemas

Ver el archivo `INSTRUCCIONES_XAMPP.md` para una guía detallada de solución de problemas comunes.

## 📄 Licencia

Este proyecto es de uso educativo y demostrativo eleborado por rivero williston

---

**Desarrollado para demostrar la implementación de un sistema de base de datos 3FN con interfaz web funcional.**

