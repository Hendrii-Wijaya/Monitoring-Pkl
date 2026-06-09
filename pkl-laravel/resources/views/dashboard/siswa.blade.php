<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                {{ __('Halo, ') . auth()->user()->name . ' 👋' }}
            </h2>
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 px-3 py-1 rounded-full uppercase tracking-wider">
                    Siswa Magang
                </span>
                @if($user->jurusan)
                <span class="text-xs font-bold text-purple-700 bg-purple-50 border border-purple-100 px-3 py-1 rounded-full uppercase tracking-wider">
                    {{ $user->jurusan }}
                </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-2 shadow-sm animate-pulse">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-bold">Sukses!</span> {{ session('success') }}</div>
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-2xl bg-red-50 border border-red-100 flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5 text-red-655" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-bold">Peringatan!</span> {{ session('error') }}</div>
                </div>
            @endif

            @if(!$user->internship || !$user->jurusan)
            <!-- Profil Setup Form -->
            <div class="bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200/70 overflow-hidden shadow-lg rounded-2xl mb-6">
                <div class="p-6 text-slate-800">
                    <h3 class="text-lg font-extrabold text-amber-800 mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Lengkapi Profil Magang Anda
                    </h3>
                    <p class="text-xs text-amber-700 mb-5">Anda harus melengkapi detail berikut terlebih dahulu agar dapat melakukan absensi.</p>
                    
                    <form action="{{ route('profile.setup') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <x-input-label for="jurusan" :value="__('Jurusan (Cth: TKJ)')" />
                                <x-text-input id="jurusan" name="jurusan" type="text" class="mt-1 block w-full bg-white/70 focus:bg-white" value="{{ $user->jurusan }}" required />
                            </div>
                            <div>
                                <x-input-label for="company_name" :value="__('Nama Perusahaan / Instansi Magang')" />
                                <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full bg-white/70 focus:bg-white" value="{{ $user->internship->company_name ?? '' }}" required />
                            </div>
                            <div>
                                <x-input-label for="address" :value="__('Alamat Lengkap Perusahaan')" />
                                <textarea id="address" name="address" class="border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm mt-1 block w-full text-sm bg-white/70 focus:bg-white" rows="2.5" required>{{ $user->internship->address ?? '' }}</textarea>
                            </div>
                            <div class="pt-2">
                                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all duration-300">
                                    Simpan Profil Magang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            @php
                $lastAttendance = $attendances->first();
                $isCooldown = $lastAttendance && $lastAttendance->created_at->gt(now()->subHour());
                $remainingMinutes = $isCooldown ? 60 - now()->diffInMinutes($lastAttendance->created_at) : 0;
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Box Absen -->
                <div class="bg-white/80 backdrop-blur-md border border-white/50 overflow-hidden shadow-xl rounded-2xl">
                    <div class="p-6 text-center">
                        <h3 class="text-lg font-extrabold text-slate-800 mb-4 tracking-tight flex items-center justify-center gap-2">
                            @if($isCooldown)
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Cooldown Absensi
                            @else
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                                Absensi Hari Ini
                            @endif
                        </h3>
                        @if($user->internship)
                            <div class="mb-6 p-4 bg-gradient-to-br from-indigo-50/70 to-purple-50/70 rounded-2xl text-left border border-indigo-100/30">
                                <p class="text-[10px] text-indigo-500 uppercase tracking-widest font-extrabold mb-1">Lokasi Terdaftar</p>
                                <p class="font-extrabold text-slate-800 text-sm">{{ $user->internship->company_name }}</p>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $user->internship->address }}</p>
                            </div>

                            <form action="{{ route('attendance.store') }}" method="POST" class="relative py-4">
                                @csrf
                                <div class="relative w-40 h-40 mx-auto flex items-center justify-center">
                                    @if($isCooldown)
                                        <button type="button" disabled class="relative z-10 w-32 h-32 rounded-full bg-gradient-to-br from-slate-400 to-slate-500 text-white/95 shadow-lg flex flex-col items-center justify-center border-4 border-slate-350 cursor-not-allowed">
                                            <svg class="w-8 h-8 mb-1.5 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            <span class="font-extrabold text-[10px] tracking-wide uppercase text-slate-100">Tunggu {{ $remainingMinutes }} Menit</span>
                                        </button>
                                    @else
                                        <!-- Ripple effect layers -->
                                        <div class="absolute inset-0 rounded-full bg-emerald-500/20 animate-ping opacity-75"></div>
                                        <div class="absolute inset-2 rounded-full bg-teal-500/10 animate-pulse"></div>
                                        
                                        <button type="submit" class="relative z-10 w-32 h-32 rounded-full bg-gradient-to-br from-emerald-500 via-teal-550 to-emerald-600 text-white shadow-xl shadow-emerald-500/25 hover:scale-105 active:scale-95 transition-all duration-300 flex flex-col items-center justify-center border-4 border-white/80">
                                            <svg class="w-9 h-9 mb-1 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                                            <span class="font-extrabold text-xs tracking-wider uppercase">Absen</span>
                                        </button>
                                    @endif
                                </div>
                            </form>
                        @else
                            <div class="py-8 flex flex-col items-center justify-center text-slate-400">
                                <svg class="w-12 h-12 mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-sm font-semibold">Isi profil Anda terlebih dahulu.</p>
                            </div>
                        @endif

                        <div class="mt-8 text-left">
                            <h4 class="font-extrabold text-sm text-slate-800 mb-3 border-b border-slate-100 pb-2">Riwayat Absensi</h4>
                            <div class="space-y-2.5 h-48 overflow-y-auto pr-1">
                                @forelse($attendances as $a)
                                <div class="flex items-center gap-3 bg-white/40 border border-white/20 p-3 rounded-xl shadow-sm hover:bg-white/60 transition-colors">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white {{ $a->type == 'check_in' ? 'bg-gradient-to-tr from-emerald-500 to-teal-500' : 'bg-gradient-to-tr from-rose-500 to-pink-500' }}">
                                        @if($a->type == 'check_in')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14"></path></svg>
                                        @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                        @endif
                                    </div>
                                    <div class="flex-grow">
                                        <span class="font-bold text-xs text-slate-800">{{ $a->type == 'check_in' ? 'Absen Masuk' : 'Absen Keluar' }}</span>
                                        <p class="text-[10px] text-slate-500">{{ $a->created_at->format('d M Y, H:i') }} WIB</p>
                                    </div>
                                    <span class="text-[10px] font-extrabold bg-emerald-100/80 text-emerald-800 px-2.5 py-0.5 rounded-lg uppercase tracking-wider">{{ $a->status }}</span>
                                </div>
                                @empty
                                <div class="flex flex-col items-center justify-center py-10 text-slate-400">
                                    <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <p class="text-xs">Belum ada riwayat absen.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Box Jurnal -->
                <div class="bg-white/80 backdrop-blur-md border border-white/50 overflow-hidden shadow-xl rounded-2xl">
                    <div class="p-6">
                        <h3 class="text-lg font-extrabold text-slate-800 mb-4 tracking-tight flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Tulis Jurnal Kegiatan
                        </h3>
                        
                        <form action="{{ route('journals.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <x-input-label for="activity" :value="__('Kegiatan Hari Ini')" />
                                    <textarea id="activity" name="activity" class="border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm mt-1 block w-full text-xs bg-white/70 focus:bg-white" rows="3" placeholder="Ceritakan apa saja tugas atau pekerjaan yang Anda selesaikan hari ini..." required></textarea>
                                </div>
                                <div>
                                    <x-input-label for="photo" :value="__('Foto Dokumentasi (Opsional)')" />
                                    <div class="mt-1 flex items-center">
                                        <label class="w-full flex flex-col items-center px-4 py-3 bg-white/50 border border-slate-200 rounded-xl shadow-sm tracking-wide uppercase border-dashed cursor-pointer hover:bg-white hover:border-indigo-500/50 transition-colors">
                                            <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="mt-1 text-xs text-indigo-600 font-semibold lowercase" id="file-chosen">Pilih file foto...</span>
                                            <input type="file" id="photo" name="photo" class="hidden" accept="image/*" onchange="document.getElementById('file-chosen').textContent = this.files[0].name">
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <button type="submit" class="w-full justify-center py-2.5 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold text-sm rounded-xl shadow-lg hover:shadow-indigo-500/25 transition-all duration-300 transform hover:-translate-y-0.5 flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                        Kirim Jurnal
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="mt-8">
                            <h4 class="font-extrabold text-sm text-slate-800 mb-3 border-b border-slate-100 pb-2">Jurnal Saya</h4>
                            <div class="space-y-3 h-48 overflow-y-auto pr-1">
                                @forelse($journals as $j)
                                <div class="bg-white/40 border border-white/20 p-3.5 rounded-xl shadow-sm hover:bg-white/60 transition-colors">
                                    <div class="flex justify-between items-center mb-1.5">
                                        <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">{{ $j->created_at->format('d M Y') }}</span>
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md {{ $j->status == 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $j->status }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-700 leading-relaxed font-semibold">{{ $j->activity }}</p>
                                    @if($j->photo)
                                    <div class="mt-2.5 rounded-lg overflow-hidden border border-white/30">
                                        <img src="{{ asset('storage/'.$j->photo) }}" class="max-h-24 w-full object-cover hover:scale-105 transition-transform duration-300">
                                    </div>
                                    @endif
                                </div>
                                @empty
                                <div class="flex flex-col items-center justify-center py-10 text-slate-400">
                                    <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p class="text-xs">Belum ada jurnal dikirim.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
