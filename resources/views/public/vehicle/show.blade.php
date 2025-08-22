@extends('layouts.public')
@section('title', $vehicle->brand->name.' '.$vehicle->name)

@section('content')
  <div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-1">
      @if($vehicle->thumbnail_path)
        <img src="{{ asset('storage/'.$vehicle->thumbnail_path) }}" class="w-full rounded border">
      @endif
    </div>
    <div class="md:col-span-2">
      <h1 class="text-2xl font-semibold">{{ $vehicle->brand->name }} {{ $vehicle->name }}</h1>
      <div class="text-sm text-gray-600 mb-4">
        {{ $vehicle->category->name ?? '-' }} • {{ $vehicle->bodyType->name ?? '-' }}
      </div>

      <div class="grid md:grid-cols-2 gap-4">
        <div class="bg-white border rounded p-3">
          <h3 class="font-semibold mb-2">Spesifikasi</h3>
          <dl class="text-sm grid grid-cols-2 gap-2">
            <dt>Engine</dt><dd>{{ $vehicle->engine_cc ? $vehicle->engine_cc.' cc' : '-' }}</dd>
            <dt>Power</dt><dd>{{ $vehicle->horsepower ? $vehicle->horsepower.' hp' : '-' }}</dd>
            <dt>Torque</dt><dd>{{ $vehicle->torque_nm ? $vehicle->torque_nm.' Nm' : '-' }}</dd>
            <dt>Transmission</dt><dd>{{ $vehicle->transmission ?? '-' }}</dd>
            <dt>Drivetrain</dt><dd>{{ $vehicle->drivetrain ?? '-' }}</dd>
            <dt>Fuel</dt><dd>{{ $vehicle->fuel_type ?? '-' }}</dd>
            <dt>Seats</dt><dd>{{ $vehicle->seats ?? '-' }}</dd>
          </dl>
        </div>
        <div class="bg-white border rounded p-3">
          <h3 class="font-semibold mb-2">Dimensi (mm)</h3>
          <dl class="text-sm grid grid-cols-2 gap-2">
            <dt>Panjang</dt><dd>{{ $vehicle->dimensions_mm['length'] ?? '-' }}</dd>
            <dt>Lebar</dt><dd>{{ $vehicle->dimensions_mm['width'] ?? '-' }}</dd>
            <dt>Tinggi</dt><dd>{{ $vehicle->dimensions_mm['height'] ?? '-' }}</dd>
            <dt>Wheelbase</dt><dd>{{ $vehicle->dimensions_mm['wheelbase'] ?? '-' }}</dd>
          </dl>
        </div>
      </div>

      <div class="bg-white border rounded p-3 mt-4">
        <h3 class="font-semibold mb-2">Fitur</h3>
        <ul class="text-sm grid md:grid-cols-2 gap-1">
          @forelse($vehicle->features as $f)
            <li>✓ {{ $f->name }}</li>
          @empty
            <li class="text-gray-500">Belum ada fitur.</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>
@endsection
