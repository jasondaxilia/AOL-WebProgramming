<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Artikel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function donationStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'totaldonasis' => 'required|integer|min:1',
            'tipedonasis' => 'required|string|in:Domestic,International',
        ]);

        $totaldonasis = $request->manualdonasi ? $request->manualdonasi : $request->totaldonasis;

        Donasi::create([
            'nama' => $request->input('nama'),
            'totaldonasis' => $totaldonasis,
            'tipedonasis' => $request->input('tipedonasis'),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for your donation!',
            ]);
        }

        return redirect()->back()->with('success', 'Donasi berhasil disimpan!');
    }

    public function showArtikel($id)
    {
        $artikel = Artikel::findOrFail($id);
        // dd($artikel);
        return view('showArtikel', data: compact('artikel'));
    }

    public function index(Request $request)
    {
        $artikels = Artikel::latest()->paginate(3);

        if ($request->ajax()) {
            return view('partials.artikels', compact('artikels'))->render();
        }

        $totalDomestic = Donasi::where('tipedonasis', 'Domestic')->sum('totaldonasis');
        $totalInternational = Donasi::where('tipedonasis', 'International')->sum('totaldonasis');
        $totalDonation = Donasi::selectRaw('tipedonasis,SUM(totaldonasis) as total_ammount')->groupBy('tipedonasis')->get();

        return view('Home', data: compact('totalDomestic', 'totalInternational', 'totalDonation', 'artikels'));
    }
}
