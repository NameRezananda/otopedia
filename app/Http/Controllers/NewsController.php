<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Support\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $q = request('q');
        $news = News::query()
            ->when($q, fn($qr) => $qr->where('title','like',"%{$q}%"))
            ->latest('published_at')->latest()->paginate(20)->withQueryString();

        return view('admin.news.index', compact('news','q'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => ['required','string','max:200'],
            'excerpt'      => ['nullable','string','max:300'],
            'content'      => ['required','string'],
            'cover'        => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'is_published' => ['sometimes','boolean'],
            'published_at' => ['nullable','date'],
        ]);

        $payload = $data;
        $payload['slug'] = Str::slug($data['title']);
        if ($request->hasFile('cover')) {
            $payload['cover_path'] = $request->file('cover')->store('news','public');
        }
        if (!empty($payload['is_published']) && empty($payload['published_at'])) {
            $payload['published_at'] = now();
        }

        $post = News::create($payload);
        $this->logAction($request,'create',$post,"Create news: {$post->title}");

        return redirect()->route('admin.news.index')->with('success','News created');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', ['post' => $news]);
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title'        => ['required','string','max:200'],
            'excerpt'      => ['nullable','string','max:300'],
            'content'      => ['required','string'],
            'cover'        => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'is_published' => ['sometimes','boolean'],
            'published_at' => ['nullable','date'],
        ]);

        $payload = $data;
        if ($news->title !== $data['title']) {
            $payload['slug'] = Str::slug($data['title']);
        }
        if ($request->hasFile('cover')) {
            $payload['cover_path'] = $request->file('cover')->store('news','public');
        }
        if (!empty($payload['is_published']) && empty($payload['published_at'])) {
            $payload['published_at'] = now();
        }
        if (empty($payload['is_published'])) {
            // jika unpublish
            $payload['is_published'] = false;
        }

        $news->update($payload);
        $this->logAction($request,'update',$news,"Update news: {$news->title}");

        return redirect()->route('admin.news.index')->with('success','News updated');
    }

    public function destroy(Request $request, News $news)
    {
        $title = $news->title;
        $news->delete();
        $this->logAction($request,'delete',null,"Delete news: {$title}");

        return back()->with('success','News deleted');
    }
}
