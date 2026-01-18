# 📱 Guía Rápida de Uso - Sistema de Mantenimiento

## 🚀 Inicio Rápido

### 1. Acceder al Sistema
```
URL: http://localhost/control_mantenimiento/
```

**Credenciales por defecto:**
- **Admin:** admin@sistema.com / admin123
- **Técnico:** tecnico@sistema.com / tecnico123

---

## 📋 Funciones Principales

### ✅ Agregar Nuevo Equipo

1. **Clic en botón "Nuevo Equipo"** (esquina superior derecha)
2. **Completar formulario:**
   - **Datos del Cliente:**
     - Cédula (número único)
     - Nombre
     - Apellido
     - Teléfono
     - Correo electrónico
   
   - **Datos del Equipo:**
     - Código Interno (identificador único)
     - Marca (ej: Samsung, Apple, HP, Dell)
     - Modelo (ej: Galaxy S21, iPhone 13, Pavilion)
     - Fecha de Ingreso (calendario, no permite fechas futuras)
     - Estado:
       - **Activo** (recién ingresado)
       - **En Mantenimiento** (en proceso)
       - **Finalizado** (reparación completada)
     - Observaciones (opcional)
   
   - **Fotos del Equipo:**
     - Puedes subir hasta 5 fotos
     - Formatos permitidos: JPG, PNG
     - Útil para documentar el estado inicial

3. **Clic en "Guardar Equipo"**

---

### 🔍 Buscar y Filtrar Equipos

**Opciones en el Sidebar:**

1. **Dashboard** → Ver todos los equipos
2. **Equipos Ingresados** → Solo equipos activos (verde)
3. **En Mantenimiento** → Equipos siendo reparados (amarillo)
4. **Finalizados** → Reparaciones completadas (azul)

**Identificación visual por colores:**
- 🟢 **Verde** = Equipo activo (recién ingresado)
- 🟡 **Amarillo** = En proceso de mantenimiento
- 🔵 **Azul** = Mantenimiento finalizado

---

### 👁️ Ver Detalles de un Equipo

1. **Clic en cualquier card de equipo**
2. **Se abre modal con:**
   - Información completa del equipo
   - Datos del cliente
   - Observaciones detalladas
   - Galería de fotos
   - Botones de acción (Editar/Eliminar)

---

### ✏️ Editar Equipo

**Desde el modal de detalles:**
1. Clic en botón **"Editar"**
2. Modificar información necesaria
3. Clic en **"Guardar Cambios"**

**Puedes editar:**
- Código interno
- Marca y modelo
- Fecha de ingreso
- Estado del equipo
- Observaciones

---

### 🗑️ Eliminar Equipo

**Desde el modal de detalles:**
1. Clic en botón **"Eliminar"**
2. Confirmar acción
3. El equipo y sus fotos se eliminarán permanentemente

⚠️ **Advertencia:** Esta acción no se puede deshacer

---

### 💰 Facturar un Equipo

1. **Clic en "Facturación"** (sidebar)
2. **Pestaña "Buscar Equipo":**
   - Buscar por código interno o cédula
   - Seleccionar equipo a facturar

3. **Pestaña "Generar Factura":**
   - Descripción del servicio realizado
   - Costo del servicio
   - Método de pago:
     - Efectivo
     - Tarjeta
     - Transferencia
   - Fecha de emisión

4. **Clic en "Generar Factura"**
   - Se crea factura con número único
   - Se registra el mantenimiento
   - El equipo pasa a estado "Finalizado"

5. **Pestaña "Historial":**
   - Ver todas las facturas emitidas
   - Buscar facturas anteriores
   - Imprimir factura (próximamente)

---

## 📊 Dashboard - Estadísticas

El panel principal muestra 3 cards con estadísticas:

1. **Equipos Ingresados** (Verde)
   - Cantidad de equipos activos
   - Clic para ver lista completa

2. **En Mantenimiento** (Amarillo)
   - Equipos en proceso
   - Clic para ver detalles

