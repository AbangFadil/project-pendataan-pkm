<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route untuk Halaman FrontEnd Web
Route::get('/', [App\Http\Controllers\WebController::class, 'pageHome'])->name('page_home');
Route::get('/tentang-kami',[App\Http\Controllers\WebController::class, 'pageTentangKami'])->name('page_tentang_kami');
Route::get('/berita-dan-pengumuman',[App\Http\Controllers\WebController::class, 'pageBeritaDanPengumuman'])->name('page_berita_dan_pengumuman');
Route::get('/roadmap',[App\Http\Controllers\WebController::class, 'pageRoadmap'])->name('page_roadmap');

// Route untuk login, Lupa Password, Reset Password 
Route::post('/login-post',[App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login_post');

Auth::routes();

//Route untuk Halaman Backend
//Menu Dashboard
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'pageDashboard'])->name('page_dashboard');

//Menu Pendataan 
Route::prefix('pendataan')->group(function () {
    Route::get('/penelitian', [App\Http\Controllers\PendataanController::class, 'pageDataPenelitian'])->name('page_data_penelitian');
    Route::get('/pkm', [App\Http\Controllers\PendataanController::class, 'pageDataPkm'])->name('page_data_pkm');

    Route::get('/table-penelitian', [App\Http\Controllers\PendataanController::class, 'tableDataPenelitian'])->name('get_data_penelitian');
    Route::get('/table-pkm', [App\Http\Controllers\PendataanController::class, 'tableDataPkm'])->name('get_data_pkm');
});

//Menu Data Master
Route::prefix('data-master')->group(function () {
    //Menu Mahasiswa
    Route::get('/mahasiswa', [App\Http\Controllers\DmMahasiswaController::class, 'pageDmMahasiswa'])->name('page_dm_mahasiswa');
    Route::get('/data-mahasiswa/{id?}', [App\Http\Controllers\DmMahasiswaController::class, 'dataDmMahasiswa'])->name('data_mahasiswa');
    Route::get('/table-mahasiswa', [App\Http\Controllers\DmMahasiswaController::class, 'tableDmMahasiswa'])->name('get_data_dm_mahasiswa');
    Route::match(['post','put','delete'],'/crud-dm-mahasiswa/{id?}',[App\Http\Controllers\DmMahasiswaController::class, 'crudDmMahasiswa'])->name('crud_dm_mahasiswa');

    //Menu Dosen
    Route::get('/dosen', [App\Http\Controllers\DmDosenController::class, 'pageDmDosen'])->name('page_dm_dosen');
    Route::get('/data-dosen/{id?}', [App\Http\Controllers\DmDosenController::class, 'dataDmDosen'])->name('data_dosen');
    Route::get('/table-dosen', [App\Http\Controllers\DmDosenController::class, 'tableDmDosen'])->name('get_data_dm_dosen');
    Route::match(['post','put','delete'],'/crud-dm-dosen/{id?}',[App\Http\Controllers\DmDosenController::class, 'crudDmDosen'])->name('crud_dm_dosen');

    //Menu Prodi
    Route::get('/prodi', [App\Http\Controllers\DmProdiController::class, 'pageDmProdi'])->name('page_dm_prodi');
    Route::get('/data-prodi/{id?}', [App\Http\Controllers\DmProdiController::class, 'dataDmProdi'])->name('data_prodi');
    Route::get('/table-prodi', [App\Http\Controllers\DmProdiController::class, 'tableDmProdi'])->name('get_data_dm_prodi');
    Route::match(['post','put','delete'],'/crud-dm-prodi/{id?}',[App\Http\Controllers\DmProdiController::class, 'crudDmProdi'])->name('crud_dm_prodi');

    //Menu LPPM
    Route::get('/lppm', [App\Http\Controllers\DmLppmController::class, 'pageDmLppm'])->name('page_dm_lppm');
    Route::get('/data-lppm/{id?}', [App\Http\Controllers\DmLppmController::class, 'dataDmLppm'])->name('data_lppm');
    Route::get('/table-lppm', [App\Http\Controllers\DmLppmController::class, 'tableDmLppm'])->name('get_data_dm_lppm');
    Route::match(['post','put','delete'],'/crud-dm-lppm/{id?}',[App\Http\Controllers\DmLppmController::class, 'crudDmLppm'])->name('crud_dm_lppm');

    //Menu Roadmap
    Route::get('/roadmap', [App\Http\Controllers\DmRoadmapController::class, 'pageDmRoadmap'])->name('page_dm_roadmap');
    Route::get('/table-roadmap', [App\Http\Controllers\DmRoadmapController::class, 'tableDmRoadmap'])->name('get_data_dm_roadmap');

});

