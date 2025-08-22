@extends('layouts.admin')
@section('page_title','Brands')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex gap-2">
      <input name="q" value="{{ $q }}" placeholder="Cari brand..." class="border rounded px-3 py-2">
      <button class="px-3 py-2 border rounded">Cari</button>
    </form>
    <a href="{{ route('admin.brands.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">+ New</a>
  </div>

  <div class="bg-white border rounded overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2 text-left">Logo</th>
          <th class="p-2 text-left">Name</th>
          <th class="p-2 text-left">Country</th>
          <th class="p-2 text-left">Active</th>
          <th class="p-2"></th>
        </tr>
      </thead>
      <tbody>
      @foreach($brands as $b)
        <tr class="border-t">
          <td class="p-2">
            @if($b->logo_path)
              <img src="{{ asset('storage/'.$b->logo_path) }}" class="h-8 object-contain">
            @endif
          </td>
          <td class="p-2">{{ $b->name }}</td>
          <td class="p-2">{{ $b->country }}</td>
          <td class="p-2">{{ $b->is_active ? 'Yes' : 'No' }}</td>
          <td class="p-2 text-right">
            <a href="{{ route('admin.brands.edit',$b) }}" class="px-2 py-1 border rounded">Edit</a>
            <form action="{{ route('admin.brands.destroy',$b) }}" method="POST" class="inline" onsubmit="return confirm('Hapus brand?')">
              @csrf @method('DELETE')
              <button class="px-2 py-1 border rounded text-red-600">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $brands->links() }}</div>
@endsection
