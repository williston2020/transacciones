# Instrucciones para Configurar el Sistema de Hoteles en XAMPP

## Requisitos Previos

- XAMPP instalado en tu sistema
- Navegador web moderno

## Paso 1: Configurar la Base de Datos

### 1.1 Iniciar XAMPP
1. Abre el Panel de Control de XAMPP
2. Inicia los servicios **Apache** y **MySQL**
3. Verifica que ambos servicios estén ejecutándose (indicador verde)

### 1.2 Crear la Base de Datos
1. Abre tu navegador web
2. Ve a `http://localhost/phpmyadmin`
3. Haz clic en "Nueva" en el panel izquierdo
4. Crea una nueva base de datos llamada `hoteles_db`
5. Selecciona la codificación `utf8_general_ci`

### 1.3 Importar el Esquema y Datos
1. Selecciona la base de datos `hoteles_db` que acabas de crear
2. Haz clic en la pestaña "Importar"
3. Haz clic en "Seleccionar archivo" y busca el archivo `hoteles_db.sql`
4. Haz clic en "Continuar" para ejecutar el script
5. Verifica que se hayan creado todas las tablas correctamente

## Paso 2: Configurar la Aplicación Web

### 2.1 Copiar Archivos
1. Copia toda la carpeta `hoteles_web` al directorio `htdocs` de XAMPP
   - En Windows: `C:\xampp\htdocs\`
   - En macOS: `/Applications/XAMPP/htdocs/`
   - En Linux: `/opt/lampp/htdocs/`

### 2.2 Verificar Configuración
1. Abre el archivo `hoteles_web/config.php`
2. Verifica que la configuración sea correcta:
   ```php
   $host = 'localhost';
   $dbname = 'hoteles_db';
   $username = 'root';
   $password = '';
   ```

## Paso 3: Probar la Aplicación

### 3.1 Acceder a la Aplicación
1. Abre tu navegador web
2. Ve a `http://localhost/hoteles_web/`
3. Deberías ver la página principal del sistema

### 3.2 Funcionalidades Disponibles

#### Página Principal (`index.php`)
- Dashboard con estadísticas generales
- Navegación a todas las secciones
- Contadores de hoteles, clientes, habitaciones y reservas

#### Gestión de Hoteles (`hoteles.php`)
- Ver lista de hoteles existentes
- Agregar nuevos hoteles
- Ver información de direcciones y teléfonos
- Contador de habitaciones por hotel

#### Gestión de Clientes (`clientes.php`)
- Ver lista de clientes (particulares y agencias)
- Agregar nuevos clientes
- Distinguir entre clientes particulares y agencias
- Ver número de reservas por cliente

#### Gestión de Habitaciones (`habitaciones.php`)
- Ver lista de habitaciones por hotel
- Agregar nuevas habitaciones
- Ver estado de ocupación
- Estadísticas de ocupación por hotel

#### Gestión de Reservas (`reservas.php`)
- Ver todas las reservas
- Crear nuevas reservas
- Ver estado de reservas (pendiente, activa, finalizada)
- Estadísticas de ingresos por hotel

## Paso 4: Datos de Prueba

El sistema incluye datos de ejemplo para probar todas las funcionalidades:

### Hoteles de Ejemplo
- Hotel Gran Vista (3 estrellas)
- Resort Sol y Arena (4 estrellas)
- Luxury Suites (5 estrellas)

### Clientes de Ejemplo
- Juan Carlos Pérez Gómez (Particular)
- María López Fernández (Particular)
- Pedro García (Agencia: Viajes El Corte Inglés)

### Habitaciones y Reservas
- Varias habitaciones de diferentes tipos
- Reservas de ejemplo con diferentes estados

## Paso 5: Solución de Problemas

### Error de Conexión a la Base de Datos
- Verifica que MySQL esté ejecutándose en XAMPP
- Confirma que la base de datos `hoteles_db` existe
- Revisa las credenciales en `config.php`

### Página en Blanco
- Verifica que Apache esté ejecutándose
- Confirma que los archivos estén en la carpeta correcta de `htdocs`
- Revisa los logs de error de Apache

### Errores de PHP
- Asegúrate de que PHP esté habilitado en XAMPP
- Verifica que no haya errores de sintaxis en los archivos PHP

## Estructura de Archivos

```
hoteles_web/
├── index.php          # Página principal
├── config.php         # Configuración de base de datos
├── hoteles.php        # Gestión de hoteles
├── clientes.php       # Gestión de clientes
├── habitaciones.php   # Gestión de habitaciones
└── reservas.php       # Gestión de reservas
```

## Características del Sistema

### Funcionalidades Implementadas
- ✅ Gestión completa de hoteles
- ✅ Gestión de clientes (particulares y agencias)
- ✅ Gestión de habitaciones
- ✅ Sistema de reservas
- ✅ Estadísticas en tiempo real
- ✅ Interfaz responsive con Bootstrap
- ✅ Validaciones de formularios

### Base de Datos
- ✅ Esquema 3FN completo
- ✅ Todas las relaciones implementadas
- ✅ Claves primarias y foráneas
- ✅ Datos de ejemplo incluidos

## Notas Adicionales

- El sistema está diseñado para funcionar con XAMPP sin configuración adicional
- Utiliza Bootstrap 5 para una interfaz moderna y responsive
- Incluye validaciones básicas en formularios
- Los datos de ejemplo permiten probar inmediatamente todas las funcionalidades
- El código está comentado y es fácil de modificar

## Soporte

Si encuentras algún problema:
1. Verifica que XAMPP esté correctamente instalado y ejecutándose
2. Confirma que todos los archivos estén en las ubicaciones correctas
3. Revisa los logs de error de Apache y MySQL
4. Asegúrate de que la base de datos se haya importado correctamente

