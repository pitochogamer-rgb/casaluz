<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::withCount('produtos')->orderBy('nome')->get();

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('admin.categorias.create');
    }

    public function store(StoreCategoriaRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $dados['slug'] = Categoria::gerarSlug($dados['nome']);

        Categoria::create($dados);

        return redirect()->route('admin.categorias.index')
            ->with('sucesso', 'Categoria «'.$dados['nome'].'» criada com sucesso.');
    }

    public function edit(Categoria $categoria): View
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $dados = $request->validated();
        $dados['slug'] = Categoria::gerarSlug($dados['nome'], $categoria->id);

        $categoria->update($dados);

        return redirect()->route('admin.categorias.index')
            ->with('sucesso', 'Categoria «'.$categoria->nome.'» atualizada com sucesso.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->produtos()->exists()) {
            return redirect()->route('admin.categorias.index')
                ->with('erro', 'Não é possível eliminar «'.$categoria->nome.'» porque tem produtos associados.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')
            ->with('sucesso', 'Categoria eliminada com sucesso.');
    }
}
