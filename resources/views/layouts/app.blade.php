<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store</title>
    @vite('resources/css/app.css')
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- Laravel Echo & Pusher -->
    <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans min-h-screen" x-data="cartData()">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Topbar -->
<header class="bg-gray-800 shadow-md fixed top-0 left-0 w-full z-50">
    <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

        <!-- Left: Logo + Navigation -->
        <div class="flex items-center space-x-6">
            @php
                $dashboardRoute = 'home'; // default for guests
                if(Auth::check()) {
                    $dashboardRoute = match(Auth::user()->role) {
                        'user' => 'user.dashboard',
                        'developer' => 'developer.dashboard',
                        'admin' => 'admin.dashboard',
                        default => 'home',
                    };
                }
            @endphp
            <a href="{{ route($dashboardRoute) }}" class="text-2xl font-bold text-indigo-500">GameStore</a>

            <nav class="hidden md:flex space-x-4">
                @auth
                    @if(Auth::user()->role === 'user')
                        <a href="{{ route('user.games.index') }}" class="hover:text-indigo-400 transition">Store</a>
                        <a href="{{ route('user.library.index') }}" class="hover:text-indigo-400 transition">Library</a>
                        <a href="{{ route('user.wishlist.index') }}" class="hover:text-indigo-400 transition">Wishlist</a>
                    @elseif(Auth::user()->role === 'developer')
                        <a href="{{ route('developer.dashboard') }}" class="hover:text-indigo-400 transition">Dashboard</a>
                    @elseif(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-400 transition">Dashboard</a>
                        @if(Route::has('admin.reports.index'))
                            <a href="{{ route('admin.reports.index') }}" class="hover:text-indigo-400 transition">Reports</a>
                        @endif
                    @endif
                @endauth
            </nav>
        </div>

        <!-- Middle: blank space -->
        <div class="flex-1"></div>

        <!-- Right: Search + Cart + Notifications + Profile -->
        <div class="flex items-center space-x-4">

            <!-- Search Bar -->
            <div x-data="searchGames()" class="relative flex max-w-xs">
                <div class="flex w-full">
                    <input type="text" placeholder="Search games..." 
                        x-model="query" @input.debounce.300="fetchResults"
                        class="flex-1 px-4 py-2 rounded-l bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button @click="goToFirstResult" class="px-4 py-2 bg-indigo-600 rounded-r hover:bg-indigo-500">Search</button>
                </div>
                <div x-show="results.length > 0" x-cloak
                    class="absolute top-full left-0 mt-1 w-full bg-gray-800 rounded shadow-lg z-50 max-h-80 overflow-y-auto">
                    <template x-for="game in results" :key="game.id">
                        <a :href="`/user/games/${game.id}`" class="flex items-center px-4 py-2 hover:bg-gray-700 transition">
                            <div class="w-12 h-12 flex-shrink-0 mr-3">
                                <img :src="game.image ? `/storage/${game.image}` : 'https://via.placeholder.com/48'" 
                                    class="w-full h-full object-cover rounded">
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <p class="text-white truncate" x-text="game.title"></p>
                                <p class="text-green-400 text-sm truncate" x-text="`$${parseFloat(game.price).toFixed(2)}`"></p>
                            </div>
                        </a>
                    </template>
                </div>
            </div>

            <!-- My Cart -->
            @if(Auth::check() && Auth::user()->role === 'user')
            <div class="relative">
                <a href="{{ route('cart.index') }}" 
                class="flex items-center px-4 py-2 bg-indigo-600 rounded hover:bg-indigo-500 transition relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.35 2.7A1 1 0 007.5 17h9.9a1 1 0 00.9-.6L21 9M7 13h10M9 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                    </svg>
                    My Cart
                    <span x-show="count > 0"
                        x-text="count"
                        class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                    </span>
                </a>
            </div>
            @endif

            <!-- Notifications & Profile -->
            <div class="flex items-center space-x-4 relative" x-data="notifications()" x-init="init()">

                <!-- Notifications -->
                @if(Auth::check() && Auth::user()->role === 'user')
                <div class="relative" @click="open = !open">
                    <svg class="w-6 h-6 text-gray-300 hover:text-white cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span x-show="unreadCount > 0" x-text="unreadCount"
                        class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-4 h-4 rounded-full flex items-center justify-center">
                    </span>
                </div>
                @endif

                <!-- Profile Dropdown -->
                @auth
                <div class="relative group">
                    <button class="flex items-center space-x-2 px-3 py-1 bg-gray-700 rounded hover:bg-gray-600">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-gray-800 rounded shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                        @php
                            $profileRoute = match(Auth::user()->role) {
                                'user' => 'user.profile',
                                'developer' => 'developer.dashboard', // adjust if dev profile route exists
                                'admin' => 'admin.profile',
                                default => 'user.profile',
                            };
                        @endphp

                        <a href="{{ route($profileRoute) }}" class="block px-4 py-2 text-gray-200 hover:bg-gray-700">Profile</a>
                
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-red-400 hover:bg-gray-700">Logout</button>
                        </form>
                    </div>
                </div>
                @else
                    <a href="/login" class="px-3 py-1 bg-indigo-600 rounded hover:bg-indigo-500">Login</a>
                    <a href="/register" class="px-3 py-1 bg-green-600 rounded hover:bg-green-500">Sign Up</a>
                @endauth
            </div>

        </div>

    </div>
</header>

<!-- Page Content -->
<main class="p-6 pt-24">
    @yield('content')
</main>

<!-- Alpine.js Logic -->
<script>
function searchGames() {
    return {
        query: '',
        results: [],
        fetchResults() {
            if(this.query.length < 1){
                this.results = [];
                return;
            }
            fetch(`/search-games?q=${encodeURIComponent(this.query)}`)
                .then(res => res.json())
                .then(data => this.results = data);
        },
        goToFirstResult() {
            if(this.results.length > 0) {
                window.location.href = `/user/games/${this.results[0].id}`;
            }
        }
    }
}

function notifications() {
    return {
        open: false,
        notifications: [],
        unreadCount: 0,
        init() {
            this.fetchNotifications();
            setInterval(() => this.fetchNotifications(), 10000);

            if (window.Echo && Laravel?.userId) {
                window.Echo.private(`App.Models.User.${Laravel.userId}`)
                    .notification((notification) => {
                        this.notifications.unshift({
                            id: notification.id,
                            message: notification.message,
                            read: false
                        });
                        this.unreadCount++;
                    });
            }
        },
        fetchNotifications() {
            fetch('/user/notifications')
                .then(res => res.json())
                .then(data => {
                    this.notifications = data;
                    this.unreadCount = data.filter(n => !n.read).length;
                });
        },
        markAsRead(id) {
            fetch(`/user/notifications/${id}/read`, {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
            }).then(() => {
                let notif = this.notifications.find(n => n.id === id);
                if(notif) notif.read = true;
                this.unreadCount = this.notifications.filter(n => !n.read).length;
            });
        }
    }
}
</script>

</body>
</html>
