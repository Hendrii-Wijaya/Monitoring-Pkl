<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                {{ __('Dashboard Guru Pembimbing') }}
            </h2>
            <span class="text-xs font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 px-3 py-1 rounded-full uppercase tracking-wider">
                Pembimbing PKL
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-gradient-to-br from-indigo-550 to-purple-600 overflow-hidden shadow-xl shadow-indigo-500/10 rounded-2xl p-6 text-white relative">
                    <div class="absolute right-3 -bottom-5 text-indigo-400 opacity-20 transform -rotate-12 pointer-events-none">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div class="text-xs font-bold uppercase tracking-wider text-indigo-100">Total Siswa Magang</div>
                    <div class="mt-2 text-3xl font-extrabold flex items-baseline gap-1">
                        {{ count($students) }}
                        <span class="text-xs font-normal text-indigo-200">Siswa Terdaftar</span>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 overflow-hidden shadow-xl shadow-emerald-555/10 rounded-2xl p-6 text-white relative">
                    <div class="absolute right-3 -bottom-5 text-emerald-400 opacity-20 transform -rotate-12 pointer-events-none">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-100">Absen Masuk (Terbaru)</div>
                    <div class="mt-2 text-3xl font-extrabold flex items-baseline gap-1">
                        {{ count($attendances) }}
                        <span class="text-xs font-normal text-emerald-200">Log Absensi</span>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="bg-gradient-to-br from-amber-500 to-orange-600 overflow-hidden shadow-xl shadow-amber-550/10 rounded-2xl p-6 text-white relative">
                    <div class="absolute right-3 -bottom-5 text-amber-400 opacity-20 transform -rotate-12 pointer-events-none">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-100">Laporan Jurnal Siswa</div>
                    <div class="mt-2 text-3xl font-extrabold flex items-baseline gap-1">
                        {{ count($journals) }}
                        <span class="text-xs font-normal text-amber-200">Total Terkumpul</span>
                    </div>
                </div>
            </div>

            <!-- Data Siswa -->
            <div class="bg-white/80 backdrop-blur-md border border-white/50 overflow-hidden shadow-xl rounded-2xl">
                <div class="p-6 text-slate-800">
                    <h3 class="text-lg font-extrabold mb-4 flex items-center gap-2 tracking-tight">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Direktori Siswa Magang
                    </h3>
                    <div class="overflow-x-auto rounded-xl border border-slate-100 shadow-inner">
                        <table class="w-full text-sm text-left text-slate-500 bg-white/40">
                            <thead class="text-xs text-slate-650 uppercase bg-slate-50/80">
                                <tr>
                                    <th class="px-6 py-3.5 font-extrabold">Nama Lengkap</th>
                                    <th class="px-6 py-3.5 font-extrabold">Jurusan</th>
                                    <th class="px-6 py-3.5 font-extrabold">Instansi Magang</th>
                                    <th class="px-6 py-3.5 font-extrabold">Alamat Instansi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100/50">
                                @foreach($students as $s)
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-6 py-4 font-bold text-slate-800 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold shadow-md shadow-indigo-500/10">
                                            {{ strtoupper(substr($s->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <span>{{ $s->name }}</span> <br>
                                            <span class="text-[10px] text-slate-400 font-medium font-mono">{{ '@'.$s->username }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="bg-purple-100/70 text-purple-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-md uppercase tracking-wide">
                                            {{ $s->jurusan ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-indigo-700">{{ $s->internship->company_name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-xs text-slate-600 max-w-xs truncate leading-relaxed" title="{{ $s->internship->address ?? '' }}">{{ $s->internship->address ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Absensi -->
                <div class="bg-white/80 backdrop-blur-md border border-white/50 overflow-hidden shadow-xl rounded-2xl">
                    <div class="p-6 text-slate-800">
                        <h3 class="text-lg font-extrabold mb-4 flex items-center gap-2 tracking-tight">
                            <svg class="w-5 h-5 text-emerald-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Log Absensi Terbaru
                        </h3>
                        <div class="space-y-3.5 max-h-[350px] overflow-y-auto pr-1">
                            @forelse($attendances as $a)
                            <div class="flex items-center justify-between border-b border-slate-100/50 pb-3.5 hover:bg-white/20 px-2 rounded-xl transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-500 flex items-center justify-center text-white shadow-md shadow-emerald-500/10">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm text-slate-800 leading-none">{{ $a->user->name }}</p>
                                        <p class="text-[10px] text-slate-500 mt-1 leading-normal max-w-xs truncate" title="{{ $a->location_address }}">{{ $a->location_address }}</p>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="bg-emerald-100/80 text-emerald-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-lg uppercase tracking-wider">{{ $a->status }}</span>
                                    <p class="text-[10px] text-slate-400 mt-1 font-medium">{{ $a->created_at->format('d M, H:i') }} WIB</p>
                                </div>
                            </div>
                            @empty
                            <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                                <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <p class="text-xs">Belum ada absen terbaru hari ini.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Jurnal -->
                <div class="bg-white/80 backdrop-blur-md border border-white/50 overflow-hidden shadow-xl rounded-2xl">
                    <div class="p-6 text-slate-800">
                        <h3 class="text-lg font-extrabold mb-4 flex items-center gap-2 tracking-tight">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            Laporan Jurnal Siswa
                        </h3>
                        <div class="space-y-4 max-h-[350px] overflow-y-auto pr-1">
                            @forelse($journals as $j)
                            <div class="border border-slate-100/50 rounded-2xl p-4 bg-white/40 hover:bg-white/60 transition-colors shadow-sm">
                                <div class="flex justify-between items-start mb-2.5">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 text-[10px] font-bold">
                                            {{ strtoupper(substr($j->user->name, 0, 2)) }}
                                        </div>
                                        <span class="font-bold text-xs text-indigo-850">{{ $j->user->name }}</span>
                                    </div>
                                    <span class="text-[9px] font-bold text-slate-400 bg-slate-50 px-2 py-0.5 rounded border border-slate-100">{{ $j->created_at->format('d M Y') }}</span>
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed font-semibold mb-3 bg-white/30 p-2.5 rounded-xl border border-white/20">{{ $j->activity }}</p>
                                @if($j->photo)
                                    <div class="rounded-xl overflow-hidden shadow-sm border border-white/40 group max-h-48">
                                        <img src="{{ asset('storage/'.$j->photo) }}" class="w-full object-cover group-hover:scale-105 transition-transform duration-500 max-h-48">
                                    </div>
                                @endif
                            </div>
                            @empty
                            <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                                <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <p class="text-xs">Belum ada jurnal laporan hari ini.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Floating Chatbot Button -->
    <button id="chatbot-toggle" class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 rounded-full bg-gradient-to-tr from-indigo-600 via-indigo-650 to-purple-600 text-white shadow-2xl shadow-indigo-500/30 hover:scale-105 active:scale-95 transition-all focus:outline-none border-2 border-white/50 cursor-pointer">
        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
    </button>

    <!-- Chatbot Window -->
    <div id="chatbot-window" class="fixed bottom-24 right-6 z-50 w-[340px] sm:w-[380px] bg-white/95 backdrop-blur-xl border border-white/60 rounded-2xl shadow-2xl flex flex-col hidden overflow-hidden transition-all duration-300 transform scale-95 origin-bottom-right">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-4 text-white flex justify-between items-center shadow-md">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm leading-tight">Asisten Virtual PKL</h4>
                    <span class="text-[9px] text-indigo-200 uppercase tracking-widest font-extrabold flex items-center gap-1.5 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-450 inline-block animate-ping"></span>
                        Aktif
                    </span>
                </div>
            </div>
            <button id="chatbot-close" class="text-white/80 hover:text-white transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" class="flex-grow p-4 space-y-3.5 max-h-64 overflow-y-auto min-h-[220px]">
            <!-- Welcome Message -->
            <div class="flex items-start gap-2 max-w-[85%]">
                <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0 text-indigo-700 text-[10px] font-extrabold shadow-sm">AI</div>
                <div class="bg-indigo-50/80 border border-indigo-100/20 p-2.5 rounded-2xl rounded-tl-none shadow-sm text-xs text-slate-700 leading-relaxed font-semibold">
                    Halo! Saya adalah Asisten Virtual PKL. Anda bisa menanyakan data magang siswa di sini. Coba ketik pertanyaan Anda atau klik salah satu tombol rekomendasi di bawah!
                </div>
            </div>
        </div>

        <!-- Quick Recommendations -->
        <div class="px-3.5 py-2 border-t border-slate-100 flex flex-wrap gap-1.5 bg-slate-50/50">
            <button onclick="sendChatbotQuery('Berapa siswa terdaftar?')" class="text-[9px] font-extrabold text-indigo-700 bg-indigo-50 border border-indigo-100/60 hover:bg-indigo-100/80 px-2.5 py-1 rounded-full transition-colors cursor-pointer">Berapa siswa terdaftar?</button>
            <button onclick="sendChatbotQuery('Siapa saja yang sudah kirim jurnal?')" class="text-[9px] font-extrabold text-indigo-700 bg-indigo-50 border border-indigo-100/60 hover:bg-indigo-100/80 px-2.5 py-1 rounded-full transition-colors cursor-pointer">Siapa yang sudah kirim jurnal?</button>
        </div>

        <!-- Footer Input -->
        <div class="p-3 border-t border-slate-100 flex gap-2 bg-white">
            <input type="text" id="chatbot-input" placeholder="Tanyakan sesuatu..." class="flex-grow border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200/50 rounded-xl px-3 py-2 text-xs" onkeydown="if(event.key === 'Enter') handleChatbotSubmit()">
            <button onclick="handleChatbotSubmit()" class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-purple-650 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 hover:scale-105 transition-all cursor-pointer flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9-7-9-7v7H5v0z"></path></svg>
            </button>
        </div>
    </div>

    <script>
        // Data dari PHP
        const studentsData = @json($students);
        const journalsData = @json($journals);

        const chatbotToggle = document.getElementById('chatbot-toggle');
        const chatbotWindow = document.getElementById('chatbot-window');
        const chatbotClose = document.getElementById('chatbot-close');
        const chatbotMessages = document.getElementById('chatbot-messages');
        const chatbotInput = document.getElementById('chatbot-input');

        // Toggle chatbot window
        chatbotToggle.addEventListener('click', () => {
            chatbotWindow.classList.toggle('hidden');
            if (!chatbotWindow.classList.contains('hidden')) {
                chatbotInput.focus();
                scrollToBottom();
            }
        });

        chatbotClose.addEventListener('click', () => {
            chatbotWindow.classList.add('hidden');
        });

        function scrollToBottom() {
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }

        function addMessage(sender, text) {
            const msgDiv = document.createElement('div');
            msgDiv.className = sender === 'user' ? 'flex items-start gap-2 max-w-[85%] ml-auto justify-end' : 'flex items-start gap-2 max-w-[85%]';
            
            let contentHtml = '';
            if (sender === 'user') {
                contentHtml = `
                    <div class="bg-indigo-600 text-white p-2.5 rounded-2xl rounded-tr-none shadow-sm text-xs font-semibold leading-relaxed">
                        ${text}
                    </div>
                    <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center flex-shrink-0 text-white text-[9px] font-extrabold shadow-sm">G</div>
                `;
            } else {
                contentHtml = `
                    <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0 text-indigo-700 text-[10px] font-extrabold shadow-sm">AI</div>
                    <div class="bg-indigo-50/80 border border-indigo-100/20 p-2.5 rounded-2xl rounded-tl-none shadow-sm text-xs text-slate-700 leading-relaxed font-semibold">
                        ${text}
                    </div>
                `;
            }
            
            msgDiv.innerHTML = contentHtml;
            chatbotMessages.appendChild(msgDiv);
            scrollToBottom();
        }

        function handleChatbotSubmit() {
            const query = chatbotInput.value.trim();
            if (!query) return;

            addMessage('user', query);
            chatbotInput.value = '';

            setTimeout(() => {
                const reply = processQuery(query);
                addMessage('ai', reply);
            }, 300);
        }

        function sendChatbotQuery(query) {
            addMessage('user', query);
            setTimeout(() => {
                const reply = processQuery(query);
                addMessage('ai', reply);
            }, 300);
        }

        function processQuery(query) {
            const lower = query.toLowerCase();

            // Jawaban 1: Jumlah & daftar siswa terdaftar
            if ((lower.includes('berapa') && lower.includes('siswa')) || 
                (lower.includes('jumlah') && lower.includes('siswa')) || 
                lower.includes('siswa terdaftar') || 
                lower.includes('daftar siswa') ||
                lower.includes('terdaftar')) {
                
                const count = studentsData.length;
                if (count === 0) {
                    return "Belum ada siswa yang terdaftar magang.";
                }
                let response = `Ada <strong>${count} siswa</strong> terdaftar magang saat ini:<br><ul class="list-disc pl-4 mt-2 space-y-1">`;
                studentsData.forEach(s => {
                    const company = s.internship ? s.internship.company_name : 'Belum melengkapi instansi';
                    response += `<li><strong>${s.name}</strong> (${company})</li>`;
                });
                response += "</ul>";
                return response;
            }

            // Jawaban 2: Siapa saja yang sudah kirim jurnal
            if ((lower.includes('siapa') && lower.includes('jurnal')) || 
                lower.includes('kirim jurnal') || 
                lower.includes('mengirim jurnal') ||
                lower.includes('jurnal magang') ||
                lower.includes('laporan jurnal')) {
                
                const uniqueSubmitters = {};
                journalsData.forEach(j => {
                    if (j.user) {
                        uniqueSubmitters[j.user.name] = true;
                    }
                });
                const names = Object.keys(uniqueSubmitters);
                if (names.length === 0) {
                    return "Belum ada siswa yang mengirim laporan jurnal magang saat ini.";
                }
                let response = `Siswa yang sudah mengirim jurnal magang (${names.length} anak):<br><ul class="list-decimal pl-4 mt-2 space-y-1">`;
                names.forEach(name => {
                    response += `<li><strong>${name}</strong></li>`;
                });
                response += "</ul>";
                return response;
            }

            // Jawaban Default
            return "Maaf, saya belum mengenali pertanyaan Anda.<br><br>Gunakan tombol saran atau coba tanyakan hal berikut:<br>1. <strong>Berapa jumlah siswa terdaftar?</strong> (kata kunci: *berapa siswa / jumlah siswa*)<br>2. <strong>Siapa saja yang sudah mengirim jurnal?</strong> (kata kunci: *siapa kirim jurnal*)";
        }
    </script>
</x-app-layout>
