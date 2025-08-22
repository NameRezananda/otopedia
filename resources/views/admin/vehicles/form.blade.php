@csrf
<div class="grid md:grid-cols-2 gap-4">
  {{-- Pilihan relasi --}}
  <div>
    <label class="block text-sm mb-1">Brand</label>
    <select name="brand_id" class="w-full border rounded px-3 py-2" required>
      <option value="">-- Pilih --</option>
      @foreach($brands as $b)
        <option value="{{ $b->id }}" @selected(old('brand_id', $vehicle->brand_id ?? '') == $b->id)>{{ $b->name }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label class="block text-sm mb-1">Category</label>
    <select name="category_id" class="w-full border rounded px-3 py-2">
      <option value="">-- (optional) --</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected(old('category_id', $vehicle->category_id ?? '') == $c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label class="block text-sm mb-1">Body Type</label>
    <select name="body_type_id" class="w-full border rounded px-3 py-2">
      <option value="">-- (optional) --</option>
      @foreach($bodies as $bt)
        <option value="{{ $bt->id }}" @selected(old('body_type_id', $vehicle->body_type_id ?? '') == $bt->id)>{{ $bt->name }}</option>
      @endforeach
    </select>
  </div>

  {{-- Data utama --}}
  <div class="md:col-span-2">
    <label class="block text-sm mb-1">Name</label>
    <input name="name" value="{{ old('name', $vehicle->name ?? '') }}" class="w-full border rounded px-3 py-2" required>
  </div>

  <div>
    <label class="block text-sm mb-1">Year Start</label>
    <input name="year_start" type="number" value="{{ old('year_start', $vehicle->year_start ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Year End</label>
    <input name="year_end" type="number" value="{{ old('year_end', $vehicle->year_end ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>

  <div>
    <label class="block text-sm mb-1">Price Min</label>
    <input name="price_min" type="number" value="{{ old('price_min', $vehicle->price_min ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Price Max</label>
    <input name="price_max" type="number" value="{{ old('price_max', $vehicle->price_max ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>

  <div>
    <label class="block text-sm mb-1">Engine (cc)</label>
    <input name="engine_cc" type="number" value="{{ old('engine_cc', $vehicle->engine_cc ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Cylinders</label>
    <input name="engine_cylinders" type="number" value="{{ old('engine_cylinders', $vehicle->engine_cylinders ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Horsepower (hp)</label>
    <input name="horsepower" type="number" value="{{ old('horsepower', $vehicle->horsepower ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Torque (Nm)</label>
    <input name="torque_nm" type="number" value="{{ old('torque_nm', $vehicle->torque_nm ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>

  <div>
    <label class="block text-sm mb-1">Transmission</label>
    <input name="transmission" value="{{ old('transmission', $vehicle->transmission ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Drivetrain</label>
    <input name="drivetrain" value="{{ old('drivetrain', $vehicle->drivetrain ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Fuel Type</label>
    <input name="fuel_type" value="{{ old('fuel_type', $vehicle->fuel_type ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Seats</label>
    <input name="seats" type="number" value="{{ old('seats', $vehicle->seats ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>

  {{-- Dimensi --}}
  <div>
    <label class="block text-sm mb-1">Length (mm)</label>
    <input name="length_mm" type="number" value="{{ old('length_mm', $vehicle->dimensions_mm['length'] ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Width (mm)</label>
    <input name="width_mm" type="number" value="{{ old('width_mm', $vehicle->dimensions_mm['width'] ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Height (mm)</label>
    <input name="height_mm" type="number" value="{{ old('height_mm', $vehicle->dimensions_mm['height'] ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Wheelbase (mm)</label>
    <input name="wheelbase_mm" type="number" value="{{ old('wheelbase_mm', $vehicle->dimensions_mm['wheelbase'] ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>

  <div>
    <label class="block text-sm mb-1">Weight (kg)</label>
    <input name="weight_kg" type="number" value="{{ old('weight_kg', $vehicle->weight_kg ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>

  {{-- Upload thumbnail --}}
  <div>
    <label class="block text-sm mb-1">Thumbnail</label>
    <input type="file" name="thumbnail" accept="image/*" class="w-full border rounded px-3 py-2">
    @if(isset($vehicle) && $vehicle->thumbnail_path)
      <img src="{{ asset('storage/'.$vehicle->thumbnail_path) }}" class="h-16 mt-2">
    @endif
  </div>

  {{-- Checklist features --}}
  <div class="md:col-span-2">
    <label class="block text-sm mb-2 font-semibold">Features</label>
    @php
      $selected = collect(old('feature_ids', isset($vehicle) ? $vehicle->features->pluck('id')->all() : []));
      $grouped = $features->groupBy('group_name');
    @endphp
    @foreach($grouped as $group => $items)
      <div class="mb-3">
        <div class="text-sm font-medium mb-1">{{ $group ?? 'General' }}</div>
        <div class="grid md:grid-cols-3 gap-2">
          @foreach($items as $f)
            <label class="flex items-center gap-2 border rounded px-2 py-1">
              <input type="checkbox" name="feature_ids[]" value="{{ $f->id }}" {{ $selected->contains($f->id) ? 'checked':'' }}>
              <span>{{ $f->name }}</span>
            </label>
          @endforeach
        </div>
      </div>
    @endforeach
  </div>

  <div class="flex items-center gap-2">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $vehicle->is_active ?? true) ? 'checked':'' }}>
    <label>Active</label>
  </div>
</div>

<div class="mt-4">
  <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
  <a href="{{ route('admin.vehicles.index') }}" class="px-3 py-2 border rounded">Cancel</a>
</div>
