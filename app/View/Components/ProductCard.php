<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ProductCard extends Component
{
    public array $product;

    public function __construct(array $product)
    {
        $this->product = $product;
    }

    public function render()
    {
        return view('components.product-card');
    }
}
