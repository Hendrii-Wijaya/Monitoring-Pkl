<?php

use App\Http\Controllers\ProfileController;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Internship;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'guru') {
            $students = User::where('role', 'siswa')->with('internship')->get();
            $attendances = Attendance::with('user')->latest()->take(10)->get();
            $journals = Journal::with('user')->latest()->get();
            return view('dashboard.guru', compact('students', 'attendances', 'journals'));
        } else {
            $user = auth()->user()->load('internship');
            $attendances = Attendance::where('user_id', $user->id)->latest()->get();
            $journals = Journal::where('user_id', $user->id)->latest()->get();
            return view('dashboard.siswa', compact('user', 'attendances', 'journals'));
        }
    })->name('dashboard');

    // Siswa Routes
    Route::post('/profile/setup', function(Request $request) {
        $request->validate(['jurusan' => 'required', 'company_name' => 'required', 'address' => 'required']);
        $user = auth()->user();
        $user->update(['jurusan' => $request->jurusan]);
        Internship::updateOrCreate(
            ['user_id' => $user->id],
            ['company_name' => $request->company_name, 'address' => $request->address, 'status' => 'approved']
        );
        return back()->with('success', 'Profil magang berhasil disimpan!');
    })->name('profile.setup');

    Route::post('/attendance', function() {
        $user = auth()->user()->load('internship');
        if (!$user->internship) {
            return back()->with('error', 'Lengkapi profil magang dulu!');
        }

        // Cek cooldown 1 jam
        $lastAttendance = Attendance::where('user_id', $user->id)->latest()->first();
        if ($lastAttendance && $lastAttendance->created_at->gt(now()->subHour())) {
            $diffInMinutes = 60 - now()->diffInMinutes($lastAttendance->created_at);
            return back()->with('error', "Batas absensi! Anda baru saja melakukan absen. Silakan tunggu {$diffInMinutes} menit lagi.");
        }

        Attendance::create([
            'user_id' => $user->id,
            'type' => 'check_in',
            'location_address' => $user->internship->address,
            'status' => 'hadir'
        ]);
        return back()->with('success', 'Absen berhasil dicatat!');
    })->name('attendance.store');

    Route::post('/journals', function(Request $request) {
        $request->validate(['activity' => 'required', 'photo' => 'nullable|image']);
        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('journals', 'public');
        }
        Journal::create([
            'user_id' => auth()->id(),
            'activity' => $request->activity,
            'photo' => $path
        ]);
        return back()->with('success', 'Jurnal berhasil dikirim!');
    })->name('journals.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
