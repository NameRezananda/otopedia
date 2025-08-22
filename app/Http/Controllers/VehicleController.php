<?php

namespace App\Http\Controllers;

use App\Models\{Vehicle, Brand, VehicleCategory, BodyType, Feature};
use App\Support\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $q = request('q');
        $vehicles = Vehicle::with('brand')
            ->when($q, fn($qr) => $qr->where(fn($w)=>$w
                ->where('name','like',"%{$q}%")
                ->orWhere('slug','like',"%{$q}%")
                ->orWhereHas('brand', fn($b)=>$b->where('name','like',"%{$q}%"))
            ))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.vehicles.index', compact('vehicles','q'));
    }

    public function create()
    {
        return view('admin.vehicles.create', [
            'brands'     => Brand::orderBy('name')->get(),
            'categories' => VehicleCategory::orderBy('name')->get(),
            'bodies'     => BodyType::orderBy('name')->get(),
            'features'   => Feature::orderBy('group_name')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        // Validasi field utama + file thumbnail + fitur checklist
        $data = $request->validate([
            'brand_id'     => ['required','exists:brands,id'],
            'category_id'  => ['nullable','exists:vehicle_categories,id'],
            'body_type_id' => ['nullable','exists:body_types,id'],
            'name'         => ['required','string','max:150'],
            'year_start'   => ['nullable','integer','digits:4'],
            'year_end'     => ['nullable','integer','digits:4'],
            'price_min'    => ['nullable','integer','min:0'],
            'price_max'    => ['nullable','integer','min:0'],
            'engine_cc'    => ['nullable','integer','min:0'],
            'engine_cylinders' => ['nullable','integer','min:0'],
            'horsepower'   => ['nullable','integer','min:0'],
            'torque_nm'    => ['nullable','integer','min:0'],
            'transmission' => ['nullable','string','max:50'],
            'drivetrain'   => ['nullable','string','max:20'],
            'fuel_type'    => ['nullable','string','max:20'],
            'seats'        => ['nullable','integer','min:1','max:20'],
            // dimensi per kolom input
            'length_mm'    => ['nullable','integer','min:0'],
            'width_mm'     => ['nullable','integer','min:0'],
            'height_mm'    => ['nullable','integer','min:0'],
            'wheelbase_mm' => ['nullable','integer','min:0'],
            'weight_kg'    => ['nullable','integer','min:0'],
            'thumbnail'    => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'is_active'    => ['sometimes','boolean'],
            'feature_ids'  => ['array'],
            'feature_ids.*'=> ['integer','exists:features,id'],
        ]);

        $payload = $data;
        $payload['slug'] = Str::slug($payload['name']);
        $payload['dimensions_mm'] = [
            'length'   => $data['length_mm']    ?? null,
            'width'    => $data['width_mm']     ?? null,
            'height'   => $data['height_mm']    ?? null,
            'wheelbase'=> $data['wheelbase_mm'] ?? null,
        ];
        if ($request->hasFile('thumbnail')) {
            $payload['thumbnail_path'] = $request->file('thumbnail')->store('vehicles','public');
        }

        $vehicle = Vehicle::create($payload);
        $vehicle->features()->sync($data['feature_ids'] ?? []);

        $this->logAction($request,'create',$vehicle,"Create vehicle: {$vehicle->name}");

        return redirect()->route('admin.vehicles.index')->with('success','Vehicle created');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', [
            'vehicle'    => $vehicle->load('features'),
            'brands'     => Brand::orderBy('name')->get(),
            'categories' => VehicleCategory::orderBy('name')->get(),
            'bodies'     => BodyType::orderBy('name')->get(),
            'features'   => Feature::orderBy('group_name')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'brand_id'     => ['required','exists:brands,id'],
            'category_id'  => ['nullable','exists:vehicle_categories,id'],
            'body_type_id' => ['nullable','exists:body_types,id'],
            'name'         => ['required','string','max:150'],
            'year_start'   => ['nullable','integer','digits:4'],
            'year_end'     => ['nullable','integer','digits:4'],
            'price_min'    => ['nullable','integer','min:0'],
            'price_max'    => ['nullable','integer','min:0'],
            'engine_cc'    => ['nullable','integer','min:0'],
            'engine_cylinders' => ['nullable','integer','min:0'],
            'horsepower'   => ['nullable','integer','min:0'],
            'torque_nm'    => ['nullable','integer','min:0'],
            'transmission' => ['nullable','string','max:50'],
            'drivetrain'   => ['nullable','string','max:20'],
            'fuel_type'    => ['nullable','string','max:20'],
            'seats'        => ['nullable','integer','min:1','max:20'],
            'length_mm'    => ['nullable','integer','min:0'],
            'width_mm'     => ['nullable','integer','min:0'],
            'height_mm'    => ['nullable','integer','min:0'],
            'wheelbase_mm' => ['nullable','integer','min:0'],
            'weight_kg'    => ['nullable','integer','min:0'],
            'thumbnail'    => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'is_active'    => ['sometimes','boolean'],
            'feature_ids'  => ['array'],
            'feature_ids.*'=> ['integer','exists:features,id'],
        ]);

        $payload = $data;
        if ($vehicle->name !== $data['name']) {
            $payload['slug'] = Str::slug($data['name']);
        }
        $payload['dimensions_mm'] = [
            'length'   => $data['length_mm']    ?? null,
            'width'    => $data['width_mm']     ?? null,
            'height'   => $data['height_mm']    ?? null,
            'wheelbase'=> $data['wheelbase_mm'] ?? null,
        ];
        if ($request->hasFile('thumbnail')) {
            $payload['thumbnail_path'] = $request->file('thumbnail')->store('vehicles','public');
        }

        $vehicle->update($payload);
        $vehicle->features()->sync($data['feature_ids'] ?? []);

        $this->logAction($request,'update',$vehicle,"Update vehicle: {$vehicle->name}");

        return redirect()->route('admin.vehicles.index')->with('success','Vehicle updated');
    }

    public function destroy(Request $request, Vehicle $vehicle)
    {
        $name = $vehicle->name;
        $vehicle->delete();
        $this->logAction($request,'delete',null,"Delete vehicle: {$name}");

        return back()->with('success','Vehicle deleted');
    }
}
