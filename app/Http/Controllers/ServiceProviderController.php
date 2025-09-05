<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ServiceProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categoryId = $request->query('category');

        $categories = Cache::remember('spd.categories', 600, function () {
            return Category::query()->orderBy('name')->get(['id', 'name']);
        });

        $serviceProviders = ServiceProvider::query()
            ->with('category')
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->orderBy('name')
            ->paginate(6)
            ->appends(['category' => $categoryId]);

        return view('service-providers.index', compact('categories', 'serviceProviders', 'categoryId'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceProvider $serviceProvider)
    {
        $serviceProvider->load('category');
        return view('service-providers.show', compact('serviceProvider'));
    }
}
