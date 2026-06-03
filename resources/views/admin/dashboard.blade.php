<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
            🛡️ Admin Dashboard
        </h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
            Manage data, view user messages, and oversee the Sunnah of Life application.
        </p>
    </x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="p-3 bg-emerald-50 dark:bg-emerald-950/40 rounded-2xl text-emerald-600 dark:text-emerald-400 text-2xl">
                👥
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Total Users</p>
                <h3 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100">{{ $userCount }}</h3>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="p-3 bg-blue-50 dark:bg-blue-950/40 rounded-2xl text-blue-600 dark:text-blue-400 text-2xl">
                📚
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Hadiths</p>
                <h3 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100">{{ $hadithCount }}</h3>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="p-3 bg-amber-50 dark:bg-amber-950/40 rounded-2xl text-amber-600 dark:text-amber-400 text-2xl">
                ✨
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Sunnahs</p>
                <h3 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100">{{ $sunnahCount }}</h3>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="p-3 bg-rose-50 dark:bg-rose-950/40 rounded-2xl text-rose-600 dark:text-rose-400 text-2xl">
                ✉️
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Messages</p>
                <h3 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100">{{ $suggestionCount }}</h3>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Quick Actions & Management -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4 border-b border-slate-50 dark:border-slate-800 pb-2">
                    🛠️ Manage Data
                </h3>
                
                <div class="space-y-3">
                    <a href="{{ route('admin.users.index') }}" class="block p-3 rounded-xl border border-slate-100 dark:border-slate-800 hover:border-emerald-200 dark:hover:border-emerald-900/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-slate-700 dark:text-slate-300">👥 View & Manage Users</span>
                            <span class="text-emerald-500">→</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.hadiths.create') ?? '#' }}" class="block p-3 rounded-xl border border-slate-100 dark:border-slate-800 hover:border-emerald-200 dark:hover:border-emerald-900/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-slate-700 dark:text-slate-300">➕ Add New Hadith</span>
                            <span class="text-emerald-500">→</span>
                        </div>
                    </a>
                    <a href="{{ route('hadiths.index') }}" class="block p-3 rounded-xl border border-slate-100 dark:border-slate-800 hover:border-emerald-200 dark:hover:border-emerald-900/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-slate-700 dark:text-slate-300">📚 View Hadith Library</span>
                            <span class="text-emerald-500">→</span>
                        </div>
                    </a>
                    
                    <div class="mt-6 pt-4 border-t border-slate-50 dark:border-slate-800">
                        <p class="text-xs text-slate-400 mb-2 font-bold uppercase tracking-wider">Coming Soon</p>
                        <div class="opacity-50 pointer-events-none space-y-3">
                            <div class="p-3 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950">
                                <span class="font-bold text-sm text-slate-500">Manage Sunnahs</span>
                            </div>
                            <div class="p-3 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950">
                                <span class="font-bold text-sm text-slate-500">Manage Halal Foods</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: User Messages / Suggestions -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
                <div class="flex justify-between items-center mb-6 border-b border-slate-50 dark:border-slate-800 pb-3">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">
                        📨 Recent User Messages & Suggestions
                    </h3>
                </div>

                @if($suggestions->isEmpty())
                    <div class="text-center py-10 bg-slate-50 dark:bg-slate-950 rounded-2xl border border-slate-100 dark:border-slate-800">
                        <span class="text-3xl">📭</span>
                        <h4 class="text-sm font-bold text-slate-600 dark:text-slate-400 mt-3">No messages yet.</h4>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($suggestions as $msg)
                            <div class="p-4 rounded-2xl border border-slate-100 dark:border-slate-800 hover:shadow-md transition bg-slate-50 dark:bg-slate-900/50">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold text-xs">
                                            {{ strtoupper(substr($msg->email ?? 'Anon', 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-sm text-slate-800 dark:text-slate-200">{{ $msg->email ?? 'Anonymous User' }}</span>
                                            <div class="text-[10px] text-slate-400">{{ $msg->created_at->diffForHumans() }} • IP: {{ $msg->ip_address }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed bg-white dark:bg-slate-950 p-3 rounded-xl border border-slate-100 dark:border-slate-800">
                                    {{ $msg->message }}
                                </div>
                                @if($msg->image_path)
                                    <div class="mt-3">
                                        <a href="{{ Storage::url($msg->image_path) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-blue-500 hover:underline">
                                            🖼️ View Attached Image
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-6">
                        {{ $suggestions->links() }}
                    </div>
                @endif
            </div>
        </div>
        
    </div>
</x-app-layout>
