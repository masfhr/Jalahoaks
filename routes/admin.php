<?php

use App\Http\Controllers\PreviewController;
use App\Http\Controllers\RenderComponentController;
use App\Http\Controllers\VerificationDesignController;
use App\Http\Controllers\VerificationsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\DesignTemplateLaporanController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\SubCateoryController;
use App\Http\Controllers\LaporanHoaksController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\JawabanKlarifikasiController;
use App\Http\Controllers\KesimpulanController;
use App\Http\Controllers\LiterasiController;
use App\Http\Controllers\MateriKontenController;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard',[ProfileController::class,'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['role:admin'])->group(function(){
        Route::resource('user',UserController::class);
        Route::resource('role',RoleController::class);
        Route::resource('permission',PermissionController::class);
        Route::resource('category',CategoryController::class);
        Route::resource('subcategory',SubCateoryController::class);
        Route::resource('collection',CollectionController::class);
        Route::resource('product',ProductController::class);
        Route::get('/get/subcategory',[ProductController::class,'getsubcategory'])->name('getsubcategory');
        Route::get('/remove-external-img/{id}',[ProductController::class,'removeImage'])->name('remove.image');
    });

    Route::middleware(['role:fact-check|admin|editor|design|staff|kasie|'])->group(function(){

        Route::get('laporan-hoaks/generateFakeName', [LaporanHoaksController::class, 'generateFakeName'])->name('generateFakeName');
        Route::resource('laporan-hoaks', LaporanHoaksController::class)
        ->missing(function() {
            return redirect()->route('admin.laporan-hoaks.index')->with('error', 'Data tidak ditemukan');
        });

        Route::resource('jawaban-klarifikasi-penjelasan', JawabanKlarifikasiController::class)
        ->missing(function() {
            return redirect()->route('admin.jawaban-klarifikasi-penjelasan.index')->with('error', 'Data tidak ditemukan');
        });

        Route::resource('jawaban-klarifikasi-kesimpulan', KesimpulanController::class)
        ->missing(function() {
            return redirect()->route('admin.jawaban-klarifikasi-kesimpulan.index')->with('error', 'Data tidak ditemukan');
        });

        Route::resource('materi-konten', MateriKontenController::class)
        ->missing(function() {
            return redirect()->route('admin.materi-konten.index')->with('error', 'Data tidak ditemukan');
        });

        Route::post('render-component', RenderComponentController::class)->name('render-component');
        Route::resource('media', MediaController::class);
        Route::resource('change-status-laporan', StatusController::class);

    });

    Route::middleware(['role:admin|editor|staff|kasie'])->group(function(){
        $verificationRoles = ['editor', 'staff', 'kasie'];
        foreach ($verificationRoles as $role) {
            $routeName = "verification-{$role}";
            Route::resource($routeName, VerificationsController::class)->missing(function () use ($routeName) {
                return redirect()->route('admin.'.$routeName.'.index')->with('error', 'Data tidak ditemukan');
            });
        }
    });

    Route::middleware(['role:design'])->group(function() {
        Route::prefix('design-template-laporan/{type}')
        ->where(['type' => 'hoaks|fakta|klarifikasi'])
        ->name('design-template-laporan.')
        ->controller(DesignTemplateLaporanController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');

            // Closure untuk menangani model yang tidak ditemukan
            $missingRedirect = function ($request) {
                return redirect()->route('admin.design-template-laporan.index', [
                    'type' => $request->route('type')
                ])->with('error', 'Data Tidak Ditemukan');
            };

            Route::get('/{design_template_laporan}', 'show')->name('show')->missing($missingRedirect);
            Route::get('/{design_template_laporan:no_laporan}/edit', 'edit')->name('edit');
            Route::put('/{design_template_laporan}', 'update')->name('update')->missing($missingRedirect);
            Route::delete('/{design_template_laporan}', 'destroy')->name('destroy')->missing($missingRedirect);
            // AJAX endpoints for drag & drop uploads, delete and reorder
            Route::post('/upload-image', 'uploadImage')->name('upload-image');
            Route::post('/delete-image', 'deleteImage')->name('delete-image');
            Route::post('/reorder-images', 'reorderImages')->name('reorder-images');

            Route::post('/upload-image-story-thumbnail', 'uploadImageStoryThumbnail')->name('upload-image-story-thumbnail');
        });

        Route::post('/design-template-laporan/design-is-done', [DesignTemplateLaporanController::class, 'markDesignAsDone'])->name('design-template-laporan.mark-design-as-done');
    });


    Route::get('detail/{url}/share-preview-default/{id}', PreviewController::class)->name('detail.share.preview');

    Route::middleware(['role:kasie|admin|editor|staff|design'])->group(function () {
        Route::resource('verification-design', VerificationDesignController::class);
        Route::prefix('choice-1')->name('choice-1.')->group(function () {
            Route::get('detail/{url}/share-preview-choice-1/{id}', PreviewController::class)->name('detail.share.preview');
        });
    });

    Route::resource('literasi', LiterasiController::class);
});
