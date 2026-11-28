<?php

namespace App\Http\Controllers;

class TeacherController extends CatalogController
{
    protected function collection(): string
    {
        return 'teachers';
    }

    protected function title(): string
    {
        return 'Professores';
    }
}
