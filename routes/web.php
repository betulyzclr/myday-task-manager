
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Ana sayfa: Görevleri listele
Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

// Yeni görev oluştur
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

// Görevi tamamla veya geri al
Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');

// Görevi sil
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
