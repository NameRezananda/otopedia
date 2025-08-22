{{-- Partial form Brand --}}
@csrf
<div class="grid md:grid-cols-2 gap-4">
  <div>
    <label class="block text-sm mb-1">Name</label>
    <input name="name" value="{{ old('name', $brand->name ?? '') }}" class="w-full border rounded px-3 py-2" required>
    @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Country</label>
    <input name="country" value="{{ old('country', $brand->country ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm mb-1">Logo</label>
    <input type="file" name="logo" accept="image/*" class="w-full border rounded px-3 py-2">
    @if(isset($brand) && $brand->logo_path)
      <img src="{{ asset('storage/'.$brand->logo_path) }}" class="h-10 mt-2">
    @endif
  </div>
  <div class="flex items-center gap-2">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active ?? true) ? 'checked':'' }}>
    <label>Active</label>
  </div>
</div>
<div class="mt-4">
  <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
  <a href="{{ route('admin.brands.index') }}" class="px-3 py-2 border rounded">Cancel</a>
</div>
