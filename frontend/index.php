<?php
// Start session
session_start();

// Check if user is authenticated
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

// Fetch stats from backend API
$stats = json_decode(file_get_contents('stats.php'), true);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة أعمال الفنادق</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-gray-200 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-blue-500">مرحباً!</h1>
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold text-blue-500 mb-2">عدد الغرف</h2>
                <p id="rooms-count" class="text-2xl font-bold text-gray-600"></p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold text-blue-500 mb-2">عدد الحجوزات</h2>
                <p id="bookings-count" class="text-2xl font-bold text-gray-600"></p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold text-blue-500 mb-2">عدد المدفوعات</h2>
                <p id="payments-count" class="text-2xl font-bold text-gray-600"></p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold text-blue-500 mb-2">عدد الخدمات</h2>
                <p id="services-count" class="text-2xl font-bold text-gray-600"></p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold text-blue-500 mb-2">إدارة الغرف</h2>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='rooms.php'">إدارة الغرف</button>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold text-blue-500 mb-2">إدارة الحجوزات</h2>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='bookings.php'">إدارة الحجوزات</button>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold text-blue-500 mb-2">إدارة المدفوعات</h2>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='payments.php'">إدارة المدفوعات</button>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold text-blue-500 mb-2">إدارة الخدمات</h2>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='services.php'">إدارة الخدمات</button>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats from backend API
        fetch('stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('rooms-count').innerText = data.rooms;
                document.getElementById('bookings-count').innerText = data.bookings;
                document.getElementById('payments-count').innerText = data.payments;
                document.getElementById('services-count').innerText = data.services;
            });
    </script>
</body>
</html>