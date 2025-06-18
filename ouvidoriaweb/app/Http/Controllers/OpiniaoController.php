<?php
namespace App\Http\Controllers;

use App\Models\Opiniao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpiniaoController extends Controller
{
    public function index()
    {
        $opinioes = Opiniao::with('user')->latest()->paginate(10);
        return view('opinioes.index', compact('opinioes'));
    }

    public function create()
    {
        return view('opinioes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mensagem' => 'required|string|max:2000',
        ]);

        Opiniao::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'mensagem' => $request->mensagem,
            'status' => 'pendente',
        ]);

        return redirect()->route('opinioes.create')->with('success', 'Opinião enviada com sucesso!');
    }

    public function show(Opiniao $opiniao)
    {
        return view('opinioes.show', compact('opiniao'));
    }

    public function edit(Opiniao $opiniao)
    {
        return view('opinioes.edit', compact('opiniao'));
    }

    public function update(Request $request, Opiniao $opiniao)
    {
        $request->validate([
            'status' => 'required|in:pendente,visualizado,respondido',
            'resposta' => 'nullable|string|max:2000',
        ]);

        $opiniao->update([
            'status' => $request->status,
            'resposta' => $request->resposta,
        ]);

        return redirect()->route('dashboard')->with('success', 'Opinião atualizada!');
    }

    public function destroy(Opiniao $opiniao)
    {
        $opiniao->delete();
        return redirect()->route('dashboard')->with('success', 'Opinião excluída!');
    }
}