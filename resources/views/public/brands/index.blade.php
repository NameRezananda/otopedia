@extends('layouts.public')
@section('title','Brands')

@section('content')
  <h1 class="text-xl font-semibold mb-4">Brands</h1>
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
    @forelse($brands as $b)
      <a href="{{ route('brands.show',$b->slug) }}" class="p-3 bg-white border rounded hover:shadow">
        @if($b->logo_path)
          <img src="{{ asset('storage/'.$b->logo_path) }}" alt="{{ $b->name }}" class="h-10 mx-auto mb-2 object-contain">
        @endif
        <div class="text-center text-sm">{{ $b->name }}</div>
      </a>
    @empty
      <div class="text-gray-500">Belum ada brand.</div>
    @endforelse
  </div>
@endsection