3. **Finalizados** (Azul)
   - Mantenimientos completados
   - Clic para ver historial

---

## 🎨 Códigos de Color

### Estados de Equipos:
- **Verde claro** = Activo (acabado de ingresar)
- **Amarillo claro** = En Mantenimiento (trabajando en él)
- **Azul claro** = Finalizado (listo para entregar)

### Badges de Estado:
- Badge verde = "ACTIVO"
- Badge amarillo = "EN MANTENIMIENTO"
- Badge azul = "INACTIVO" (finalizado)

---

## 👤 Perfil de Usuario

**En el Sidebar se muestra:**
- Avatar/Logo de la empresa
- Nombre del usuario logueado
- Rol (ADMIN o TÉCNICO)

**Para cerrar sesión:**
- Clic en "Cerrar Sesión" (sidebar inferior)

---

## ⚙️ Características Especiales

### 🔒 Seguridad
- Contraseñas encriptadas
- Sesiones protegidas
- Validación de datos

### 📅 Validación de Fechas
- No permite fechas futuras
- Fecha predeterminada: hoy
- Calendario visual

### 📸 Gestión de Imágenes
- Hasta 5 fotos por equipo
- Almacenamiento organizado
- Visualización en galería

### 🔄 Actualización Automática
- Estado de equipos se actualiza automáticamente
- Estadísticas en tiempo real
- Sincronización con base de datos

---

## 🆘 Preguntas Frecuentes

**P: ¿Cómo cambio mi contraseña?**
R: Próximamente se agregará esta función. Por ahora, contacta al administrador.

**P: ¿Puedo eliminar una factura?**
R: No directamente. Contacta al administrador para correcciones.

**P: ¿Cuántos equipos puedo registrar?**
R: Sin límite. El sistema puede manejar miles de equipos.

**P: ¿Qué pasa si pierdo las fotos de un equipo?**
R: Las fotos se almacenan en el servidor. Mientras no elimines el equipo, están seguras.

**P: ¿Puedo exportar la información?**
R: Próximamente se agregará exportación a PDF y Excel.

---

## 💡 Consejos y Mejores Prácticas

### ✅ Códigos Internos
- Usa un sistema consistente (ej: CEL-001, PC-001)
- Incluye el año si es necesario (CEL-2026-001)
- No uses espacios ni caracteres especiales

### ✅ Observaciones
- Sé específico sobre daños o problemas
- Incluye números de serie si los hay
- Documenta accesorios incluidos (cargador, cables, etc.)

### ✅ Fotos
- Toma fotos de todos los ángulos
- Captura daños visibles
- Incluye pantalla encendida si es posible
- Documenta el estado inicial

### ✅ Estados de Equipos
- **Activo**: Equipo recién ingresado, pendiente de diagnóstico
- **En Mantenimiento**: Diagnóstico hecho, reparación en proceso
- **Finalizado**: Reparación completa, listo para facturar/entregar

### ✅ Facturación
- Factura solo cuando el trabajo esté 100% completado
- Verifica que el costo sea correcto
- Incluye detalles del servicio en la descripción

---

## 🔧 Solución Rápida de Problemas

**Problema: No puedo subir fotos**
- Verifica que sean JPG o PNG
- Tamaño máximo: 5MB por foto
- Máximo 5 fotos por equipo

**Problema: No encuentro un equipo**
- Usa el buscador en facturación
- Verifica el código interno
- Revisa en los filtros (Activo/En Mantenimiento/Finalizado)

**Problema: Error al guardar**
- Verifica que todos los campos requeridos estén completos
- Asegúrate de que el código interno sea único
- Revisa tu conexión a internet

---

## 📞 Soporte

Para ayuda adicional:
1. Revisa el archivo README.md
2. Consulta ESTRUCTURA_CARPETAS.txt
3. Contacta al administrador del sistema

---

**Versión del Manual:** 1.0  
**Última actualización:** Enero 2026