<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'venue' => 'required|string|max:150',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'artworks' => 'nullable|array',
            'artworks.*' => 'exists:artworks,id',
        ];
    }

    public function index(Request $request)
    {
        $exhibitions = Exhibition::with('artworks.artist')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->orderByDesc('start_date')->paginate(10)->withQueryString();

        return view('exhibitions.index', compact('exhibitions'));
    }

    public function create()
    {
        return view('exhibitions.form', ['exhibition' => new Exhibition(), 'artworks' => Artwork::orderBy('title')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $exhibition = Exhibition::create(collect($data)->except('artworks')->all());
        $exhibition->artworks()->sync($data['artworks'] ?? []);

        return redirect()->route('exhibitions.index')->with('ok', 'Katalog pameran ditambahkan.');
    }

    public function edit(Exhibition $exhibition)
    {
        return view('exhibitions.form', ['exhibition' => $exhibition, 'artworks' => Artwork::orderBy('title')->get()]);
    }

    public function update(Request $request, Exhibition $exhibition)
    {
        $data = $request->validate($this->rules());
        $exhibition->update(collect($data)->except('artworks')->all());
        $exhibition->artworks()->sync($data['artworks'] ?? []);

        return redirect()->route('exhibitions.index')->with('ok', 'Katalog pameran diperbarui.');
    }

    public function destroy(Exhibition $exhibition)
    {
        $exhibition->delete();

        return redirect()->route('exhibitions.index')->with('ok', 'Katalog pameran dihapus.');
    }
}
