<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->query('q', ''));
        $categoriaId = $request->query('categoria');

        $produtos = Produto::with('categoria')
            ->pesquisa($pesquisa ?: null)
            ->when($categoriaId, fn ($q, $id) => $q->where('categoria_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categorias = Categoria::orderBy('nome')->get();

        return view('admin.produtos.index', compact('produtos', 'categorias', 'pesquisa', 'categoriaId'));
    }

    public function create(): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('admin.produtos.create', compact('categorias'));
    }

    public function store(StoreProdutoRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $dados['slug'] = Produto::gerarSlug($dados['nome']);
        $dados['imagem_url'] = $this->guardarImagem($request, null);

        Produto::create($dados);

        return redirect()->route('admin.produtos.index')
            ->with('sucesso', 'Produto «'.$dados['nome'].'» criado com sucesso.');
    }

    public function edit(Produto $produto): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('admin.produtos.edit', compact('produto', 'categorias'));
    }

    public function update(UpdateProdutoRequest $request, Produto $produto): RedirectResponse
    {
        $dados = $request->validated();
        $dados['slug'] = Produto::gerarSlug($dados['nome'], $produto->id);
        $dados['imagem_url'] = $this->guardarImagem($request, $produto);

        $produto->update($dados);

        return redirect()->route('admin.produtos.index')
            ->with('sucesso', 'Produto «'.$produto->nome.'» atualizado com sucesso.');
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        if ($produto->encomendaItens()->exists()) {
            return redirect()->route('admin.produtos.index')
                ->with('erro', 'Não é possível eliminar «'.$produto->nome.'» porque já faz parte de encomendas.');
        }

        $produto->delete();

        return redirect()->route('admin.produtos.index')
            ->with('sucesso', 'Produto eliminado com sucesso.');
    }

    /**
     * Guarda a imagem enviada ou devolve o URL/caminho introduzido manualmente.
     */
    private function guardarImagem(Request $request, ?Produto $produto): ?string
    {
        if ($request->hasFile('imagem')) {
            if ($produto?->imagem_url && str_starts_with($produto->imagem_url, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $produto->imagem_url));
            }

            return 'storage/'.$request->file('imagem')->store('produtos', 'public');
        }

        return $request->input('imagem_url') ?: $produto?->imagem_url;
    }
}
