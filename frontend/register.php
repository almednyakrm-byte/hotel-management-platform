<?php
// Initialize session
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-gray-200 flex justify-center items-center">
    <div class="bg-white p-8 rounded-lg shadow-lg w-1/2">
        <h2 class="text-3xl text-blue-500 font-bold mb-4">Register</h2>
        <form id="register-form">
            <div class="mb-4">
                <label for="username" class="block text-blue-500 font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" required pattern="[A-Za-z\u0600-\u06FF0-9\s]+" class="block w-full p-2 border border-gray-400 rounded-lg">
                <span class="text-red-500 text-sm" id="username-error"></span>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-blue-500 font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" required class="block w-full p-2 border border-gray-400 rounded-lg">
                <span class="text-red-500 text-sm" id="email-error"></span>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-blue-500 font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" required pattern="[A-Za-z\u0600-\u06FF0-9\s]+" class="block w-full p-2 border border-gray-400 rounded-lg">
                <span class="text-red-500 text-sm" id="password-error"></span>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Register</button>
        </form>
        <div class="mt-4" id="register-message"></div>
    </div>

    <script>
        const registerForm = document.getElementById('register-form');
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Validation
            let isValid = true;
            if (username.length < 3) {
                document.getElementById('username-error').innerText = 'Username must be at least 3 characters long';
                isValid = false;
            } else {
                document.getElementById('username-error').innerText = '';
            }
            if (!email.includes('@')) {
                document.getElementById('email-error').innerText = 'Invalid email address';
                isValid = false;
            } else {
                document.getElementById('email-error').innerText = '';
            }
            if (password.length < 8) {
                document.getElementById('password-error').innerText = 'Password must be at least 8 characters long';
                isValid = false;
            } else {
                document.getElementById('password-error').innerText = '';
            }

            if (isValid) {
                const formData = new FormData();
                formData.append('username', username);
                formData.append('email', email);
                formData.append('password', password);

                fetch('../backend/auth.php?action=register', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('register-message').innerText = 'Registration successful!';
                        document.getElementById('register-message').classList.add('text-green-500');
                    } else {
                        document.getElementById('register-message').innerText = data.message;
                        document.getElementById('register-message').classList.add('text-red-500');
                    }
                })
                .catch(error => {
                    console.error(error);
                });
            }
        });
    </script>
</body>
</html>