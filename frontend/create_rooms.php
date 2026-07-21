<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Get module slug
$mod_slug = 'rooms';

// Set page title
$page_title = 'Create Room';

// Include header
require_once 'header.php';
?>

<main class="mt-10 mx-auto max-w-md p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-blue-500 mb-4">Create Room</h2>
    <form id="create-room-form">
        <div class="mb-4">
            <label for="room_name" class="block text-gray-700 text-sm font-bold mb-2">Room Name</label>
            <input type="text" id="room_name" name="room_name" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label for="room_type" class="block text-gray-700 text-sm font-bold mb-2">Room Type</label>
            <select id="room_type" name="room_type" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                <option value="">Select Room Type</option>
                <option value="single">Single</option>
                <option value="double">Double</option>
                <option value="suite">Suite</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="room_capacity" class="block text-gray-700 text-sm font-bold mb-2">Room Capacity</label>
            <input type="number" id="room_capacity" name="room_capacity" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label for="room_rate" class="block text-gray-700 text-sm font-bold mb-2">Room Rate</label>
            <input type="number" id="room_rate" name="room_rate" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label for="room_description" class="block text-gray-700 text-sm font-bold mb-2">Room Description</label>
            <textarea id="room_description" name="room_description" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500" required></textarea>
        </div>
        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">Create Room</button>
    </form>
</main>

<script>
    $(document).ready(function() {
        $('#create-room-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/rooms.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                    } else {
                        alert('Error creating room');
                    }
                }
            });
        });
    });
</script>