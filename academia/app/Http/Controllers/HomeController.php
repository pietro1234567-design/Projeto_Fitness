<?php

namespace App\Http\Controllers;

use App\Services\FitnessCatalog;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(FitnessCatalog $catalog): View
    {
        return view('home', [
            'teachers' => array_slice($catalog->active('teachers'), 0, 3),
            'plans' => $catalog->active('plans'),
            'modalities' => $catalog->active('modalities'),
        ]);
    }
}
