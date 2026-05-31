<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
            🕒 Prayer Times Calculator
        </h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
            Track precise prayer times based on your geographical location, calculation method, and school of thought.
        </p>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Settings Form -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-2xl p-6 shadow-sm sticky top-24">
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 border-b border-slate-50 dark:border-slate-800 pb-3 mb-5">
                    Configure Location & School
                </h3>
                <form action="{{ route('prayer-times.index') }}" method="GET" class="space-y-4">
                    <!-- Detect Location Button -->
                    <div>
                        <button type="button" id="detect-location-btn" class="w-full py-2.5 px-4 bg-emerald-50 dark:bg-emerald-950/30 hover:bg-emerald-100 dark:hover:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400 rounded-xl font-bold text-xs border border-emerald-100 dark:border-emerald-900/50 flex items-center justify-center gap-2 transition duration-200 shadow-sm cursor-pointer">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Detect My Location</span>
                        </button>
                        <div id="location-status" class="hidden text-[11px] font-semibold text-center mt-2 px-2 py-1 bg-slate-50 dark:bg-slate-950 rounded-lg border border-slate-100 dark:border-slate-800"></div>
                    </div>

                    <div class="relative flex py-1.5 items-center">
                        <div class="flex-grow border-t border-slate-100 dark:border-slate-800"></div>
                        <span class="flex-shrink mx-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Or enter manually</span>
                        <div class="flex-grow border-t border-slate-100 dark:border-slate-800"></div>
                    </div>

                    <!-- City -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">City</label>
                        <input type="text" name="city" value="{{ $locationInfo['city'] }}" required class="w-full px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-semibold text-slate-800 dark:text-slate-100">
                    </div>

                    <!-- Country -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Country</label>
                        <input type="text" name="country" value="{{ $locationInfo['country'] }}" required class="w-full px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-semibold text-slate-800 dark:text-slate-100">
                    </div>

                    <!-- Hidden Lat/Lng to support fallback coordinates -->
                    <input type="hidden" name="lat" value="{{ $locationInfo['latitude'] }}">
                    <input type="hidden" name="lng" value="{{ $locationInfo['longitude'] }}">

                    <!-- Jurisprudential School -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">School (Madhab)</label>
                        <select name="madhab" class="w-full px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-semibold text-slate-800 dark:text-slate-100">
                            <option value="Hanafi" {{ $locationInfo['madhab'] === 'Hanafi' ? 'selected' : '' }}>Hanafi (Later Asr)</option>
                            <option value="Standard" {{ $locationInfo['madhab'] !== 'Hanafi' ? 'selected' : '' }}>Standard/Shafi/Maliki/Hanbali (Earlier Asr)</option>
                        </select>
                    </div>

                    <!-- Calculation Method -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Calculation Method</label>
                        <select name="method" class="w-full px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-semibold text-slate-800 dark:text-slate-100">
                            <option value="Karachi" {{ $locationInfo['method'] === 'Karachi' ? 'selected' : '' }}>University of Islamic Sciences, Karachi</option>
                            <option value="ISNA" {{ $locationInfo['method'] === 'ISNA' ? 'selected' : '' }}>Islamic Society of North America (ISNA)</option>
                            <option value="MWL" {{ $locationInfo['method'] === 'MWL' ? 'selected' : '' }}>Muslim World League (MWL)</option>
                            <option value="Makkah" {{ $locationInfo['method'] === 'Makkah' ? 'selected' : '' }}>Umm al-Qura University, Makkah</option>
                            <option value="Egypt" {{ $locationInfo['method'] === 'Egypt' ? 'selected' : '' }}>Egyptian General Authority of Survey</option>
                            <option value="Gulf" {{ $locationInfo['method'] === 'Gulf' ? 'selected' : '' }}>Gulf Region</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-sm shadow-sm transition cursor-pointer">
                        Update Timings
                    </button>
                </form>
            </div>
        </div>

        <!-- Times Timeline Display -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-2xl p-6 shadow-sm">
                <!-- Header details -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-slate-50 dark:border-slate-800 pb-4 mb-6 gap-3">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Current Location</span>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">
                            📍 {{ $locationInfo['city'] }}, {{ $locationInfo['country'] }}
                        </h3>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 font-medium">Source Basis</span>
                        <p class="text-xs font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg mt-0.5 inline-block">
                            {{ $timings['source'] }}
                        </p>
                    </div>
                </div>

                <!-- Timings List Timeline -->
                <div class="space-y-4">
                    <!-- Fajr -->
                    <div x-data="{ open: false }" class="border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-950/20 rounded-2xl overflow-hidden transition-all duration-200 shadow-sm hover:border-emerald-100/70 dark:hover:border-emerald-900/30">
                        <div @click="open = !open" class="flex items-center justify-between p-4 cursor-pointer hover:bg-slate-100/30 dark:hover:bg-slate-900/30 transition duration-150">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🌅</span>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                                        Fajr (Dawn)
                                        <span class="text-[9px] font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-1.5 py-0.5 rounded border border-emerald-100/50 dark:border-emerald-900/20">Click to learn virtues</span>
                                    </h4>
                                    <span class="text-[10px] text-slate-400">Starts before sunrise</span>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30">2 Fard</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">2 Sunnah</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-extrabold text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 px-3.5 py-1.5 rounded-xl border border-slate-100 dark:border-slate-800/60 shadow-sm">
                                    {{ \Carbon\Carbon::parse($timings['fajr'])->format('h:i A') }}
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        
                        <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 dark:border-slate-800 bg-white/40 dark:bg-slate-900/20 p-4 space-y-4">
                            <!-- Rakah Timeline -->
                            <div>
                                <h5 class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Rakah Flow & Sequence</h5>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">Before Fard</span>
                                        <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">2 Rakah Sunnah</span>
                                        <span class="text-[8px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 block leading-tight">Mu'akkadah (Emphasized)</span>
                                    </div>
                                    <div class="bg-emerald-50/30 dark:bg-emerald-950/20 p-2.5 rounded-xl border border-emerald-100/50 dark:border-emerald-900/30 text-center">
                                        <span class="text-[8px] font-black uppercase text-emerald-600 dark:text-emerald-400 block tracking-wider">Fard (Obligatory)</span>
                                        <span class="text-xs font-black text-emerald-700 dark:text-emerald-300 mt-1 block">2 Rakah Fard</span>
                                        <span class="text-[8px] text-emerald-600 dark:text-emerald-500 font-medium mt-0.5 block leading-tight">Must pray in congregation</span>
                                    </div>
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center opacity-60">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">After Fard</span>
                                        <span class="text-xs font-black text-slate-400 dark:text-slate-500 mt-1 block">None</span>
                                        <span class="text-[8px] text-slate-400 dark:text-slate-500 font-medium mt-0.5 block leading-tight">No prayers until sunrise</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Hadith Virtue -->
                            <div class="bg-gradient-to-br from-emerald-500/5 to-teal-550/5 dark:from-emerald-500/10 dark:to-teal-550/10 border border-emerald-100/40 dark:border-emerald-900/40 p-3.5 rounded-xl">
                                <span class="text-[9px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                                    📚 Virtue & Authentic Reference
                                </span>
                                <blockquote class="text-[11px] font-medium text-slate-700 dark:text-slate-300 italic mt-1.5 leading-relaxed">
                                    "The two Rakahs before Fajr are better than this world and everything in it."
                                </blockquote>
                                <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 mt-1 block text-right">— Sahih Muslim, Hadith 725</span>
                            </div>
                        </div>
                    </div>

                    <!-- Sunrise -->
                    <div class="flex items-center justify-between p-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-950/20 opacity-70">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">☀️</span>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">Sunrise</h4>
                                <span class="text-[10px] text-slate-400">End of Fajr time</span>
                            </div>
                        </div>
                        <span class="text-lg font-extrabold text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 px-3.5 py-1.5 rounded-xl border border-slate-100 dark:border-slate-800/60 shadow-sm">
                            {{ isset($timings['sunrise']) ? \Carbon\Carbon::parse($timings['sunrise'])->format('h:i A') : '05:40 AM' }}
                        </span>
                    </div>

                    <!-- Dhuhr -->
                    <div x-data="{ open: false }" class="border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-950/20 rounded-2xl overflow-hidden transition-all duration-200 shadow-sm hover:border-emerald-100/70 dark:hover:border-emerald-900/30">
                        <div @click="open = !open" class="flex items-center justify-between p-4 cursor-pointer hover:bg-slate-100/30 dark:hover:bg-slate-900/30 transition duration-150">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">☀️</span>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                                        Dhuhr (Midday)
                                        <span class="text-[9px] font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-1.5 py-0.5 rounded border border-emerald-100/50 dark:border-emerald-900/20">Click to learn virtues</span>
                                    </h4>
                                    <span class="text-[10px] text-slate-400">Just after noon zenith</span>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30">4 Fard</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">6 Sunnah</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">2 Nafl</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-extrabold text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 px-3.5 py-1.5 rounded-xl border border-slate-100 dark:border-slate-800/60 shadow-sm">
                                    {{ \Carbon\Carbon::parse($timings['dhuhr'])->format('h:i A') }}
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        
                        <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 dark:border-slate-800 bg-white/40 dark:bg-slate-900/20 p-4 space-y-4">
                            <!-- Rakah Timeline -->
                            <div>
                                <h5 class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Rakah Flow & Sequence</h5>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">Before Fard</span>
                                        <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">4 Rakah Sunnah</span>
                                        <span class="text-[8px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 block leading-tight">Mu'akkadah (units of 2)</span>
                                    </div>
                                    <div class="bg-emerald-50/30 dark:bg-emerald-950/20 p-2.5 rounded-xl border border-emerald-100/50 dark:border-emerald-900/30 text-center">
                                        <span class="text-[8px] font-black uppercase text-emerald-600 dark:text-emerald-400 block tracking-wider">Fard (Obligatory)</span>
                                        <span class="text-xs font-black text-emerald-700 dark:text-emerald-300 mt-1 block">4 Rakah Fard</span>
                                        <span class="text-[8px] text-emerald-600 dark:text-emerald-500 font-medium mt-0.5 block leading-tight">Obligatory afternoon prayer</span>
                                    </div>
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">After Fard</span>
                                        <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">2 Sunnah + 2 Nafl</span>
                                        <span class="text-[8px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 block leading-tight">Sunnah Mu'akkadah + optional</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Hadith Virtue -->
                            <div class="bg-gradient-to-br from-emerald-500/5 to-teal-550/5 dark:from-emerald-500/10 dark:to-teal-550/10 border border-emerald-100/40 dark:border-emerald-900/40 p-3.5 rounded-xl">
                                <span class="text-[9px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                                    📚 Virtue & Authentic Reference
                                </span>
                                <blockquote class="text-[11px] font-medium text-slate-700 dark:text-slate-300 italic mt-1.5 leading-relaxed">
                                    "Whoever prays four Rakahs before Dhuhr and four after it, Allah will forbid him to the Fire."
                                </blockquote>
                                <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 mt-1 block text-right">— Sunan an-Nasa'i, Hadith 1817</span>
                            </div>
                        </div>
                    </div>

                    <!-- Asr -->
                    <div x-data="{ open: false }" class="border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-950/20 rounded-2xl overflow-hidden transition-all duration-200 shadow-sm hover:border-emerald-100/70 dark:hover:border-emerald-900/30">
                        <div @click="open = !open" class="flex items-center justify-between p-4 cursor-pointer hover:bg-slate-100/30 dark:hover:bg-slate-900/30 transition duration-150">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🌤️</span>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                                        Asr (Afternoon)
                                        <span class="text-[9px] font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-1.5 py-0.5 rounded border border-emerald-100/50 dark:border-emerald-900/20">Click to learn virtues</span>
                                    </h4>
                                    <span class="text-[10px] text-slate-400">Based on shadows ({{ $locationInfo['madhab'] }})</span>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30">4 Fard</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">4 Sunnah</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-extrabold text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 px-3.5 py-1.5 rounded-xl border border-slate-100 dark:border-slate-800/60 shadow-sm">
                                    {{ \Carbon\Carbon::parse($timings['asr'])->format('h:i A') }}
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        
                        <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 dark:border-slate-800 bg-white/40 dark:bg-slate-900/20 p-4 space-y-4">
                            <!-- Rakah Timeline -->
                            <div>
                                <h5 class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Rakah Flow & Sequence</h5>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">Before Fard</span>
                                        <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">4 Rakah Sunnah</span>
                                        <span class="text-[8px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 block leading-tight">Ghair-Mu'akkadah (Highly recommended)</span>
                                    </div>
                                    <div class="bg-emerald-50/30 dark:bg-emerald-950/20 p-2.5 rounded-xl border border-emerald-100/50 dark:border-emerald-900/30 text-center">
                                        <span class="text-[8px] font-black uppercase text-emerald-600 dark:text-emerald-400 block tracking-wider">Fard (Obligatory)</span>
                                        <span class="text-xs font-black text-emerald-700 dark:text-emerald-300 mt-1 block">4 Rakah Fard</span>
                                        <span class="text-[8px] text-emerald-600 dark:text-emerald-500 font-medium mt-0.5 block leading-tight">Middle Prayer (Al-Wusta)</span>
                                    </div>
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center opacity-60">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">After Fard</span>
                                        <span class="text-xs font-black text-slate-400 dark:text-slate-500 mt-1 block">None</span>
                                        <span class="text-[8px] text-slate-400 dark:text-slate-500 font-medium mt-0.5 block leading-tight">No prayers until sunset</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Hadith Virtue -->
                            <div class="bg-gradient-to-br from-emerald-500/5 to-teal-550/5 dark:from-emerald-500/10 dark:to-teal-550/10 border border-emerald-100/40 dark:border-emerald-900/40 p-3.5 rounded-xl">
                                <span class="text-[9px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                                    📚 Virtue & Authentic Reference
                                </span>
                                <blockquote class="text-[11px] font-medium text-slate-700 dark:text-slate-300 italic mt-1.5 leading-relaxed">
                                    "May Allah have mercy on a person who prays four Rakahs before Asr."
                                </blockquote>
                                <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 mt-1 block text-right">— Jami` at-Tirmidhi, Hadith 430</span>
                            </div>
                        </div>
                    </div>

                    <!-- Maghrib -->
                    <div x-data="{ open: false }" class="border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-950/20 rounded-2xl overflow-hidden transition-all duration-200 shadow-sm hover:border-emerald-100/70 dark:hover:border-emerald-900/30">
                        <div @click="open = !open" class="flex items-center justify-between p-4 cursor-pointer hover:bg-slate-100/30 dark:hover:bg-slate-900/30 transition duration-150">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🌅</span>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                                        Maghrib (Sunset)
                                        <span class="text-[9px] font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-1.5 py-0.5 rounded border border-emerald-100/50 dark:border-emerald-900/20">Click to learn virtues</span>
                                    </h4>
                                    <span class="text-[10px] text-slate-400">Immediately after sunset</span>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30">3 Fard</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">2 Sunnah</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">2 Nafl</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-extrabold text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 px-3.5 py-1.5 rounded-xl border border-slate-100 dark:border-slate-800/60 shadow-sm">
                                    {{ \Carbon\Carbon::parse($timings['maghrib'])->format('h:i A') }}
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        
                        <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 dark:border-slate-800 bg-white/40 dark:bg-slate-900/20 p-4 space-y-4">
                            <!-- Rakah Timeline -->
                            <div>
                                <h5 class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Rakah Flow & Sequence</h5>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">Before Fard</span>
                                        <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">2 Rakah Nafl</span>
                                        <span class="text-[8px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 block leading-tight">Optional (between Adhan & Iqamah)</span>
                                    </div>
                                    <div class="bg-emerald-50/30 dark:bg-emerald-950/20 p-2.5 rounded-xl border border-emerald-100/50 dark:border-emerald-900/30 text-center">
                                        <span class="text-[8px] font-black uppercase text-emerald-600 dark:text-emerald-400 block tracking-wider">Fard (Obligatory)</span>
                                        <span class="text-xs font-black text-emerald-700 dark:text-emerald-300 mt-1 block">3 Rakah Fard</span>
                                        <span class="text-[8px] text-emerald-600 dark:text-emerald-500 font-medium mt-0.5 block leading-tight">Three Rakahs with audible recitation</span>
                                    </div>
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">After Fard</span>
                                        <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">2 Sunnah + 2 Nafl</span>
                                        <span class="text-[8px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 block leading-tight">Sunnah Mu'akkadah + optional</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Hadith Virtue -->
                            <div class="bg-gradient-to-br from-emerald-500/5 to-teal-550/5 dark:from-emerald-500/10 dark:to-teal-550/10 border border-emerald-100/40 dark:border-emerald-900/40 p-3.5 rounded-xl">
                                <span class="text-[9px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                                    📚 Virtue & Authentic Reference
                                </span>
                                <blockquote class="text-[11px] font-medium text-slate-700 dark:text-slate-300 italic mt-1.5 leading-relaxed">
                                    "Perform two Rakahs before the Maghrib prayer." (He said it the third time: "For whoever wishes to do so.")
                                </blockquote>
                                <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 mt-1 block text-right">— Sahih al-Bukhari, Hadith 1183</span>
                            </div>
                        </div>
                    </div>

                    <!-- Isha -->
                    <div x-data="{ open: false }" class="border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-950/20 rounded-2xl overflow-hidden transition-all duration-200 shadow-sm hover:border-emerald-100/70 dark:hover:border-emerald-900/30">
                        <div @click="open = !open" class="flex items-center justify-between p-4 cursor-pointer hover:bg-slate-100/30 dark:hover:bg-slate-900/30 transition duration-150">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🌌</span>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                                        Isha (Night)
                                        <span class="text-[9px] font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-1.5 py-0.5 rounded border border-emerald-100/50 dark:border-emerald-900/20">Click to learn virtues</span>
                                    </h4>
                                    <span class="text-[10px] text-slate-400">When red twilight disappears</span>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30">4 Fard</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">6 Sunnah</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 border border-amber-100/50 dark:border-amber-900/30">3 Witr</span>
                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">4 Nafl</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-extrabold text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900 px-3.5 py-1.5 rounded-xl border border-slate-100 dark:border-slate-800/60 shadow-sm">
                                    {{ \Carbon\Carbon::parse($timings['isha'])->format('h:i A') }}
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        
                        <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 dark:border-slate-800 bg-white/40 dark:bg-slate-900/20 p-4 space-y-4">
                            <!-- Rakah Timeline -->
                            <div>
                                <h5 class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Rakah Flow & Sequence</h5>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">Before Fard</span>
                                        <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">4 Rakah Sunnah</span>
                                        <span class="text-[8px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 block leading-tight">Optional (Ghair-Mu'akkadah)</span>
                                    </div>
                                    <div class="bg-emerald-50/30 dark:bg-emerald-950/20 p-2.5 rounded-xl border border-emerald-100/50 dark:border-emerald-900/30 text-center">
                                        <span class="text-[8px] font-black uppercase text-emerald-600 dark:text-emerald-400 block tracking-wider">Fard (Obligatory)</span>
                                        <span class="text-xs font-black text-emerald-700 dark:text-emerald-300 mt-1 block">4 Rakah Fard</span>
                                        <span class="text-[8px] text-emerald-600 dark:text-emerald-500 font-medium mt-0.5 block leading-tight">Audible recitation in first 2 Rakahs</span>
                                    </div>
                                    <div class="bg-slate-50 dark:bg-slate-950/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-center">
                                        <span class="text-[8px] font-black uppercase text-slate-400 block tracking-wider">After Fard</span>
                                        <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">2 Sunnah + 3 Witr + 6 Nafl</span>
                                        <span class="text-[8px] text-slate-500 dark:text-slate-400 font-medium mt-0.5 block leading-tight">Mu'akkadah, Witr, and Nafl units</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Hadith Virtue -->
                            <div class="bg-gradient-to-br from-emerald-500/5 to-teal-550/5 dark:from-emerald-500/10 dark:to-teal-550/10 border border-emerald-100/40 dark:border-emerald-900/40 p-3.5 rounded-xl">
                                <span class="text-[9px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                                    📚 Virtue & Authentic Reference
                                </span>
                                <blockquote class="text-[11px] font-medium text-slate-700 dark:text-slate-300 italic mt-1.5 leading-relaxed">
                                    "Whoever prays Isha in congregation, it is as if he spent half the night in prayer; and whoever prays Fajr in congregation, it is as if he prayed the entire night."
                                </blockquote>
                                <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 mt-1 block text-right">— Sahih Muslim, Hadith 656</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const detectBtn = document.getElementById('detect-location-btn');
            const statusDiv = document.getElementById('location-status');
            const form = document.querySelector('form');
            
            const cityInput = form.querySelector('input[name="city"]');
            const countryInput = form.querySelector('input[name="country"]');
            const latInput = form.querySelector('input[name="lat"]');
            const lngInput = form.querySelector('input[name="lng"]');

            let originalCity = cityInput.value.trim().toLowerCase();
            let originalCountry = countryInput.value.trim().toLowerCase();

            detectBtn.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    // Browser doesn't support geolocation, use IP Geolocation directly
                    detectLocationByIP("Browser geolocation not supported. Using IP lookup...");
                    return;
                }

                showStatus("Accessing location services...", "text-emerald-600 dark:text-emerald-400");
                detectBtn.disabled = true;

                navigator.geolocation.getCurrentPosition(
                    async function (position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        latInput.value = lat.toFixed(6);
                        lngInput.value = lng.toFixed(6);
                        
                        showStatus("Location detected! Finding city name...", "text-emerald-600 dark:text-emerald-400");
                        
                        try {
                            // Reverse geocoding via OpenStreetMap Nominatim
                            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=10&addressdetails=1`, {
                                headers: {
                                    'Accept-Language': 'en'
                                }
                            });
                            const data = await response.json();
                            
                            if (data && data.address) {
                                const city = data.address.city || data.address.town || data.address.village || data.address.suburb || data.address.county || "Detected Location";
                                const country = data.address.country || "";
                                
                                cityInput.value = city;
                                countryInput.value = country;
                                
                                originalCity = city.trim().toLowerCase();
                                originalCountry = country.trim().toLowerCase();
                                
                                showStatus("Success! Recalculating timings...", "text-emerald-600 dark:text-emerald-400");
                                
                                // Automatically submit the form to update timings!
                                setTimeout(() => {
                                    form.submit();
                                }, 800);
                            } else {
                                showStatus("Coordinates resolved, but couldn't fetch city name. Click Update Timings to apply.", "text-amber-600 dark:text-amber-400");
                                detectBtn.disabled = false;
                            }
                        } catch (error) {
                            console.error("Reverse geocoding error:", error);
                            showStatus("Coordinates set successfully. Click Update Timings to apply.", "text-amber-600 dark:text-amber-400");
                            detectBtn.disabled = false;
                        }
                    },
                    function (error) {
                        // Geolocation denied, timed out, or unavailable (e.g. insecure context in development)
                        console.warn("Browser geolocation failed. Falling back to IP Geolocation.", error);
                        
                        let statusMsg = "Access restricted. Using secure IP lookup...";
                        if (error.code === error.PERMISSION_DENIED) {
                            statusMsg = "🔒 Permission denied or blocked. To enable GPS: click the Lock icon next to your URL address bar, set Location to 'Allow', then refresh the page! Performing IP lookup instead...";
                        }
                        detectLocationByIP(statusMsg);
                    },
                    { enableHighAccuracy: true, timeout: 5000 }
                );
            });

            async function detectLocationByIP(initialMessage) {
                showStatus(initialMessage || "Detecting location via IP...", "text-emerald-600 dark:text-emerald-400 animate-pulse");
                detectBtn.disabled = true;

                try {
                    // Fetch via our secure, same-origin server endpoint to completely bypass CORS
                    const response = await fetch("{{ route('prayer-times.detect') }}");
                    const data = await response.json();
                    
                    if (data && data.success) {
                        const lat = parseFloat(data.latitude);
                        const lng = parseFloat(data.longitude);
                        const city = data.city;
                        const country = data.country;
                        
                        latInput.value = lat.toFixed(6);
                        lngInput.value = lng.toFixed(6);
                        cityInput.value = city;
                        countryInput.value = country;
                        
                        originalCity = city.trim().toLowerCase();
                        originalCountry = country.trim().toLowerCase();
                        
                        showStatus("Success (IP detected)! Recalculating timings...", "text-emerald-600 dark:text-emerald-400");
                        
                        setTimeout(() => {
                            form.submit();
                        }, 800);
                    } else {
                        throw new Error(data.message || "Failed to detect location.");
                    }
                } catch (err) {
                    console.error("Server geolocator error:", err);
                    showStatus("Could not detect location automatically. Please enter your city and country manually.", "text-red-500 bg-red-50 dark:bg-red-950/20 border-red-100 dark:border-red-900/50");
                    detectBtn.disabled = false;
                }
            }

            // Form submission interceptor:
            // If the user manually changed the City/Country text fields but did NOT use the geolocation button,
            // we should geocode their input to get the correct coordinates! Otherwise, calculations remain in Dhaka/old city coordinates.
            form.addEventListener('submit', async function (e) {
                const currentCity = cityInput.value.trim();
                const currentCountry = countryInput.value.trim();
                
                if (currentCity.toLowerCase() !== originalCity || currentCountry.toLowerCase() !== originalCountry) {
                    e.preventDefault(); // Stop submission to geocode first
                    
                    showStatus("Geocoding location coordinates...", "text-emerald-600 dark:text-emerald-400 animate-pulse");
                    const submitBtn = form.querySelector('button[type="submit"]');
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Resolving Location...
                    `;
                    
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(currentCity)},${encodeURIComponent(currentCountry)}&limit=1`, {
                            headers: {
                                'Accept-Language': 'en'
                            }
                        });
                        const data = await response.json();
                        
                        if (data && data.length > 0) {
                            latInput.value = parseFloat(data[0].lat).toFixed(6);
                            lngInput.value = parseFloat(data[0].lon).toFixed(6);
                            showStatus("Coordinates updated!", "text-emerald-600 dark:text-emerald-400");
                        } else {
                            // Fallback to searching just the city
                            const response2 = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(currentCity)}&limit=1`, {
                                headers: {
                                    'Accept-Language': 'en'
                                }
                            });
                            const data2 = await response2.json();
                            if (data2 && data2.length > 0) {
                                latInput.value = parseFloat(data2[0].lat).toFixed(6);
                                lngInput.value = parseFloat(data2[0].lon).toFixed(6);
                            }
                        }
                    } catch (err) {
                        console.error("Forward geocoding error:", err);
                    }
                    
                    // Now submit
                    form.submit();
                }
            });

            function showStatus(msg, className) {
                statusDiv.className = `text-[11px] font-bold mt-2 text-center px-2 py-1 bg-slate-50 dark:bg-slate-950 rounded-lg border border-slate-100 dark:border-slate-800 ${className}`;
                statusDiv.textContent = msg;
                statusDiv.classList.remove('hidden');
            }
        });
    </script>
</x-app-layout>
