# Laravel Cloud Files

Módulo de gestión básica de imágenes y documentos PDF para Laravel 11/12.

## Instalación

1. Copia las carpetas `app`, `database`, `resources` y el archivo `routes/web.php` en tu proyecto Laravel. Si ya tienes rutas, integra las rutas en lugar de sobrescribir el archivo.
2. Configura las credenciales de base de datos en `.env`.
3. Ejecuta:

```bash
php artisan migrate
php artisan storage:link
```

4. Comprueba que el disco `public` esté configurado en `config/filesystems.php` (configuración habitual de Laravel):

```php
'public' => [
    'driver' => 'local',
    'root' => storage_path('app/public'),
    'url' => env('APP_URL').'/storage',
    'visibility' => 'public',
    'throw' => false,
],
```

5. Arranca la aplicación:

```bash
php artisan serve
```

Visita `/photos` o `/docs`.

## Validaciones

- Imágenes: JPG, JPEG, PNG, GIF y WEBP; máximo 5 MB.
- Documentos: PDF; máximo 10 MB.
- El campo `title` es obligatorio y admite hasta 255 caracteres.

Los tamaños se expresan en KB en las reglas de validación de Laravel (`5120` y `10240`).

## Almacenamiento

Los archivos se guardan en `storage/app/public/photos` y `storage/app/public/docs`. La URL pública se sirve mediante el enlace `public/storage` creado por `storage:link`.

## Notas de producción

- Ajusta `upload_max_filesize` y `post_max_size` de PHP para que sean superiores al límite de la aplicación.
- Para una nube multiusuario, añade autenticación, autorización y políticas de acceso. Este ejemplo es un gestor básico sin control de usuarios.
- Los archivos se sirven desde el disco público; no utilices este diseño para documentos privados o sensibles sin implementar almacenamiento privado y autorización.
