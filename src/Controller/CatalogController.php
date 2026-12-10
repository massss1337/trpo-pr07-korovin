<?php

final class CatalogController
{
    public function __construct(private readonly View $view)
    {
    }

    public function index(): void
    {
        $this->view->render('catalog', [
            'title' => 'Каталог',
            'products' => [
                ['name' => 'Учебник по PHP', 'price' => 930],
                ['name' => 'Курс по CSS', 'price' => 1050],
                ['name' => 'Блокнот для практики', 'price' => 570],
            ],
        ]);
    }
}
