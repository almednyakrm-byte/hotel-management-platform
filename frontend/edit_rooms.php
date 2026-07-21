<?php
// edit_rooms.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_rooms.php');
    exit;
}

$id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Room</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-gray-200 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-blue-500 mb-4">Edit Room</h2>
        <form id="edit-room-form">
            <div class="mb-4">
                <label for="room_name" class="block text-gray-700 text-sm font-bold mb-2">Room Name:</label>
                <input type="text" id="room_name" name="room_name" class="block w-full p-2 bg-gray-200 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label for="room_description" class="block text-gray-700 text-sm font-bold mb-2">Room Description:</label>
                <textarea id="room_description" name="room_description" class="block w-full p-2 bg-gray-200 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">Update Room</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            var id = '<?php echo $id; ?>';
            $.ajax({
                type: 'GET',
                url: '../backend/rooms.php?id=' + id,
                dataType: 'json',
                success: function(data) {
                    $('#room_name').val(data.room_name);
                    $('#room_description').val(data.room_description);
                }
            });

            $('#edit-room-form').submit(function(e) {
                e.preventDefault();
                var formData = {
                    'room_name': $('#room_name').val(),
                    'room_description': $('#room_description').val()
                };
                $.ajax({
                    type: 'PUT',
                    url: '../backend/rooms.php',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(data) {
                        window.location.href = 'list_rooms.php';
                    }
                });
            });
        });
    </script>
</body>
</html>