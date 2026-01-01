@extends('layouts.app-admin')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                    Pengaturan
                </h1>
                <p class="text-gray-600 mt-1">Kelola profil, keamanan, dan pengaturan sistem</p>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-green-800 font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.846-.833-2.616 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <span class="text-red-800 font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Profile Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Profile Information Card -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Informasi Profil</h3>

                    <form action="{{ route('admin.settings.update-profile') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                    required
                                    class="w-full px-3 py-2 border {{ $errors->profile->has('name') ? 'border-red-300' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                                @error('name', 'profile')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                    required
                                    class="w-full px-3 py-2 border {{ $errors->profile->has('email') ? 'border-red-300' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                                @error('email', 'profile')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nomor Telepon
                                </label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                    class="w-full px-3 py-2 border {{ $errors->profile->has('phone') ? 'border-red-300' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                                @error('phone', 'profile')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nip" class="block text-sm font-medium text-gray-700 mb-1">
                                    NIP
                                </label>
                                <input type="text" id="nip" value="{{ $user->nip }}" readonly
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="department" class="block text-sm font-medium text-gray-700 mb-1">
                                    Departemen
                                </label>
                                <input type="text" id="department" value="{{ $user->department ?? '-' }}" readonly
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 cursor-not-allowed">
                            </div>

                            <div>
                                <label for="position" class="block text-sm font-medium text-gray-700 mb-1">
                                    Jabatan
                                </label>
                                <input type="text" id="position" value="{{ $user->position ?? '-' }}" readonly
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 cursor-not-allowed">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <div class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 cursor-not-allowed">
                                <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                    {{ $user->isAdmin() ? 'Admin' : 'Operator' }}
                                </span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-200">
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password Card -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Ubah Password</h3>

                    <form action="{{ route('admin.settings.update-password') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">
                                Password Saat Ini <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="current_password" id="current_password" required
                                class="w-full px-3 py-2 border {{ $errors->password->has('current_password') ? 'border-red-300' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                            @error('current_password', 'password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">
                                    Password Baru <span class="text-red-500">*</span>
                                </label>
                                <input type="password" name="new_password" id="new_password" required
                                    class="w-full px-3 py-2 border {{ $errors->password->has('new_password') ? 'border-red-300' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                                @error('new_password', 'password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="new_password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-1">
                                    Konfirmasi Password Baru <span class="text-red-500">*</span>
                                </label>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                            <p class="text-sm text-blue-800 font-medium mb-1">Persyaratan Password:</p>
                            <ul class="text-xs text-blue-700 space-y-1">
                                <li class="flex items-center">
                                    <svg class="w-3 h-3 mr-1 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Minimal 8 karakter
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-3 h-3 mr-1 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Kombinasi huruf dan angka
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-3 h-3 mr-1 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Hindari password yang mudah ditebak
                                </li>
                            </ul>
                        </div>

                        <div class="pt-4 border-t border-gray-200">
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column - Profile Picture & Actions -->
            <div class="space-y-6">
                <!-- Profile Picture Card -->
                <!-- Profile Picture Card -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Foto Profil</h3>

                    <div class="text-center">
                        <!-- Profile Picture -->
                        <div class="relative inline-block mb-4">
                            <div id="profilePhotoContainer"
                                class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg mx-auto">
                                <img id="profilePhoto" src="{{ $user->photo_url }}" alt="{{ $user->name }}"
                                    class="w-full h-full object-cover">
                            </div>

                            <!-- Change Photo Button -->
                            <button type="button" id="changePhotoBtn"
                                class="absolute bottom-2 right-2 w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition-colors duration-200 shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>

                            <!-- Delete Photo Button (shown only if photo exists) -->
                            @if ($user->photo)
                                <button type="button" id="deletePhotoBtn"
                                    class="absolute bottom-2 left-2 w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition-colors duration-200 shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            @endif
                        </div>

                        <!-- Upload Photo Form (hidden) -->
                        <form id="photoUploadForm" class="hidden">
                            @csrf
                            <input type="file" name="photo" id="photoInput"
                                accept="image/jpeg,image/png,image/jpg,image/gif" class="hidden">
                        </form>

                        <!-- Upload Status -->
                        <div id="uploadStatus" class="hidden">
                            <div class="flex items-center justify-center space-x-2">
                                <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600"></div>
                                <span class="text-sm text-gray-600">Mengupload...</span>
                            </div>
                        </div>

                        <p class="text-gray-600 mb-2">Klik tombol kamera untuk mengganti foto</p>
                        <p class="text-sm text-gray-500">Ukuran maksimal 5MB. Format: JPG, PNG, GIF</p>
                    </div>
                </div>

                <!-- Account Info -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Informasi Akun</h3>

                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Status Akun</p>
                            <div class="flex items-center mt-1">
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                <p class="text-sm font-medium text-gray-900">Aktif</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600">Terakhir Login</p>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Belum pernah login' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600">Akun Dibuat</p>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $user->created_at->translatedFormat('d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Aksi Cepat</h3>

                    <div class="space-y-3">
                        <a href="{{ route('admin.dashboard') }}"
                            class="block px-4 py-3 bg-blue-50 text-blue-700 font-medium rounded-lg hover:bg-blue-100 transition-colors duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar?')"
                                class="w-full px-4 py-3 bg-red-50 text-red-700 font-medium rounded-lg hover:bg-red-100 transition-colors duration-200 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Photo preview
                const photoInput = document.getElementById('photo');
                if (photoInput) {
                    photoInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            // Validate file type
                            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                            if (!validTypes.includes(file.type)) {
                                alert('Format file tidak didukung. Harap pilih file JPG, PNG, atau GIF.');
                                this.value = '';
                                return;
                            }

                            // Validate file size (2MB max)
                            const maxSize = 2 * 1024 * 1024; // 2MB in bytes
                            if (file.size > maxSize) {
                                alert('Ukuran file terlalu besar. Maksimal 2MB.');
                                this.value = '';
                                return;
                            }

                            // Preview image
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const profileImg = document.querySelector('.w-32.h-32 img');
                                if (profileImg) {
                                    profileImg.src = e.target.result;
                                }
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                }

                // Clear cache function
                window.clearCache = function() {
                    if (confirm('Apakah Anda yakin ingin membersihkan cache?')) {
                        // Show loading state
                        const btn = event.target;
                        const originalText = btn.textContent;
                        btn.textContent = 'Memproses...';
                        btn.disabled = true;

                        // Simulate API call
                        setTimeout(() => {
                            btn.textContent = originalText;
                            btn.disabled = false;
                            alert('Cache berhasil dibersihkan!');
                        }, 1000);
                    }
                };

                // Real-time validation for password
                const newPasswordInput = document.getElementById('new_password');
                const requirementsList = document.querySelectorAll('.text-xs.text-blue-700 li');

                if (newPasswordInput) {
                    newPasswordInput.addEventListener('input', function() {
                        const password = this.value;

                        // Update validation indicators
                        requirementsList.forEach(item => {
                            const text = item.textContent.trim();
                            const icon = item.querySelector('svg');

                            if (text.includes('Minimal 8 karakter')) {
                                const isValid = password.length >= 8;
                                updateRequirementIndicator(item, icon, isValid);
                            } else if (text.includes('Kombinasi huruf dan angka')) {
                                const hasLetter = /[a-zA-Z]/.test(password);
                                const hasNumber = /[0-9]/.test(password);
                                const isValid = hasLetter && hasNumber;
                                updateRequirementIndicator(item, icon, isValid);
                            } else if (text.includes('Hindari password yang mudah ditebak')) {
                                const commonPasswords = ['password', '12345678', 'qwerty', 'admin'];
                                const isValid = !commonPasswords.includes(password.toLowerCase());
                                updateRequirementIndicator(item, icon, isValid);
                            }
                        });
                    });
                }

                function updateRequirementIndicator(item, icon, isValid) {
                    if (isValid) {
                        icon.classList.remove('text-blue-600');
                        icon.classList.add('text-green-600');
                        item.classList.remove('text-blue-700');
                        item.classList.add('text-green-700');
                    } else {
                        icon.classList.remove('text-green-600');
                        icon.classList.add('text-blue-600');
                        item.classList.remove('text-green-700');
                        item.classList.add('text-blue-700');
                    }
                }

                // Toggle switch feedback
                document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        const label = this.closest('label');
                        const isChecked = this.checked;
                        const settingName = this.closest('.flex').querySelector('.font-medium')
                            .textContent;

                        // Show toast notification
                        showToast(`${settingName} ${isChecked ? 'diaktifkan' : 'dinonaktifkan'}`,
                            'info');
                    });
                });

                // Toast notification function
                function showToast(message, type = 'info') {
                    const toast = document.createElement('div');
                    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white z-50 transform transition-all duration-300 ${
                type === 'info' ? 'bg-blue-500' : 
                type === 'success' ? 'bg-green-500' : 
                type === 'error' ? 'bg-red-500' : 
                'bg-blue-500'
            }`;
                    toast.innerHTML = `
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    ${message}
                </div>
            `;
                    document.body.appendChild(toast);

                    setTimeout(() => {
                        toast.style.transform = 'translateX(100%)';
                        setTimeout(() => toast.remove(), 300);
                    }, 3000);
                }
            });
            document.addEventListener('DOMContentLoaded', function() {
                // Elements
                const changePhotoBtn = document.getElementById('changePhotoBtn');
                const deletePhotoBtn = document.getElementById('deletePhotoBtn');
                const photoInput = document.getElementById('photoInput');
                const uploadStatus = document.getElementById('uploadStatus');
                const profilePhoto = document.getElementById('profilePhoto');
                const profilePhotoContainer = document.getElementById('profilePhotoContainer');
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Change Photo Button
                if (changePhotoBtn) {
                    changePhotoBtn.addEventListener('click', function() {
                        photoInput.click();
                    });
                }

                // Photo Input Change
                if (photoInput) {
                    photoInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            validateAndUploadPhoto(file);
                        }
                    });
                }

                // Delete Photo Button
                if (deletePhotoBtn) {
                    deletePhotoBtn.addEventListener('click', function() {
                        if (confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
                            deletePhoto();
                        }
                    });
                }

                // Function to validate and upload photo
                function validateAndUploadPhoto(file) {
                    // Validate file type
                    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                    if (!validTypes.includes(file.type)) {
                        showToast('Format file tidak didukung. Harap pilih file JPG, PNG, atau GIF.', 'error');
                        return;
                    }

                    // Validate file size (5MB max)
                    const maxSize = 5 * 1024 * 1024; // 5MB in bytes
                    if (file.size > maxSize) {
                        showToast('Ukuran file terlalu besar. Maksimal 5MB.', 'error');
                        return;
                    }

                    // Show preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Show temporary preview
                        profilePhoto.src = e.target.result;

                        // Show upload status
                        showUploadStatus();

                        // Upload to server
                        uploadPhoto(file);
                    };
                    reader.readAsDataURL(file);
                }

                // Function to upload photo via AJAX
                function uploadPhoto(file) {
                    const formData = new FormData();
                    formData.append('photo', file);
                    formData.append('_token', csrfToken);

                    fetch('{{ route('admin.settings.update-photo') }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json',
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            hideUploadStatus();

                            if (data.success) {
                                showToast(data.message, 'success');

                                // Update photo with cache busting
                                profilePhoto.src = data.photo_url;

                                // Show delete button if not already shown
                                if (!deletePhotoBtn) {
                                    addDeleteButton();
                                }

                                // Clear file input
                                photoInput.value = '';
                            } else {
                                showToast(data.message, 'error');
                                // Revert to original photo
                                profilePhoto.src = '{{ $user->photo_url }}';
                            }
                        })
                        .catch(error => {
                            hideUploadStatus();
                            showToast('Terjadi kesalahan saat mengupload foto', 'error');
                            console.error('Upload error:', error);
                            profilePhoto.src = '{{ $user->photo_url }}';
                        });
                }

                // Function to delete photo via AJAX
                function deletePhoto() {
                    showUploadStatus();

                    fetch('{{ route('admin.settings.delete-photo') }}', {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            hideUploadStatus();

                            if (data.success) {
                                showToast(data.message, 'success');

                                // Update photo to default
                                profilePhoto.src = data.photo_url;

                                // Hide delete button
                                if (deletePhotoBtn) {
                                    deletePhotoBtn.remove();
                                }
                            } else {
                                showToast(data.message, 'error');
                            }
                        })
                        .catch(error => {
                            hideUploadStatus();
                            showToast('Terjadi kesalahan saat menghapus foto', 'error');
                            console.error('Delete error:', error);
                        });
                }

                // Function to show upload status
                function showUploadStatus() {
                    if (uploadStatus) {
                        uploadStatus.classList.remove('hidden');
                    }
                    if (changePhotoBtn) {
                        changePhotoBtn.disabled = true;
                        changePhotoBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    }
                    if (deletePhotoBtn) {
                        deletePhotoBtn.disabled = true;
                        deletePhotoBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    }
                }

                // Function to hide upload status
                function hideUploadStatus() {
                    if (uploadStatus) {
                        uploadStatus.classList.add('hidden');
                    }
                    if (changePhotoBtn) {
                        changePhotoBtn.disabled = false;
                        changePhotoBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                    if (deletePhotoBtn) {
                        deletePhotoBtn.disabled = false;
                        deletePhotoBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                }

                // Function to add delete button dynamically
                function addDeleteButton() {
                    const deleteBtn = document.createElement('button');
                    deleteBtn.type = 'button';
                    deleteBtn.id = 'deletePhotoBtn';
                    deleteBtn.className =
                        'absolute bottom-2 left-2 w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition-colors duration-200 shadow-lg';
                    deleteBtn.innerHTML = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        `;

                    deleteBtn.addEventListener('click', function() {
                        if (confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
                            deletePhoto();
                        }
                    });

                    profilePhotoContainer.appendChild(deleteBtn);
                }

                // Toast notification function
                function showToast(message, type = 'info') {
                    const toast = document.createElement('div');
                    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white z-50 transform transition-all duration-300 ${
            type === 'info' ? 'bg-blue-500' : 
            type === 'success' ? 'bg-green-500' : 
            type === 'error' ? 'bg-red-500' : 
            'bg-blue-500'
        }`;
                    toast.innerHTML = `
            <div class="flex items-center">
                ${type === 'success' ? `
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        ` : type === 'error' ? `
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.846-.833-2.616 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        ` : ''}
                ${message}
            </div>
        `;
                    document.body.appendChild(toast);

                    setTimeout(() => {
                        toast.style.transform = 'translateX(100%)';
                        setTimeout(() => toast.remove(), 300);
                    }, 3000);
                }

                // Drag and drop functionality
                if (profilePhotoContainer) {
                    // Prevent default drag behaviors
                    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                        profilePhotoContainer.addEventListener(eventName, preventDefaults, false);
                    });

                    function preventDefaults(e) {
                        e.preventDefault();
                        e.stopPropagation();
                    }

                    // Highlight drop area when item is dragged over it
                    ['dragenter', 'dragover'].forEach(eventName => {
                        profilePhotoContainer.addEventListener(eventName, highlight, false);
                    });

                    ['dragleave', 'drop'].forEach(eventName => {
                        profilePhotoContainer.addEventListener(eventName, unhighlight, false);
                    });

                    function highlight(e) {
                        profilePhotoContainer.classList.add('border-blue-500', 'border-2');
                    }

                    function unhighlight(e) {
                        profilePhotoContainer.classList.remove('border-blue-500', 'border-2');
                    }

                    // Handle dropped files
                    profilePhotoContainer.addEventListener('drop', handleDrop, false);

                    function handleDrop(e) {
                        const dt = e.dataTransfer;
                        const files = dt.files;

                        if (files.length > 0) {
                            const file = files[0];
                            validateAndUploadPhoto(file);
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection
