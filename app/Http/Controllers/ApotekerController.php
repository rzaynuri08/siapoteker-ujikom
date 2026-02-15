<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApotekerController extends Controller
{
    public function index()
    {
        $apotekers = User::where('role', 'apoteker')->paginate(10);
        return view('admin.apoteker.index', compact('apotekers'));
    }

    public function create()
    {
        return view('admin.apoteker.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => 'apoteker',
        ]);

        return redirect()->route('apoteker.index')->with('success', 'Akun apoteker berhasil ditambahkan!');
    }

    public function show(User $apoteker)
    {
        if ($apoteker->role !== 'apoteker') {
            abort(404);
        }
        return view('admin.apoteker.show', compact('apoteker'));
    }

    public function edit(User $apoteker)
    {
        if ($apoteker->role !== 'apoteker') {
            abort(404);
        }
        return view('admin.apoteker.edit', compact('apoteker'));
    }

    public function update(Request $request, User $apoteker)
    {
        if ($apoteker->role !== 'apoteker') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $apoteker->id,
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $apoteker->update($data);

        return redirect()->route('apoteker.index')->with('success', 'Akun apoteker berhasil diubah!');
    }

    public function destroy(User $apoteker)
    {
        if ($apoteker->role !== 'apoteker') {
            abort(404);
        }

        $apoteker->delete();
        return redirect()->route('apoteker.index')->with('success', 'Akun apoteker berhasil dihapus!');
    }
}
