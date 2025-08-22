@extends('layouts.admin')
@section('page_title','News')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex gap-2">
      <input name="q" value="{{ $q }}" placeholder="Cari judul..." class="border rounded px-3 py-2">
      <button class="px-3 py-2 border rounded">Cari</button>
    </form>
    <a href="{{ route('admin.news.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">+ New</a>
  </div>

  <div class="bg-white border rounded overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2 text-left">Cover</th>
          <th class="p-2 text-left">Title</th>
          <th class="p-2 text-left">Published</th>
          <th class="p-2"></th>
        </tr>
      </thead>
      <tbody>
      @foreach($news as $n)
        <tr class="border-t">
          <td class="p-2">
            @if($n->cover_path)
              <img src="{{ asset('storage/'.$n->cover_path) }}" class="h-8 object-cover">
            @endif
          </td>
          <td class="p-2">{{ $n->title }}</td>
          <td class="p-2">{{ $n->is_published ? optional($n->published_at)->format('Y-m-d H:i') : '-' }}</td>
          <td class="p-2 text-right">
            <a href="{{ route('admin.news.edit',$n) }}" class="px-2 py-1 border rounded">Edit</a>
            <form action="{{ route('admin.news.destroy',$n) }}" method="POST" class="inline" onsubmit="return confirm('Hapus news?')">
              @csrf @method('DELETE')
              <button class="px-2 py-1 border rounded text-red-600">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $news->links() }}</div>
@endsection
