<?php

use App\Http\Controllers\LoginWithOTPController;
use App\Http\Controllers\SocialiteController;
use App\Models\LaporanHoaks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::prefix('/choice-1')->name('choice-1.')->group(function () {
    Route::get('/detail/{url}', function($url) {
        $laporan_hoak = LaporanHoaks::whereUrl($url)->whereStepLaporan('finish')->whereStatusLaporan('PUBLISH')->first();
        if (!$laporan_hoak) {
            abort(404, 'Halaman tidak ditemukan');
        }
        return view('homepage.choice-1.pages.detail', compact('laporan_hoak'));
    })->name('detail');

    Route::get('/', function () {
        return view('homepage.choice-1.pages.index');
    })->name('index');

    Route::match(['get','post'], '/article', function(Request $request) {
        if ($request->has('preview')) {
            $judul = $request->input('judul', '');
            $kategori = $request->input('kategori', '');
            $isi = $request->input('isi_literasi', '');

            $coverDataUri = null;
            if ($request->hasFile('cover') && $request->file('cover')->isValid()) {
                $file = $request->file('cover');
                $mime = $file->getMimeType();
                $data = base64_encode(file_get_contents($file->getRealPath()));
                $coverDataUri = "data:{$mime};base64,{$data}";
            }

            $thumbnailDataUri = null;
            if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
                $file = $request->file('thumbnail');
                $mime = $file->getMimeType();
                $data = base64_encode(file_get_contents($file->getRealPath()));
                $thumbnailDataUri = "data:{$mime};base64,{$data}";
            }

            // Pass preview values to the view that normally renders article page.
            // In the view, use $coverDataUri for figure background, and echo $isi for entry content.
            return view('homepage.choice-1.pages.article', [
                'preview' => true,
                'preview_judul' => $judul,
                'preview_kategori' => $kategori,
                'preview_isi' => $isi,
                'preview_cover' => $coverDataUri,
                'preview_thumbnail' => $thumbnailDataUri,
            ]);
        }else{
            return view('homepage.choice-1.pages.article', [
                'preview' => true,
                'preview_judul' => 'asd',
                'preview_kategori' => 'asd',
                'preview_isi' => 'asd',
                'preview_cover' => 'asd',
                'preview_thumbnail' => 'asd',
            ]);
        }
    })->name('article');
});



Route::get('/detail/{url}', function ($url) {

})->name('detail');
// Login with OTP Routes
Route::prefix('/otp')->middleware('guest')->name('otp.')->controller(LoginWithOTPController::class)->group(function(){
    Route::get('/login','login')->name('login');
    Route::post('/generate','generate')->name('generate');
    Route::get('/verification/{userId}','verification')->name('verification');
    Route::post('login/verification','loginWithOtp')->name('loginWithOtp');
});

// Socialite Routes
Route::prefix('oauth/')->group(function(){
    Route::prefix('/github/login')->name('github.')->group(function(){
        Route::get('/',[SocialiteController::class,'redirectToGithub'])->name('login');
        Route::get('/callback',[SocialiteController::class,'HandleGithubCallBack'])->name('callback');
    });

    Route::prefix('/google/login')->name('google.')->group(function(){
        Route::get('/',[SocialiteController::class,'redirectToGoogle'])->name('login');
        Route::get('/callback',[SocialiteController::class,'HandleGoogleCallBack'])->name('callback');
    });

    Route::prefix('/facebook/login')->name('facebook.')->group(function(){
        Route::get('/',[SocialiteController::class,'redirectToFaceBook'])->name('login');
        Route::get('/callback',[SocialiteController::class,'HandleFaceBookCallBack'])->name('callback');
    });
});



// Auth routes
require __DIR__.'/auth.php';
// Admin Routes
require('admin.php');
