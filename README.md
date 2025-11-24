# Vaultx — Controlador de Almacenamiento Seguro (PHP/JS)

**Vaultx** es una aplicación web minimalista y **segura** para la gestión de archivos con reglas de negocio de **uso justo** y **defensa básica ante contenido peligroso**. 
Su objetivo es ofrecer una experiencia sencilla para el usuario final (subir, listar, descargar, eliminar) y un **panel administrativo** para **configurar cuotas**, **gestionar grupos y usuarios** y **definir extensiones prohibidas**, incluyendo **análisis profundo de archivos .zip** antes de aceptar una subida.

> Stack: **Laravel 12 (PHP 8.3)** · **MySQL 8** · **Blade + Vanilla JS (ES6)** · **Tailwind (layout Breeze)** · **Docker (opcional)**

---

## 1) Estado del proyecto y cobertura de requisitos

- ✅ **Sistema de roles**: `user`, `admin` (columna `users.role`). El panel de administración está protegido con middleware `admin`.
- ✅ **Grupos**: creación/edición/eliminación; asignación y retiro de usuarios a grupos (pivot `group_user`).
- ✅ **Panel de usuario** (`/app`): arrastrar y soltar para subir; barra de progreso; tabla de archivos (nombre, tamaño, MIME, fecha); acciones de **descargar** y **eliminar**.
- ✅ **Panel de administración** (`/admin`): 
  - Configuración global de cuota (MB).
  - CRUD de grupos con **cuota por grupo** (MB).
  - **Cuota por usuario** (prioridad más alta).
  - Gestión de **extensiones prohibidas** (lista global editable).
- ✅ **Validaciones 100% backend**: el frontend solo muestra el resultado (toasts de éxito/error) **sin recargar** la página.
- ✅ **Cuota total**: bloquea si `(uso_actual + tamaño_nuevo) > cuota_efectiva`, con mensaje claro para el usuario.
- ✅ **Restricción de tipos**: bloquea extensiones peligrosas configuradas por el administrador.
- ✅ **Análisis ZIP**: antes de aceptar `.zip`, **se inspecciona su contenido** y se rechaza si hay archivos internos con extensiones prohibidas, indicando el nombre exacto.
- ✅ **UX limpia**: layout Breeze mejorado, dark mode, tarjetas e indicadores; toasts de estado.
- ✅ **Fallback**: rutas desconocidas redirigen a `/app`.

---

## 2) Decisiones de diseño

1. **Prioridad de cuota clara**: `Usuario > Grupo > Global`. Facilita excepciones finas sin romper políticas generales.
2. **Inspección ZIP server‑side**: se usa `ZipArchive` para leer entradas en memoria; _no_ se extraen archivos al disco → menor superficie de ataque.
3. **Vanilla JS + Blade**: cero frameworks SPA; **menor complejidad** y tiempos de carga más estables. El JS se limita a XHR/Fetch, DOM y toasts.
4. **Almacenamiento segregado**: cada usuario escribe en `storage/app/uploads/{user_id}/...`. Las descargas y eliminaciones verifican **propiedad**.
5. **Mensajería explícita**: todos los errores de negocio devuelven JSON con `ok:false` y un `error` de lectura humana (cuotas, tipos, zip scanning).
6. **Docker opcional**: compatibilidad con Windows/WSL2. Se prioriza reproducibilidad del entorno de evaluación.
7. **Mantenibilidad**: reglas encapsuladas en servicios (`QuotaService`, `ZipScanService`), controladores delgados, vistas simples.

---

## 3) Arquitectura

```txt
app/
├─ Http/
│  ├─ Controllers/
│  │  ├─ UploadController.php      # subir/listar/descargar/eliminar
│  │  └─ AdminController.php       # settings, grupos, cuotas y extensiones
│  ├─ Middleware/
│  │  └─ IsAdmin.php               # role gate (admin)
│  └─ Kernel.php                   # alias 'admin' registrado
├─ Models/                         # User, Group, File, etc.
└─ Services/
   ├─ QuotaService.php             # lógica de cuota efectiva + uso
   └─ ZipScanService.php           # análisis profundo de ZIP
resources/views/
├─ vaultx.blade.php                # panel de usuario (uploader/listado)
└─ admin.blade.php                 # panel administrativo (UI bonita)
routes/
├─ web.php                         # rutas protegidas /app y /admin
└─ auth.php                        # Breeze (login/register)
```

**Flujo de subida** (`POST /upload`):
1. Verifica sesión y CSRF.
2. **Tipos prohibidos** por extensión (directo).
3. Si `.zip`, **inspecciona contenido** (rechaza si hay entradas prohibidas, indicando el archivo).
4. Calcula **cuota efectiva** y **uso actual**; si excede → respuesta `ok:false` con mensaje.
5. Mueve el archivo a `storage/app/uploads/{user_id}/` y **persiste** metadatos (tamaño real, mime, nombre original).
6. Retorna `ok:true` + resumen; el JS refresca la tabla.

---

## 4) Modelo de datos (resumen)

