<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function welcome()
    {
        $homeCategories = collect();
        $topServices = collect();
        $quickServices = collect();

        try {
            $homeCategories = Category::homeConstruction()->orderBy('name')->get();

            // Top 10 construction services (ordered). Try to resolve by slug first, then by name.
            $topSlugs = [
                'plumbing', 'electrical', 'carpentry', 'masonry', 'painting',
                'welding', 'tiling', 'roofing', 'air-conditioning', 'cleaning',
            ];

            foreach ($topSlugs as $slug) {
                $cat = Category::where('slug', $slug)->first();
                if (!$cat) {
                    $name = str_replace('-', ' ', $slug);
                    $cat = Category::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
                }
                if ($cat) {
                    $topServices->push($cat);
                }
            }

            foreach ($homeCategories as $category) {
                $quickServices->push((object) [
                    'slug' => $category->slug,
                    'name' => $category->name,
                    'iconClass' => $category->iconClass(),
                ]);

                if ($quickServices->count() >= 10) {
                    break;
                }
            }
        } catch (QueryException $exception) {
            // Keep the public landing page usable even when the database is unavailable.
            $homeCategories = collect();
            $topServices = collect();
        }

        if ($quickServices->isEmpty()) {
            $fallbackSlugs = [
                ['slug' => 'plumbing', 'name' => __('messages.plumbing'), 'iconClass' => 'fas fa-wrench'],
                ['slug' => 'electrical', 'name' => __('messages.electrical'), 'iconClass' => 'fas fa-bolt'],
                ['slug' => 'air-conditioning', 'name' => __('messages.air_conditioning'), 'iconClass' => 'fas fa-snowflake'],
                ['slug' => 'carpentry', 'name' => __('messages.carpentry'), 'iconClass' => 'fas fa-hammer'],
                ['slug' => 'painting', 'name' => __('messages.painting'), 'iconClass' => 'fas fa-paint-roller'],
                ['slug' => 'masonry', 'name' => __('messages.masonry'), 'iconClass' => 'fas fa-hard-hat'],
                ['slug' => 'solar-energy', 'name' => __('messages.solar_energy'), 'iconClass' => 'fas fa-sun'],
                ['slug' => 'security-systems', 'name' => __('messages.security_systems'), 'iconClass' => 'fas fa-shield-alt'],
                ['slug' => 'welding', 'name' => __('messages.welding'), 'iconClass' => 'fas fa-gavel'],
                ['slug' => 'roofing', 'name' => __('messages.roofing'), 'iconClass' => 'fas fa-warehouse'],
            ];

            $quickServices = collect($fallbackSlugs)->map(fn ($service) => (object) $service);
        }

        return view('welcome', compact('homeCategories', 'topServices', 'quickServices'));
    }

    /**
     * Public technician browse (from welcome / marketing).
     * Logged-in clients are sent to the client dashboard browse instead.
     */
    public function browseTechnicians(Request $request)
    {
        if (Auth::check() && Auth::user()->isClient()) {
            return redirect()->route('client.technicians', $request->query());
        }

        $categories = collect();
        $technicians = new LengthAwarePaginator([], 0, 12, $request->page ?: 1);
        $cities = collect();
        $activeCategory = null;

        try {
            $categories = Category::homeConstruction()->orderBy('name')->get();
            $query = $this->technicianQuery($request);
            $technicians = $query->paginate(12);
            $cities = User::where('role', 'technician')->whereNotNull('city')->distinct()->pluck('city');

            if ($request->category) {
                $activeCategory = Category::where('slug', $request->category)->first();
            }
        } catch (QueryException $exception) {
            $categories = collect();
            $technicians = new LengthAwarePaginator([], 0, 12, $request->page ?: 1);
            $cities = collect();

            if ($request->category) {
                $activeCategory = (object) [
                    'name' => ucwords(str_replace('-', ' ', $request->category)),
                    'description' => '',
                ];
            }
        }

        return view('public.technicians', compact('technicians', 'categories', 'cities', 'activeCategory'));
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isTechnician()) {
            return redirect()->route('technician.dashboard');
        }

        return redirect()->route('client.dashboard');
    }

    protected function technicianQuery(Request $request)
    {
        $query = User::where('role', 'technician')
            ->where('is_verified', true)
            ->where('is_suspended', false)
            ->where('is_blocked', false)
            ->with('services.category', 'reviewsReceived');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('skills', 'like', "%{$request->search}%");
            });
        }

        if ($request->city) {
            $query->where('city', $request->city);
        }

        if ($request->category) {
            $query->whereHas('services.category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->min_rating) {
            $query->withAvg('reviewsReceived', 'rating')
                ->having('reviews_received_avg_rating', '>=', $request->min_rating);
        }

        // Prefer technicians with higher average ratings first
        $query->withAvg('reviewsReceived', 'rating')
              ->orderByDesc('reviews_received_avg_rating');

        return $query;
    }
}
