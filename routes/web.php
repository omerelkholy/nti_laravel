<?php

// use Illuminate\Support\Facades\Request;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\ProductController;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/ideas', [IdeaController::class, 'index'])->name('ideas.index');
Route::get('/ideas/create', [IdeaController::class, 'create'])->name('ideas.create');
Route::post('/ideas', [IdeaController::class, 'store']);
Route::get('/ideas/{idea}', [IdeaController::class, 'show'])->name('ideas.show');
Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit'])->name('ideas.edit');
Route::patch('/ideas/{idea}/edit', [IdeaController::class, 'update'])->name("ideas.update");
Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('ideas.destroy');

// Route::resource('ideas', IdeaController::class);


// Route::get('/delete-ideas', function () {
//     session()->forget('ideas');

//     return redirect('/');
// });

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);


Route::view("contact", "contact");
Route::view("about", "about");
