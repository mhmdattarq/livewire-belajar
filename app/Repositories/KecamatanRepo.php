<?php

namespace App\Repositories;

use App\Models\Kecamatan;
use Illuminate\Support\Facades\Log;

class KecamatanRepo
{
    public static function delete($id)
    {
        try {
            Kecamatan::find($id)->delete();
            return true;
        } catch (\Exception $e) {
            Log::error("Delete data tabel kecamatans gagal", ['error' => $e->getMessage()]);
            return false;
        }
    }
    public static function create($data)
    {
        try {
            Kecamatan::create($data);
            return true;
        } catch (\Exception $e) {
            Log::error("Insert ke tabel kecamatans gagal", ['error' => $e->getMessage()]);
            return false;
        }
    }
    public static function getAllDt()
    {
        return Kecamatan::query();
    }
}
