<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Producto;
use App\Jobs\EnviarConfirmacionPedido;
use Illuminate\Support\Facades\DB;
// Importa tus eventos
use App\Events\NuevoPedidoRecibido;
use App\Events\StockBajoAlerta;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
        ]);

        $pedido = DB::transaction(function () use ($request) {
            $pedido = Pedido::create([
                'user_id' => auth()->id(),
                'total'   => collect($request->items)->sum(fn($i) => $i['precio'] * $i['cantidad']),
            ]);

            foreach ($request->items as $item) {
                $pedido->items()->create([
                    'producto_id'     => $item['producto_id'],
                    'cantidad'       => $item['cantidad'],
                    'precio_unitario'=> $item['precio'],
                ]);

                $producto = Producto::find($item['producto_id']);
                $producto->decrement('stock', $item['cantidad']);

                if ($producto->fresh()->stock <= 5) {
                    broadcast(new StockBajoAlerta($producto, $producto->stock));
                }
            }
            return $pedido;
        });

        EnviarConfirmacionPedido::dispatch($pedido)->delay(now()->addSeconds(5));

        broadcast(new NuevoPedidoRecibido($pedido));

        return response()->json(['pedido_id' => $pedido->id], 201);
    }

    public function show($id)
    {
        // Corregido: usando user_id en lugar de user
        return Pedido::where('user_id', auth()->id())->findOrFail($id);
    }
}