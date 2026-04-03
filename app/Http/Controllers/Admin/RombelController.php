<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRombelRequest;
use App\Http\Requests\Admin\UpdateRombelRequest;
use App\Models\Rombel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RombelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $perPage = in_array($request->integer('per_page'), [5, 10, 25, 50]) ? $request->integer('per_page') : 5;
        $rombels = Rombel::query()->when($request->filled('search'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->string('search') . '%');
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

        return view('pages.admin.rombels.index', compact('rombels', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pages.admin.rombels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRombelRequest $request): RedirectResponse
    {
        try {
            Rombel::create($request->validated());
            return redirect()->route('admin.rombels.index')->with('success', 'Rombel berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal menambahkan rombel');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Rombel $rombel): View
    {
        return view('admin.rombels.show', compact('rombel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rombel $rombel): View
    {
        return view('pages.admin.rombels.edit', compact('rombel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRombelRequest $request, Rombel $rombel): RedirectResponse
    {
        try {
            $rombel->update($request->validated());
            return redirect()->route('admin.rombels.index')->with('success', 'Rombel berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal memperbarui rombel.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rombel $rombel): RedirectResponse
    {
        try {
            $rombel->delete();
            return redirect()->route('admin.rombels.index')->with('success', 'Rombel berhasil dihapus.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal menghapus rombel.');
        }
    }
}
