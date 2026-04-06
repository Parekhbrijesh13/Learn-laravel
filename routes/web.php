<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{CategoryController, ImageController, ProductController, StudentController, Student_detailsController};
use App\Models\student;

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

Route::get('/', function () {
    return view('welcome');
});


// category

Route::get('category/create',[CategoryController::class,'create'])->name('category.create');
Route::post('category/store',[CategoryController::class,'store'])->name('category.store');
Route::get('category/index',[CategoryController::class,'index'])->name('category.index');

// product

Route::get('product/create',[ProductController::class,'index'])->name('product.create');
Route::get('product/show/{id}',[ProductController::class,'show'])->name('product.show');
Route::post('product/store',[ProductController::class,'store'])->name('product.store');
Route::get('product/index',[ProductController::class,'index1'])->name('product.index');


// students - details

Route::get('student_det/create',[Student_detailsController::class,'create'])->name('student_det.create');
Route::post('student_det/store',[Student_detailsController::class,'store'])->name('student_det.store');
Route::get('student_det/index',[Student_detailsController::class,'index'])->name('student_det.index');

// students

Route::get('student/create',[StudentController::class,'create'])->name('student.create');
Route::post('student/store',[StudentController::class,'store'])->name('student.store');

Route::get('student/index',[StudentController::class,'index'])->name('student.index');
Route::delete('student/delete/{id}',[StudentController::class,'delete'])->name('student.delete');

// images

Route::get('image/create',[ImageController::class,'create'])->name('image.create');
Route::post('image/store',[ImageController::class,'store'])->name('image.store');
Route::get('image/index',[ImageController::class,'index'])->name('image.index');
