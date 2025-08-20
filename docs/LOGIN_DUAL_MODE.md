# Sistema de Login con Modo Dual (Hash + Texto Plano)

## Descripción
El sistema de login ha sido actualizado para soportar tanto contraseñas hasheadas (más seguras) como contraseñas en texto plano (para usuarios ingresados directamente por SQL).

## Funcionamiento

### 1. Proceso de Autenticación
Cuando un usuario intenta iniciar sesión, el sistema:

1. **Busca el usuario** por email en la base de datos
2. **Intenta verificar con hash** - Primero asume que la contraseña está hasheada
3. **Si falla, intenta texto plano** - Compara directamente las contraseñas
4. **Auto-actualización** (opcional) - Si la contraseña era texto plano y el login es exitoso, automáticamente la convierte a hash

### 2. Ventajas del Sistema
- ✅ **Compatibilidad total**: Funciona con usuarios existentes sin importar cómo fueron creados
- ✅ **Migración automática**: Convierte contraseñas a hash automáticamente
- ✅ **Sin interrupciones**: Los usuarios no notan ningún cambio
- ✅ **Mayor seguridad**: Gradualmente todas las contraseñas se convierten a hash

## Casos de Uso

### Usuario con contraseña hasheada
```php
// En la BD: password = '$2y$10$xxxxxxxxxxx...' (hash)
// Usuario ingresa: "miPassword123"
// Sistema: Verifica con password_verify() ✓
```

### Usuario con contraseña en texto plano
```php
// En la BD: password = 'miPassword123' (texto plano)
// Usuario ingresa: "miPassword123"
// Sistema: 
//   1. Intenta password_verify() ✗
//   2. Compara texto plano ✓
//   3. Actualiza a hash automáticamente
```

## Script de Migración Masiva

Si deseas convertir TODAS las contraseñas en texto plano a hash de una vez:

```bash
# Desde la raíz del proyecto
php utilidades/actualizar_passwords.php
```

**IMPORTANTE**: Hacer backup de la base de datos antes de ejecutar el script.

## Insertar Usuarios por SQL

### Con contraseña en texto plano (se convertirá a hash al primer login)
```sql
INSERT INTO usuarios (usuario, email, password, rol) 
VALUES ('juan', 'juan@email.com', 'password123', 'usuario');
```

### Con contraseña ya hasheada (más seguro)
```sql
-- Generar el hash en PHP: password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO usuarios (usuario, email, password, rol) 
VALUES ('maria', 'maria@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario');
```

## Seguridad

### Recomendaciones
1. **Ejecutar el script de migración** después de importar usuarios
2. **Usar siempre hash** para nuevos usuarios
3. **Hacer backups regulares** de la base de datos
4. **Monitorear** usuarios con contraseñas en texto plano

### Identificar usuarios con contraseñas en texto plano
```sql
-- Usuarios que NO tienen contraseñas hasheadas
SELECT id, usuario, email 
FROM usuarios 
WHERE LEFT(password, 1) != '$' 
   OR LENGTH(password) < 50;
```

## Notas Técnicas

- Las contraseñas hasheadas con `password_hash()` típicamente:
  - Empiezan con `$2y$` o similar
  - Tienen más de 50 caracteres
  - Son únicas incluso para la misma contraseña

- El sistema usa `PASSWORD_DEFAULT` que actualmente es bcrypt
- Compatible con futuras mejoras del algoritmo de hash

## Troubleshooting

### El usuario no puede iniciar sesión
1. Verificar que el email existe en la BD
2. Verificar el formato de la contraseña en la BD
3. Revisar logs de error si están habilitados

### La contraseña no se actualiza a hash
- Verificar permisos de escritura en la BD
- Revisar que el campo password tenga suficiente longitud (mínimo VARCHAR(255))

## Contacto
Para dudas o problemas, contactar al administrador del sistema.
