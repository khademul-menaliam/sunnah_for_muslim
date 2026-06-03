<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                    ✏️ Edit User: {{ $user->name }}
                </h2>
            </div>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl font-bold text-sm hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                ← Back to Users
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="block w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm text-sm">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="block w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm text-sm">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="city" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">City</label>
                    <input id="city" type="text" name="city" value="{{ old('city', $user->city) }}" class="block w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm text-sm">
                </div>
                <div>
                    <label for="country" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">Country</label>
                    <input id="country" type="text" name="country" value="{{ old('country', $user->country) }}" class="block w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-800 dark:text-slate-100 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm text-sm">
                </div>
            </div>

            <!-- Admin Role Toggle -->
            <div class="flex items-center gap-3 pt-3 border-t border-slate-100 dark:border-slate-800">
                <input type="checkbox" id="is_admin" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }} class="w-5 h-5 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800">
                <label for="is_admin" class="text-sm font-bold text-slate-700 dark:text-slate-300">Grant Admin Privileges</label>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
