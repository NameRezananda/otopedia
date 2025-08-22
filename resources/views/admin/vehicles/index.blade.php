@extends('layouts.admin')
@section('page_title','Vehicles')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex gap-2">
      <input name="q" value="{{ $q }}" placeholder="Cari nama/brand..." class="border rounded px-3 py-2">
      <button class="px-3 py-2 border rounded">Cari</button>
    </form>
    <a href="{{ route('admin.vehicles.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">+ New</a>
  </div>

  <div class="bg-white border rounded overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2 text-left">Thumb</th>
          <th class="p-2 text-left">Name</th>
          <th class="p-2 text-left">Brand</th>
          <th class="p-2 text-left">Engine</th>
          <th class="p-2 text-left">Active</th>
          <th class="p-2"></th>
        </tr>
      </thead>
      <tbody>
      @foreach($vehicles as $v)
        <tr class="border-t">
          <td class="p-2">
            @if($v->thumbnail_path)
              <img src="{{ asset('storage/'.$v->thumbnail_path) }}" class="h-8 object-cover">
            @endif
          </td>
          <td class="p-2">{{ $v->name }}</td>
          <td class="p-2">{{ $v->brand->name ?? '' }}</td>
          <td class="p-2">{{ $v->engine_cc ? $v->engine_cc.' cc' : '-' }}</td>
          <td class="p-2">{{ $v->is_active ? 'Yes' : 'No' }}</td>
          <td class="p-2 text-right">
            <a href="{{ route('admin.vehicles.edit',$v) }}" class="px-2 py-1 border rounded">Edit</a>
            <form action="{{ route('admin.vehicles.destroy',$v) }}" method="POST" class="inline" onsubmit="return confirm('Hapus vehicle?')">
              @csrf @method('DELETE')
              <button class="px-2 py-1 border rounded text-red-600">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $vehicles->links() }}</div>
@endsection
