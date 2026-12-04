<?php

use App\Http\Controllers\Admin\CategoriaController as AdminCategoriaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProdutoController as AdminProdutoController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\EncomendaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Área pública (sem login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/{produto}', [ProdutoController::class, 'show'])->name('produtos.show');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
Route::get('/contactos', [ContactoController::class, 'index'])->name('contactos.index');
Route::post('/contactos', [ContactoController::class, 'enviar'])->name('contactos.enviar');

// Carrinho: consulta pública, alterações apenas para utilizadores autenticados
Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho.index');

/*
|--------------------------------------------------------------------------
| Área reservada a utilizadores autenticados
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Rota de destino após o login (exigida pelo Breeze): encaminha cada perfil para a sua área.
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('encomendas.index');
    })->name('dashboard');

    Route::post('/carrinho/{produto}', [CarrinhoController::class, 'adicionar'])->name('carrinho.adicionar');
    Route::patch('/carrinho/{produto}', [CarrinhoController::class, 'atualizar'])->name('carrinho.atualizar');
    Route::delete('/carrinho/{produto}', [CarrinhoController::class, 'remover'])->name('carrinho.remover');
    Route::delete('/carrinho', [CarrinhoController::class, 'limpar'])->name('carrinho.limpar');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/minhas-encomendas', [EncomendaController::class, 'index'])->name('encomendas.index');
    Route::get('/minhas-encomendas/{encomenda}', [EncomendaController::class, 'show'])->name('encomendas.show');

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/perfil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Área de administração (apenas administradores)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('produtos', AdminProdutoController::class)->except(['show']);
    Route::resource('categorias', AdminCategoriaController::class)->except(['show']);
});

require __DIR__.'/auth.php';
