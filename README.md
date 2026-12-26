# Sistema Predictivo de Planificación Financiera (PHP, SQL Server y JavaScript)

Sistema web para planificar las finanzas de emprendimientos femeninos en Suba, Bogotá: compras, ventas, inventario, flujo de caja, tablero financiero y proyecciones.

Tesis de la Universidad EAN, desarrollada en equipo.

## Origen del proyecto

Este proyecto parte de una base creada por **Anderson Bastidas** como práctica y material educativo (sistema de compra y venta en PHP, SQL Server y JS). Sobre esa base se hicieron modificaciones y se agregaron módulos como los que se listan abajo.

> **Pendiente de completar por el autor:** describir con precisión qué se agregó o cambió respecto a la base original (módulos, reglas de negocio, seguridad, reportes).

## Qué incluye el código de este repositorio

- **Ventas, compras, productos, clientes, proveedores, sucursales y unidades de medida**, con sus listados y mantenimientos.
- **Control de acceso por roles:** cada operación de los controladores valida la sesión y el permiso del rol antes de ejecutarse (`config/conexion.example.php`, funciones `requerir_sesion` y `requerir_permiso`).
- **Reportes en PDF** (`controller/pdfprint.php`, usa dompdf vía Composer).
- **Módulos de análisis financiero:** flujo de caja, salud financiera, alertas, metas y diagnóstico (`controller/` y `models/`).
- **Proyecciones:** compara cuatro modelos (pronóstico ingenuo, promedio móvil, suavizamiento exponencial y regresión lineal) con MAE y RMSE, y elige el de menor error (`models/Prediccion.php`).
- **Asistente con IA** (`controller/asistenteia.php`, `models/AsistenteIA.php`), que requiere una API key propia (ver configuración).

El diagrama de casos de uso está en `docs/`.

## Requisitos

- XAMPP o un servidor Apache con PHP 8.
- Extensiones `pdo_sqlsrv` y `sqlsrv` para PHP, con el driver de Microsoft para SQL Server.
- SQL Server (la base de datos se llama `CompraVenta`; el script de creación de tablas **no está incluido en este repositorio** y debe agregarse).
- Composer, para instalar las dependencias (`composer install` dentro de la carpeta del proyecto).

## Configuración

1. Copia `config/conexion.example.php` a `config/conexion.php`.
2. Completa en `conexion.php` el servidor, el usuario y la contraseña de SQL Server.
3. Si usas el asistente con IA, completa `CLAUDE_API_KEY` en `config/ia.php` con tu propia clave. **No la subas al repositorio.**
4. Ajusta la ruta del proyecto en `Conectar::ruta()`.

## Estado

- Ambiente de desarrollo local. No está desplegado en producción.
- La pantalla de inicio muestra compañías de ejemplo ("Compañía 1" y "Compañía 2") con datos de relleno.
- Los datos que aparecen en las demostraciones son ficticios.
- Las pruebas automáticas **no están incluidas** en este repositorio.
- Los archivos de estilo y de plantilla visual (carpetas `assets/` y `docs/template/`) **no están incluidos** en esta versión; sin ellos la interfaz se ve sin estilos.

## Seguridad

- Las credenciales de base de datos y las claves de API **no** están en el código de este repositorio. Si alguna vez se usaron en el proyecto original, deben cambiarse.
