{{-- resources/views/public/home.blade.php --}}
{{-- Halaman Home sisi publik --}}
@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
  {{-- Hero sederhana --}}
  <section class="mb-8">
    <h1 class="text-2xl font-semibold mb-2">Selamat datang di Otopedia</h1>
    <p class="text-gray-600">Jelajahi brand, spesifikasi kendaraan, komparasi, dan berita otomotif terbaru.</p>
  </section>

  {{-- Grid brand --}}
  <section class="mb-10">
    <div class="flex items-center justify-between mb-3">
      <h2 class="text-xl font-semibold">Brand Populer</h2>
      <a href="{{ route('brands.index') }}" class="text-sm text-blue-600">Lihat semua</a>
    </div>

    {{-- $brands dipersiapkan di HomeController@index --}}
    @if(($brands ?? null) && $brands->count())
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        @foreach($brands as $b)
          <a href="{{ route('brands.show', $b->slug) }}" class="p-3 bg-white border rounded hover:shadow">
            {{-- Logo brand jika ada --}}
            @if($b->logo_path)
              <img src="{{ asset('storage/'.$b->logo_path) }}" alt="{{ $b->name }}" class="h-10 mx-auto mb-2 object-contain">
            @endif
            <div class="text-center text-sm">{{ $b->name }}</div>
          </a>
        @endforeach
      </div>
    @else
      <div class="text-sm text-gray-500">Belum ada brand.</div>
    @endif
  </section>

  {{-- Kendaraan terbaru --}}
  <section class="mb-10">
    <h2 class="text-xl font-semibold mb-3">Kendaraan Terbaru</h2>
    @if(($latestVehicles ?? null) && $latestVehicles->count())
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($latestVehicles as $v)
          <a href="{{ route('vehicles.show', $v->slug) }}" class="block bg-white border rounded overflow-hidden hover:shadow">
            @if($v->thumbnail_path)
              <img src="{{ asset('storage/'.$v->thumbnail_path) }}" alt="{{ $v->name }}" class="w-full h-36 object-cover">
            @endif
            <div class="p-3">
              <div class="text-sm text-gray-500">{{ $v->brand->name ?? '' }}</div>
              <div class="font-semibold">{{ $v->name }}</div>
              @if($v->engine_cc)
                <div class="text-xs text-gray-500 mt-1">{{ $v->engine_cc }} cc • {{ $v->transmission ?? '-' }}</div>
              @endif
            </div>
          </a>
        @endforeach
      </div>
    @else
      <div class="text-sm text-gray-500">Belum ada data kendaraan.</div>
    @endif
  </section>

  {{-- News --}}
  <section>
    <div class="flex items-center justify-between mb-3">
      <h2 class="text-xl font-semibold">Berita Terbaru</h2>
      <a href="{{ route('news.index') }}" class="text-sm text-blue-600">Lihat semua</a>
    </div>
    @if(($latestNews ?? null) && $latestNews->count())
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($latestNews as $n)
          <a href="{{ route('news.show', $n->slug) }}" class="block bg-white border rounded overflow-hidden hover:shadow">
            @if($n->cover_path)
              <img src="{{ asset('storage/'.$n->cover_path) }}" alt="{{ $n->title }}" class="w-full h-32 object-cover">
            @endif
            <div class="p-3">
              <div class="font-semibold">{{ $n->title }}</div>
              <div class="text-xs text-gray-500 mt-1">
                {{ optional($n->published_at)->format('d M Y') }}
              </div>
              @if($n->excerpt)
                <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $n->excerpt }}</p>
              @endif
            </div>
          </a>
        @endforeach
      </div>
    @else
      <div class="text-sm text-gray-500">Belum ada berita.</div>
    @endif
  </section>
@endsection
