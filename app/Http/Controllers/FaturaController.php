<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fatura;
use App\Models\Categoria;
use Illuminate\Support\Facades\Auth;
use Ramsey\Uuid\Uuid;

class FaturaController extends Controller
{
    public function index() {
        $faturas = Fatura::where('user_id', Auth::id())->where('created_at', '>=', now()->subWeek())->with('categoria')->get();
        return view("fatura-index", ["faturas"=>$faturas]);
    }

    public function create() {
        $categorias = Categoria::where('user_id', Auth::id())->get(); 
        return view("fatura-create", ["categorias"=>$categorias]);
    }

    public function store(Request $request) {
        $uuid = Uuid::uuid4();
        $parcelas = $request->input('parcelas');
        $data = $request->input('data');
        for ($i=1; $i <= $parcelas; $i++) { 
            $fatura = new Fatura();
            $fatura->user_id = Auth::id();
            $fatura->categoria_id = $request->input('categoria');
            $fatura->nome = $request->input('nome');
            $fatura->extra = "$i de $parcelas";
            $fatura->valor = str_replace(",",".",str_replace(".","",$request->input('valor')));
            $fatura->tipo_pagamento = $request->input('tipo_pagamento');
            $fatura->quantidade = $parcelas;
            $fatura->uuid = $uuid;
            $fatura->data = date('Y-m-d', strtotime($data. ' + '.($i-1).' month'));
            $fatura->save();
        }
        return redirect()->route("fatura.index");
    }

    public function edit(string $id) {
        $categorias = Categoria::where('user_id', Auth::id())->get();
        $fatura = Fatura::where('user_id', Auth::id())->find($id);
        if(!$fatura) {
            return redirect()->route("fatura.index");
        }
        return view("fatura-edit", ["fatura"=>$fatura, "categorias"=>$categorias]);
    }

    public function update(Request $request, string $id) {
        $uuid = $request->input('uuid');
        $faturas = Fatura::where('user_id', Auth::id())->where('uuid', $uuid);
        if(!$faturas) {
            return redirect()->route("fatura.index");
        }
        foreach ($faturas->get() as $fatura) {
            $fatura->categoria_id = $request->input('categoria');
            $fatura->nome = $request->input('nome');
            $fatura->tipo_pagamento = $request->input('tipo_pagamento');
            $fatura->save();
        }
        return redirect()->route("fatura.index");
    }

    public function destroy(string $id) {
        $fatura = Fatura::where('user_id', Auth::id())->find($id);
        if(!$fatura) {
            return redirect()->route("fatura.index");
        }
        Fatura::where('user_id', Auth::id())->where('uuid', $fatura->uuid)->delete();
        return redirect()->route("fatura.index");
    }

    public function dashboard() {
        // Gasto total do mês
        $gastoTotal = Fatura::where('user_id', Auth::id())
            ->whereBetween('data', [date("Y-m-01"), date("Y-m-01", strtotime("+1 month"))])
            ->sum('valor');

        // Gráfico do mês
        $grafico1 = Fatura::where('user_id', Auth::id())
            ->whereBetween('data', [date("Y-m-01"), date("Y-m-01", strtotime("+1 month"))])
            ->selectRaw('categoria_id, SUM(valor) as total')
            ->groupBy('categoria_id')
            ->with('categoria')
            ->get()
            ->map(function($item) {
                return [
                    'categoria' => $item->categoria ? $item->categoria->nome : 'Sem Categoria',
                    'total' => $item->total,
                ];
            });
        
        // Gráfico de barras dos últimos 3 meses e próximos 3 meses
        $graficoMeses = Fatura::where('user_id', Auth::id())
            ->whereBetween('data', [date("Y-m-01", strtotime("-3 months")), date("Y-m-01", strtotime("+3 month"))])
            ->selectRaw("categoria_id, DATE_FORMAT(data, '%Y-%m') as mes, SUM(valor) as total")
            ->with('categoria:id,nome')
            ->groupBy('mes','categoria_id')
            ->orderBy('mes')
            ->get();

        // Lista de meses únicos, ordenados
        $meses = $graficoMeses->pluck('mes')->unique()->sort()->values()->toArray();

        // Agrupa por categoria
        $agrupado = $graficoMeses->groupBy(function($item) {
            return $item->categoria->nome ?? 'Sem Categoria';
        })->map(function($items, $categoriaNome) use ($meses) {
            // Array de totais por mês, preenchendo 0 se não houver valor
            $totaisPorMes = collect($meses)->map(function($mes) use ($items) {
                $item = $items->firstWhere('mes', $mes);
                return $item ? $item->total : 0;
            })->toArray();
            return [
                'categoria' => $categoriaNome,
                'total' => $totaisPorMes
            ];
        })->values();

        return view("dashboard", ["gastoTotal"=>$gastoTotal, "grafico1"=>$grafico1, "graficoMeses"=>$agrupado, "meses"=>$meses]);
    }
}
