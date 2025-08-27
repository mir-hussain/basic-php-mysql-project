<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ULAB Club Membership</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">


    <!-- Header -->
    <header class="p-4 bg-blue-600 text-white shadow-md">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">ULAB Club Membership System</h1>
            <nav class="space-x-4">
                <a href="/ulab-club/index.php" class="hover:underline">Home</a>
                <?php
                if (!isset($_SESSION['user_id'])) {
                    echo '<a href="/ulab-club/register.php" class="hover:underline">Register</a>';
                }
                if (!isset($_SESSION['user_id'])) {
                    echo '<a href="/ulab-club/login.php" class="hover:underline">Login</a>';
                }
                if (isset($_SESSION['user_id'])) {
                    echo '<a href="/ulab-club/logout.php" class="hover:underline">Logout</a>';
                }
                ?>
            </nav>
        </div>
    </header>


    <!-- Main content container -->
    <main class="flex-grow max-w-4xl mx-auto p-6">