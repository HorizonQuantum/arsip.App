<!-- Navbar -->
<nav class="relative bg-white/90 backdrop-blur-sm border-b border-gray-100/50 shadow-soft-lg z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo & Brand -->
            <div class="flex items-center">
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-blue-500 to-teal-400 rounded-xl blur opacity-30">
                        </div>
                        <div class="relative p-2 bg-gradient-to-br from-blue-500 to-teal-400 rounded-xl shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h1
                            class="font-heading font-bold bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent">
                            Sistem Arsip
                        </h1>
                        <p class="text-xs text-gray-500">Operator Dashboard</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex items-center space-x-1">
                <!-- Request Baru - Active -->
                <a href="{{ route('operator.loan-requests.create') }}"
                    class="group relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->routeIs('operator.loan-requests.create') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Request Baru
                    </span>
                    @if (request()->routeIs('operator.loan-requests.create'))
                        <div
                            class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full transition-all duration-300">
                        </div>
                    @else
                        <div
                            class="absolute bottom-0 left-1/2 right-1/2 h-0.5 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full opacity-0 group-hover:left-0 group-hover:right-0 group-hover:opacity-100 transition-all duration-300">
                        </div>
                    @endif
                </a>

                <!-- Arsip Tersedia -->
                <a href="{{ route('operator.all-archive-old') }}"
                    class="group relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->routeIs('operator.all-archive-old') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Arsip Tersedia
                    </span>
                    @if (request()->routeIs('operator.all-archive-old'))
                        <div
                            class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full transition-all duration-300">
                        </div>
                    @else
                        <div
                            class="absolute bottom-0 left-1/2 right-1/2 h-0.5 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full opacity-0 group-hover:left-0 group-hover:right-0 group-hover:opacity-100 transition-all duration-300">
                        </div>
                    @endif
                </a>

                <!-- Arsip Dipinjam -->
                <a href="{{ route('operator.borrowed-old') }}"
                    class="group relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->routeIs('operator.borrowed-old') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Arsip Dipinjam
                    </span>
                    @if (request()->routeIs('operator.borrowed-old'))
                        <div
                            class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full transition-all duration-300">
                        </div>
                    @else
                        <div
                            class="absolute bottom-0 left-1/2 right-1/2 h-0.5 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full opacity-0 group-hover:left-0 group-hover:right-0 group-hover:opacity-100 transition-all duration-300">
                        </div>
                    @endif
                </a>

                <!-- Profile -->
                <a href="{{ route('operator.profile-old') }}"
                    class="group relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->routeIs('operator.profile-old') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profile
                    </span>
                    @if (request()->routeIs('operator.profile-old'))
                        <div
                            class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full transition-all duration-300">
                        </div>
                    @else
                        <div
                            class="absolute bottom-0 left-1/2 right-1/2 h-0.5 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full opacity-0 group-hover:left-0 group-hover:right-0 group-hover:opacity-100 transition-all duration-300">
                        </div>
                    @endif
                </a>
            </div>

            <!-- User Menu -->
            <div class="flex items-center">
                <!-- Profile Dropdown - Fixed Version -->
                <div class="relative group" style="z-index: 9999;" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open" type="button" 
                            class="flex items-center space-x-3 hover:opacity-90 transition-opacity focus:outline-none relative z-50">
                        <div class="relative">
                            @if(auth()->user()->photo)
                                <!-- Jika user memiliki foto profil -->
                                <div class="relative w-10 h-10 rounded-full overflow-hidden ring-2 ring-white shadow-lg">
                                    <img src="{{ Storage::url(auth()->user()->photo) }}" 
                                         alt="{{ auth()->user()->name }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @else
                                <!-- Jika tidak ada foto, tampilkan initial avatar -->
                                <div class="relative">
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-teal-400 rounded-full blur opacity-30"></div>
                                    <div class="relative w-10 h-10 bg-gradient-to-br from-blue-500 to-teal-400 rounded-full flex items-center justify-center shadow-lg ring-2 ring-white">
                                        <span class="text-white font-bold text-sm uppercase">
                                            @php
                                                // Generate proper initials (ambil 2 huruf pertama dari nama)
                                                $name = auth()->user()->name;
                                                $initials = '';
                                                $words = explode(' ', $name);
                                                foreach ($words as $word) {
                                                    if (strlen($initials) < 2) {
                                                        $initials .= strtoupper(substr($word, 0, 1));
                                                    }
                                                }
                                                echo $initials;
                                            @endphp
                                        </span>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Online indicator -->
                            <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                        </div>
                        
                        <div class="text-left hidden md:block">
                            <p class="text-sm font-medium text-gray-800 truncate max-w-[150px]">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ auth()->user()->department ?? 'Operator' }}
                            </p>
                        </div>
                        
                        <!-- Dropdown arrow -->
                        <svg :class="{'rotate-180': open}" 
                             class="w-4 h-4 text-gray-400 transition-transform duration-200" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2"
                         style="z-index: 99999;"
                         class="fixed top-16 mt-0 w-56 bg-white rounded-xl shadow-2xl border border-gray-100 py-2">
                        
                        <!-- Header info -->
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-800 truncate">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs text-gray-500 truncate">
                                {{ auth()->user()->email }}
                            </p>
                            <p class="text-xs text-teal-600 font-medium mt-1">
                                {{ auth()->user()->position ? ucfirst(auth()->user()->position) : 'Operator' }}
                            </p>
                        </div>
                        
                        <!-- Menu items -->
                        <div class="py-1">
                            <a href="{{ route('operator.profile-old') }}" 
                               @click="open = false"
                               class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profile Saya
                            </a>
                            
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            <!-- Logout Form -->
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit"
                                        @click="open = false"
                                        class="flex items-center w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors">
                                    <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>