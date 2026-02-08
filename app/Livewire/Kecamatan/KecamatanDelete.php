<?php

namespace App\Livewire\Kecamatan;

use App\Repositories\KecamatanRepo;
use Livewire\Attributes\On;
use Livewire\Component;

class KecamatanDelete extends Component
{
    #[On('KecamatanDelete-delete')] //ini di tembak dari kecamatan data blade
    public function delete($data)
    {
        $proses = KecamatanRepo::delete($data['id']); // hapus data berdasarkan id dari repo, id nya itu di kirim dari blade kecamatan data 
        if ($proses) {
            $this->dispatch('reloadDT', data: 'dtTable'); // jika berhasil reload tabel nya
            $this->dispatch('closeModal', id: 'modalConfirm'); // jikan berhasil tutup modal nya
            $this->dispatch('alert', data: ['type' => 'success',  'message' => 'Data baru berhasil ditambahkan.']); // dan jika berhasil munculkan alert nya
        } else {
            $this->dispatch(
                'alert-show',
                type: "danger",
                msg: "Gagal menghapus data, silahkan hubungi admin.",
            );
        }
    }

    public function render()
    {
        return "<div></div>";
    }
}
