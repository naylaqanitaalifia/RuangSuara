<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAspirationResponseRequest;
use App\Models\Admin\Admin;
use App\Models\Admin\AspirationResponse;
use App\Models\Student\Aspiration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AspirationResponseController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAspirationResponseRequest $request, Aspiration $aspiration): RedirectResponse
    {
        try {
            $data = $request->validated();
            // dd($request->all());

            // $data['admin_id'] = auth()->user()->admin->id ?? Admin::first()->id;
            $data['admin_id'] = Admin::first()->id;
            $data['aspiration_id'] = $aspiration->id;

            AspirationResponse::create($data);

            return redirect()->route('admin.aspirations.show', $aspiration)->with('success', 'Tanggapan berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal menyimpan tanggapan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AspirationResponse $aspirationResponse): View
    {
        // return view('pages.admin.aspirations.detail', compact('aspirationResponse'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AspirationResponse $aspirationResponse)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AspirationResponse $aspirationResponse)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AspirationResponse $aspirationResponse)
    {
        //
    }
}
