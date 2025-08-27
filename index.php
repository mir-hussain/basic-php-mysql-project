<?php
include "includes/db.php";
session_start();
?>

<?php include "includes/header.php"; ?>

<div class="max-w-4xl mx-auto mt-12 text-center">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to ULAB Club Membership</h1>
    <p class="text-gray-600 mb-8">Join clubs, explore interests, and manage your memberships easily. Register today or log in to continue.</p>

    <div class="flex flex-col sm:flex-row justify-center gap-4 mb-12">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">Register</a>
            <a href="login.php" class="px-6 py-3 bg-gray-100 text-gray-900 rounded-lg hover:bg-gray-200 transition font-semibold">Login</a>
        <?php else: ?>
            <a href="clubs.php" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">Browse Clubs</a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin/dashboard.php" class="px-6 py-3 bg-gray-100 text-gray-900 rounded-lg hover:bg-gray-200 transition font-semibold">Add Club</a>
            <?php else: ?>
                <a href="memberships.php" class="px-6 py-3 bg-gray-100 text-gray-900 rounded-lg hover:bg-gray-200 transition font-semibold">My Clubs</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-md p-6">
            <h2 class="text-xl font-bold mb-2">Discover Clubs</h2>
            <p class="text-gray-600">Browse all the clubs available at ULAB and join the ones that match your interests.</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-md p-6">
            <h2 class="text-xl font-bold mb-2">Manage Memberships</h2>
            <p class="text-gray-600">Track your joined clubs, see details, and explore more activities easily through your dashboard.</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-md p-6">
            <h2 class="text-xl font-bold mb-2">Secure & Easy</h2>
            <p class="text-gray-600">Our system uses secure authentication and a user-friendly interface to make club management simple.</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-md p-6">
            <h2 class="text-xl font-bold mb-2">Admin Dashboard</h2>
            <p class="text-gray-600">Admins can easily add new clubs and manage the membership system efficiently.</p>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>