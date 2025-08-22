@extends('layouts.public')

@section('content')
  <h1 class="mb-4">Komparasi Kendaraan</h1>

  {{-- Tabel spesifikasi inti --}}
  <div class="overflow-x-auto bg-white shadow rounded">
    <table class="min-w-[800px] w-full">
      <thead>
        <tr>
          <th class="p-2 text-left">Spesifikasi</th>
          @foreach($vehicles as $v)
            <th class="p-2 text-left">{{ $v->brand->name }} {{ $v->name }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @php
          $rows = [
            'Engine (cc)' => fn($v) => $v->engine_cc,
            'Power (hp)'  => fn($v) => $v->horsepower,
            'Torque (Nm)' => fn($v) => $v->torque_nm,
            'Transmisi'   => fn($v) => $v->transmission,
            'Drivetrain'  => fn($v) => $v->drivetrain,
            'Bahan Bakar' => fn($v) => $v->fuel_type,
            'Kursi'       => fn($v) => $v->seats,
          ];
        @endphp

        @foreach($rows as $label => $getter)
          <tr class="border-t">
            <td class="p-2 font-medium">{{ $label }}</td>
            @foreach($vehicles as $v)
              <td class="p-2">{{ $getter($v) ?? '-' }}</td>
            @endforeach
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  {{-- Checklist fitur --}}
  <h2 class="mt-8 mb-2 font-semibold">Fitur</h2>
  <div class="overflow-x-auto bg-white shadow rounded">
    <table class="min-w-[800px] w-full">
      <thead>
        <tr>
          <th class="p-2 text-left">Fitur</th>
          @foreach($vehicles as $v)
            <th class="p-2 text-left">{{ $v->brand->name }} {{ $v->name }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @foreach($featureMatrix as $row)
          <tr class="border-t">
            <td class="p-2">{{ $row['feature']->name }}</td>
            @foreach($vehicles as $v)
              <td class="p-2">
                {!! $row['has'][$v->id] ? '&#10004;' : '&#10006;' !!}
              </td>
            @endforeach
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
