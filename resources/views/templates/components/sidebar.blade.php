<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div>
    <div class="vertical-menu">
        <div data-simplebar class="h-100">
            <!--- Sidemenu -->
            <div id="sidebar-menu">
                <!-- Left Menu Start -->
                <ul class="metismenu list-unstyled" id="side-menu">
                    <li class="menu-title">Menu</li>

                    <li>
                        <a href="{{ route('dashboard') }}" wire:navigate class="waves-effect">
                            <i class=" ri-home-4-line"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="menu-title">DATA MASTER</li>
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="ri-map-pin-line"></i>
                            <span>Kecamatan</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            <li><a href="{{ route('kecamatan.data') }}" wire:navigate>Data Kecamatan</a></li>
                            <li><a href="{{ route('kecamatan.create') }}" wire:navigate>Tambah Kecamatan</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
            <!-- Sidebar -->
        </div>
    </div>
</div>
