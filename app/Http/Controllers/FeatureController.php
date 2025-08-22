<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use App\Support\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FeatureController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $q = request('q');
        $features = Feature::query()
            ->when($q, fn($qr) => $qr->where('name','like',"%{$q}%"))
            ->orderBy('group_name')->orderBy('name')
            ->paginate(20)->withQueryString();

        return view('admin.features.index', compact('features','q'));
    }

    public function create()
    {
        return view('admin.features.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => ['required','string','max:100','unique:features,name'],
            'group_name' => ['nullable','string','max:100'],
        ]);
        $data['slug'] = Str::slug($data['name']);

        $feature = Feature::create($data);
        $this->logAction($request,'create',$feature,"Create feature: {$feature->name}");

        return redirect()->route('admin.features.index')->with('success','Feature created');
    }

    public function edit(Feature $feature)
    {
        return view('admin.features.edit', compact('feature'));
    }

    public function update(Request $request, Feature $feature)
    {
        $data = $request->validate([
            'name'       => ['required','string','max:100','unique:features,name,'.$feature->id],
            'group_name' => ['nullable','string','max:100'],
        ]);
        if ($feature->name !== $data['name']) {
            $data['slug'] = Str::slug($data['name']);
        }

        $feature->update($data);
        $this->logAction($request,'update',$feature,"Update feature: {$feature->name}");

        return redirect()->route('admin.features.index')->with('success','Feature updated');
    }

    public function destroy(Request $request, Feature $feature)
    {
        $name = $feature->name;
        $feature->delete();
        $this->logAction($request,'delete',null,"Delete feature: {$name}");

        return back()->with('success','Feature deleted');
    }
}
