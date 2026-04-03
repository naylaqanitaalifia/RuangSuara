<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRayonRequest;
use App\Http\Requests\Admin\UpdateRayonRequest;
use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RayonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $perPage = in_array($request->integer('per_page'), [5, 10, 25,  50]) ? $request->integer('per_page') : 5;

        $rayons = Rayon::query()->when($request->filled('search'), function ($query) use ($request) {
            $query->where('name', 'like', '%'. $request->string('search') . '%');
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

        return view('pages.admin.rayons.index', compact('rayons', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pages.admin.rayons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRayonRequest $request): RedirectResponse
    {
        try {
            Rayon::create($request->validated());
            return redirect()->route('admin.rayons.index')->with('success', 'Rayon berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal menambahkan rayon. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Rayon $rayon): View
    {
        return view('admin.rayons.show', compact('rayon'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rayon $rayon): View
    {
        return view('pages.admin.rayons.edit', compact('rayon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRayonRequest $request, Rayon $rayon): RedirectResponse
    {
        try {
            $rayon->update($request->validated());
            return redirect()->route('admin.rayons.index')->with('success', 'Rayon berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal memperbarui rayon.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rayon $rayon): RedirectResponse
    {
        try {
            $rayon->delete();
            return redirect()->route('admin.rayons.index')->with('success', 'Rayon berhasil dihapus.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal menghapus rayon.');
        }
    }
}
