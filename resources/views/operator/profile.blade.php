@extends('layouts.app')

@section('title', 'Profile Operator')
@section('page-title', 'Sistem Arsip Digital - Operator')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-gray-50 to-blue-50 flex flex-col">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60"
            xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC"
            fill-opacity="0.05"%3E%3Cpath
            d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"
            /%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

        @include('components.navbar-operator')

        <!-- Main Content -->
        <main class="relative mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-grow">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-green-700 font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-red-700 font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-red-700 font-medium">Terjadi kesalahan!</span>
                    </div>
                    <ul class="text-red-600 text-sm ml-8 list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Header Section -->
            <div class="mb-8">
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent mb-2">
                        Profile Operator
                    </h1>
                    <p class="text-gray-600">
                        Kelola informasi akun dan preferensi sistem Anda.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column - Profile Card -->
                <div class="lg:col-span-1">
                    <div class="relative group">
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-blue-400 to-teal-400 rounded-2xl blur opacity-20 group-hover:opacity-30 transition duration-1000">
                        </div>
                        <div class="relative bg-white/95 backdrop-blur-sm rounded-2xl shadow-soft-xl border border-gray-100/50 p-6">
                            <!-- Profile Avatar -->
                            <div class="flex flex-col items-center mb-6">
                                <button type="button" onclick="openChangePhotoModal()" class="relative mb-4 cursor-pointer group">
                                    <div
                                        class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full blur opacity-30">
                                    </div>
                                    <div class="relative w-32 h-32 rounded-full overflow-hidden shadow-lg group-hover:shadow-xl transition-shadow">
                                        @if($user->photo)
                                            <img src="{{ Storage::url($user->photo) }}" 
                                                 alt="{{ $user->name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-blue-500 to-teal-400 flex items-center justify-center">
                                                <span class="text-white text-4xl font-bold">
                                                    {{ $initialAvatar }}
                                                </span>
                                            </div>
                                        @endif
                                        <div class="absolute inset-0 bg-black/40 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>
                                    </div>
                                    @if($user->photo)
                                    <div class="absolute bottom-2 right-2 w-8 h-8 bg-green-500 rounded-full border-4 border-white flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    @endif
                                </button>
                                <h2 class="text-2xl font-bold text-gray-800" id="displayName">{{ $user->name }}</h2>
                                <p class="text-gray-600" id="displayDepartment">{{ $user->department ?? 'Disdukcapil' }}</p>
                                <span class="mt-2 px-3 py-1 bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 text-sm font-medium rounded-full">
                                    {{ ucfirst($user->role) ?? 'Operator' }}
                                </span>
                            </div>

                            <!-- Change Password Button -->
                            <button type="button" onclick="openChangePasswordModal()"
                                class="w-full mb-4 px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 transition-all duration-300 shadow-md hover:shadow-lg">
                                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                                Ubah Password
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Edit Form -->
                <div class="lg:col-span-2">
                    <div class="relative group">
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-blue-400 to-teal-400 rounded-2xl blur opacity-20 group-hover:opacity-30 transition duration-1000">
                        </div>
                        <div class="relative bg-white/95 backdrop-blur-sm rounded-2xl shadow-soft-xl border border-gray-100/50 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-6">Edit Informasi Pribadi</h3>
                            
                            <form method="POST" action="{{ route('operator.profile.update') }}" id="profileForm">
                                @csrf
                                @method('PUT')
                                
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                        <input type="text" id="name" name="name"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300"
                                            value="{{ old('name', $user->name) }}"
                                            required>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                        <input type="email" id="email" name="email"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300"
                                            value="{{ old('email', $user->email) }}"
                                            required>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                                        <input type="text" id="phone" name="phone"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300"
                                            value="{{ old('phone', $user->phone) }}">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">NIP</label>
                                        <input type="text" id="nip" name="nip"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300"
                                            value="{{ old('nip', $user->nip) }}">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Departemen</label>
                                        <input type="text" id="department" name="department"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300"
                                            value="{{ old('department', $user->department ?? 'Disdukcapil') }}">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Posisi/Jabatan</label>
                                        <select name="position" id="position"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300">
                                            <option value="operator" {{ $user->position == 'operator' ? 'selected' : '' }}>Operator</option>
                                            <option value="admin" {{ $user->position == 'admin' ? 'selected' : '' }}>Admin</option>
                                            <option value="supervisor" {{ $user->position == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mt-8 flex justify-end space-x-3">
                                    <button type="button" onclick="resetForm()"
                                        class="mt-2 px-4 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                        Reset
                                    </button>
                                    <button type="submit"
                                        class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md hover:shadow-lg">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="relative py-6 border-t border-gray-100/50 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-sm text-gray-600 mb-4 md:mb-0">
                        © 2024 Sistem Arsip Digital - Disdukcapil. All rights reserved.
                    </div>
                    <div class="flex items-center space-x-6 text-sm text-gray-600">
                        <a href="#" class="hover:text-blue-600 transition-colors">Help Center</a>
                        <a href="#" class="hover:text-blue-600 transition-colors">Terms of Service</a>
                        <a href="#" class="hover:text-blue-600 transition-colors">Privacy Policy</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Modal for Change Photo -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden" id="changePhotoModal">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-semibold text-gray-800">Ubah Foto Profil</h3>
                            <button onclick="closeChangePhotoModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form id="photoForm" enctype="multipart/form-data">
                            @csrf
                            <div class="space-y-4">
                                <!-- Current Photo Preview -->
                                <div class="flex justify-center">
                                    <div class="relative w-32 h-32 rounded-full overflow-hidden shadow-lg">
                                        @if($user->photo)
                                            <img src="{{ Storage::url($user->photo) }}" 
                                                 alt="{{ $user->name }}"
                                                 id="currentPhotoPreview"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div id="currentPhotoPreview" class="w-full h-full bg-gradient-to-br from-blue-500 to-teal-400 flex items-center justify-center">
                                                <span class="text-white text-4xl font-bold">
                                                    {{ $initialAvatar }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Upload New Photo -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Upload Foto Baru</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="photo" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                    <span>Upload file</span>
                                                    <input id="photo" name="photo" type="file" class="sr-only" accept="image/*" onchange="previewPhoto(event)">
                                                </label>
                                                <p class="pl-1">atau drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">
                                                PNG, JPG, GIF hingga 5MB
                                            </p>
                                            <div id="newPhotoPreview" class="hidden mt-4">
                                                <p class="text-sm text-gray-600 mb-2">Preview:</p>
                                                <img id="newPhotoPreviewImg" class="mx-auto h-24 w-24 rounded-full object-cover shadow">
                                            </div>
                                        </div>
                                    </div>
                                    <div id="photoError" class="text-red-500 text-sm mt-2 hidden"></div>
                                </div>
                                
                                <!-- Photo Requirements -->
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <p class="text-sm text-blue-700">
                                        <span class="font-medium">Catatan:</span> Foto profil akan tampil di seluruh sistem. Gunakan foto formal untuk keperluan kerja.
                                    </p>
                                </div>
                            </div>

                            <div class="mt-8 flex space-x-3">
                                <button type="button" onclick="closeChangePhotoModal()"
                                    class="cursor-pointer flex-1 px-4 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                    Batal
                                </button>
                                <button type="button" onclick="uploadPhoto()"
                                    class="cursor-pointer flex-1 px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300">
                                    <span id="uploadButtonText">Simpan Foto</span>
                                    <span id="uploadSpinner" class="hidden ml-2">
                                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for Change Password -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden" id="changePasswordModal">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-semibold text-gray-800">Ubah Password</h3>
                            <button onclick="closeChangePasswordModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('operator.profile.password') }}" id="passwordForm">
                            @csrf
                            @method('PUT')
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                                    <div class="relative">
                                        <input type="password" id="current_password" name="current_password" required
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 pr-10">
                                        <button type="button" onclick="togglePassword('current_password')" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                    <div class="relative">
                                        <input type="password" id="password" name="password" required
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 pr-10">
                                        <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter dengan kombinasi huruf dan angka</p>
                                    @error('password')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                    <div class="relative">
                                        <input type="password" id="password_confirmation" name="password_confirmation" required
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 pr-10">
                                        <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 flex space-x-3">
                                <button type="button" onclick="closeChangePasswordModal()"
                                    class="cursor-pointer flex-1 px-4 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="cursor-pointer flex-1 px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300">
                                    Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Modal Functions
        function openChangePhotoModal() {
            document.getElementById('changePhotoModal').classList.remove('hidden');
        }

        function closeChangePhotoModal() {
            document.getElementById('changePhotoModal').classList.add('hidden');
            document.getElementById('photoError').classList.add('hidden');
            document.getElementById('newPhotoPreview').classList.add('hidden');
            document.getElementById('photo').value = '';
        }

        function openChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.remove('hidden');
        }

        function closeChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.add('hidden');
            document.getElementById('passwordForm').reset();
        }

        // Close modal when clicking outside
        document.getElementById('changePhotoModal')?.addEventListener('click', function(e) {
            if (e.target.id === 'changePhotoModal') {
                closeChangePhotoModal();
            }
        });

        document.getElementById('changePasswordModal')?.addEventListener('click', function(e) {
            if (e.target.id === 'changePasswordModal') {
                closeChangePasswordModal();
            }
        });

        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }

        // Preview photo before upload
        function previewPhoto(event) {
            const input = event.target;
            const previewContainer = document.getElementById('newPhotoPreview');
            const previewImg = document.getElementById('newPhotoPreviewImg');
            const errorDiv = document.getElementById('photoError');
            
            // Reset
            errorDiv.classList.add('hidden');
            errorDiv.textContent = '';
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    errorDiv.textContent = 'File terlalu besar. Maksimal 5MB.';
                    errorDiv.classList.remove('hidden');
                    input.value = '';
                    return;
                }
                
                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    errorDiv.textContent = 'Format file tidak didukung. Gunakan JPEG, PNG, atau GIF.';
                    errorDiv.classList.remove('hidden');
                    input.value = '';
                    return;
                }
                
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                
                reader.readAsDataURL(file);
            }
        }

        // Upload photo via AJAX
        function uploadPhoto() {
            const fileInput = document.getElementById('photo');
            const uploadButton = document.getElementById('uploadButtonText');
            const uploadSpinner = document.getElementById('uploadSpinner');
            const errorDiv = document.getElementById('photoError');
            
            if (!fileInput.files.length) {
                errorDiv.textContent = 'Silakan pilih foto terlebih dahulu.';
                errorDiv.classList.remove('hidden');
                return;
            }
            
            const formData = new FormData();
            formData.append('photo', fileInput.files[0]);
            formData.append('_token', '{{ csrf_token() }}');
            
            // Show loading state
            uploadButton.textContent = 'Mengupload...';
            uploadSpinner.classList.remove('hidden');
            
            // AJAX request
            fetch('{{ route("operator.profile.photo") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update profile photo preview
                    const currentPhotoPreview = document.getElementById('currentPhotoPreview');
                    currentPhotoPreview.innerHTML = `<img src="${data.photo_url}?t=${new Date().getTime()}" 
                                                       alt="{{ $user->name }}"
                                                       class="w-full h-full object-cover">`;
                    
                    // Show success notification
                    showNotification(data.message, 'success');
                    closeChangePhotoModal();
                } else {
                    errorDiv.textContent = data.message;
                    errorDiv.classList.remove('hidden');
                }
            })
            .catch(error => {
                errorDiv.textContent = 'Terjadi kesalahan saat mengupload.';
                errorDiv.classList.remove('hidden');
                console.error('Error:', error);
            })
            .finally(() => {
                // Reset loading state
                uploadButton.textContent = 'Simpan Foto';
                uploadSpinner.classList.add('hidden');
            });
        }

        // Reset form
        function resetForm() {
            document.getElementById('profileForm').reset();
            showNotification('Form telah direset ke nilai awal', 'info');
        }

        // Notification function
        function showNotification(message, type = 'info') {
            // Remove existing notification
            const existingNotification = document.querySelector('.notification');
            if (existingNotification) {
                existingNotification.remove();
            }
            
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-medium transition-all duration-300 transform translate-x-0 notification ${
                type === 'success' ? 'bg-green-500' : 
                type === 'error' ? 'bg-red-500' : 
                'bg-blue-500'
            }`;
            notification.textContent = message;
            
            // Add to document
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }

        // Initialize form with data
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Profile page loaded');
            
            // Auto-hide flash messages after 5 seconds
            setTimeout(() => {
                const flashMessages = document.querySelectorAll('.bg-green-50, .bg-red-50');
                flashMessages.forEach(msg => {
                    msg.style.opacity = '0';
                    msg.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => msg.remove(), 500);
                });
            }, 5000);
        });
    </script>

    <!-- Notification CSS -->
    <style>
        .notification {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
@endsection