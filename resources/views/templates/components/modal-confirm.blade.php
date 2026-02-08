<?php

use Livewire\Component;
use Livewire\Attributes\On;

new class extends Component {
    // inisiasi dulu data nya dengan aray kosong
    public $data = [];

    // ini untuk ngehook ke livewire Kecamatan Data
    #[On('modal-confirm-setDeleteId')]
    public function setDeleteId($data)
    {
        $this->data = $data;
    }

    //ini ketriger dari button wire click proses untuk ngehook ke kecamatan delete
    public function proses($id)
    {
        $dtHook = ['id' => $id]; // id yang di kirim oleh kecamatan data
        $this->dispatch($this->data['dispatch'], $dtHook); // string dispatch itu di ambil dari kecamatan data
    }
};
?>

<div>
    <div id="modalConfirm" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">{{ $data['title'] ?? null }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>{{ $data['msg'] ?? null }}</h5>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success waves-effect" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-danger waves-effect waves-light" wire:click="proses({{ $data['id'] ?? null }})">Hapus</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
</div>
