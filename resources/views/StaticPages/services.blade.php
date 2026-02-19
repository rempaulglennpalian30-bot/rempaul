<h1>Services</h1>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - Gaming Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'game-dark': '#0f172a',
                        'game-purple': '#8b5cf6',
                        'game-blue': '#3b82f6',
                        'game-pink': '#ec4899',
                        'game-cyan': '#06b6d4'
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'bounce-slow': 'bounce 2s infinite'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-game-dark text-gray-100">
    <!-- Navigation -->
    <nav class="bg-gray-900 bg-opacity-80 backdrop-blur-lg sticky top-0 z-50 border-b border-gray-800">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-gamepad text-game-purple text-2xl"></i>
                <h1 class="text-xl font-bold bg-gradient-to-r from-game-purple to-game-pink bg-clip-text text-transparent">GameHub</h1>
            </div>
            
            <div class="hidden md:flex space-x-6">
                <a href="#" class="text-game-purple font-medium border-b-2 border-game-purple pb-1">Dashboard</a>
                <a href="#" class="hover:text-game-cyan transition">My Games</a>
                <a href="#" class="hover:text-game-cyan transition">Achievements</a>
                <a href="#" class="hover:text-game-cyan transition">Friends</a>
                <a href="#" class="hover:text-game-cyan transition">Store</a>
            </div>
            
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <i class="fas fa-bell text-gray-400 hover:text-white cursor-pointer"></i>
                    <span class="absolute -top-1 -right-1 bg-game-pink text-xs rounded-full h-4 w-4 flex items-center justify-center">3</span>
                </div>
                <div class="flex items-center space-x-2 bg-gray-800 rounded-full pl-2 pr-4 py-1 cursor-pointer hover:bg-gray-700 transition">
                    <div class="bg-game-blue h-8 w-8 rounded-full flex items-center justify-center">
                        <span class="font-bold">MI</span>
                    </div>
                    <span class="font-medium">M_Ingride</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold mb-2">Welcome back, <span class="text-game-cyan">M_Ingride</span>!</h2>
            <p class="text-gray-400">Continue your gaming journey or discover something new.</p>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400">Play Time</p>
                        <h3 class="text-2xl font-bold">127<span class="text-lg">h</span></h3>
                    </div>
                    <i class="fas fa-clock text-game-blue text-2xl"></i>
                </div>
                <p class="text-sm text-gray-400 mt-2">This week</p>
            </div>

            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400">Achievements</p>
                        <h3 class="text-2xl font-bold">84</h3>
                    </div>
                    <i class="fas fa-trophy text-yellow-500 text-2xl"></i>
                </div>
                <p class="text-sm text-gray-400 mt-2">15 unlocked recently</p>
            </div>

            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400">Games Owned</p>
                        <h3 class="text-2xl font-bold">47</h3>
                    </div>
                    <i class="fas fa-gamepad text-game-purple text-2xl"></i>
                </div>
                <p class="text-sm text-gray-400 mt-2">3 new this month</p>
            </div>

            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400">Friends Online</p>
                        <h3 class="text-2xl font-bold">12</h3>
                    </div>
                    <i class="fas fa-users text-green-500 text-2xl"></i>
                </div>
                <p class="text-sm text-gray-400 mt-2">Out of 86 friends</p>
            </div>
        </div>

        <!-- Main Dashboard -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recently Played & Game Library -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Recently Played -->
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold">Recently Played</h3>
                        <a href="#" class="text-game-cyan hover:text-game-blue transition text-sm">View All</a>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-800 rounded-lg overflow-hidden hover:bg-gray-750 transition cursor-pointer group">
                            <div class="relative">
                                <div class="h-32 bg-gradient-to-r from-blue-900 to-purple-900"></div>
                                <div class="absolute top-3 left-3 bg-game-purple text-xs px-2 py-1 rounded">ACTION</div>
                                <div class="absolute bottom-3 right-3 bg-black bg-opacity-70 text-xs px-2 py-1 rounded flex items-center">
                                    <i class="fas fa-play mr-1 text-green-500"></i>
                                    <span>Now Playing</span>
                                </div>
                            </div>
                            <div class="p-4">
                                <h4 class="font-bold text-lg mb-1 group-hover:text-game-cyan transition">Cyber Frontier</h4>
                                <p class="text-gray-400 text-sm mb-3">Last played: 2 hours ago</p>
                                <div class="flex justify-between text-sm">
                                    <span>32h played</span>
                                    <span class="text-game-cyan">67% complete</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-gray-800 rounded-lg overflow-hidden hover:bg-gray-750 transition cursor-pointer group">
                            <div class="relative">
                                <div class="h-32 bg-gradient-to-r from-green-900 to-blue-900"></div>
                                <div class="absolute top-3 left-3 bg-green-600 text-xs px-2 py-1 rounded">RPG</div>
                            </div>
                            <div class="p-4">
                                <h4 class="font-bold text-lg mb-1 group-hover:text-game-cyan transition">Fantasy Realms</h4>
                                <p class="text-gray-400 text-sm mb-3">Last played: 1 day ago</p>
                                <div class="flex justify-between text-sm">
                                    <span>84h played</span>
                                    <span class="text-game-cyan">92% complete</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Game Library -->
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold">Your Game Library</h3>
                        <div class="flex space-x-2">
                            <button class="bg-gray-700 hover:bg-gray-600 px-3 py-1 rounded text-sm transition">All</button>
                            <button class="bg-gray-700 hover:bg-gray-600 px-3 py-1 rounded text-sm transition">Installed</button>
                            <button class="bg-gray-700 hover:bg-gray-600 px-3 py-1 rounded text-sm transition">Favorites</button>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <!-- Game 1 -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden hover:bg-gray-750 transition cursor-pointer group">
                            <div class="h-32 bg-gradient-to-r from-red-900 to-yellow-900 relative">
                                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <button class="bg-game-purple hover:bg-purple-600 px-4 py-2 rounded-lg font-medium transition">PLAY</button>
                                </div>
                            </div>
                            <div class="p-3">
                                <h4 class="font-medium text-sm truncate group-hover:text-game-cyan transition">Space Odyssey</h4>
                                <p class="text-gray-400 text-xs">12h played</p>
                            </div>
                        </div>
                        
                        <!-- Game 2 -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden hover:bg-gray-750 transition cursor-pointer group">
                            <div class="h-32 bg-gradient-to-r from-purple-900 to-pink-900 relative">
                                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <button class="bg-game-purple hover:bg-purple-600 px-4 py-2 rounded-lg font-medium transition">PLAY</button>
                                </div>
                            </div>
                            <div class="p-3">
                                <h4 class="font-medium text-sm truncate group-hover:text-game-cyan transition">Racing Extreme</h4>
                                <p class="text-gray-400 text-xs">8h played</p>
                            </div>
                        </div>
                        
                        <!-- Game 3 -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden hover:bg-gray-750 transition cursor-pointer group">
                            <div class="h-32 bg-gradient-to-r from-blue-900 to-cyan-900 relative">
                                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <button class="bg-game-purple hover:bg-purple-600 px-4 py-2 rounded-lg font-medium transition">PLAY</button>
                                </div>
                            </div>
                            <div class="p-3">
                                <h4 class="font-medium text-sm truncate group-hover:text-game-cyan transition">Ocean Explorer</h4>
                                <p class="text-gray-400 text-xs">5h played</p>
                            </div>
                        </div>
                        
                        <!-- Game 4 -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden hover:bg-gray-750 transition cursor-pointer group">
                            <div class="h-32 bg-gradient-to-r from-green-900 to-teal-900 relative">
                                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <button class="bg-game-purple hover:bg-purple-600 px-4 py-2 rounded-lg font-medium transition">PLAY</button>
                                </div>
                            </div>
                            <div class="p-3">
                                <h4 class="font-medium text-sm truncate group-hover:text-game-cyan transition">Jungle Adventure</h4>
                                <p class="text-gray-400 text-xs">3h played</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Friends Online -->
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                    <h3 class="text-xl font-bold mb-4">Friends Online</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="relative">
                                    <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                                        <span class="font-bold">AJ</span>
                                    </div>
                                    <div class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-green-500 border-2 border-gray-900"></div>
                                </div>
                                <div>
                                    <p class="font-medium">AlexJohnson</p>
                                    <p class="text-xs text-gray-400">Playing Cyber Frontier</p>
                                </div>
                            </div>
                            <button class="text-game-cyan hover:text-game-blue">
                                <i class="fas fa-comment"></i>
                            </button>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="relative">
                                    <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                        <span class="font-bold">SM</span>
                                    </div>
                                    <div class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-green-500 border-2 border-gray-900"></div>
                                </div>
                                <div>
                                    <p class="font-medium">SarahMiller</p>
                                    <p class="text-xs text-gray-400">In Fantasy Realms</p>
                                </div>
                            </div>
                            <button class="text-game-cyan hover:text-game-blue">
                                <i class="fas fa-comment"></i>
                            </button>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="relative">
                                    <div class="h-10 w-10 rounded-full bg-pink-500 flex items-center justify-center">
                                        <span class="font-bold">MC</span>
                                    </div>
                                    <div class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-green-500 border-2 border-gray-900"></div>
                                </div>
                                <div>
                                    <p class="font-medium">MikeChen</p>
                                    <p class="text-xs text-gray-400">Online</p>
                                </div>
                            </div>
                            <button class="text-game-cyan hover:text-game-blue">
                                <i class="fas fa-comment"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button class="w-full mt-4 bg-gray-700 hover:bg-gray-600 py-2 rounded-lg transition font-medium">
                        View All Friends
                    </button>
                </div>
                
                <!-- Achievements -->
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                    <h3 class="text-xl font-bold mb-4">Recent Achievements</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="h-12 w-12 rounded-full bg-yellow-500 bg-opacity-20 flex items-center justify-center">
                                <i class="fas fa-trophy text-yellow-500"></i>
                            </div>
                            <div>
                                <p class="font-medium">First Victory</p>
                                <p class="text-xs text-gray-400">Cyber Frontier • 2 days ago</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3">
                            <div class="h-12 w-12 rounded-full bg-blue-500 bg-opacity-20 flex items-center justify-center">
                                <i class="fas fa-medal text-blue-500"></i>
                            </div>
                            <div>
                                <p class="font-medium">Explorer</p>
                                <p class="text-xs text-gray-400">Fantasy Realms • 1 week ago</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3">
                            <div class="h-12 w-12 rounded-full bg-green-500 bg-opacity-20 flex items-center justify-center">
                                <i class="fas fa-star text-green-500"></i>
                            </div>
                            <div>
                                <p class="font-medium">Speed Demon</p>
                                <p class="text-xs text-gray-400">Racing Extreme • 2 weeks ago</p>
                            </div>
                        </div>
                    </div>
                    
                    <button class="w-full mt-4 bg-gray-700 hover:bg-gray-600 py-2 rounded-lg transition font-medium">
                        View All Achievements
                    </button>
                </div>
                
                <!-- Quick Actions -->
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 border border-gray-700 shadow-lg">
                    <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <button class="bg-game-purple hover:bg-purple-600 py-3 rounded-lg transition font-medium flex flex-col items-center justify-center">
                            <i class="fas fa-store text-xl mb-1"></i>
                            <span class="text-sm">Store</span>
                        </button>
                        
                        <button class="bg-game-blue hover:bg-blue-600 py-3 rounded-lg transition font-medium flex flex-col items-center justify-center">
                            <i class="fas fa-users text-xl mb-1"></i>
                            <span class="text-sm">Friends</span>
                        </button>
                        
                        <button class="bg-game-pink hover:bg-pink-600 py-3 rounded-lg transition font-medium flex flex-col items-center justify-center">
                            <i class="fas fa-cog text-xl mb-1"></i>
                            <span class="text-sm">Settings</span>
                        </button>
                        
                        <button class="bg-game-cyan hover:bg-cyan-600 py-3 rounded-lg transition font-medium flex flex-col items-center justify-center">
                            <i class="fas fa-download text-xl mb-1"></i>
                            <span class="text-sm">Downloads</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800 mt-12 py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-gamepad text-game-purple text-2xl"></i>
                        <h4 class="text-xl font-bold">GameHub</h4>
                    </div>
                    <p class="text-gray-400">Your ultimate gaming platform with thousands of games and a vibrant community.</p>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-game-cyan transition">Home</a></li>
                        <li><a href="#" class="hover:text-game-cyan transition">Store</a></li>
                        <li><a href="#" class="hover:text-game-cyan transition">Library</a></li>
                        <li><a href="#" class="hover:text-game-cyan transition">Community</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Account</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-game-cyan transition">Profile</a></li>
                        <li><a href="#" class="hover:text-game-cyan transition">Friends</a></li>
                        <li><a href="#" class="hover:text-game-cyan transition">Achievements</a></li>
                        <li><a href="#" class="hover:text-game-cyan transition">Settings</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Connect With Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="h-10 w-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-game-purple transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-game-blue transition">
                            <i class="fab fa-discord"></i>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-game-pink transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-red-600 transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-500">
                <p>&copy; 2023 GameHub. All rights reserved. All trademarks are property of their respective owners.</p>
            </div>
        </div>
    </footer>

    <script>
        // Interactive elements for the gaming dashboard
        document.addEventListener('DOMContentLoaded', function() {
            // Play buttons animation
            const playButtons = document.querySelectorAll('button:contains("PLAY")');
            playButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const gameCard = this.closest('.group');
                    const gameTitle = gameCard.querySelector('h4').textContent;
                    
                    // Create a temporary notification
                    const notification = document.createElement('div');
                    notification.className = 'fixed top-4 right-4 bg-game-purple text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-pulse';
                    notification.textContent = `Launching ${gameTitle}...`;
                    document.body.appendChild(notification);
                    
                    // Remove notification after 3 seconds
                    setTimeout(() => {
                        notification.remove();
                    }, 3000);
                });
            });
            
            // Stats cards hover effect
            const statCards = document.querySelectorAll('.bg-gradient-to-br');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.classList.add('transform', 'scale-105');
                    this.classList.add('shadow-xl');
                });
                
                card.addEventListener('mouseleave', function() {
                    this.classList.remove('transform', 'scale-105');
                    this.classList.remove('shadow-xl');
                });
            });
            
            // Friend message buttons
            const messageButtons = document.querySelectorAll('.fa-comment').forEach(icon => {
                icon.addEventListener('click', function() {
                    const friendName = this.closest('.flex').querySelector('.font-medium').textContent;
                    alert(`Opening chat with ${friendName}`);
                });
            });
        });
    </script>
</body>
</html>