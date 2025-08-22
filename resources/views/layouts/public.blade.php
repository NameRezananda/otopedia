{{-- resources/views/layouts/public.blade.php --}}
{{-- Layout dasar untuk sisi guest/public --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Otopedia')</title>

  {{-- Jika sudah install Breeze/Vite, panggil asset ini --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
  {{-- Header/Navigasi sederhana --}}
  <header class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="{{ url('/') }}" class="font-bold">Otopedia</a>
      <nav class="flex gap-4 text-sm">
        <a href="{{ route('brands.index') }}">Brands</a>
        <a href="{{ route('news.index') }}">News</a>
        <a href="{{ route('compare.index') }}">Compare</a>
      </nav>
    </div>
  </header>

  {{-- Konten halaman --}}
  <main class="max-w-6xl mx-auto px-4 py-6">
    @yield('content')
  </main>

  {{-- Footer --}}
  <footer class="border-t bg-white">
    <div class="max-w-6xl mx-auto px-4 py-4 text-sm text-gray-500">
      &copy; {{ date('Y') }} Otopedia
    </div>
  </footer>
</body>
</html>
