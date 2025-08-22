@extends('layouts.public')
@section('title','News')

@section('content')
  <h1 class="text-xl font-semibold mb-4">Berita Terbaru</h1>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    @forelse($news as $n)
      <a href="{{ route('news.show',$n->slug) }}" class="bg-white border rounded overflow-hidden hover:shadow">
        @if($n->cover_path)
          <img src="{{ asset('storage/'.$n->cover_path) }}" class="w-full h-32 object-cover">
        @endif
        <div class="p-3">
          <div class="font-semibold">{{ $n->title }}</div>
          <div class="text-xs text-gray-500">{{ optional($n->published_at)->format('d M Y') }}</div>
          @if($n->excerpt)<p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $n->excerpt }}</p>@endif
        </div>
      </a>
    @empty
      <div class="text-gray-500">Belum ada berita.</div>
    @endforelse
  </div>
  <div class="mt-4">{{ $news->links() }}</div>
@endsection
