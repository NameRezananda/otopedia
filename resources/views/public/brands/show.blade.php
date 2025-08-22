@extends('layouts.public')
@section('title', $brand->name)

@section('content')
  <div class="flex items-center gap-3 mb-4">
    @if($brand->logo_path)
      <img src="{{ asset('storage/'.$brand->logo_path) }}" class="h-10">
    @endif
    <h1 class="text-2xl font-semibold">{{ $brand->name }}</h1>
    <span class="text-sm text-gray-500">({{ $brand->country ?? '-' }})</span>
  </div>

  <h2 class="text-lg font-semibold mb-2">Kendaraan</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($vehicles as $v)
      <a href="{{ route('vehicles.show',$v->slug) }}" class="bg-white border rounded overflow-hidden hover:shadow">
        @if($v->thumbnail_path)
          <img src="{{ asset('storage/'.$v->thumbnail_path) }}" class="w-full h-36 object-cover">
        @endif
        <div class="p-3 font-semibold">{{ $v->name }}</div>
      </a>
    @endforeach
  </div>

  <div class="mt-4">{{ $vehicles->links() }}</div>
@endsection
