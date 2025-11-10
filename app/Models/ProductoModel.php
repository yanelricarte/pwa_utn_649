<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table            = 'productos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $protectFields    = true;

    protected $allowedFields    = ['nombre', 'precio', 'stock'];

    protected $validationRules = [
        'nombre' => 'required|min_length[2]|max_length[100]',
        'precio' => 'required|numeric|greater_than_equal_to[0]',
        'stock'  => 'required|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'nombre' => [
            'required'   => 'El nombre es obligatorio.',
            'min_length' => 'El nombre debe tener al menos 2 caracteres.',
            'max_length' => 'El nombre no puede exceder los 100 caracteres.',
        ],
        'precio' => [
            'required' => 'El precio es obligatorio.',
            'numeric'  => 'El precio debe ser numérico (ej.: 1200 o 1200.50).',
            'greater_than_equal_to' => 'El precio no puede ser negativo.',
        ],
        'stock' => [
            'required' => 'El stock es obligatorio.',
            'integer'  => 'El stock debe ser un número entero.',
            'greater_than_equal_to' => 'El stock no puede ser negativo.',
        ],
    ];
}
