<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard.index')->name('dashboard');

Route::view('/pesanan', 'orders.index')->name('orders.index');

Route::view('/menu-stok', 'inventory.index')->name('inventory.index');

Route::view('/outlet-kasir', 'outlets.index')->name('outlets.index');

Route::view('/pelanggan-loyalti', 'customers.index')->name('customers.index');

Route::view('/pengaturan', 'settings.index')->name('settings.index');