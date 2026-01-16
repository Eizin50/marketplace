<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\Dispute;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalStores = Store::count();
        $totalProducts = Product::count();
        $categories = Category::all();
        $pendingDisputes = Dispute::where('status', 'pending')->count();

        return view('admin.dashboard', compact('totalUsers', 'totalStores', 'totalProducts', 'categories', 'pendingDisputes'));
    }

    public function disputesIndex()
    {
        // Redirigimos al index de Filament para no duplicar vistas de listado
        return redirect()->to('/paneladmin/disputes');
    }

    public function disputeShow(Dispute $dispute)
    {
        $dispute->load([
            'order.user', 
            'order.store', 
            'order.items.product', 
            'order.messages.user'
        ]);

        return view('admin.disputes.show', compact('dispute'));
    }

    public function resolveDispute(Request $request, Dispute $dispute)
    {
        $request->validate([
            'resolution' => 'required|in:refund_full,refund_partial,release_payment,return_item',
            'admin_comment' => 'required|min:10'
        ]);

        $dispute->update([
            'status' => 'resolved',
            'verdict' => $request->admin_comment, // Usamos el campo 'verdict' de tu modelo
            'resolved_at' => now()
        ]);

        // Lógica de estado de orden
        if (in_array($request->resolution, ['refund_full', 'refund_partial'])) {
            $dispute->order->update(['status' => 'cancelled']);
        } else {
            $dispute->order->update(['status' => 'completed']);
        }

        return redirect()->to('/paneladmin/disputes')
            ->with('success', 'La disputa ha sido resuelta oficialmente.');
    }
}