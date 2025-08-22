<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\News;
use App\Models\Vehicle;

class HomeController extends Controller
{
    // Halaman utama
    public function index()
    {
        // Ambil beberapa brand & kendaraan terbaru untuk highlight
        $brands = Brand::where('is_active', true)->orderBy('name')->take(12)->get();
        $latestVehicles = Vehicle::where('is_active', true)->latest()->take(8)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(6)->get();

        return view('public.home', compact('brands','latestVehicles','latestNews'));
    }

    public function brands()
    {
        $brands = Brand::where('is_active', true)->orderBy('name')->paginate(24);
        return view('public.brands.index', compact('brands'));
    }

    public function brandShow(string $slug)
    {
        $brand = Brand::where('slug',$slug)->firstOrFail();
        $vehicles = $brand->vehicles()->where('is_active',true)->paginate(12);
        return view('public.brands.show', compact('brand','vehicles'));
    }

    public function vehicleShow(string $slug)
    {
        $vehicle = Vehicle::where('slug',$slug)->with('brand','features','category','bodyType')->firstOrFail();
        return view('public.vehicles.show', compact('vehicle'));
    }

    public function newsIndex()
    {
        $news = News::where('is_published',true)->latest('published_at')->paginate(10);
        return view('public.news.index', compact('news'));
    }

    public function newsShow(string $slug)
    {
        $post = News::where('slug',$slug)->where('is_published',true)->firstOrFail();
        return view('public.news.show', compact('post'));
    }
}
