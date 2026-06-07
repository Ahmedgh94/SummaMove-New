<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Welcome back,') }} {{ Auth::user()->name }}!
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hero Greeting Card -->
            <div class="relative overflow-hidden bg-indigo-600 rounded-2xl shadow-xl mb-8">
                <div class="px-8 py-10 relative z-10">
                    <h3 class="text-3xl font-bold text-white mb-2">
                        @php
                            $hour = date('H');
                            $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
                        @endphp
                        {{ $greeting }}, {{ Auth::user()->name }}! 👋
                    </h3>
                    <p class="text-indigo-100 text-lg max-w-xl">
                        Ready to crush your fitness goals today? Track your progress and stay consistent!
                    </p>
                </div>
                <!-- Abstract Background Decoration -->
                <div class="absolute top-0 right-0 -mt-20 -mr-20 opacity-20">
                    <svg width="400" height="400" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="200" cy="200" r="200" fill="white"/>
                    </svg>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <a href="{{ route('prestaties.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="flex items-center space-x-4">
                        <div class="bg-indigo-100 p-3 rounded-xl group-hover:bg-indigo-600 transition-colors">
                            <svg class="w-6 h-6 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">View Performances</h4>
                            <p class="text-sm text-gray-500">Check your latest achievements</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('oefeningen.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="flex items-center space-x-4">
                        <div class="bg-emerald-100 p-3 rounded-xl group-hover:bg-emerald-600 transition-colors">
                            <svg class="w-6 h-6 text-emerald-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Explore Exercises</h4>
                            <p class="text-sm text-gray-500">Find new routines</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('profile.edit') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="flex items-center space-x-4">
                        <div class="bg-orange-100 p-3 rounded-xl group-hover:bg-orange-600 transition-colors">
                            <svg class="w-6 h-6 text-orange-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">My Profile</h4>
                            <p class="text-sm text-gray-500">Update your preferences</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Stats Bar -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Community Members</p>
                            <p class="text-2xl font-black text-gray-900">{{ $stats['users_count'] }}</p>
                        </div>
                        <div class="text-indigo-200">
                            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Exercises Available</p>
                            <p class="text-2xl font-black text-gray-900">{{ $stats['exercises_count'] }}</p>
                        </div>
                        <div class="text-emerald-200">
                            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Workouts</p>
                            <p class="text-2xl font-black text-gray-900">{{ $stats['performances_count'] }}</p>
                        </div>
                        <div class="text-orange-200">
                            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Recent Activity</h3>
                    <a href="{{ route('prestaties.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-gray-400 text-xs uppercase tracking-widest bg-gray-50/50">
                                <th class="px-8 py-4 font-medium">Member</th>
                                <th class="px-8 py-4 font-medium">Exercise</th>
                                <th class="px-8 py-4 font-medium text-center">Score</th>
                                <th class="px-8 py-4 font-medium">Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($stats['recent_performances'] as $performance)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs mr-3">
                                                {{ substr($performance->gebruiker->name, 0, 1) }}
                                            </div>
                                            <span class="text-sm font-semibold text-gray-700">{{ $performance->gebruiker->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-gray-600 font-medium">
                                        {{ $performance->oefening->naam }}
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">
                                            {{ $performance->aantal }} reps
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-gray-400">
                                        {{ \Carbon\Carbon::parse($performance->Datum)->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
