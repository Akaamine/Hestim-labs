<?php

use App\Http\Controllers\CatalogueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogueController::class, 'accueil'])->name('accueil');

Route::get('/bonjour', function () {
    return 'Bonjour les étudiants 3IIIA';
});

Route::get('/formation', function() {
    return "Formation Ingénieur 3IIIA - HESTIM";
});

Route::get('/produits', [CatalogueController::class, 'produits'])->name('produits.index');

Route::get('/produits/{id}', [CatalogueController::class, 'detail'])->whereNumber('id')->name('produits.detail');

Route::get('/apropos', [CatalogueController::class, 'apropos'])->name('apropos');