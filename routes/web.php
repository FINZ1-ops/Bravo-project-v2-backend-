<?php

use Illuminate\Support\Facades\Route;

// Halaman utama — cukup welcome view untuk portofolio
Route::get('/', function () {
    return response()->json([
        'app'     => 'Bravo Motor API',
        'version' => '2.0',
        'status'  => 'running',
        'docs'    => 'Lihat routes di routes/api.php',
    ]);
});
