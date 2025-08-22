@extends('layouts.admin')

@section('content')
  <h1 class="mb-4">Dashboard</h1>

  {{-- Kartu ringkasan --}}
  <div class="grid md:grid-cols-4 gap-4">
    <div class="p-4 bg-white shadow rounded">Brands: <strong>{{ $stats['brands'] }}</strong></div>
    <div class="p-4 bg-white shadow rounded">Vehicles: <strong>{{ $stats['vehicles'] }}</strong></div>
    <div class="p-4 bg-white shadow rounded">Features: <strong>{{ $stats['features'] }}</strong></div>
    <div class="p-4 bg-white shadow rounded">Published News: <strong>{{ $stats['news'] }}</strong></div>
  </div>

  {{-- Aktivitas terbaru --}}
  <h2 class="mt-8 mb-2 font-semibold">Aktivitas Terbaru</h2>
  <div class="bg-white shadow rounded p-0 overflow-hidden">
      <table class="w-full text-sm">
          <thead class="bg-gray-100">
              <tr>
                  <th class="text-left p-2">Waktu</th>
                  <th class="text-left p-2">User</th>
                  <th class="text-left p-2">Aksi</th>
                  <th class="text-left p-2">Objek</th>
                  <th class="text-left p-2">Deskripsi</th>
              </tr>
          </thead>
          <tbody>
              @foreach($recentActivities as $log)
                <tr class="border-t">
                    <td class="p-2">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                    <td class="p-2">{{ optional($log->user)->name ?? '-' }}</td>
                    <td class="p-2">{{ $log->action }}</td>
                    <td class="p-2">
                        @if($log->subject_type && $log->subject_id)
                            {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="p-2">{{ $log->description }}</td>
                </tr>
              @endforeach
          </tbody>
      </table>
  </div>
@endsection
