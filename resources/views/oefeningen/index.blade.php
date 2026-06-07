<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exercises Library') }}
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
                        <h3 class="text-xl font-bold text-gray-900">Available Exercises</h3>
                        <p class="text-sm text-gray-500">Manage and explore your workout routines</p>
                    </div>
                    <a href="{{ route('oefeningen.create') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New Exercise
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 text-gray-400 text-xs uppercase tracking-widest">
                                <th class="px-8 py-4 font-semibold">Image</th>
                                <th class="px-8 py-4 font-semibold">Name & Category</th>
                                <th class="px-8 py-4 font-semibold">Description</th>
                                <th class="px-8 py-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($oefeningen as $oefening)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-8 py-4">
                                        <img src="{{ $oefening->foto }}" alt="{{ $oefening->naam }}" class="w-12 h-12 rounded-xl object-cover shadow-sm border border-gray-100">
                                    </td>
                                    <td class="px-8 py-4">
                                        <div class="font-bold text-gray-900">{{ $oefening->naam }}</div>
                                        <div class="text-xs font-medium text-indigo-500 uppercase tracking-tighter">{{ $oefening->category->name ?? 'Uncategorized' }}</div>
                                    </td>
                                    <td class="px-8 py-4 text-sm text-gray-500 max-w-xs truncate">
                                        {{ $oefening->beschrijving }}
                                    </td>
                                    <td class="px-8 py-4 text-right space-x-2">
                                        <div class="inline-flex rounded-lg shadow-sm">
                                            <a href="{{ route('oefeningen.show', $oefening->id) }}" class="p-2 text-gray-400 hover:text-indigo-600 transition-colors" title="View">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <a href="{{ route('oefeningen.edit', $oefening->id) }}" class="p-2 text-gray-400 hover:text-emerald-600 transition-colors" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <form action="{{ route('oefeningen.destroy', $oefening->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition-colors" onclick="return confirm('Are you sure?')" title="Delete">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-12 text-center text-gray-400">
                                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        No exercises found. Start by creating one!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-100">
                    {{ $oefeningen->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
