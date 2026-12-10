<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, CategoriesController, ChangepasswordController, CompaniesController, CustmoersController, DashboardController, MedicinesController, profileController, SupplierController};

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/logincheck', [AuthController::class, 'logincheck'])->name('logincheck');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/index', [DashboardController::class, 'index'])->name('index');
    Route::get('/blank', [DashboardController::class, 'blank'])->name('blank');
    Route::get('/categories', [CategoriesController::class, 'categories'])->name('categories');
    Route::post('/category/store', [CategoriesController::class, 'categorystore'])->name('category.store');
    Route::get('/categories/edit/{id}', [CategoriesController::class, 'categoriesedit'])->name('category.edit');
    Route::put('/categories/update/{id}', [CategoriesController::class, 'categoriesupdate'])->name('categoriesupdate');
    Route::delete('/categories/delete/{id}', [CategoriesController::class, 'categoriesdelete'])->name('categories.delete');
    Route::get('/companies', [CompaniesController::class, 'companies'])->name('companies');
    Route::post('/company/store', [CompaniesController::class, 'companystore'])->name('company.store');
    Route::delete('/company/delete/{id}', [CompaniesController::class, 'companydestroy'])->name('company.destroy');
    Route::get('/company/edit/{id}', [CompaniesController::class, 'companyedit'])->name('company.edit');
    Route::put('/company/update/{id}', [CompaniesController::class, 'companyupdate'])->name('company.update');
    Route::get('/medicines', [MedicinesController::class, 'medicines'])->name('medicines');
    Route::post('/medicine/store', [MedicinesController::class, 'medicinestore'])->name('medicine.store');
    Route::get('/medicine/edit/{id}', [MedicinesController::class, 'medicineedit'])->name('medicine.edit');
    Route::put('/medicine/update/{id}', [MedicinesController::class, 'medicineupdate'])->name('medicine.update');
    Route::delete('/medicine/delete/{id}', [MedicinesController::class, 'medicinedelete'])->name('medicine.delete');
    Route::get('/customers', [CustmoersController::class, 'customers'])->name('customers');
    Route::post('/customers', [CustmoersController::class, 'store'])->name('customers.store');
    Route::put('/customers/{id}', [CustmoersController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustmoersController::class, 'destroy'])->name('customers.destroy');
    Route::get('/suppliers', [SupplierController::class, 'suppliers'])->name('suppliers');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::put('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    Route::get('/profile', [profileController::class, 'profile'])->name('profile');
    Route::put('/profile', [profileController::class, 'update'])->name('profile.update');
    Route::get('/changePassword', [ChangepasswordController::class, 'changePassword'])->name('changePassword');
    Route::put('/changePassword', [ChangepasswordController::class, 'update'])->name('password.update');
});
