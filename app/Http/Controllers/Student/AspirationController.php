<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreAspirationRequest;
use App\Models\Admin\Category;
use App\Models\Admin\User;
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
        $aspirations = Aspiration::with('category')->latest()->get();
        return view('pages.student.aspirations.index', compact('aspirations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('pages.student.aspirations.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAspirationRequest $request): RedirectResponse
    {
        // if (!auth()->check()) {
        //     auth()->login(User::where('role', 'student')->first());
        // }
        try {
            // 1. Ambil data yang sudah lolos validasi
            $data = $request->validated();

            // 2. Siapkan array untuk menampung path file
            $proofPaths = [];

            if ($request->hasFile('proof')) {
                foreach ($request->file('proof') as $file) {
                    $path = $file->store('aspirations', 'public');
                    $proofPaths[] = $path;
                }
            }

            // 4. Masukkan array path ke dalam key 'proof' untuk database
            $data['proof'] = $proofPaths;

            // 5. Tambahkan ID user yang sedang login (siswa)
            // $data['student_id'] = auth()->id();

            // $data['student_id'] = auth()->id();
            $user = User::first();
            $data['student_id'] = $user->id;

            Aspiration::create($data);

            // $aspiration->load('category');

            return redirect()->route('student.aspirations.index')->with('success', 'Aspirasi kamu berhasil dikirim! Mohon tunggu tanggapan dari tim sarana.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data. Pastikan semua input sudah benar.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Aspiration $aspiration): View
    {
        return view('pages.student.aspirations.show', compact('aspiration'));
    }

    // $data = $request->validated();

    //     if ($request->hasFile('proof')) {
    //         $data['proof'] = $request->file('proof')->store('aspirations', 'public');
    //     }

    //     $data['student_id'] = auth()->id();

    //     Aspiration::create($data);

    //     return redirect()->route('student.aspirations.index')->with('success', 'Aspirasi kamu berhasil dikirim! Mohon tunggu tanggapan dari tim sarana.');

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aspiration $aspiration)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aspiration $aspiration)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aspiration $aspiration)
    {
        //
    }
}
