<?php

use Illuminate\Support\Facades\Route;

Route::get('/fixture/catalog', fn () => ['plugin' => 'catalog'])->name('fixture.catalog');
