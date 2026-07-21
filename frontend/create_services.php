**create_services.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6">
    <div class="bg-white rounded shadow-md p-4">
        <h2 class="text-lg font-bold mb-4 text-gray-800">Create New Service</h2>
        <form id="create-service-form">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text" id="name" name="name" class="bg-gray-200 border border-gray-200 text-gray-700 py-1 px-2 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea id="description" name="description" class="bg-gray-200 border border-gray-200 text-gray-700 py-1 px-2 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500" required></textarea>
            </div>
            <div class="mb-4">
                <label for="price" class="block text-gray-700 text-sm font-bold mb-2">Price</label>
                <input type="number" id="price" name="price" class="bg-gray-200 border border-gray-200 text-gray-700 py-1 px-2 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
            </div>
            <div class="mb-4">
                <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                <select id="status" name="status" class="bg-gray-200 border border-gray-200 text-gray-700 py-1 px-2 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="">Select Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500">Create Service</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-service-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/services.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_services.php';
                    } else {
                        alert('Error creating service');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**services.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['price']) && isset($_POST['status'])) {
    // Prepare SQL query
    $sql = "INSERT INTO services (name, description, price, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $_POST['name'], $_POST['description'], $_POST['price'], $_POST['status']);
    // Execute query
    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'Error creating service';
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>


**Note:** This code assumes that you have a `db.php` file that connects to your database and a `header.php` and `footer.php` file that includes the HTML header and footer respectively. Also, this code uses the `mysqli` extension for database operations. You may need to adjust the code to fit your specific database setup and requirements.