<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;

class Productos extends BaseController
{
    /**
     * GET /productos
     * Listado de productos.
     */
    public function index()
    {
        $model = new ProductoModel();

        $data['productos'] = $model->orderBy('id', 'DESC')->findAll();

        return view('productos/index', $data);
    }

    /**
     * GET /productos/crear
     * Muestra el formulario de alta.
     */
    public function create()
    {
        // Helpers SOLO cuando los necesitamos
        helper(['form', 'url']);

        return view('productos/form', [
            'title'    => 'Nuevo Producto',
            'producto' => null,
            'errors'   => [],
        ]);
    }

    /**
     * POST /productos
     * Procesa el alta.
     */
    public function store()
    {
        $model = new ProductoModel();

        // Tomamos sólo los campos esperados (coinciden con $allowedFields del modelo)
        $post = $this->request->getPost(['nombre', 'precio', 'stock']);

        if (!$model->save($post)) {
            // Si hay errores de validación, re-renderizamos el form con helpers
            helper(['form', 'url']);

            return view('productos/form', [
                'title'    => 'Nuevo Producto',
                'producto' => $post,               // repuebla campos
                'errors'   => $model->errors(),    // muestra errores
            ]);
        }

        return redirect()
            ->to(site_url('productos'))
            ->with('msg', 'Producto creado');
    }

    /**
     * GET /productos/{id}/editar
     * Muestra el formulario de edición.
     */
    public function edit($id)
    {
        helper(['form', 'url']);

        $model    = new ProductoModel();
        $producto = $model->find($id);

        if (!$producto) {
            return redirect()
                ->to(site_url('productos'))
                ->with('err', 'Producto no encontrado');
        }

        return view('productos/form', [
            'title'    => 'Editar Producto',
            'producto' => $producto,
            'errors'   => [],
        ]);
    }

    /**
     * POST /productos/{id}
     * Procesa la edición.
     */
    public function update($id)
    {
        $model = new ProductoModel();

        $post        = $this->request->getPost(['nombre', 'precio', 'stock']);
        $post['id']  = $id; // requerido por save() para hacer UPDATE

        if (!$model->save($post)) {
            helper(['form', 'url']);

            return view('productos/form', [
                'title'    => 'Editar Producto',
                'producto' => $post,
                'errors'   => $model->errors(),
            ]);
        }

        return redirect()
            ->to(site_url('productos'))
            ->with('msg', 'Producto actualizado');
    }

    /**
     * POST /productos/{id}/eliminar
     * Elimina un producto.
     */
    public function delete($id)
    {
        (new ProductoModel())->delete($id);

        return redirect()
            ->to(site_url('productos'))
            ->with('msg', 'Producto eliminado');
    }
}
