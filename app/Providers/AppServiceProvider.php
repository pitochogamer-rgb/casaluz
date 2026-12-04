<?php

namespace App\Providers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Destaque aleatório: muda a cada refresh das páginas públicas.
        View::composer('partials.destaque', function ($view) {
            $view->with('destaqueAleatorio', Produto::with('categoria')->disponiveis()->inRandomOrder()->first());
        });

        // Categorias no menu de navegação.
        View::composer('partials.navbar', function ($view) {
            $view->with('categoriasMenu', Categoria::orderBy('nome')->take(6)->get());
        });
    }
}
