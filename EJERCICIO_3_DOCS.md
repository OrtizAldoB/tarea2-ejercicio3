# Sistema de Comentarios en Tiempo Real

## Descripción General

Sistema interactivo que implementa un CRUD completo de publicaciones con comentarios en tiempo real usando Livewire. Incluye autenticación básica, autorización para eliminar comentarios propios, y actualización dinámica de datos sin recargar la página.

## Estructura Implementada

### 1. **Modelos (Relaciones)**
- **Post.php**: Publicaciones con relación `hasMany(Comment)` y `belongsTo(User)`
- **Comment.php**: Comentarios con relación `belongsTo(Post)` y `belongsTo(User)`
- **User.php**: Usuarios con relaciones `hasMany(Post)` y `hasMany(Comment)`

### 2. **Migraciones**
- `2026_01_19_000001_create_posts_table.php`: Crea tabla posts con claves foráneas
- `2026_01_19_000002_create_comments_table.php`: Crea tabla comments con claves foráneas

### 3. **Componente Livewire**
- **CommentManager.php** (`app/Livewire/CommentManager.php`)
  - Método `addComment()`: Agrega comentarios validados y autenticados
  - Método `deleteComment()`: Elimina comentarios con autorización (solo propios)
  - Método `loadComments()`: Carga comentarios en tiempo real

### 4. **Controlador**
- **PostController.php**: Gestiona CRUD de publicaciones
  - `index()`: Lista todas las publicaciones
  - `create()`: Formulario para crear publicación
  - `store()`: Guarda nueva publicación
  - `show()`: Muestra publicación con componente de comentarios

### 5. **Rutas**
```php
GET  /posts              → Listar publicaciones (autenticado)
GET  /posts/create       → Formulario crear (autenticado)
POST /posts              → Guardar publicación (autenticado)
GET  /posts/{post}       → Ver publicación y comentarios
```

### 6. **Vistas**
- **posts/index.blade.php**: Listado de publicaciones
- **posts/create.blade.php**: Formulario crear publicación
- **posts/show.blade.php**: Detalle de publicación
- **livewire/comment-manager.blade.php**: Componente Livewire de comentarios

## Características Implementadas

✅ **Relaciones Eloquent**
- hasMany (Post → Comments)
- belongsTo (Comment → Post, Comment → User)

✅ **Migraciones con Claves Foráneas**
- Constraints `onDelete('cascade')`
- Integridad referencial

✅ **Componente Livewire**
- Validación de datos
- Actualización en tiempo real
- Sin necesidad de recargar página

✅ **Autenticación**
- Middleware `auth` en rutas de creación
- Verificación de usuario autenticado

✅ **Autorización**
- Solo el propietario puede eliminar sus comentarios
- Validación `user_id === Auth::id()`
- Mensajes de error claros

✅ **UX/UI**
- Interfaz limpia y responsiva
- Confirmación antes de eliminar
- Feedback visual de acciones

## Cómo Usar

### 1. **Crear una Publicación**
- Ve a `/posts/create`
- Completa título y contenido
- Haz clic en "Publicar"

### 2. **Ver Publicación y Comentarios**
- Desde `/posts`, haz clic en "Ver Comentarios"
- O accede directamente a `/posts/{id}`

### 3. **Agregar Comentario**
- Debes estar autenticado
- Escribe en el área de texto
- Haz clic en "Comentar"
- ¡Se actualiza al instante sin recargar!

### 4. **Eliminar Comentario**
- Solo tú puedes eliminar tus comentarios
- Haz clic en "Eliminar" en tu comentario
- Confirma en el diálogo

## Competencias Reforzadas

### Relaciones Eloquent
- Relación one-to-many (Post → Comments)
- Relación many-to-one (Comment → Post)
- Carga eager de relaciones con `with()`

### Seguridad y Control de Acceso
- Middleware de autenticación
- Autorización a nivel de negocio
- Validación de entrada

### Componentes Livewire
- Propiedades reactivas
- Validación integrada
- Dispatch de eventos
- Actualización dinámica de vistas

### Actualización Dinámica
- Sin AJAX manual
- Sin JavaScript complejo
- Componentes anidados
- Estado compartido entre usuario y servidor

## Estructura de Carpetas

```
app/
├── Models/
│   ├── Post.php (NEW)
│   ├── Comment.php (NEW)
│   └── User.php (MODIFIED)
├── Http/Controllers/
│   └── PostController.php (NEW)
└── Livewire/
    └── CommentManager.php (NEW)

resources/views/
├── posts/
│   ├── index.blade.php (NEW)
│   ├── create.blade.php (NEW)
│   └── show.blade.php (NEW)
└── livewire/
    └── comment-manager.blade.php (NEW)

database/migrations/
├── 2026_01_19_000001_create_posts_table.php (NEW)
└── 2026_01_19_000002_create_comments_table.php (NEW)

routes/
└── web.php (MODIFIED)
```

## Validaciones Implementadas

### En `CommentManager`:
- `content`: requerido, string, min 1 char, max 1000 chars

### En `PostController`:
- `title`: requerido, string, max 255 chars
- `content`: requerido, string

### Autorización:
- Usuario autenticado para crear posts
- Usuario autenticado para comentar
- Solo autor puede eliminar su comentario

## Próximas Mejoras (Opcional)

1. Editar comentarios propios
2. Respuestas anidadas a comentarios
3. Notificaciones en tiempo real
4. Paginación de comentarios
5. Like/dislike en comentarios
6. Búsqueda y filtrado
7. Sistema de menciones
8. Archivos adjuntos

## Notas Técnicas

- **Livewire**: Maneja toda la interactividad sin recargar página
- **Eloquent**: Relaciones automáticas, lazy loading prevenido con `with()`
- **Blade**: Sintaxis simple para mostrar datos
- **Autenticación**: Usa middleware nativo de Laravel
- **Base de datos**: MySQL con constraints de integridad
