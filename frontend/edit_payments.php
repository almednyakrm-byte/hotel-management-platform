<?php
// edit_payments.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_payments.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10 bg-gray-200 rounded">
        <h2 class="text-2xl text-blue-500">Edit Payment</h2>
        <form id="edit-payment-form">
            <div class="mb-4">
                <label for="payment_date" class="block text-gray-700 text-sm font-bold mb-2">Payment Date</label>
                <input type="date" id="payment_date" name="payment_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-gray-700 text-sm font-bold mb-2">Amount</label>
                <input type="number" id="amount" name="amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Payment</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            const id = <?= $id ?>;
            $.ajax({
                type: 'GET',
                url: '../backend/payments.php?id=' + id,
                dataType: 'json',
                success: function(data) {
                    $('#payment_date').val(data.payment_date);
                    $('#amount').val(data.amount);
                    $('#description').val(data.description);
                }
            });

            $('#edit-payment-form').submit(function(e) {
                e.preventDefault();
                const paymentDate = $('#payment_date').val();
                const amount = $('#amount').val();
                const description = $('#description').val();

                $.ajax({
                    type: 'PUT',
                    url: '../backend/payments.php',
                    data: {
                        id: id,
                        payment_date: paymentDate,
                        amount: amount,
                        description: description
                    },
                    success: function() {
                        window.location.href = 'list_payments.php';
                    }
                });
            });
        });
    </script>
</body>
</html>