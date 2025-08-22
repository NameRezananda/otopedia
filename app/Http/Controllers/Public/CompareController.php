<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    // /compare?ids=1,2,3
    public function index(Request $request)
    {
        $ids = collect(explode(',', (string) $request->get('ids','')))
            ->filter()->unique()->take(4)->values(); // batasi 4

        $vehicles = Vehicle::with('features','brand','category','bodyType')
            ->whereIn('id', $ids)->get();

        // Kumpulkan semua fitur yang muncul di kendaraan terpilih
        $allFeatures = $vehicles->flatMap(fn($v) => $v->features)->unique('id')->values();

        // Buat map fitur -> kendaraan yang punya
        $featureMatrix = $allFeatures->mapWithKeys(function($f) use ($vehicles) {
            $has = $vehicles->mapWithKeys(fn($v) => [$v->id => $v->features->contains('id',$f->id)]);
            return [$f->id => ['feature'=>$f,'has'=>$has]];
        });

        return view('public.compare.index', compact('vehicles','featureMatrix','allFeatures'));
    }
}
