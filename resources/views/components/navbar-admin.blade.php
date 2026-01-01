<!-- resources/views/components/navbar-admin.blade.php -->
<nav class="sticky top-0 z-40 bg-gradient-to-r from-slate-800 via-blue-900 to-indigo-900 shadow-xl border-b border-indigo-800/50 backdrop-blur-sm bg-opacity-95">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left: Brand & Mobile Menu -->
            <div class="flex items-center">
                <!-- Mobile menu button -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg text-blue-300 hover:text-white hover:bg-blue-800/30 transition-all duration-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                
                <!-- Brand -->
                <div class="ml-4 lg:ml-0 flex items-center space-x-3">
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-all duration-500"></div>
                        <div class="relative p-2 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl shadow-lg group-hover:shadow-xl transition-all duration-500">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h1 class="font-heading font-bold text-white tracking-tight">
                            Admin Arsip Digital
                        </h1>
                        <p class="text-xs text-cyan-300/80">Control Panel v2.0</p>
                    </div>
                </div>
            </div>

            <!-- Right: User Menu & Notifications -->
            <div class="flex items-center space-x-3">
                <!-- Notifications -->
                <div class="relative group">
                    <button class="relative p-2.5 text-blue-300 hover:text-white hover:bg-blue-800/30 rounded-xl transition-all duration-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-gradient-to-r from-red-500 to-pink-500 rounded-full animate-pulse border border-white/50"></span>
                    </button>
                    
                    <!-- Notification Dropdown -->
                    <div class="absolute right-0 mt-2 w-80 bg-gradient-to-b from-slate-800 to-slate-900 rounded-xl shadow-2xl border border-slate-700/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-500 transform translate-y-2 group-hover:translate-y-0 z-50">
                        <div class="p-4 border-b border-slate-700/50">
                            <h3 class="font-medium text-white">Notifikasi</h3>
                            <p class="text-xs text-slate-400">12 belum dibaca</p>
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            <!-- Notification items here -->
                        </div>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-3 group">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-full blur opacity-30 group-hover:opacity-50 transition-all duration-500"></div>
                        <div class="relative w-9 h-9 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-full flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-500">
                            <span class="text-white font-bold text-sm">AD</span>
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 rounded-full border-2 border-slate-900"></div>
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm font-medium text-white">Admin Utama</p>
                        <p class="text-xs text-cyan-300/80">Super Admin</p>
                    </div>
                    <svg class="w-5 h-5 text-blue-300 group-hover:text-white transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</nav>