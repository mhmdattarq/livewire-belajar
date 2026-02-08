<?php

namespace App\Livewire\Kecamatan;

use App\Repositories\KecamatanRepo;
use Livewire\Component;

class KecamatanCreate extends Component
{
    public $form = [];

    public function formSubmit()
    {

        $this->validate();
        $process = KecamatanRepo::create($this->form);
        if ($process) {
            $this->dispatch(
                'alert-show',
                type: "success",
                msg: "Data kecamatan " . $this->form['nama_kecamatan'] . " berhasil disimpan.",
            );
            $this->reset('form');
        } else {
            $this->dispatch(
                'alert-show',
                type: "danger",
                msg: "Proses input data baru gagal, periksa kembali",
            );
        }
        //
    }

    public function rules()
    {
        return [
            'form.nama_kecamatan' => 'required|unique:kecamatans,nama_kecamatan,NULL,id'
        ];
    }

    public function messages()
    {
        return [
            // "form.data_employee_id.required" => "Ketik nama karyawan lalu pilih dari list yang muncul",
            // "form.mask.required" => "Ketik nama karyawan lalu pilih dari list yang muncul",
        ];
    }

    public $validationAttributes = [
        "form.nama_kecamatan" => "Nama Kecamatan",
    ];

    public function render()
    {
        return view('mods.kecamatan.kecamatan-create');
    }
}
