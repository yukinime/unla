<?php
use Modules\PPDB\Http\Controllers\PendaftaranController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua route untuk PMB (dulu PPDB)
|
*/

// UMUM (tanpa role)
Route::prefix('pmb')->group(function () {
    Route::get('/', 'PPDBController@index');

    // REGISTER
    Route::get('/register','AuthController@registerView')->name('register');
    Route::post('/register','AuthController@registerStore')->name('register.store');

    Route::prefix('pmb')->group(function() {
    Route::get('daftar', [PendaftaranController::class, 'showForm'])->name('register.form'); // URL /pmb/daftar
    Route::post('daftar', [PendaftaranController::class, 'store'])->name('register.store');   // POST ke /pmb/daftar
});

});

// ROLE GUEST
Route::prefix('pmb')->middleware('role:Guest')->group(function () {

    // DATA MURID
    Route::get('form-pendaftaran','PendaftaranController@index')->name('ppdb.form-pendaftaran');
    Route::put('form-pendaftaran/{id}','PendaftaranController@update');

    // DATA ORANG TUA
    Route::get('form-data-orangtua','PendaftaranController@dataOrtuView');
    Route::put('form-data-orangtua/{id}','PendaftaranController@updateOrtu');

    // BERKAS MURID
    Route::get('form-berkas','PendaftaranController@berkasView');
    Route::put('form-berkas/{id}','PendaftaranController@berkasStore');
});

// ROLE PPDB
Route::prefix('pmb')->middleware('role:PPDB')->group(function () {
    Route::resource('data-murid','DataMuridController');
});

// OPTIONAL: biar URL lama /ppdb redirect ke /pmb
Route::redirect('/ppdb', '/pmb');
