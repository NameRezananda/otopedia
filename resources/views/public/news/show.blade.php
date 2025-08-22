@extends('layouts.public')
@section('title', $post->title)

@section('content')
  <article class="max-w-3xl">
    <h1 class="text-2xl font-semibold mb-1">{{ $post->title }}</h1>
    <div class="text-sm text-gray-500 mb-4">{{ optional($post->published_at)->format('d M Y H:i') }}</div>

    @if($post->cover_path)
      <img src="{{ asset('storage/'.$post->cover_path) }}" class="w-full rounded border mb-4">
    @endif

    {{-- Content boleh HTML --}}
    <div class="prose max-w-none">
      {!! $post->content !!}
    </div>
  </article>
@endsection
