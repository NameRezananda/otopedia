@csrf
<div class="grid md:grid-cols-2 gap-4">
  <div>
    <label class="block text-sm mb-1">Name</label>
    <input name="name" value="{{ old('name', $feature->name ?? '') }}" class="w-full border rounded px-3 py-2" required>
    @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Group (opsional)</label>
    <input name="group_name" value="{{ old('group_name', $feature->group_name ?? '') }}" class="w-full border rounded px-3 py-2">
  </div>
</div>
<div class="mt-4">
  <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
  <a href="{{ route('admin.features.index') }}" class="px-3 py-2 border rounded">Cancel</a>
</div>
