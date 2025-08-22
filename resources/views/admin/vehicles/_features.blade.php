{{-- Checkbox fitur per kelompok --}}
@php
  $grouped = $features->groupBy('group_name');
  $selected = isset($vehicle) ? $vehicle->features->pluck('id')->all() : [];
@endphp

@foreach($grouped as $group => $items)
  <div class="mb-4">
    <h4 class="font-semibold">{{ $group ?? 'General' }}</h4>
    <div class="grid md:grid-cols-3 gap-2">
      @foreach($items as $f)
        <label class="inline-flex items-center gap-2 p-2 border rounded">
          <input type="checkbox" name="feature_ids[]"
                 value="{{ $f->id }}"
                 {{ in_array($f->id, $selected, true) ? 'checked' : '' }}>
          <span>{{ $f->name }}</span>
        </label>
      @endforeach
    </div>
  </div>
@endforeach
