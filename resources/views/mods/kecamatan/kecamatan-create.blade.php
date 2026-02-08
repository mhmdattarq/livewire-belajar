<div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Tambah Kecamatan</h4>
                    <hr>
                    <form class="needs-validation" wire:submit="formSubmit">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label>Kecamatan</label>
                                    <input type="text" class="form-control @error('form.nama_kecamatan') is-invalid @enderror" placeholder="MASUKKANLAH" wire:model="form.nama_kecamatan">
                                    @error('form.nama_kecamatan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-primary" type="submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- end card -->
        </div> <!-- end col -->
    </div>
