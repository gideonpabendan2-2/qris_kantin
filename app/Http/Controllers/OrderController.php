<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items'           => 'required|array',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah'  => 'required|integer|min:1',
        ]);

        $total = 0;
        $items = [];

        foreach ($request->items as $item) {
            $menu     = Menu::findOrFail($item['menu_id']);
            $subtotal = $menu->harga * $item['jumlah'];
            $total   += $subtotal;

            $items[] = [
                'menu_id'  => $menu->id,
                'jumlah'   => $item['jumlah'],
                'subtotal' => $subtotal,
            ];
        }

        $order = Order::create([
            'user_id' => $request->user()->id,
            'total'   => $total,
            'status'  => 'pending',
        ]);

        $order->items()->createMany($items);

        return response()->json($order->load('items.menu'), 201);
    }

    public function index()
    {
        return response()->json(
            Order::with('items.menu', 'payment')
                ->latest()
                ->get()
        );
    }
}