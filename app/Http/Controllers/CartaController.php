<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Carta;

class CartaController extends Controller
{
    public function index()
    {
        $cartas = Carta::orderBy('id', 'desc')->get();
        return view('cartas.index', compact('cartas'));
    }

    public function create()
    {
        return view('cartas.create');
    }

    public function store(Request $request)
    {
        Log::info('Cartas.store called', ['input' => $request->all()]);

        $data = $request->validate([
            'title' => ['required','max:255'],
            'author' => ['nullable','max:255'],
            'year' => ['nullable','integer'],
            'pages' => ['nullable','integer'],
            'genre' => ['nullable','max:255'],
            'description' => ['nullable','string'],
            'rarity' => ['nullable','max:50'],
        ]);

        // normalize checkbox value
        $data['is_trunfo'] = $request->has('is_trunfo') ? 1 : 0;

        try {
            $c = Carta::create($data);
            Log::info('Carta created', ['id' => $c->id]);
        } catch (\Exception $e) {
            Log::error('Carta create failed', ['error' => $e->getMessage()]);
            return redirect()->back()->withErrors('Erro ao salvar a carta. Verifique logs.');
        }

        return redirect()->route('cartas.index')->with('success', 'Carta salva com sucesso.');
    }

    // debug route to create a sample carta quickly
    public function testCreate()
    {
        try {
            $c = Carta::create([
                'title' => 'Teste Debug',
                'author' => 'Debug Author',
                'year' => 2025,
                'pages' => 10,
                'genre' => 'Debug',
                'description' => 'Criada via testCreate',
                'rarity' => 'common',
                'is_trunfo' => 0,
            ]);
            return "CREATED:" . $c->id;
        } catch (\Exception $e) {
            Log::error('testCreate failed', ['error' => $e->getMessage()]);
            return response('ERROR: ' . $e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            $c = Carta::findOrFail($id);
            $c->delete();
            return redirect()->route('cartas.index')->with('success', 'Carta excluída.');
        } catch (\Exception $e) {
            Log::error('destroy failed', ['error' => $e->getMessage(), 'id' => $id]);
            return redirect()->route('cartas.index')->withErrors('Erro ao excluir carta.');
        }
    }
}
