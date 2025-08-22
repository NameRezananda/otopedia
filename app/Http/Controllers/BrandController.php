<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Support\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $q = request('q');
        $brands = Brand::query()
            ->when($q, fn($qr) => $qr->where('name','like',"%{$q}%"))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.brands.index', compact('brands','q'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        // Validasi + dukung upload logo
        $data = $request->validate([
            'name'      => ['required','string','max:100','unique:brands,name'],
            'country'   => ['nullable','string','max:100'],
            'is_active' => ['sometimes','boolean'],
            'logo'      => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'], // 2MB
        ]);
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos','public');
        }

        $brand = Brand::create($data);
        $this->logAction($request,'create',$brand,"Create brand: {$brand->name}");

        return redirect()->route('admin.brands.index')->with('success','Brand created');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $request->validate([
            'name'      => ['required','string','max:100','unique:brands,name,'.$brand->id],
            'country'   => ['nullable','string','max:100'],
            'is_active' => ['sometimes','boolean'],
            'logo'      => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'],
        ]);

        if ($brand->name !== $data['name']) {
            $data['slug'] = Str::slug($data['name']);
        }
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos','public');
        }

        $brand->update($data);
        $this->logAction($request,'update',$brand,"Update brand: {$brand->name}");

        return redirect()->route('admin.brands.index')->with('success','Brand updated');
    }

    public function destroy(Request $request, Brand $brand)
    {
        $name = $brand->name;
        $brand->delete();
        $this->logAction($request,'delete',null,"Delete brand: {$name}");

        return back()->with('success','Brand deleted');
    }
}
