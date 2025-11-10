# Introducción a CodeIgniter 4 y Arquitectura MVC

## 📚 Contexto de la clase

En esta segunda clase del módulo **Programador Web Avanzado** construimos un ejemplo completo con **CodeIgniter 4** (CI4): un **catálogo de productos** con alta, edición, listado y eliminación, para comprender la estructura de un proyecto real bajo el patrón **Modelo–Vista–Controlador (MVC)** y la organización del código PHP orientado a objetos.

---

## Conceptos fundamentales

### Patrón Modelo–Vista–Controlador (MVC)

* **Modelo (Model):** administra datos y reglas de negocio; comunica la app con la base de datos. En CI4, los modelos heredan de `CodeIgniter\Model` y proveen métodos como `findAll()`, `find($id)`, `insert()`, `update()`, `delete()`, `save()`.
* **Vista (View):** capa de presentación; muestra datos al usuario. Se ubican en `app/Views/...`. Deben evitar lógica de negocio.
* **Controlador (Controller):** coordina el flujo; recibe la solicitud, interactúa con modelos y devuelve vistas/respuestas.

### Programación orientada a objetos en PHP (aplicada)

* **Clases** para controladores, modelos, entidades.
* **Encapsulamiento**: propiedades protegidas (p. ej. `$allowedFields`).
* **Herencia**: `Productos` extiende `BaseController`; `ProductoModel` extiende `Model`.
* **Listas de objetos / registros**: el modelo retorna arrays de registros para iterar en la vista (listado de productos).

---

## 🗂️ Estructura del proyecto

```
app/
├─ Controllers/
│  └─ Productos.php          # Controlador principal
├─ Models/
│  └─ ProductoModel.php      # Reglas, validación, campos permitidos
├─ Views/
│  ├─ layouts/
│  │  └─ base.php            # Plantilla base HTML
│  └─ productos/
│     ├─ index.php           # Listado de productos
│     └─ form.php            # Formulario de creación/edición
├─ Config/
│  └─ Routes.php             # Definición de rutas amigables
public/
└─ index.php                 # Punto de entrada de la app
```

---

## ⚙️ Configuración y ejecución

### Crear el proyecto

```bash
composer create-project codeigniter4/appstarter mi_proyecto_ci4
cd mi_proyecto_ci4
```

### Variables de entorno mínimas (`.env`)

```ini
app.baseURL = 'http://localhost:8080/'
app.indexPage = ''
# Para ver errores en desarrollo:
CI_ENVIRONMENT = development
```

### Rutas principales (`app/Config/Routes.php`)

```php
$routes->get('/', 'Home::index');
$routes->get('productos', 'Productos::index');
$routes->get('productos/crear', 'Productos::create');
$routes->post('productos', 'Productos::store');
$routes->get('productos/(:num)/editar', 'Productos::edit/$1');
$routes->post('productos/(:num)', 'Productos::update/$1');
$routes->post('productos/(:num)/eliminar', 'Productos::delete/$1');
```

> Con `php spark serve`:
> **Listado:** `http://localhost:8080/productos`
> **Nuevo:** `http://localhost:8080/productos/crear`
> **Editar:** `http://localhost:8080/productos/{id}/editar`

---

##  Helpers imprescindibles: `form` y `url`

Durante el desarrollo, al acceder a `/productos/crear` o `/productos/{id}/editar` observamos un *Whoops!* genérico. **No era un problema de rutas.** La vista `form.php` usaba funciones:

* `csrf_field()` y `set_value()` → **Form Helper**
* `site_url()` → **URL Helper**

Si esos helpers no están cargados, PHP lanza *undefined function* y, en producción, aparece el mensaje genérico.

### ¿Por qué usamos estos helpers?

* **`form`**:

  * `csrf_field()` agrega automáticamente el campo hidden CSRF para proteger el formulario.
  * `set_value('campo')` repuebla inputs tras una validación fallida, mejorando la UX.
