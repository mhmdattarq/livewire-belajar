<div>
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Data Kecamatan</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Kecamatan</a></li>
                        <li class="breadcrumb-item active">Data Kecamatan</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body" wire:ignore>
                    <livewire:alert />
                    <table id="myTable" class="table table-bordered dt-responsive nowrap table-striped">
                        <thead>
                            <tr>
                                <th style="width: 5px">Check</th>
                                <th style="width: 5px"></th>
                                <th style="width: 5px">No</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <thead id="header-filter">
                            <tr>
                                <th class="text-center">
                                    <input type="checkbox" class="check-data-all">
                                </th>
                                <th class="text-center"></th>
                                <th class="text-center"></th>
                                <th class="text-center">
                                    <input type="text" class="form-control form-control-sm text-center search-col-dt">
                                </th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    {{-- ini ngehook ke modal confirm blade nya --}}
    <livewire:modal-confirm />
    {{-- ini ngehook kedalam kecamatan delete livewire  --}}
    @livewire('kecamatan.kecamatan-delete')
    {{-- ini ngehook ke dalam atc agar kebaca script datatables nya --}}
    @include('mods.kecamatan.atc.kecamatan-data-atc')
</div>
