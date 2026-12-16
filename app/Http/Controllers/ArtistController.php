<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'nationality' => 'nullable|string|max:60',
            'birth_year' => 'nullable|integer|min:1400|max:' . date('Y'),
            'bio' => 'nullable|string',
        ];
    }

    public function index(Request $request)
    {
        $artists = Artist::withCount('artworks')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('artists.index', compact('artists'));
    }

    public function create()
    {
        return view('artists.form', ['artist' => new Artist()]);
    }

    public function store(Request $request)
    {
        Artist::create($request->validate($this->rules()));

        return redirect()->route('artists.index')->with('ok', 'Seniman ditambahkan.');
    }

    public function edit(Artist $artist)
    {
        return view('artists.form', compact('artist'));
    }

    public function update(Request $request, Artist $artist)
    {
        $artist->update($request->validate($this->rules()));

        return redirect()->route('artists.index')->with('ok', 'Seniman diperbarui.');
    }

    public function destroy(Artist $artist)
    {
        $artist->delete();

        return redirect()->route('artists.index')->with('ok', 'Seniman dihapus.');
    }
}
