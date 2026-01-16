<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Maestro | Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen flex">
        <aside class="w-64 bg-indigo-900 text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="p-6">
                <h1 class="text-2xl font-black tracking-tighter">ADMIN<span class="text-indigo-400">PRO</span></h1>
            </div>
            
            <nav class="flex-1 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 bg-indigo-800 p-3 rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="font-bold">Dashboard</span>
                </a>
                
                <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 text-indigo-200 hover:bg-indigo-800 p-3 rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span>Categorías</span>
                </a>
                
                <a href="#" class="flex items-center space-x-3 text-indigo-200 hover:bg-indigo-800 p-3 rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 118 0m-4 5v2m-4-6V3a1 1 0 00-1-1H7a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    <span>Tiendas</span>
                </a>
            </nav>

            <div class="p-4 border-t border-indigo-800">
                <a href="{{ route('welcome') }}" class="text-sm text-indigo-300 hover:text-white flex items-center space-x-2 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Volver al Market</span>
                </a>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm p-6 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">Resumen General</h2>
                <div class="flex items-center space-x-4">
                    <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">SISTEMA ONLINE</span>
                    <span class="text-gray-500 font-medium text-sm">{{ Auth::user()->name }} (SuperAdmin)</span>
                </div>
            </header>

            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-500 text-white rounded-2xl shadow-lg font-bold">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 transition hover:shadow-md">
                        <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-1">Usuarios</p>
                        <h3 class="text-4xl font-black text-indigo-600">{{ $totalUsers }}</h3>
                    </div>
                    
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 transition hover:shadow-md">
                        <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-1">Tiendas</p>
                        <h3 class="text-4xl font-black text-indigo-600">{{ $totalStores }}</h3>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 transition hover:shadow-md">
                        <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-1">Productos</p>
                        <h3 class="text-4xl font-black text-indigo-600">{{ $totalProducts }}</h3>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900">Categorías Existentes</h3>
                        <a href="{{ route('admin.categories.index') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-xl text-sm font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                            + Gestionar Categorías
                        </a>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($categories as $category)
                            <div class="bg-gray-50 p-4 rounded-2xl text-center border border-transparent hover:border-indigo-200 transition">
                                <span class="block font-bold text-gray-700">{{ $category->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>