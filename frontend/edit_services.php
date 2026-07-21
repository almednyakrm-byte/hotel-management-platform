**edit_services.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get service ID from URL
$id = $_GET['id'];

// Fetch existing record details
$services = json_decode(file_get_contents('../backend/services.php?id=' . $id), true);

// Check if record exists
if (empty($services)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Service';
$mod_slug = 'services';

// Include header and navigation
include '../includes/header.php';
include '../includes/navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-4"><?= $page_title ?></h1>

    <form id="edit-service-form" class="bg-white rounded shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-gray-700 bg-gray-200 rounded" value="<?= $services['name'] ?>">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-gray-700 bg-gray-200 rounded" rows="4"><?= $services['description'] ?></textarea>
            </div>
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                <input type="number" id="price" name="price" class="block w-full p-2 mt-1 text-sm text-gray-700 bg-gray-200 rounded" value="<?= $services['price'] ?>">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="block w-full p-2 mt-1 text-sm text-gray-700 bg-gray-200 rounded">
                    <option value="active" <?= $services['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $services['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Service</button>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/services.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('price').value = data.price;
            document.getElementById('status').value = data.status;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX PUT request
    document.getElementById('edit-service-form').addEventListener('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(this);

        fetch('../backend/services.php', {
            method: 'PUT',
            body: formData,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_' + '<?= $mod_slug ?>' + '.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include '../includes/footer.php';
?>


**services.php (backend)**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get service ID from URL
$id = $_GET['id'];

// Fetch existing record details
$service = get_service($id);

// Check if record exists
if (empty($service)) {
    echo json_encode(array('error' => 'Record not found'));
    exit;
}

// Update service record via PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents('php://input'), $data);
    update_service($id, $data);
    echo json_encode(array('success' => true));
    exit;
}

// Get service details
function get_service($id) {
    // Database query to fetch service details
    // ...
    return $service;
}

// Update service record
function update_service($id, $data) {
    // Database query to update service record
    // ...
}
?>