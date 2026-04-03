<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student\Aspiration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AspirationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $aspirations = Aspiration::with(['student.user', 'category'])->latest()->paginate(10);
        // dd($aspirations);
        return view('pages.admin.aspirations.index', compact('aspirations'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Aspiration $aspiration): View
    {
        return view('pages.admin.aspirations.detail', compact('aspiration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aspiration $aspiration): View
    {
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
    public function destroy(Aspiration $aspiration): RedirectResponse
    {
        //
    }
}
