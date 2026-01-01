@extends('layouts.app')

@section('auth-content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 via-gray-50 to-blue-50">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="relative max-w-5xl w-full mx-4">
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Left Side - Enhanced Info Card -->
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-400 to-teal-400 rounded-3xl blur opacity-20 group-hover:opacity-30 transition duration-1000"></div>
                <div class="relative bg-white/90 backdrop-blur-sm rounded-2xl shadow-soft-xl border border-gray-100/50 p-8 flex flex-col justify-center transform transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <div class="mb-8">
                        <!-- Logo & Title -->
                        <div class="flex items-center space-x-4 mb-8">
                            <div class="relative">
                                <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-teal-400 rounded-xl blur opacity-30"></div>
                                <div class="relative p-3 bg-gradient-to-br from-blue-500 to-teal-400 rounded-xl shadow-lg">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h1 class="font-heading text-2xl font-bold bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent">
                                    Sistem Arsip Digital
                                </h1>
                                <p class="text-gray-500 text-sm mt-1">Dinas Kependudukan dan Pencatatan Sipil</p>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <p class="text-gray-700 mb-8 leading-relaxed">
                            Sistem terintegrasi untuk manajemen arsip kependudukan yang efisien. 
                            Dengan teknologi modern untuk akses cepat, pencarian instan, dan pelacakan real-time.
                        </p>
                        
                        <!-- Features -->
                        <div class="space-y-5">
                            <div class="flex items-start space-x-4 group/feature">
                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl flex items-center justify-center shadow-inner group-hover/feature:shadow-md transition-all">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Pencarian Instan</h4>
                                    <p class="text-sm text-gray-600 mt-1">Temukan arsip dalam hitungan detik dengan sistem pencarian canggih</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4 group/feature">
                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-green-50 to-green-100 rounded-xl flex items-center justify-center shadow-inner group-hover/feature:shadow-md transition-all">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Notifikasi Real-time</h4>
                                    <p class="text-sm text-gray-600 mt-1">Dapatkan notifikasi WhatsApp langsung untuk setiap update</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4 group/feature">
                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl flex items-center justify-center shadow-inner group-hover/feature:shadow-md transition-all">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Pelacakan Lengkap</h4>
                                    <p class="text-sm text-gray-600 mt-1">Monitor status peminjaman dari awal hingga pengembalian</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Guide -->
                    <div class="mt-8 pt-6 border-t border-gray-200/50 mb-[48px]">
                        <div class="bg-gradient-to-r from-blue-50/50 to-teal-50/50 rounded-xl p-4">
                            <h4 class="font-medium text-gray-800 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Petunjuk Akses
                            </h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li class="flex items-center">
                                    <div class="w-1.5 h-1.5 bg-blue-400 rounded-full mr-2"></div>
                                    <span>Operator: Daftar menggunakan email dinas resmi</span>
                                </li>
                                <li class="flex items-center">
                                    <div class="w-1.5 h-1.5 bg-teal-400 rounded-full mr-2"></div>
                                    <span>Admin: Hubungi superadmin untuk aktivasi akun</span>
                                </li>
                                <li class="flex items-center">
                                    <div class="w-1.5 h-1.5 bg-purple-400 rounded-full mr-2"></div>
                                    <span>Support: IT Support tersedia pada jam kerja</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Enhanced Auth Forms -->
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-slate-400 to-gray-300 rounded-3xl blur opacity-10 group-hover:opacity-20 transition duration-1000"></div>
                <div class="relative bg-white/95 backdrop-blur-sm rounded-2xl shadow-soft-xl border border-gray-100 p-8 transform transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <!-- Tabs with gradient indicator -->
                    <div x-data="{ activeTab: 'login' }" class="space-y-6">
                        <div class="relative">
                            <div class="flex space-x-1 bg-gray-100/50 p-1 rounded-xl">
                                <button @click="activeTab = 'login'" 
                                        :class="activeTab === 'login' ? 'text-gray-800 shadow-sm' : 'cursor-pointer text-gray-500 hover:text-gray-700'"
                                        class="flex-1 py-3 px-4 rounded-lg font-medium transition-all duration-300 relative">
                                    <span class="relative z-10">Masuk</span>
                                    <div x-show="activeTab === 'login'" 
                                         class="absolute inset-0 bg-white rounded-lg shadow-sm"
                                         x-transition:enter="transition ease-out duration-300"
                                         x-transition:enter-start="opacity-0 scale-95"
                                         x-transition:enter-end="opacity-100 scale-100"></div>
                                </button>
                                <button @click="activeTab = 'register'"
                                        :class="activeTab === 'register' ? 'text-gray-800 shadow-sm' : 'cursor-pointer text-gray-500 hover:text-gray-700'"
                                        class="flex-1 py-3 px-4 rounded-lg font-medium transition-all duration-300 relative">
                                    <span class="relative z-10">Daftar</span>
                                    <div x-show="activeTab === 'register'" 
                                         class="absolute inset-0 bg-white rounded-lg shadow-sm"
                                         x-transition:enter="transition ease-out duration-300"
                                         x-transition:enter-start="opacity-0 scale-95"
                                         x-transition:enter-end="opacity-100 scale-100"></div>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Login Form -->
                        <form x-show="activeTab === 'login'" 
                              x-transition:enter="transition ease-out duration-300"
                              x-transition:enter-start="opacity-0 translate-y-2"
                              x-transition:enter-end="opacity-100 translate-y-0"
                              method="POST" action="{{ route('login') }}" class="space-y-6">
                            @csrf
                            
                            <!-- Email -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">NIP</label>
                                <div class="relative group/input">
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg blur opacity-0 group-hover/input:opacity-20 transition duration-300"></div>
                                    <input type="text" name="nip" required 
                                           class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                           placeholder="Masukkan nomor NIP">
                                    <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Password -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Password</label>
                                <div class="relative group/input">
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg blur opacity-0 group-hover/input:opacity-20 transition duration-300"></div>
                                    <input type="password" name="password" required 
                                           class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                           placeholder="••••••••">
                                    <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Options -->
                            <div class="flex items-center justify-between">
                                <label class="flex items-center group cursor-pointer">
                                    <div class="relative">
                                        <input type="checkbox" name="remember" class="sr-only peer">
                                        <div class="w-4 h-4 border border-gray-300 rounded peer-checked:border-blue-500 peer-checked:bg-blue-500 transition-all duration-200 flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-800 transition">Ingat saya</span>
                                </label>
                                <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                    Lupa password?
                                </a>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" 
                                    class="cursor-pointer w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                <span class="flex items-center justify-center">
                                    Masuk ke Sistem
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </span>
                            </button>
                        </form>
                        
                        <!-- Register Form -->
                        <form x-show="activeTab === 'register'"
                              x-transition:enter="transition ease-out duration-300"
                              x-transition:enter-start="opacity-0 translate-y-2"
                              x-transition:enter-end="opacity-100 translate-y-0"
                              method="POST" action="{{ route('register') }}" class="space-y-5">
                            @csrf
                            
                            <!-- Name -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input type="text" name="name" required 
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                       placeholder="Nama lengkap">
                            </div>
                            
                            <!-- Email -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Email Dinas</label>
                                <input type="email" name="email" required 
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                       placeholder="nama@disdukcapil.go.id">
                            </div>
                            
                            <!-- NIP -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">NIP</label>
                                <input type="text" name="nip" required 
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                       placeholder="Masukkan nomor NIP">
                            </div>

                            <!-- WhatsApp -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                                <div class="flex">
                                    <div class="flex-shrink-0 px-3 py-3 bg-gray-50 border border-r-0 border-gray-200 rounded-l-lg text-gray-500">
                                        +62
                                    </div>
                                    <input type="tel" name="phone" 
                                           class="flex-1 px-4 py-3 border border-gray-200 rounded-r-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                           placeholder="812-3456-7890">
                                </div>
                                <p class="text-xs text-gray-500">Untuk notifikasi peminjaman arsip</p>
                            </div>
                            
                            <!-- Password -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Password</label>
                                <input type="password" name="password" required 
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                       placeholder="Minimal 6 karakter">
                            </div>
                            
                            <!-- Confirm Password -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" required 
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                       placeholder="Ulangi password">
                            </div>
                            
                            <input type="hidden" name="role" value="operator">
                            
                            <!-- Submit Button -->
                            <button type="submit" 
                                    class="cursor-pointer w-full py-3.5 px-4 bg-gradient-to-r from-teal-600 to-teal-700 text-white font-medium rounded-lg hover:from-teal-700 hover:to-teal-800 focus:ring-2 focus:ring-teal-300 focus:ring-offset-2 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                <span class="flex items-center justify-center">
                                    Daftar sebagai Operator
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                    </svg>
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-10">
            <div class="inline-flex items-center space-x-6 text-sm text-gray-500">
                <a href="#" class="hover:text-gray-800 transition-colors">Kebijakan Privasi</a>
                <div class="w-1 h-1 bg-gray-300 rounded-full"></div>
                <a href="#" class="hover:text-gray-800 transition-colors">Bantuan</a>
                <div class="w-1 h-1 bg-gray-300 rounded-full"></div>
                <a href="#" class="hover:text-gray-800 transition-colors">Kontak IT Support</a>
            </div>
            <p class="mt-4 text-sm text-gray-400">
                © {{ date('Y') }} Dinas Kependudukan dan Pencatatan Sipil. Hak Cipta Dilindungi.
            </p>
        </div>
    </div>
</div>

<style>
    .shadow-soft-xl {
        box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
    }
    
    .border-gray-100\/50 {
        border-color: rgba(243, 244, 246, 0.5);
    }
    
    .bg-white\/90 {
        background-color: rgba(255, 255, 255, 0.9);
    }
    
    .backdrop-blur-sm {
        backdrop-filter: blur(8px);
    }
    
    input:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>

<script>
    // Smooth tab transitions
    document.addEventListener('alpine:init', () => {
        // Add any additional interactivity here
    });
</script>
@endsection