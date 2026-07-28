<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\TechnicianPortfolio;

class PortfolioController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'technician']);
    }

    public function index()
    {
        $items = Auth::user()->portfolios()->latest()->paginate(12);
        return view('technician.portfolio.index', compact('items'));
    }

    public function create()
    {
        return view('technician.portfolio.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'media' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,mp4,mov,quicktime',
            'completion_date' => 'nullable|date',
            'is_visible' => 'nullable|boolean',
        ]);

        $file = $request->file('media');
        $path = $file->store('portfolios', 'public');
        $type = str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image';

        $item = TechnicianPortfolio::create([
            'technician_id' => Auth::id(),
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'media_path' => $path,
            'media_type' => $type,
            'completion_date' => $data['completion_date'] ?? null,
            'is_visible' => $data['is_visible'] ?? true,
        ]);

        return redirect()->route('technician.portfolio.index')->with('success', 'Portfolio item added.');
    }

    public function edit(TechnicianPortfolio $portfolio)
    {
        $this->authorize('update', $portfolio);
        return view('technician.portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, TechnicianPortfolio $portfolio)
    {
        $this->authorize('update', $portfolio);

        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'media' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,gif,mp4,mov,quicktime',
            'completion_date' => 'nullable|date',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('media')) {
            // delete old
            if ($portfolio->media_path) {
                Storage::disk('public')->delete($portfolio->media_path);
            }
            $file = $request->file('media');
            $path = $file->store('portfolios', 'public');
            $portfolio->media_path = $path;
            $portfolio->media_type = str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image';
        }

        $portfolio->title = $data['title'] ?? $portfolio->title;
        $portfolio->description = $data['description'] ?? $portfolio->description;
        $portfolio->completion_date = $data['completion_date'] ?? $portfolio->completion_date;
        $portfolio->is_visible = isset($data['is_visible']) ? (bool)$data['is_visible'] : $portfolio->is_visible;
        $portfolio->save();

        return redirect()->route('technician.portfolio.index')->with('success', 'Portfolio updated.');
    }

    public function destroy(TechnicianPortfolio $portfolio)
    {
        $this->authorize('delete', $portfolio);
        if ($portfolio->media_path) {
            Storage::disk('public')->delete($portfolio->media_path);
        }
        $portfolio->delete();

        return back()->with('success', 'Portfolio item removed.');
    }
}
