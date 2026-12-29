<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ConcertController extends Controller
{
    private const CATEGORIES = [
        'Pop',
        'RnB',
        'Festival',
        'K-POP',
        'Rock & Metal',
        'Hip Hop / Rap',
        'Dangdut',
    ];

    public function index()
    {
        $concerts = Concert::latest()->paginate(10);

        return view('admin.concerts.index', compact('concerts'));
    }

    public function create()
    {
        $categories  = self::CATEGORIES;
        $ticketTypes = config('concerts.ticket_types');
        $seatsPerRow = config('concerts.seats_per_row');

        return view('admin.concerts.create', compact('categories', 'ticketTypes', 'seatsPerRow'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'artist'          => 'required|string|max:255',
            'location'        => 'required|string|max:255',
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',
            'date'            => 'required|string|max:255',
            'time'            => 'required|string|max:255',
            'category'        => ['required', 'string', Rule::in(self::CATEGORIES)],
            'price'           => 'required|numeric|min:0',
            'section_seats'   => 'nullable|array',
            'section_seats.*' => 'nullable|integer|min:1|max:500',
            'poster_source'   => 'required|in:default,upload,url',
            'poster'          => 'nullable|string|max:2048',
            'poster_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tag'             => 'nullable|string|max:255',
            'poster_text'     => 'nullable|string|max:255',
            'description'     => 'nullable|string',
        ]);

        // Bersihkan input jumlah kursi per section
        $sectionSeats = [];
        foreach (config('concerts.ticket_types') as $key => $type) {
            $val = $request->input("section_seats.{$key}");
            $sectionSeats[$key] = $val ? (int) $val : (count($type['rows']) * config('concerts.seats_per_row'));
        }
        $validated['section_seats'] = $sectionSeats;

        $validated['image_path'] = null;

        if ($request->poster_source === 'upload') {
            if (!$request->hasFile('poster_image')) {
                return back()->withInput()->withErrors(['poster_image' => 'Silakan upload gambar poster konser.']);
            }

            $path = $request->file('poster_image')->store('concert-posters', 'public');
            $validated['image_path'] = $path;
            $validated['poster'] = $path;
        } else {
            if (empty($validated['poster'])) {
                return back()->withInput()->withErrors(['poster' => 'Silakan pilih atau masukkan poster konser.']);
            }
            $validated['image_path'] = null;
        }

        unset($validated['poster_source'], $validated['poster_image']);

        $validated['slug'] = Str::slug($validated['name']);
        $originalSlug = $validated['slug'];
        $counter = 1;

        while (Concert::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        Concert::create($validated);

        return redirect()->route('admin.concerts.index')->with('success', 'Konser berhasil ditambahkan.');
    }

    public function show(Concert $concert)
    {
        return view('admin.concerts.show', compact('concert'));
    }

    public function edit(Concert $concert)
    {
        $categories  = self::CATEGORIES;
        $ticketTypes = config('concerts.ticket_types');
        $seatsPerRow = config('concerts.seats_per_row');

        return view('admin.concerts.edit', compact('concert', 'categories', 'ticketTypes', 'seatsPerRow'));
    }

    public function update(Request $request, Concert $concert)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'artist'          => 'required|string|max:255',
            'location'        => 'required|string|max:255',
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',
            'date'            => 'required|string|max:255',
            'time'            => 'required|string|max:255',
            'category'        => ['required', 'string', Rule::in(self::CATEGORIES)],
            'price'           => 'required|numeric|min:0',
            'section_seats'   => 'nullable|array',
            'section_seats.*' => 'nullable|integer|min:1|max:500',
            'poster_source'   => 'nullable|in:default,upload,url',
            'poster'          => 'nullable|string|max:2048',
            'poster_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tag'             => 'nullable|string|max:255',
            'poster_text'     => 'nullable|string|max:255',
            'description'     => 'nullable|string',
        ]);

        // Simpan jumlah kursi per section
        $sectionSeats = [];
        foreach (config('concerts.ticket_types') as $key => $type) {
            $val = $request->input("section_seats.{$key}");
            $sectionSeats[$key] = $val ? (int) $val : (count($type['rows']) * config('concerts.seats_per_row'));
        }
        $validated['section_seats'] = $sectionSeats;

        if ($request->poster_source === 'upload') {
            if ($request->hasFile('poster_image')) {
                if ($concert->image_path) {
                    Storage::disk('public')->delete($concert->image_path);
                }
                $path = $request->file('poster_image')->store('concert-posters', 'public');
                $validated['image_path'] = $path;
                $validated['poster'] = $path;
            } else {
                $validated['image_path'] = $concert->image_path;
                $validated['poster'] = $concert->poster;
            }
        } elseif ($request->poster_source === 'default' || $request->poster_source === 'url') {
            if (empty($validated['poster'])) {
                return back()->withInput()->withErrors(['poster' => 'Silakan pilih poster konser.']);
            }
            if ($concert->image_path) {
                Storage::disk('public')->delete($concert->image_path);
            }
            $validated['image_path'] = null;
        } else {
            $validated['image_path'] = $concert->image_path;
            $validated['poster'] = $concert->poster;
        }

        unset($validated['poster_source'], $validated['poster_image']);

        $newSlug = Str::slug($validated['name']);
        $originalSlug = $newSlug;
        $counter = 1;

        while (Concert::where('slug', $newSlug)->where('id', '!=', $concert->id)->exists()) {
            $newSlug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $newSlug;

        $concert->update($validated);

        return redirect()->route('admin.concerts.index')->with('success', 'Konser berhasil diperbarui.');
    }

    public function destroy(Concert $concert)
    {
        if ($concert->image_path) {
            Storage::disk('public')->delete($concert->image_path);
        }
        $concert->delete();

        return redirect()->route('admin.concerts.index')->with('success', 'Konser berhasil dihapus.');
    }
}