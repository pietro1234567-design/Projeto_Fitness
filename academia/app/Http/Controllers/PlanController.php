<?php

namespace App\Http\Controllers;

class PlanController extends CatalogController
{
    protected function collection(): string
    {
        return 'plans';
    }

    protected function title(): string
    {
        return 'Planos';
    }
}
