@extends('layouts.admin')
@section('page_title','Features')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex gap-2">
      <input name="q" value="{{ $q }}" placeholder="Cari feature..." class="border rounded px-3 py-2">
      <button class="px-3 py-2 border rounded">Cari</button>
    </form>
    <a href="{{ route('admin.features.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">+ New</a>
  </div>

  <div class="bg-white border rounded overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2 text-left">Group</th>
          <th class="p-2 text-left">Name</th>
          <th class="p-2"></th>
        </tr>
      </thead>
      <tbody>
      @foreach($features as $f)
        <tr class="border-t">
          <td class="p-2">{{ $f->group_name ?? '-' }}</td>
          <td class="p-2">{{ $f->name }}</td>
          <td class="p-2 text-right">
            <a href="{{ route('admin.features.edit',$f) }}" class="px-2 py-1 border rounded">Edit</a>
            <form action="{{ route('admin.features.destroy',$f) }}" method="POST" class="inline" onsubmit="return confirm('Hapus feature?')">
              @csrf @method('DELETE')
              <button class="px-2 py-1 border rounded text-red-600">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $features->links() }}</div>
@endsection
