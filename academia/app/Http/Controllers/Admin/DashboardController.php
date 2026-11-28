<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FitnessCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(FitnessCatalog $catalog): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'teachers' => count($catalog->all('teachers')),
                'plans' => count($catalog->all('plans')),
                'modalities' => count($catalog->all('modalities')),
                'classes' => count($catalog->all('classes')),
                'students' => DB::table('alunos')->count(),
                'professors' => DB::table('professores')->count(),
            ],
        ]);
    }
}
