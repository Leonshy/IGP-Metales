# IGP Metales — Guía de Instalación y Despliegue

**Dominio de producción:** `igp.com.py`
**Stack:** Laravel 12 · PHP 8.2 · MySQL 8.0 · Bootstrap 5.3 · TinyMCE 8 (self-hosted)

---

## Tabla de contenidos
1. [Requisitos del servidor](#1-requisitos-del-servidor)
2. [Preparar los archivos localmente](#2-preparar-los-archivos-localmente)
3. [Despliegue en Plesk — Paso a paso](#3-despliegue-en-plesk--paso-a-paso)
4. [Configuración del .env en producción](#4-configuración-del-env-en-producción)
5. [Comandos post-despliegue](#5-comandos-post-despliegue)
6. [Configuración inicial desde el panel admin](#6-configuración-inicial-desde-el-panel-admin)
7. [Errores comunes y soluciones](#7-errores-comunes-y-soluciones)
8. [Checklist final antes de publicar](#8-checklist-final-antes-de-publicar)
9. [Credenciales iniciales](#9-credenciales-iniciales)

---

## 1. Requisitos del servidor

| Componente | Versión mínima |
|------------|----------------|
| PHP | 8.2 o superior |
| MySQL | 8.0 o superior |
| Composer | 2.x |
| Apache | con `mod_rewrite` habilitado |

**Extensiones PHP requeridas:**
`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`

**Ajustes PHP recomendados (en Plesk → PHP Settings):**
```
memory_limit = 256M
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 120
```

---

## 2. Preparar los archivos localmente

Antes de subir al servidor, generar los assets compilados:

```bash
# Instalar dependencias npm (si no están instaladas)
npm install

# Compilar assets para producción
npm run build
```

> **IMPORTANTE:** La carpeta `public/tinymce/` ya está incluida en el proyecto y debe subirse al servidor. El editor WYSIWYG funciona sin API key ni dependencias externas.

### Qué subir / qué NO subir

| Incluir | Excluir |
|---------|---------|
| Todo el proyecto | `node_modules/` |
| `public/tinymce/` ✅ | `.env` (se crea en el servidor) |
| `public/build/` (generado por npm run build) ✅ | `storage/logs/*.log` |
| `vendor/` (se instala en servidor con Composer) | `.git/` |

---

## 3. Despliegue en Plesk — Paso a paso

### Paso 1: Crear el dominio en Plesk
1. Ingresar al panel Plesk
2. Ir a **Sitios Web y Dominios** → **Agregar dominio**
3. Configurar: `igp.com.py`
4. Anotar la ruta del **Document Root**

### Paso 2: Configurar PHP en Plesk
1. Ir al dominio → **PHP**
2. Seleccionar **PHP 8.2** o superior
3. Ajustar los valores de memoria y tamaño de archivos (ver sección 1)

### Paso 3: Crear la base de datos MySQL
1. En Plesk → **Bases de datos** → **Agregar base de datos**
2. Nombre: `igp_metales`
3. Crear usuario con todos los privilegios sobre esa DB
4. Anotar: host, nombre de DB, usuario y contraseña

### Paso 4: Subir los archivos

**Opción A — FileZilla (FTP/SFTP)**
1. Conectar por FTP/SFTP
2. Subir todo el proyecto (excepto `node_modules/`) a `/home/usuario/igp_metales_app/`
3. Verificar que `public/tinymce/` se haya subido completo

**Opción B — SSH con rsync (recomendado)**
```bash
rsync -avz \
  --exclude='node_modules' \
  --exclude='.git' \
  --exclude='.env' \
  --exclude='storage/logs' \
  ./ usuario@igp.com.py:/home/usuario/igp_metales_app/
```

### Paso 5: Instalar dependencias PHP en el servidor
```bash
ssh usuario@igp.com.py
cd /home/usuario/igp_metales_app
composer install --no-dev --optimize-autoloader
```

### Paso 6: Configurar el Document Root
Laravel requiere que el Document Root apunte a `public/`, no a la raíz del proyecto.

1. En Plesk → dominio → **Configuración del hosting** → **Document Root**
2. Cambiar a:
   ```
   /home/usuario/igp_metales_app/public
   ```

**Si no se puede cambiar el Document Root**, crear un `.htaccess` en `httpdocs/`:
```apache
RewriteEngine On
RewriteRule ^(.*)$ /home/usuario/igp_metales_app/public/$1 [L]
```

### Paso 7: Crear y configurar el .env
```bash
cd /home/usuario/igp_metales_app
cp .env.example .env
nano .env
```

Ver la sección siguiente con todos los valores exactos a configurar.

### Paso 8: Generar la APP_KEY
```bash
php artisan key:generate
```

### Paso 9: Ejecutar migraciones y seeders
```bash
php artisan migrate --force
php artisan db:seed --force
```

### Paso 10: Crear el enlace de storage
```bash
php artisan storage:link
```
Esto crea el symlink `public/storage → storage/app/public` para servir archivos subidos.

### Paso 11: Configurar permisos
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod -R 775 storage/app
chmod -R 775 storage/framework
chmod -R 775 storage/logs

# Cambiar propietario al usuario del servidor web (puede variar)
chown -R www-data:www-data storage bootstrap/cache
```

### Paso 12: Optimizar para producción
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer dump-autoload --optimize
```

---

## 4. Configuración del .env en producción

```env
APP_NAME="IGP Metales"
APP_ENV=production
APP_KEY=                         # se genera con artisan key:generate
APP_DEBUG=false
APP_URL=https://igp.com.py

APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_FAKER_LOCALE=es_PY

LOG_CHANNEL=single
LOG_LEVEL=error

# ─── BASE DE DATOS ───────────────────────────────────────
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=igp_metales
DB_USERNAME=usuario_db
DB_PASSWORD=contraseña_db

# ─── SESIÓN ──────────────────────────────────────────────
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
CACHE_STORE=file

# ─── CORREO SMTP SSL ─────────────────────────────────────
MAIL_MAILER=smtp
MAIL_SCHEME=ssl
MAIL_HOST=mail.igp.com.py
MAIL_PORT=465
MAIL_USERNAME=webmaster@igp.com.py
MAIL_PASSWORD="Igp.2026!"
MAIL_FROM_ADDRESS="webmaster@igp.com.py"
MAIL_FROM_NAME="${APP_NAME}"

# ─── EDITOR WYSIWYG ──────────────────────────────────────
# TinyMCE está auto-hospedado en public/tinymce/ — no requiere API key
# Si en el futuro se quiere usar el CDN de TinyMCE, poner la key aquí:
TINYMCE_API_KEY=no-api-key

VITE_APP_NAME="${APP_NAME}"
```

---

## 5. Comandos post-despliegue

```bash
# Verificar que todo esté en orden
php artisan about

# Si algo falla, limpiar todos los cachés
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

---

## 6. Configuración inicial desde el panel admin

URL del panel: `https://igp.com.py/admin`

### Al ingresar por primera vez:
1. **Cambiar la contraseña del admin** (ver sección 9)
2. Ir a **Configuraciones → General**:
   - Subir el logo (PNG transparente, 300×100 px)
   - Subir el favicon
   - Verificar nombre y descripción del sitio
3. Ir a **Configuraciones → Contacto**:
   - Actualizar teléfonos, dirección, horarios
   - Pegar el embed del mapa de Google Maps
4. Ir a **Configuraciones → Redes sociales**:
   - Agregar URLs de Facebook, Instagram, LinkedIn, etc.
5. Ir a **Configuraciones → Integraciones**:
   - Google Analytics ID (formato: `G-XXXXXXXXXX`)
   - Meta Pixel ID
   - hCaptcha Site Key y Secret Key

### Contenido inicial a cargar:
| Sección | Descripción |
|---------|-------------|
| **IGP → Banners** | Crear los banners del hero de inicio (1920×1080 px) |
| **Contenido → Productos** | Cargar catálogo de productos con imágenes (800×560 px) |
| **Contenido → Servicios** | Cargar servicios con íconos Bootstrap |
| **Contenido → Novedades** | Cargar primeras noticias/novedades |
| **IGP → Certificaciones** | Subir logos de certificaciones (240×160 px, PNG transparente) |
| **IGP → Galería** | Subir imágenes y videos de la empresa |
| **IGP → Documentos** | Subir documentos técnicos (PDF) |
| **Páginas** | Editar contenido de Sobre Nosotros, Calidad, Capacitación |

### Tamaños de imagen recomendados:
| Imagen | Tamaño | Formato |
|--------|--------|---------|
| Logo navbar | 300×100 px | PNG transparente |
| Banner hero | 1920×1080 px | JPG |
| Imagen destacada (páginas/posts) | 1920×600 px | JPG |
| Productos — tarjeta | 800×560 px | JPG |
| Producto — detalle | 900×600 px | JPG |
| Posts/Novedades | 800×500 px | JPG |
| Galería | 800×800 px | JPG |
| Certificaciones | 240×160 px | PNG transparente |

---

## 7. Errores comunes y soluciones

### "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error 500 al cargar el sitio
```bash
# Activar debug temporalmente para ver el error
APP_DEBUG=true  # en .env

# Revisar el log
tail -100 storage/logs/laravel.log

# Volver a desactivar debug
APP_DEBUG=false
php artisan config:cache
```

### Las imágenes subidas no se muestran
```bash
# Verificar que el symlink existe
ls -la public/storage

# Si no existe, crearlo
php artisan storage:link

# Verificar APP_URL en .env (debe ser https://igp.com.py sin barra final)
```

### Error 404 en rutas (solo carga la página de inicio)
Apache no está aplicando el `.htaccess`:
1. Verificar que `mod_rewrite` esté habilitado
2. Verificar que `AllowOverride All` esté configurado
3. En Plesk → **Configuración de Apache** → habilitar `AllowOverride All`

### El editor TinyMCE no aparece
```bash
# Verificar que la carpeta existe
ls -la public/tinymce/tinymce.min.js

# Si no existe, fue excluida al subir — re-subir la carpeta public/tinymce/ completa
```

### Error de conexión SMTP al enviar correos
```bash
# Verificar configuración de correo
php artisan tinker --execute="Mail::raw('Test', fn(\$m) => \$m->to('webmaster@igp.com.py')->subject('Test'));"

# Datos actuales configurados:
# HOST: mail.igp.com.py | PORT: 465 | SSL | USER: webmaster@igp.com.py
```

### Error de permisos al subir archivos
```bash
chmod -R 775 storage/app/public
chown -R www-data:www-data storage/app/public
```

### "SQLSTATE[HY000] [2002] Connection refused"
- Verificar datos de DB en `.env`
- Verificar que MySQL esté corriendo
- En Plesk, el host suele ser `127.0.0.1` o `localhost`

### Caché antigua después de cambios
```bash
php artisan config:clear && php artisan route:clear && php artisan view:clear && php artisan cache:clear
```

---

## 8. Checklist final antes de publicar

### Servidor
- [ ] PHP 8.2+ con todas las extensiones
- [ ] Document Root apunta a `public/`
- [ ] `.env` configurado con datos reales de producción
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL=https://igp.com.py`
- [ ] Certificado SSL/HTTPS instalado y activo
- [ ] `mod_rewrite` habilitado en Apache

### Base de datos
- [ ] Migraciones ejecutadas (`php artisan migrate --force`)
- [ ] Seeders ejecutados (`php artisan db:seed --force`)
- [ ] Conexión verificada

### Storage y archivos
- [ ] `php artisan storage:link` ejecutado
- [ ] Permisos correctos en `storage/` y `bootstrap/cache/`
- [ ] `public/.htaccess` presente
- [ ] `public/tinymce/` subido completo
- [ ] `public/build/` (assets compilados) presente

### Correo
- [ ] SMTP configurado: `mail.igp.com.py:465 SSL`
- [ ] Envío de prueba exitoso desde producción

### Panel admin
- [ ] Acceso verificado en `https://igp.com.py/admin`
- [ ] Contraseña del admin cambiada
- [ ] Logo y favicon subidos
- [ ] Datos de contacto actualizados
- [ ] Banners del hero cargados
- [ ] Integraciones configuradas (Analytics, Pixel, hCaptcha)

### Frontend
- [ ] Página de inicio carga correctamente
- [ ] Navegación funciona en desktop y mobile
- [ ] Menú IGP con dropdown (Sobre nosotros, Certificados, Capacitación, Documentos)
- [ ] Galería abre lightbox (no redirige)
- [ ] Formularios de contacto y cotización funcionan
- [ ] Correos de notificación se envían
- [ ] Botón flotante de WhatsApp visible
- [ ] Imágenes de páginas internas aparecen como fondo del header

### Optimización
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`
- [ ] `composer dump-autoload --optimize`

---

## 9. Credenciales iniciales

| Rol | Email | Contraseña |
|-----|-------|------------|
| Administrador | `admin@igp.com.py` | `IGP@dmin2025!` |
| Editor | `editor@igp.com.py` | `IGP@Editor2025!` |

> ⚠️ **Cambiar estas contraseñas inmediatamente después del primer acceso.**

---

## Soporte técnico

Para consultas técnicas sobre el proyecto, contactar al equipo de desarrollo.

**Stack:** Laravel 12 · PHP 8.2 · MySQL 8.0 · Bootstrap 5.3 · TinyMCE 8 (self-hosted) · Vite 7
