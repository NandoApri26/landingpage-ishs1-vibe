<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Beranda;

Route::get('/', Beranda::class);
Route::get('/ppdb/daftar', function () {
    return "PPDB Daftar placeholder";
});
