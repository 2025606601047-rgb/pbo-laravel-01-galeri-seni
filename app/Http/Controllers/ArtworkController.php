<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Artwork;
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    private function rules(): array
    {
        return [
            'artist_id' => 'required|exists:artists,id',
            'title' => 'required|string|max:150',
            'type' => 'required|in:painting,sculpture',
            'year' => 'required|integer|min:1400|max:' . date('Y'),
            'starting_price' => 'required|numeric|min:1',
            'width_cm' => 'required_if:type,painting|nullable|numeric|min:1',
            'height_cm' => 'required_if:type,painting|nullable|numeric|min:1',
            'medium' => 'required_if:type,painting|nullable|string|max:80',
            'weight_kg' => 'required_if:type,sculpture|nullable|numeric|min:0.1',
            'material' => 'required_if:type,sculpture|nullable|string|max:80',
            'description' => 'nullable|string',
        ];
    }

    public function index(Request $request)
    {
        $artworks = Artwork::with('artist')
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%$s%"))
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->status, fn ($q, $t) => $q->where('status', $t))
            ->when($request->artist_id, fn ($q, $a) => $q->where('artist_id', $a))
            ->latest()->paginate(10)->withQueryString();

        return view('artworks.index', ['artworks' => $artworks, 'artists' => Artist::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('artworks.form', ['artwork' => new Artwork(['type' => 'painting']), 'artists' => Artist::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Artwork::create($request->validate($this->rules()));

        return redirect()->route('artworks.index')->with('ok', 'Karya seni ditambahkan.');
    }

    public function edit(Artwork $artwork)
    {
        return view('artworks.form', ['artwork' => $artwork, 'artists' => Artist::orderBy('name')->get()]);
    }

    public function update(Request $request, Artwork $artwork)
    {
        $artwork->update($request->validate($this->rules()));

        return redirect()->route('artworks.index')->with('ok', 'Karya seni diperbarui.');
    }

    public function destroy(Artwork $artwork)
    {
        $artwork->delete();

        return redirect()->route('artworks.index')->with('ok', 'Karya seni dihapus.');
    }
}
