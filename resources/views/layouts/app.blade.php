<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Arsip Disdukcapil')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📁</text></svg>">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js for interactivity -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        :root {
            --primary: #1e40af;
            --secondary: #0f766e;
            --accent: #3b82f6;
        }
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .font-heading {
            font-family: 'Poppins', sans-serif;
        }
        
        .sidebar-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .shadow-soft-xl {
            box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
        }
        
        .shadow-soft-lg {
            box-shadow: 0 8px 26px -4px rgba(0, 0, 0, 0.08);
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
        
        .bg-blue-50\/50 {
            background-color: rgba(239, 246, 255, 0.5);
        }
    </style>
</head>
<body class="h-full bg-gray-50">
    
    <!-- SIMPLE LAYOUT: Always show content without auth check -->
    @if(View::hasSection('auth-content'))
        <!-- For auth pages (login/register) -->
        @yield('auth-content')
    @else
        <!-- For dashboard pages (operator/admin) - show full layout -->
        <div class="min-h-screen">
            <!-- Main content -->
            <div class="flex-1">
                <!-- Page Content -->
                <main>
                    @yield('content')
                </main>
            </div>
        </div>
    @endif
    
    <script>
        // Simple toast notification (no session dependency)
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white z-50 transform transition-transform duration-300 ${
                type === 'success' ? 'bg-green-600' : 'bg-red-600'
            }`;
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
        
        // Initialize Alpine.js components
        document.addEventListener('alpine:init', () => {
            // You can add Alpine.js components here if needed
        });
        
        // DOM ready
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Sistem Arsip Disdukcapil loaded');
        });
    </script>
</body>
</html>