//Menu Setting
Route::prefix('setting')->group(function () {
    //Menu User
    Route::get('/user', [App\Http\Controllers\SettingController::class, 'pageStgUser'])->name('page_stg_user');

    //Menu Akses User
    Route::get('/akses-user', [App\Http\Controllers\SettingController::class, 'pageStgAksesUser'])->name('page_stg_akses_user');
});

// Dosen
    //Menu Pengajuan 
    Route::prefix('pengajuan')->group(function () {
        Route::get('/penelitian', [App\Http\Controllers\PengajuanController::class, 'pagePengajuanPenelitian'])->name('page_pengajuan_penelitian');
        Route::get('/pkm', [App\Http\Controllers\PengajuanController::class, 'pagePengajuanPkm'])->name('page_pengajuan_pkm');

        Route::post('/ajukan-penelitian', [App\Http\Controllers\PengajuanController::class, 'pengajuanPenelitian'])->name('pengajuan_penelitian');
        Route::post('/ajukan-pkm',[App\Http\Controllers\PengajuanController::class, 'pengajuanPkm'])->name('pengajuan_pkm');
    });

    //Menu Laporan
    Route::prefix('laporan')->group(function () {
        Route::get('/penelitian', [App\Http\Controllers\LaporanController::class, 'pageLaporanPenelitian'])->name('page_laporan_penelitian');
        Route::get('/pkm', [App\Http\Controllers\LaporanController::class, 'pageLaporanPkm'])->name('page_laporan_pkm');

        Route::get('/table-penelitian', [App\Http\Controllers\LaporanController::class, 'tableLapPenelitian'])->name('get_data_lap_penelitian');
        Route::get('/table-pkm', [App\Http\Controllers\LaporanController::class, 'tableLapPkm'])->name('get_data_lap_pkm');
    });

    //Menu Rekap Pendataan
    Route::prefix('rekap-pendataan')->group(function () {
        Route::get('/penelitian', [App\Http\Controllers\RekapPendataanController::class, 'pageRekapDataPenelitian'])->name('page_rekap_data_penelitian');
        Route::get('/pkm', [App\Http\Controllers\RekapPendataanController::class, 'pageRekapDataPkm'])->name('page_rekap_data_pkm');

        Route::get('/table-rekap-penelitian', [App\Http\Controllers\RekapPendataanController::class, 'tableRekapDataPenelitian'])->name('get_data_rekap_penelitian');
        Route::get('/table-rekap-pkm', [App\Http\Controllers\RekapPendataanController::class, 'tableRekapDataPkm'])->name('get_data_rekap_pkm');
    });
//

//Prodi
    //Menu Verifikasi Pengajuan
    Route::prefix('verifikasi-pengajuan')->group(function () {
        Route::get('/penelitian', [App\Http\Controllers\PengajuanController::class, 'pageVerifikasiPengajuan'])->name('page_verifikasi_pengajuan');
        Route::get('/pkm', [App\Http\Controllers\PengajuanController::class, 'pageRekapPenelitianDanPkm'])->name('page_rekap_penelitian_dan_pkm');

        Route::get('/table-penelitian', [App\Http\Controllers\LaporanController::class, 'tableLapPenelitian'])->name('get_data_lap_penelitian');
        Route::get('/table-pkm', [App\Http\Controllers\LaporanController::class, 'tableLapPkm'])->name('get_data_lap_pkm');
    });
    
    //Menu Rekap Verifikasi

    //Menu Monitoring Pelaksanaan

//


Route::get('/surat-tugas', [App\Http\Controllers\SuratTugasController::class, 'pageSuratTugas'])->name('page_surat_tugas');
Route::get('/rekap-surat-tugas',[App\Http\Controllers\SuratTugasController::class, 'pageSuratTugas'])->name('page_rekap_surat_tugas');

