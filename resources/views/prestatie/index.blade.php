<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Performances History') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-400 text-emerald-700 rounded-r-xl shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-white">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Performance Log</h3>
                        <p class="text-sm text-gray-500">Track your progress over time</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 text-gray-400 text-xs uppercase tracking-widest">
                                <th class="px-8 py-4 font-semibold">Exercise</th>
                                <th class="px-8 py-4 font-semibold text-center">Score / Reps</th>
                                <th class="px-8 py-4 font-semibold">Date</th>
                                <th class="px-8 py-4 font-semibold">Time Interval</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($prestaties as $prestatie)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="font-bold text-gray-900">{{ $prestatie->oefening->naam }}</div>
                                        <div class="text-xs text-gray-400 uppercase tracking-tighter">Achievement</div>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        <span class="inline-flex items-center px-4 py-1 rounded-full text-sm font-black bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $prestatie->aantal }} Reps
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-gray-600 font-medium">
                                        {{ \Carbon\Carbon::parse($prestatie->Datum)->format('D, M d, Y') }}
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center text-sm text-gray-500">
                                            <svg class="w-4 h-4 mr-1 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $prestatie->Starttijd }} - {{ $prestatie->Eindtijd }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-12 text-center text-gray-400">
                                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                        You haven't recorded any performances yet. Time to hit the gym!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-100">
                    {{ $prestaties->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
