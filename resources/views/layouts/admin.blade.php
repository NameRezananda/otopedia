{{-- resources/views/layouts/admin.blade.php --}}
{{-- Layout dasar untuk panel admin Otopedia --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin — Otopedia')</title>

  {{-- Asset dari Breeze/Vite --}}
  @vite(['resources/css/app.css','resources/js/app.js'])

  @stack('head') {{-- tempat tambahan head jika perlu --}}
</head>
<body class="bg-gray-50 text-gray-900">
  <div class="min-h-screen flex">
    {{-- Sidebar kiri --}}
    <aside class="w-64 bg-white border-r hidden md:block">
      <div class="p-4 border-b font-bold">Otopedia Admin</div>
      <nav class="p-2 text-sm space-y-1">
        {{-- Link menu utama admin --}}
        <a href="{{ route('admin.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Dashboard</a>
        <a href="{{ route('admin.brands.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Brands</a>
        <a href="{{ route('admin.vehicles.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Vehicles</a>
        <a href="{{ route('admin.features.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Features</a>
        <a href="{{ route('admin.news.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">News</a>
      </nav>
      <div class="p-3 border-t">
        {{-- Logout Breeze (POST /logout) --}}
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full px-3 py-2 text-left rounded bg-gray-100 hover:bg-gray-200">Logout</button>
        </form>
      </div>
    </aside>

    {{-- Area konten --}}
    <div class="flex-1 flex flex-col">
      {{-- Topbar --}}
      <header class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
          <div class="font-semibold">
            @yield('page_title', 'Dashboard')
          </div>
          <div class="text-sm text-gray-600">
            {{-- Nama user login jika ada --}}
            {{ auth()->user()->name ?? 'User' }}
          </div>
        </div>
      </header>

      {{-- Konten halaman --}}
      <main class="max-w-6xl mx-auto px-4 py-6">
        @yield('content')
      </main>
    </div>
  </div>

  @stack('scripts') {{-- untuk script tambahan bila perlu --}}
</body>
</html>
