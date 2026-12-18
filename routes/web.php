<?php
use App\Http\Controllers\Admin\FichaPeiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/ficha/{token}', [FichaPeiController::class, 'formulario'])->name('fichapei.publico');
Route::post('/ficha/{token}', [FichaPeiController::class, 'salvar'])->name('fichapei.publico.salvar');

Route::middleware('auth')->group(function () {
    Route::get('/home', function () {return view('admin.home.index');})->name('home');
    Route::get('/fichapei/gerarlink', [FichaPeiController::class, 'gerarLink'])->middleware('can:fichapei-gerar')->name('fichapei.gerar');
    Route::post('/fichapei/gerarlink', [FichaPeiController::class, 'criarLink'])->middleware('can:fichapei-gerar')->name('fichapei.criar');
    Route::get('/fichapei/listar', [FichaPeiController::class, 'listar'])->middleware('can:fichapei-visualizar')->name('fichapei.listar');
    Route::get('/fichapei/link/{id}', [FichaPeiController::class, 'link'])->middleware('can:fichapei-gerar')->name('fichapei.link');
    Route::get('/fichapei/visualizar/{id}', [FichaPeiController::class, 'visualizar'])->middleware('can:fichapei-visualizar')->name('fichapei.visualizar');
    Route::get('/fichapei/imprimir/{id}', [FichaPeiController::class, 'imprimir'])->middleware('can:fichapei-imprimir')->name('fichapei.imprimir');
    Route::get('/fichapei/status/{id}', [FichaPeiController::class, 'verificarStatus'])->middleware('can:fichapei-visualizar')->name('fichapei.status');
});

Auth::routes();
