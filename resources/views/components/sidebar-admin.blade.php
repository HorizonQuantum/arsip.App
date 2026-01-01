<div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gradient-to-br from-slate-50 via-blue-50/30 to-cyan-50/20">
    <!-- Sidebar Mobile Overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" 
         class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden"
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-400"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    <!-- Sidebar - Diperlebar dari w-64 ke w-72 -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-72 bg-gradient-to-b from-slate-900 via-blue-900 to-indigo-900 shadow-2xl transform transition-transform duration-500 ease-out lg:relative lg:translate-x-0 lg:flex lg:flex-shrink-0 border-r border-indigo-700/40">
        
        <div class="flex flex-col h-full">
            <!-- Sidebar Header - Diperbesar -->
            <div class="flex items-center h-24 px-6">
                <div class="flex items-center space-x-4">
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl blur opacity-40 group-hover:opacity-60 transition-all duration-700"></div>
                        <div class="relative p-3 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl shadow-xl group-hover:shadow-2xl transition-all duration-700">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-xl font-bold text-white truncate">Admin Dashboard</h2>
                        <p class="text-sm text-cyan-300/90 truncate">Sistem Arsip Digital</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar Content - Padding lebih besar -->
            <div class="flex-1 overflow-y-auto py-8 px-5 sidebar-scrollbar">
                <nav class="space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="group flex items-center px-5 py-4 text-sm font-medium rounded-xl transition-all duration-600 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-cyan-600/40 to-blue-600/40 text-white border-l-4 border-cyan-400 shadow-lg' : 'text-slate-300 hover:bg-gradient-to-r hover:from-slate-800/60 hover:to-blue-900/40 hover:text-white hover:translate-x-2 hover:shadow-lg' }}">
                        <div class="relative mr-4">
                            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl blur opacity-0 group-hover:opacity-40 transition-all duration-700"></div>
                            <div class="relative w-10 h-10 bg-slate-800/50 rounded-xl flex items-center justify-center group-hover:bg-slate-700/60 transition-all duration-600 border border-slate-700/50 group-hover:border-cyan-500/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                        </div>
                        <span class="flex-1">Dashboard</span>
                        <div class="w-2 h-2 bg-cyan-400 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-600"></div>
                    </a>

                    <!-- Daftar Pengajuan -->
                    <a href="{{ route('admin.loan-requests.index') }}" 
                       class="group flex items-center px-5 py-4 text-sm font-medium rounded-xl transition-all duration-600 {{ request()->routeIs('admin.requests') ? 'bg-gradient-to-r from-cyan-600/40 to-blue-600/40 text-white border-l-4 border-cyan-400 shadow-lg' : 'text-slate-300 hover:bg-gradient-to-r hover:from-slate-800/60 hover:to-blue-900/40 hover:text-white hover:translate-x-2 hover:shadow-lg' }}">
                        <div class="relative mr-4">
                            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl blur opacity-0 group-hover:opacity-40 transition-all duration-700"></div>
                            <div class="relative w-10 h-10 bg-slate-800/50 rounded-xl flex items-center justify-center group-hover:bg-slate-700/60 transition-all duration-600 border border-slate-700/50 group-hover:border-cyan-500/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                        </div>
                        <span class="flex-1">Daftar Pengajuan</span>
                    </a>

                    <!-- Daftar Arsip -->
                    <a href="{{ route('admin.archives.index') }}" 
                       class="group flex items-center px-5 py-4 text-sm font-medium rounded-xl transition-all duration-600 {{ request()->routeIs('admin.archives') ? 'bg-gradient-to-r from-cyan-600/40 to-blue-600/40 text-white border-l-4 border-cyan-400 shadow-lg' : 'text-slate-300 hover:bg-gradient-to-r hover:from-slate-800/60 hover:to-blue-900/40 hover:text-white hover:translate-x-2 hover:shadow-lg' }}">
                        <div class="relative mr-4">
                            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl blur opacity-0 group-hover:opacity-40 transition-all duration-700"></div>
                            <div class="relative w-10 h-10 bg-slate-800/50 rounded-xl flex items-center justify-center group-hover:bg-slate-700/60 transition-all duration-600 border border-slate-700/50 group-hover:border-cyan-500/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                        </div>
                        <span class="flex-1">Daftar Arsip</span>
                        <div class="w-2 h-2 bg-cyan-400 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-600"></div>
                    </a>

                    <!-- Pelaporan -->
                    <a href="{{ route('admin.reports.index') }}" 
                       class="group flex items-center px-5 py-4 text-sm font-medium rounded-xl transition-all duration-600 {{ request()->routeIs('admin.reports') ? 'bg-gradient-to-r from-cyan-600/40 to-blue-600/40 text-white border-l-4 border-cyan-400 shadow-lg' : 'text-slate-300 hover:bg-gradient-to-r hover:from-slate-800/60 hover:to-blue-900/40 hover:text-white hover:translate-x-2 hover:shadow-lg' }}">
                        <div class="relative mr-4">
                            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl blur opacity-0 group-hover:opacity-40 transition-all duration-700"></div>
                            <div class="relative w-10 h-10 bg-slate-800/50 rounded-xl flex items-center justify-center group-hover:bg-slate-700/60 transition-all duration-600 border border-slate-700/50 group-hover:border-cyan-500/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        </div>
                        <span class="flex-1">Pelaporan</span>
                        <div class="w-2 h-2 bg-cyan-400 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-600"></div>
                    </a>

                    <!-- Kelola Operator -->
                    <a href="{{ route('admin.operators.index') }}" 
                       class="group flex items-center px-5 py-4 text-sm font-medium rounded-xl transition-all duration-600 {{ request()->routeIs('admin.operators') ? 'bg-gradient-to-r from-cyan-600/40 to-blue-600/40 text-white border-l-4 border-cyan-400 shadow-lg' : 'text-slate-300 hover:bg-gradient-to-r hover:from-slate-800/60 hover:to-blue-900/40 hover:text-white hover:translate-x-2 hover:shadow-lg' }}">
                        <div class="relative mr-4">
                            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl blur opacity-0 group-hover:opacity-40 transition-all duration-700"></div>
                            <div class="relative w-10 h-10 bg-slate-800/50 rounded-xl flex items-center justify-center group-hover:bg-slate-700/60 transition-all duration-600 border border-slate-700/50 group-hover:border-cyan-500/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        </div>
                        <span class="flex-1">Kelola Operator</span>
                        <div class="w-2 h-2 bg-cyan-400 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-600"></div>
                    </a>

                    <!-- Profile -->
                    <a href="{{ route('admin.settings.index') }}" 
                       class="group flex items-center px-5 py-4 text-sm font-medium rounded-xl transition-all duration-600 {{ request()->routeIs('admin.settings') ? 'bg-gradient-to-r from-cyan-600/40 to-blue-600/40 text-white border-l-4 border-cyan-400 shadow-lg' : 'text-slate-300 hover:bg-gradient-to-r hover:from-slate-800/60 hover:to-blue-900/40 hover:text-white hover:translate-x-2 hover:shadow-lg' }}">
                        <div class="relative mr-4">
                            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl blur opacity-0 group-hover:opacity-40 transition-all duration-700"></div>
                            <div class="relative w-10 h-10 bg-slate-800/50 rounded-xl flex items-center justify-center group-hover:bg-slate-700/60 transition-all duration-600 border border-slate-700/50 group-hover:border-cyan-500/30">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                        </div>
                        <span class="flex-1">Pengaturan</span>
                        <div class="w-2 h-2 bg-cyan-400 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-600"></div>
                    </a>
                </nav>

                <!-- Divider -->
                <div class="my-8">
                    <div class="border-t border-indigo-700/40"></div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Include Navbar -->
        @include('components.navbar-admin')
        
        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</div>

<style>
    /* Custom scrollbar untuk sidebar */
    .sidebar-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .sidebar-scrollbar::-webkit-scrollbar-track {
        background: rgba(15, 23, 42, 0.3);
        border-radius: 10px;
    }
    .sidebar-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #06b6d4, #3b82f6);
        border-radius: 10px;
    }
    .sidebar-scrollbar::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #0891b2, #2563eb);
    }
</style>