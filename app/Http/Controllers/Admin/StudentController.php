<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudentRequest;
use App\Http\Requests\Admin\UpdateStudentRequest;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $perPage = in_array($request->integer('per_page'), [5, 10, 25, 50]) ? $request->integer('per_page') : 5;
        $students = Student::query()
            ->with(['user', 'rombel', 'rayon'])
            ->join('users', 'students.user_id', '=', 'users.id')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('students.nis', 'like', '%' . $search . '%')
                        ->orWhere('users.name', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->select('students.*')
            ->paginate($perPage)
            ->withQueryString();

        return view('pages.admin.students.index', compact('students', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $rombels = Rombel::orderBy('name')->get();
        $rayons = Rayon::orderBy('name')->get();

        return view('pages.admin.students.create', compact('rombels', 'rayons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'username' => $request->nis,
                'email' => str($request->name)->lower()->replaceMatches('/[^a-z0-9]/', '') . '@smkwikrama.sch.id',
                'password' => Hash::make($request->nis),
            ]);

            $user->student()->create([
                'nis' => $request->nis,
                'rombel_id' => $request->rombel_id,
                'rayon_id' => $request->rayon_id,
            ]);

            DB::commit();

            return redirect()->route('admin.students.index')->with('success', 'Berhasil menambahkan siswa.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->withInput()->with('error', 'Gagal menambahkan siswa.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student): View
    {
        return view('pages.admin.students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student): View
    {
        $rombels = Rombel::orderBy('name')->get();
        $rayons = Rayon::orderBy('name')->get();

        return view('pages.admin.students.edit', compact('student', 'rombels', 'rayons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest  $request, Student $student): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $student->user->update([
                'name' => $request->name,
                'username' => $request->nis,
                'email' => str($request->name)->lower()->replaceMatches('/[^a-z0-9]/', '') . '@smkwikrama.sch.id',
            ]);

            $student->update([
                'nis' => $request->nis,
                'rombel_id' => $request->rombel_id,
                'rayon_id' => $request->rayon_id,
            ]);

            DB::commit();

            return redirect()->route('admin.students.index')->with('success', 'Berhasil memperbarui siswa.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withInput()->with('error', 'Gagal memperbarui siswa.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student):RedirectResponse
    {
        try {
            $student->user->delete();
            return redirect()->route('admin.students.index')->with('success', 'Berhasil menghapus siswa.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal menghapus siswa.');
        }
    }
}
