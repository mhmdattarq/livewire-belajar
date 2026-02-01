<?php

namespace App\Repositories;

use App\Models\Kecamatan;
use Illuminate\Support\Facades\Log;

class KecamatanRepo
{
    public static function getAllDt()
    {
        return Kecamatan::query();
    }
}