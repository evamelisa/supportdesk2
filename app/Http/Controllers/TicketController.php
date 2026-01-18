<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Buat Tiket Baru';
        return view('tickets.create', compact('title'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi input dari pengguna
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|max:2048', 
        ]);
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('tickets', 'public');
    }

        //menyimpan data tiket ke dalam database
        Ticket::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photoPath,
        ]);

        // redirect kembali ke halaman daftar dengan pesan sukses
        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dibuat.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket) 
    {
        // jika pengguna adalah 'user' dan tiket bukan miliknya, tampilkan 403
        if (Auth::user()->role === 'user' && $ticket->user_id !== Auth::id()) {
            // menghentikan eksekusi dan menampilkan halaman 403 
            abort(403);
        }

        // menampilkan halaman detail tiket
        return view('tickets.show', compact('title', 'ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
