<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MovieController extends Controller
{
    private $apiBaseUrl = 'http://localhost:3000/api/movies';
    public function index()
    {
        try {
            $response = Http::get($this->apiBaseUrl);
            if ($response->successful()) {
                $movies = $response->json()['data'];
                return view('movies.index', compact('movies'));
            }
            return view('movies.index', ['movies' => [], 'error' => 'Tidak dapat mengambil data movie']);
        } catch (\Exception $e) {
            return view('movies.index', ['movies' => [], 'error' => 'API Express tidak dapat diakses. Pastikan server Express jalan di http://localhost:3000']);
        }
    }
    public function create()
    {
        return view('movies.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'nullable',
            'tanggal_rilis' => 'nullable|date',
            'rating' => 'nullable|numeric|min:0|max:10'
        ]);
        try {
            $response = Http::post($this->apiBaseUrl, [
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'tanggal_rilis' => $request->tanggal_rilis,
                'rating' => $request->rating ? (float)$request->rating : null
            ]);
            if ($response->successful()) {
                return redirect()->route('movies.index')
                    ->with('success', 'Movie berhasil ditambahkan!');
            }
            return back()->with('error', 'Gagal menambahkan movie: ' .
                $response->json()['message'] ?? 'Unknown error');
        } catch (\Exception $e) {
            return back()->with('error', 'API Express tidak dapat diakses. Pastikan server Express jalan di http://localhost:3000');
        }
    }
    public function edit($id)
    {
        try {
            $response = Http::get($this->apiBaseUrl . '/' . $id);
            if ($response->successful()) {
                $movie = $response->json()['data'];
                return view('movies.edit', compact('movie'));
            }
            return redirect()->route('movies.index')
                ->with('error', 'Movie tidak ditemukan');
        } catch (\Exception $e) {
            return redirect()->route('movies.index')
                ->with('error', 'API Express tidak dapat diakses');
        }
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'nullable',
            'tanggal_rilis' => 'nullable|date',
            'rating' => 'nullable|numeric|min:0|max:10'
        ]);
        try {
            $response = Http::put($this->apiBaseUrl . '/' . $id, [
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'tanggal_rilis' => $request->tanggal_rilis,
                'rating' => $request->rating ? (float)$request->rating : null
            ]);
            if ($response->successful()) {
                return redirect()->route('movies.index')
                    ->with('success', 'Movie berhasil diperbarui!');
            }
            return back()->with('error', 'Gagal memperbarui movie: ' .
                $response->json()['message'] ?? 'Unknown error');
        } catch (\Exception $e) {
            return back()->with('error', 'API Express tidak dapat diakses');
        }
    }
    public function destroy($id)
    {
        try {
            $response = Http::delete($this->apiBaseUrl . '/' . $id);
            if ($response->successful()) {
                return redirect()->route('movies.index')
                    ->with('success', 'Movie berhasil dihapus!');
            }
            return back()->with('error', 'Gagal menghapus movie');
        } catch (\Exception $e) {
            return back()->with('error', 'API Express tidak dapat diakses');
        }
    }
}
