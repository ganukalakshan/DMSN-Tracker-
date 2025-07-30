<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Contact Submissions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <!-- Sidebar -->
    <div class="min-h-screen flex">
        <div class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white transition-transform duration-300 transform">
            <div class="px-6 py-4">
                <h2 class="text-2xl font-bold">Dashboard</h2>
            </div>
            <nav class="mt-8">

                <a href="{{ route('completedContacts.index') }}"
                    class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span>Completed Contacts</span>
                </a>
                <a href="{{ route('proposals.completed') }}"
                    class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-check-double mr-3"></i>
                    <span>Completed Proposals</span>
                </a>
                <a href="{{ route('completed.pickups.index') }}"
                    class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-check-double mr-3"></i>
                    <span>Completed pickup</span>
                </a>
                <a href="{{ route('proposals.index') }}"
                    class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-file-alt mr-3"></i>
                    <span>Proposals</span>
                </a>
                <a href="{{ route('contacts.index') }}"
                    class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-inbox mr-3"></i>
                    <span>Contact Submissions</span>
                </a>

                <a href="{{ route('pickups.index') }}"
                    class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-check-double mr-3"></i>
                    <span>Pickup</span>
                </a>

            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Navigation -->
            <div class="bg-white shadow">
                <div class="px-6 py-4 flex justify-between items-center">
                    <!-- Search Bar -->
                    <div class="flex-1 max-w-xl">
                        <div class="relative">
                            <input type="text" id="search"
                                class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500"
                                placeholder="Search by name, email, city or number...">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Notification Bell -->
                    <div class="relative ml-4">
                        <button class="relative p-2 text-gray-600 hover:text-gray-900 focus:outline-none">
                            <i class="fas fa-bell text-xl"></i>
                            <span id="notification-count"
                                class="absolute top-0 right-0 transform translate-x-1/2 -translate-y-1/2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                0
                            </span>
                        </button>
                        <!-- Notification Dropdown -->
                        <div id="notification-dropdown"
                            class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                            <div class="p-4 border-b border-gray-200">
                                <h3 class="font-semibold text-gray-900">Notifications</h3>
                            </div>
                            <div id="notification-list" class="max-h-96 overflow-y-auto">
                                <div class="p-4 text-gray-600">No new notifications</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="p-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                <i class="fas fa-inbox text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">New Contacts</h3>
                                <span class="text-2xl font-semibold">{{ $newContactsCount ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-600">
                                <i class="fas fa-check-circle text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">Completed</h3>
                                <span class="text-2xl font-semibold">{{ $completedCount ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                                <i class="fas fa-file-alt text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">Proposals</h3>
                                <span class="text-2xl font-semibold">{{ $proposalsCount ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Table -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th
                                            class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Name</th>
                                        <th
                                            class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Email</th>
                                        <th
                                            class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            City</th>
                                        <th
                                            class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="contacts-table">
                                    @include('contacts.table')
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4" id="pagination-links">
                            {{ $contacts->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <audio id="notification-sound" preload="auto">
        <source src="{{ asset('assets/notifications.mp3') }}" type="audio/mpeg">
    </audio>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let notifications = [];
        let notificationCount = 0;

        function playNotificationSound() {
            const audio = document.getElementById('notification-sound');
            audio.play();
        }

        function addNotification(contact) {
            notifications.unshift({
                text: `New contact from ${contact.name}`,
                time: new Date()
            });
            notificationCount++;
            updateNotificationUI();
            playNotificationSound();
        }

        function updateNotificationUI() {
            $('#notification-count').text(notificationCount);

            const notificationHtml = notifications.map(notification => `
                <div class="p-4 border-b border-gray-200 hover:bg-gray-50">
                    <div class="text-sm text-gray-900">${notification.text}</div>
                    <div class="text-xs text-gray-500 mt-1">${notification.time.toLocaleTimeString()}</div>
                </div>
            `).join('') || '<div class="p-4 text-gray-600">No new notifications</div>';

            $('#notification-list').html(notificationHtml);
        }

        // Toggle notification dropdown
        $('.notification-bell').click(function(e) {
            $('#notification-dropdown').toggleClass('hidden');
            e.stopPropagation();
        });

        $(document).click(function() {
            $('#notification-dropdown').addClass('hidden');
        });

        // Search functionality with debounce
        let searchTimer;
        $('#search').on('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(performSearch, 500);
        });

        function performSearch() {
            const searchQuery = $('#search').val();
            $.get(`/contacts?search=${searchQuery}`, function(response) {
                $('#contacts-table').html(response.table);
                $('#pagination-links').html(response.pagination);
            });
        }

        // Check for new contacts
        function checkForNewContacts() {
            $.get('/api/check-new-contacts', function(data) {
                if (data.new_contacts) {
                    addNotification(data.new_contacts);
                }
            });
        }

        setInterval(checkForNewContacts, 30000);

        // Initialize notifications on page load
        $(document).ready(function() {
            notificationCount = 0;
            $('#notification-count').text(notificationCount);
        });
    </script>
</body>

</html>
