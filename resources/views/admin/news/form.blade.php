@csrf
<div class="grid md:grid-cols-2 gap-4">
  <div class="md:col-span-2">
    <label class="block text-sm mb-1">Title</label>
    <input name="title" value="{{ old('title', $post->title ?? '') }}" class="w-full border rounded px-3 py-2" required>
  </div>
  <div class="md:col-span-2">
    <label class="block text-sm mb-1">Excerpt (max 300)</label>
    <textarea name="excerpt" rows="2" class="w-full border rounded px-3 py-2">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
  </div>
  <div class="md:col-span-2">
    <label class="block text-sm mb-1">Content (HTML/Markdown)</label>
    <textarea name="content" rows="8" class="w-full border rounded px-3 py-2" required>{{ old('content', $post->content ?? '') }}</textarea>
  </div>
  <div>
    <label class="block text-sm mb-1">Cover</label>
    <input type="file" name="cover" accept="image/*" class="w-full border rounded px-3 py-2">
    @if(isset($post) && $post->cover_path)
      <img src="{{ asset('storage/'.$post->cover_path) }}" class="h-16 mt-2">
    @endif
  </div>
  <div>
    <label class="block text-sm mb-1">Published At</label>
    <input type="datetime-local" name="published_at"
      value="{{ old('published_at', isset($post->published_at)?$post->published_at->format('Y-m-d\TH:i'):'') }}"
      class="w-full border rounded px-3 py-2">
  </div>
  <div class="flex items-center gap-2">
    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $post->is_published ?? false) ? 'checked':'' }}>
    <label>Published</label>
  </div>
</div>
<div class="mt-4">
  <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
  <a href="{{ route('admin.news.index') }}" class="px-3 py-2 border rounded">Cancel</a>
</div>
