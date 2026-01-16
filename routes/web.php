<?php
 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderChatController;
use App\Http\Controllers\SellerOrderController; 
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\AdminDashboardController; 
use App\Http\Controllers\Admin\CategoryController; 
use App\Http\Controllers\Admin\BadgeController;
use Illuminate\Support\Facades\Route;

// --- RUTAS PÚBLICAS ---
Route::get('/', [StoreController::class, 'index'])->name('welcome');
Route::get('/product/{product}', [StoreController::class, 'show'])->name('products.show');

// PASO 1: Nueva ruta para el perfil público de la tienda (Micrositio)
Route::get('/tienda/{slug}', [StoreController::class, 'profile'])->name('stores.profile');

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- CARRITO ---
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    // Se cambió {product} por {product:id} por seguridad en la carga si es necesario, 
    // pero mantenemos tu estructura original para no dañar el controlador.
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // --- PEDIDOS (CLIENTE) ---
    Route::post('/orders/process', [OrderController::class, 'store'])->name('orders.store'); 
    Route::get('/checkout/success', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/orders/my-orders', [OrderController::class, 'index'])->name('orders.index'); 
    Route::post('/orders/{order}/upload-proof', [OrderController::class, 'uploadProof'])->name('orders.uploadProof');
    Route::post('/orders/{order}/confirm-reception', [OrderController::class, 'confirmReception'])->name('orders.confirmReception');

    // --- DISPUTAS (CLIENTE) ---
    Route::get('/orders/{order}/dispute', [OrderController::class, 'showDisputeForm'])->name('orders.dispute');
    Route::post('/orders/{order}/dispute', [OrderController::class, 'storeDispute'])->name('orders.dispute.store');
    
    // --- INTERACCIÓN DISPUTA ACTIVA ---
    Route::post('/disputes/{dispute}/add-evidence', [OrderController::class, 'addDisputeEvidence'])->name('disputes.addEvidence');
    Route::post('/disputes/{dispute}/send-message', [OrderController::class, 'sendDisputeMessage'])->name('disputes.sendMessage');

    // --- RESEÑAS ---
    Route::post('/orders/{order}/review', [ReviewController::class, 'store'])->name('reviews.store');

    // --- CHAT DE ORDEN (VENDEDOR/CLIENTE) ---
    Route::get('/orders/{order}/chat', \App\Livewire\OrderChat::class)->name('orders.chat');

    // --- VENTAS (VENDEDOR) ---
    Route::get('/dashboard/sales', [SellerOrderController::class, 'index'])->name('seller.orders.index');
    Route::patch('/dashboard/sales/{order}/complete', [SellerOrderController::class, 'markAsCompleted'])->name('seller.orders.complete');

    // --- TIENDA (Gestión interna del vendedor) ---
    Route::get('/dashboard/store/create', [StoreController::class, 'create'])->name('stores.create');
    Route::post('/dashboard/store', [StoreController::class, 'store'])->name('stores.store');
    Route::get('/dashboard/store/edit', [StoreController::class, 'edit'])->name('stores.edit');
    Route::put('/dashboard/store/update', [StoreController::class, 'update'])->name('stores.update');

    // --- PRODUCTOS (Gestión interna del vendedor) ---
    Route::get('/dashboard/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/dashboard/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/dashboard/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/dashboard/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/dashboard/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::delete('/product-images/{image}', [ProductController::class, 'destroyImage'])->name('product-images.destroy');

    // --- PERFIL ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- API NOTIFICACIONES ---
    Route::get('/api/unread-notifications', function () {
        $user = auth()->user();
        $unreadClient = \App\Models\OrderMessage::whereHas('order', fn($q) => $q->where('user_id', $user->id))
            ->where('user_id', '!=', $user->id)->where('is_read', false)->count();
        $unreadSeller = 0;
        if ($user->store) {
            $unreadSeller = \App\Models\OrderMessage::whereHas('order', fn($q) => $q->where('store_id', $user->store->id))
                ->where('user_id', '!=', $user->id)->where('is_read', false)->count();
        }
        return response()->json(['unreadClient' => $unreadClient, 'unreadSeller' => $unreadSeller]);
    })->name('api.notifications');
});

// --- RUTA ADMINISTRACIÓN ---
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // --- GESTIÓN DE INSIGNIAS (AliExpress Style) ---
    Route::get('/admin/badges', [BadgeController::class, 'index'])->name('admin.badges.index');
    Route::post('/admin/badges', [BadgeController::class, 'store'])->name('admin.badges.store');
    Route::get('/admin/badges/{badge}/edit', [BadgeController::class, 'edit'])->name('admin.badges.edit');
    Route::put('/admin/badges/{badge}', [BadgeController::class, 'update'])->name('admin.badges.update');

    // GESTIÓN DE DISPUTAS (CENTRO DE CONTROL)
    Route::get('/admin/disputes', [AdminDashboardController::class, 'disputesIndex'])->name('admin.disputes.index');
    Route::get('/admin/disputes/{dispute}', [AdminDashboardController::class, 'disputeShow'])->name('admin.disputes.show');
    Route::post('/admin/disputes/{dispute}/resolve', [AdminDashboardController::class, 'resolveDispute'])->name('admin.disputes.resolve');
});

require __DIR__.'/auth.php';