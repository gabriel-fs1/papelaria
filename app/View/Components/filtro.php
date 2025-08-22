<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Filtro extends Component
{
    public string $tipo; // Categoria ou Preço
    public string $id;
    public array $opcoes;

    public function __construct(string $tipo, string $id)
    {
        $this->tipo = $tipo;
        $this->id = $id;

        $this->opcoes = match (strtolower($tipo)) {
            'categoria' => ['Cadernos', 'Canetas', 'Lapis', 'Mochilas', 'Acessorios'],
            'preço', 'preco' => [
                '0-50' => 'Até R$ 50',
                '50-100' => 'De R$ 50 a R$ 100',
                '100-999999' => 'Acima de R$ 100',
            ],
            default => [],
        };
    }

    public function render()
    {
        return view('components.filtro');
    }
}
