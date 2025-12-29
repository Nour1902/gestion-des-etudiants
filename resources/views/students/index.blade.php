<x-app-layout>
    <x-slot name="header">
        <h2
            class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-pink-500 leading-tight">
            {{ __('Student Management') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen relative">
        <!-- Decoration Bubbles -->
        <div
            class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-200 rounded-full blur-3xl opacity-20 pointer-events-none">
        </div>
        <div
            class="absolute bottom-0 right-0 translate-x-1/2 translate-y-1/2 w-96 h-96 bg-pink-200 rounded-full blur-3xl opacity-20 pointer-events-none">
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">

            <!-- Stats / Info or just a nice Card -->
            <div
                class="bg-gray-800/60 backdrop-blur-xl overflow-hidden shadow-2xl sm:rounded-3xl border border-white/10">
                <div class="p-8">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                        <div>
                            <h3 class="text-3xl font-extrabold text-white tracking-tight">Student Directory</h3>
                            <p class="text-gray-400 mt-1">Manage your academic roster with ease.</p>
                        </div>
                        <a href="{{ route('students.create') }}"
                            class="group relative inline-flex items-center justify-center px-8 py-3 text-base font-bold text-white transition-all duration-200 bg-indigo-600 font-pj rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 hover:bg-indigo-700 shadow-lg hover:shadow-indigo-500/30 transform hover:-translate-y-1">
                            <span class="mr-2 text-lg">+</span> Add New Student
                            <div
                                class="absolute inset-0 rounded-full ring-2 ring-white/20 group-hover:ring-white/40 transition-all">
                            </div>
                        </a>
                    </div>

                    @if(session('success'))
                        <div
                            class="bg-green-50 border-1 border-green-200 text-green-700 p-4 rounded-2xl mb-6 flex items-center shadow-sm animate-fade-in-down">
                            <svg class="w-6 h-6 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-hidden rounded-2xl border border-gray-100 shadow-sm">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th
                                        class="py-4 px-6 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                                        Student</th>
                                    <th
                                        class="py-4 px-6 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                                        Contact</th>
                                    <th
                                        class="py-4 px-6 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                                        Course</th>
                                    <th
                                        class="py-4 px-6 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($students as $student)
                                    <tr class="hover:bg-indigo-50/30 transition-colors duration-200 group">
                                        <td class="py-5 px-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-12 w-12 relative">
                                                    @if($student->avatar)
                                                        <img src="{{ asset('storage/' . $student->avatar) }}" alt="Avatar"
                                                            class="h-12 w-12 rounded-full object-cover border-2 border-white shadow-md ring-2 ring-indigo-100 group-hover:ring-indigo-300 transition-all">
                                                    @else
                                                        <div
                                                            class="h-12 w-12 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-xl shadow-md ring-2 ring-indigo-100 group-hover:ring-indigo-300 transition-all">
                                                            {{ substr($student->name, 0, 1) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-bold text-gray-900">{{ $student->name }}</div>
                                                    <div class="text-xs text-gray-500">Joined
                                                        {{ $student->created_at->format('M Y') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-5 px-6 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-600 flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-indigo-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                {{ $student->email }}
                                            </div>
                                        </td>
                                        <td class="py-5 px-6 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700 border border-purple-200">
                                                {{ $student->course }}
                                            </span>
                                        </td>
                                        <td class="py-5 px-6 whitespace-nowrap text-center text-sm font-medium">
                                            <div
                                                class="flex items-center justify-center space-x-3 opacity-80 group-hover:opacity-100 transition-opacity">
                                                <a href="{{ route('students.edit', $student) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 p-2 hover:bg-indigo-50 rounded-lg transition-colors"
                                                    title="Edit">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                        </path>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('students.destroy', $student) }}" method="POST"
                                                    class="inline-block"
                                                    onsubmit="return confirm('Are you sure you want to delete this student?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-500 hover:text-red-700 p-2 hover:bg-red-50 rounded-lg transition-colors"
                                                        title="Delete">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-12 text-center">
                                            <div class="text-gray-400 mb-2">
                                                <svg class="w-16 h-16 mx-auto opacity-50" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <p class="text-lg font-medium text-gray-500">No students found.</p>
                                            <p class="text-gray-400 text-sm mt-1">Get started by creating a new student.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8">
                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>