* **`url`**:

  * `site_url('ruta')` arma URLs consistentes usando la `baseURL` y respeta `indexPage` vacío (URLs limpias), evitando hardcodear rutas.

### ¿Cómo los cargamos?

**A demanda** en los métodos que renderizan el formulario o lo re-renderizan:

```php
helper(['form','url']);
```

Ejemplo (`Productos.php`):

```php
public function create()
{
    helper(['form','url']);
    return view('productos/form', [
        'title' => 'Nuevo Producto',
        'producto' => null,
        'errors' => [],
    ]);
}

public function edit($id)
{
    helper(['form','url']);
    // ... cargar $producto y retornar vista
}
```

> De esta forma, las rutas funcionan correctamente y las vistas tienen disponibles las funciones que necesitan sin tocar `BaseController`.

---

## Modelo y validación (`app/Models/ProductoModel.php`)

Puntos clave:

* `protected $allowedFields = ['nombre','precio','stock'];`
* Reglas de validación para sanitizar entrada y mejorar los mensajes al usuario.

Ejemplo mínimo:

```php
class ProductoModel extends Model
{
    protected $table         = 'productos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false; // true si la tabla tiene created_at/updated_at

    protected $protectFields = true;
    protected $allowedFields = ['nombre', 'precio', 'stock'];

    protected $validationRules = [
        'nombre' => 'required|min_length[2]|max_length[100]',
        'precio' => 'required|numeric|greater_than_equal_to[0]',
        'stock'  => 'required|integer|greater_than_equal_to[0]',
    ];
}
```

---

## Controlador (`app/Controllers/Productos.php`)

Acciones principales: `index` (listado), `create/store` (alta), `edit/update` (edición) y `delete` (borrado).

Fragmentos relevantes:

```php
public function index()
{
    $data['productos'] = (new ProductoModel())->orderBy('id','DESC')->findAll();
    return view('productos/index', $data);
}

public function create()
{
    helper(['form','url']);
    return view('productos/form', [
        'title' => 'Nuevo Producto',
        'producto' => null,
        'errors' => [],
    ]);
}

public function store()
{
    $m = new ProductoModel();
    $post = $this->request->getPost(['nombre','precio','stock']);

    if (!$m->save($post)) {
        helper(['form','url']);
        return view('productos/form', [
            'title' => 'Nuevo Producto',
            'producto' => $post,
            'errors' => $m->errors(),
        ]);
    }
    return redirect()->to(site_url('productos'))->with('msg','Producto creado');
}
```

---

## Vistas (`app/Views/productos/`)

### `index.php`

* Muestra la tabla con productos.
* Enlaces a **Editar** y botón **Eliminar** por fila.
* Botón **Nuevo Producto** que enlaza a `/productos/crear`.

### `form.php`

* Formulario con `nombre`, `precio`, `stock`.
* `csrf_field()` para seguridad.
* `set_value()` para repoblar campos ante errores.
* Acción dinámica: `POST /productos` (crear) o `POST /productos/{id}` (actualizar).

---

## Comandos básicos de CodeIgniter 4

### Generar piezas

```bash
php spark make:migration CreateProductos
php spark make:seeder ProductosSeeder
php spark make:model ProductoModel
php spark make:controller Productos
```

### Base de datos

```bash
php spark migrate         # ejecuta todas las migraciones pendientes
php spark migrate:refresh # baja y vuelve a subir todo (útil en prácticas)
php spark db:seed ProductosSeeder
```

### Servidor de desarrollo

```bash
php spark serve
```

---

## ✅ Resultado de la clase 2

* Proyecto CI4 funcional con MVC y CRUD de productos.
* Rutas amigables y URLs limpias.
* Vistas seguras con CSRF y repoblado de valores.
* Helpers `form` y `url` cargados **a demanda** para evitar errores y mantener el acoplamiento bajo.

