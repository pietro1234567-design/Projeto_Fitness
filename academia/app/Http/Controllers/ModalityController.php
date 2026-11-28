<?php

namespace App\Http\Controllers;

class ModalityController extends CatalogController
{
    protected function collection(): string
    {
        return 'modalities';
    }

    protected function title(): string
    {
        return 'Modalidades';
    }
}
