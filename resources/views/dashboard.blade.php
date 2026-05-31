<x-app-layout>
    <!-- Welcome Header / Prayer Countdown Banner -->
    <div class="mb-8 p-6 rounded-3xl bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-600 text-white shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-6 relative overflow-hidden">
        <!-- Abstract background glow shapes -->
        <div class="absolute -right-10 -bottom-10 w-40 h-40 rounded-full bg-white/5 blur-2xl"></div>
        <div class="absolute right-20 top-2 w-28 h-28 rounded-full bg-white/10 blur-xl"></div>
        
        <div class="relative z-10">
            <span class="text-xs font-black uppercase tracking-widest bg-emerald-500/30 px-3 py-1 rounded-full border border-emerald-400/30">Assalamu Alaikum</span>
            <h2 class="text-2xl font-black mt-2">Welcome, {{ Auth::check() ? Auth::user()->name : 'Deen Tracker' }}!</h2>
            <p class="text-sm text-emerald-100 font-semibold mt-1">Keep track of your Islamic daily habits and maintain your spiritual progress.</p>
        </div>

        <!-- Next Prayer Countdown Box -->
        <div class="bg-white/15 backdrop-blur-md border border-white/20 p-5 rounded-2xl shrink-0 text-center relative z-10">
            <span class="text-[10px] font-black uppercase tracking-wider text-emerald-200">Next Obligatory Salah</span>
            <div class="text-2xl font-black mt-0.5 tracking-tight font-sans">{{ $nextPrayerName }}</div>
            <div class="text-xs font-bold font-mono bg-emerald-950/40 text-emerald-200 px-3 py-1 rounded-lg mt-2 inline-block">
                at {{ \Carbon\Carbon::parse($nextPrayerTime)->format('h:i A') }}
            </div>
        </div>
    </div>

    <!-- Quick Navigation Shortcuts -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('prayers.tracker') }}" class="p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm text-center block group hover:shadow-md transition">
            <span class="text-2xl group-hover:scale-110 transition duration-300 block mb-1.5">🕌</span>
            <span class="text-xs font-extrabold text-slate-800 dark:text-slate-200 block">Salah Tracker</span>
        </a>
        <a href="{{ route('eating.index') }}" class="p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm text-center block group hover:shadow-md transition">
            <span class="text-2xl group-hover:scale-110 transition duration-300 block mb-1.5">🍏</span>
            <span class="text-xs font-extrabold text-slate-800 dark:text-slate-200 block">Halal Eating</span>
        </a>
        <a href="{{ route('sunnahs.index') }}" class="p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm text-center block group hover:shadow-md transition">
            <span class="text-2xl group-hover:scale-110 transition duration-300 block mb-1.5">✨</span>
            <span class="text-xs font-extrabold text-slate-800 dark:text-slate-200 block">Sunnah Checklist</span>
        </a>
        <a href="{{ route('income.index') }}" class="p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm text-center block group hover:shadow-md transition">
            <span class="text-2xl group-hover:scale-110 transition duration-300 block mb-1.5">💼</span>
            <span class="text-xs font-extrabold text-slate-800 dark:text-slate-200 block">Halal Rizq</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Left: Today's Salah & Progress Tracker -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Today's Salah Times -->
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-50 dark:border-slate-800 pb-3.5 mb-4">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">📅 Today's Salah Timings</h3>
                    <a href="{{ route('prayer-times.index') }}" class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 hover:underline">Full Details</a>
                </div>

                <div class="space-y-2.5">
                    @foreach($timings as $name => $time)
                        @php
                            // Approximate Fajr is 1, Dhuhr 2, Asr 3, Maghrib 4, Isha 5
                            $pIdMap = ['Fajr' => 1, 'Dhuhr' => 2, 'Asr' => 3, 'Maghrib' => 4, 'Isha' => 5];
                            $pId = $pIdMap[$name] ?? 0;
                            $logStatus = $prayerLogs[$pId] ?? 'unlogged';

                            $rakahMap = [
                                'Fajr' => '2 Rakah Fard',
                                'Dhuhr' => '4 Rakah Fard',
                                'Asr' => '4 Rakah Fard',
                                'Maghrib' => '3 Rakah Fard',
                                'Isha' => '4 Rakah Fard',
                            ];
                            $rakah = $rakahMap[$name] ?? '';
                        @endphp
                        
                        <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-950/20">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ $name }}</span>
                                @if($rakah)
                                    <span class="text-[9px] font-semibold text-slate-400 dark:text-slate-500 mt-0.5">{{ $rakah }}</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold font-mono text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-900 px-2.5 py-1 rounded-lg border border-slate-100 dark:border-slate-800/80 shadow-sm">{{ \Carbon\Carbon::parse($time)->format('h:i A') }}</span>
                                
                                <!-- Status Dot Indicator -->
                                @if($logStatus === 'prayed' || $logStatus === 'congregation')
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-sm" title="Prayed"></span>
                                @elseif($logStatus === 'qada')
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shadow-sm" title="Qada"></span>
                                @elseif($logStatus === 'missed')
                                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 shadow-sm" title="Missed"></span>
                                @else
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 dark:bg-slate-700 shadow-sm" title="Unlogged"></span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Today's Sunnah checklist Progress dial -->
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-50 dark:border-slate-800 pb-3.5 mb-5">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">✨ Sunnah Practices Progress</h3>
                    <a href="{{ route('sunnahs.index') }}" class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 hover:underline">Track Daily</a>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Progress circle visual -->
                    <div class="relative w-20 h-20 bg-slate-50 dark:bg-slate-950 rounded-full flex items-center justify-center border border-slate-100 dark:border-slate-900 shadow-inner shrink-0">
                        <span class="text-lg font-black font-mono text-emerald-600 dark:text-emerald-400 leading-none">
                            {{ $sunnahProgress }}%
                        </span>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Checked Today</span>
                        <div class="text-lg font-extrabold text-slate-800 dark:text-slate-200 mt-0.5">{{ $completedSunnahs }} / {{ $totalSunnahs }} Completed</div>
                        <p class="text-[11px] text-slate-500 font-semibold mt-1">Strive to complete daily habits to keep up with the Sunnah.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Hadith of the Day -->
        <div class="lg:col-span-2 space-y-6">
            <h3 class="text-base font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2 border-l-4 border-emerald-600 pl-3">
                ⭐ Featured Hadith of the Day
            </h3>
            
            @if($hadithOfDay)
                <x-hadith-card :hadith="$hadithOfDay" class="!shadow-md border-emerald-100" />
            @else
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-8 text-center text-slate-400">
                    Loading daily wisdom...
                </div>
            @endif

            <!-- Quran Verse of the Day -->
            <h3 class="text-base font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2 border-l-4 border-emerald-600 pl-3 pt-2">
                📖 Featured Quran Verse of the Day
            </h3>

            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-3xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between border-b border-slate-50 dark:border-slate-800 pb-3 mb-4">
                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded border border-emerald-100/40 dark:border-emerald-900/20">
                        Surah {{ $quranVerse['surah'] }}
                    </span>
                    <span class="text-[10px] font-mono font-bold text-slate-400 dark:text-slate-500">
                        Verse {{ $quranVerse['number'] }}
                    </span>
                </div>

                <div class="space-y-4">
                    <!-- Arabic Text -->
                    <p class="text-xl md:text-2xl font-bold text-right text-emerald-800 dark:text-emerald-300 leading-loose bg-emerald-50/20 dark:bg-emerald-950/10 p-5 rounded-2xl border border-emerald-100/20 dark:border-emerald-900/10 select-none tracking-wide" dir="rtl">
                        {{ $quranVerse['arabic'] }}
                    </p>

                    <!-- Translation -->
                    <div class="border-l-2 border-emerald-500/30 pl-4 py-1">
                        <blockquote class="text-xs font-semibold text-slate-700 dark:text-slate-300 italic leading-relaxed">
                            "{{ $quranVerse['translation'] }}"
                        </blockquote>
                        <span class="text-[9px] font-black text-slate-400 dark:text-slate-500 mt-2 block">
                            — Quran, {{ $quranVerse['surah'] }} [{{ $quranVerse['number'] }}]
                        </span>
                    </div>
                </div>
            </div>

            <!-- Suggestion Form Card -->
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-50 dark:border-slate-800 pb-3.5 mb-5">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                        <span>💡</span> Suggest an Improvement
                    </h3>
                    <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 uppercase bg-slate-50 dark:bg-slate-950 px-2 py-0.5 rounded border border-slate-100 dark:border-slate-800">Spam Protected</span>
                </div>

                @if(session('success'))
                    <div class="p-4 mb-4 text-xs font-semibold text-emerald-700 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30">
                        <span class="font-black">✓ Success!</span> {{ session('success') }}
                    </div>
                @endif

                @if($errors->has('suggestion_limit'))
                    <div class="p-4 mb-4 text-xs font-semibold text-amber-700 rounded-xl bg-amber-50 dark:bg-amber-950/20 dark:text-amber-400 border border-amber-100/50 dark:border-amber-900/30">
                        <span class="font-black">⚠️ Rate Limit!</span> {{ $errors->first('suggestion_limit') }}
                    </div>
                @elseif($errors->any())
                    <div class="p-4 mb-4 text-xs font-semibold text-red-700 rounded-xl bg-red-50 dark:bg-red-950/20 dark:text-red-400 border border-red-100/50 dark:border-red-900/30">
                        <span class="font-black">✖ Error!</span>
                        <ul class="list-disc list-inside mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('suggestions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Your Email (Optional)</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Leave blank for Anonymous submission" class="w-full text-xs font-semibold bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition duration-150">
                    </div>

                    <div>
                        <label for="message" class="block text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Improvement Suggestion (Required)</label>
                        <textarea name="message" id="message" rows="4" required placeholder="Describe how we can improve this Web App. Your thoughts on Hadiths, tracker features, or location calculations are highly valued!" class="w-full text-xs font-semibold bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition duration-150">{{ old('message') }}</textarea>
                    </div>

                    <div>
                        <label for="image" class="block text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Reference Image (Optional)</label>
                        <div class="relative flex items-center justify-center w-full">
                            <label for="image" class="flex flex-col items-center justify-center w-full h-24 border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl cursor-pointer bg-slate-50/50 dark:bg-slate-950/20 hover:bg-slate-50 dark:hover:bg-slate-950/40 hover:border-emerald-500/30 transition-all duration-200">
                                <div class="flex flex-col items-center justify-center pt-3 pb-3">
                                    <span class="text-xl mb-1">🖼️</span>
                                    <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400">Click to upload reference image</p>
                                    <p class="text-[8px] text-slate-400 dark:text-slate-500 mt-0.5">PNG, JPG, JPEG, WEBP (Max 2MB)</p>
                                </div>
                                <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="updateImageLabel(this)">
                            </label>
                        </div>
                        <div id="image-preview-container" class="hidden mt-2 flex items-center gap-2 bg-slate-50 dark:bg-slate-950 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                            <span class="text-xs">📎</span>
                            <span id="image-name-label" class="text-[10px] font-semibold text-slate-600 dark:text-slate-300 truncate max-w-xs"></span>
                            <button type="button" onclick="clearImageInput()" class="text-[10px] font-black text-red-500 hover:text-red-700 ml-auto bg-red-50 dark:bg-red-950/30 px-2 py-1 rounded">Remove</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <span class="text-[9px] font-semibold text-slate-400 dark:text-slate-500">Max 10 submissions per hour.</span>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-5 py-2.5 rounded-xl shadow-sm hover:shadow-md transition duration-150 flex items-center gap-1.5">
                            Submit Suggestion
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function updateImageLabel(input) {
            const container = document.getElementById('image-preview-container');
            const label = document.getElementById('image-name-label');
            if (input.files && input.files[0]) {
                label.textContent = input.files[0].name;
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }

        function clearImageInput() {
            const input = document.getElementById('image');
            input.value = '';
            updateImageLabel(input);
        }
    </script>
</x-app-layout>