- **users**: `id`, `name`, `email`, `password`, `role (user|admin)`, `storage_quota_mb (nullable)`
- **groups**: `id`, `name`, `storage_quota_mb (nullable)`
- **group_user**: `group_id`, `user_id` (pivot)
- **files**: `id`, `user_id`, `original_name`, `size_bytes`, `mime`, `path`, `created_at`
- **settings**: `key`, `value`  → `default_quota_mb`
- **forbidden_extensions**: `ext` (sin punto)

---

## 5) Instalación y ejecución

### 5.1 Con Docker (recomendado)

1. **Configura `.env`** (lo básico):
   ```env
   APP_NAME=Vaultx
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8080

   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=vaultx
   DB_USERNAME=laravel
   DB_PASSWORD=laravel
   ```
2. **Levanta servicios**:
   ```bash
   docker compose up -d
   ```
3. **Dependencias y base de datos**:
   ```bash
   docker compose exec api composer install
   docker compose exec api php artisan key:generate
   docker compose exec api php artisan migrate --seed
   ```
4. **Assets (si editas vistas/estilos)**:
   ```bash
   # en el host (Node local)
   npm install
   npm run build
   ```
5. **Navega**:
   - Usuario: `http://localhost:8080/app`
   - Admin: `http://localhost:8080/admin`

> Si ves “Target class [admin] does not exist” → revisa `app/Http/Kernel.php` y limpia cachés:  
> `docker compose exec api php artisan optimize:clear && docker compose restart api`

### 5.2 Sin Docker (local)

- Requisitos: PHP 8.3, Composer, MySQL 8
- Pasos: `composer install` → `php artisan key:generate` → configurar `.env` → `php artisan migrate --seed` → `php artisan serve`

---

## 6) Credenciales de demo

- **Admin**: `admin@vaultx.test` · **password**
- **Usuario**: `user@vaultx.test` · **password**

> Los seeds crean además: grupo ejemplo **Developers** (50 MB), `settings.default_quota_mb=10`, y extensiones prohibidas base: `exe, bat, js, php, sh`.

---

## 7) Endpoints y contratos

### 7.1 Usuario (autenticado)
- `GET /me/files` → `{ ok, data:[{ id, original_name, size_bytes, mime, created_at }], usage:{ used_bytes, quota_mb } }`
- `POST /upload` (multipart `file`)
  - **200** `{ ok:true, file:{ id, name, size_bytes } }`
  - **422/400** `{ ok:false, error:"mensaje" }`
- `GET /files/{id}/download` → descarga si es propietario
- `DELETE /files/{id}` → `{ ok:true }` o `{ ok:false, error }`

### 7.2 Admin (auth + admin)
- `POST /admin/settings` → `default_quota_mb`
- `POST /admin/extensions` → lista separada por comas
- `POST /admin/groups` / `POST /admin/groups/{id}` / `DELETE /admin/groups/{id}`
- `POST /admin/groups/{id}/attach-user` · `POST /admin/groups/{id}/detach-user`
- `POST /admin/users/{id}/quota`

---

## 8) Seguridad y cumplimiento

- **Autorización** por rol y **propiedad** (no se listan ni descargan archivos de terceros).
- **CSRF** activado (Blade incluye `<meta name="csrf-token">`; XHR envía el token).
- **ZIP scanning**: no se extrae al disco; se valida por extensión interna.
- **Cabeceras** y nombres de archivo sanitizados en descarga.
- Recomendado en despliegue: limitar `upload_max_filesize`/`post_max_size`, usar `APP_DEBUG=false` y almacenar en disco aislado.

---

## 9) UX y rendimiento

- Interfaz responsive con Tailwind (layout Breeze).  
- **Toasts** de éxito/error (incluye caso ZIP: “El archivo ‘X’ dentro del .zip no está permitido”).  
- Indicadores de **progreso** y **porcentaje de uso** (barra).  
- Consejo Windows: trabajar en WSL2 para evitar latencia de bind mounts.  
- OPcache habilitado en contenedor PHP para tiempos de respuesta más estables.

---

## 10) Roadmap sugerido

- Asignar múltiples grupos por usuario con **estrategia de cuotas** (máximo/mínimo/suma controlada).
- Límite por **cantidad de archivos** y/o **por tamaño individual**.
- Retención y **reciclaje** (soft‑delete/restauración).
- Almacenamiento externo (S3/MinIO) con firmas temporales.
- Auditoría (quién sube/borra/descarga) y alertas.

---

## 11) Troubleshooting

- **/admin devuelve 500 “Target class [admin]”** → faltó registrar el alias en `Kernel.php`. Limpia caché con `php artisan optimize:clear` y reinicia PHP‑FPM.
- **No compilan assets** → asegúrate de ejecutar `npm install && npm run build` en el host (no dentro del contenedor si la imagen no trae Node).
- **Muy lento en Windows** → mueve el repo al FS de WSL2 y mapea volumen desde `/home/...`.
- **ZIP siempre rechazado** → confirma que la lista de extensiones no contiene extensiones necesarias y que el archivo no lleva dobles extensiones.

---

## 12) Licencia
MIT
