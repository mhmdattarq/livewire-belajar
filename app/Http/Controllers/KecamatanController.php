<?php

namespace App\Http\Controllers;

use App\Repositories\KecamatanRepo;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class KecamatanController extends Controller
{
    public function dataDt()
    {
        $data = KecamatanRepo::getAllDt();
        return DataTables::of($data)
            ->toJson();
    }
}