<?php
include "includes/db.php";
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    } else {
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                if ($user['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: clubs.php");
                }
                exit();
            } else $errors[] = "Incorrect password.";
        } else $errors[] = "Email not found.";
    }
}
?>

<?php include "includes/header.php"; ?>

<div class="w-[400px] mx-auto mt-16 bg-white border border-gray-200 rounded-2xl shadow-md p-8">
    <h2 class="text-3xl font-semibold text-gray-900 mb-6 text-center">Login</h2>

    <?php if (!empty($errors)): ?>
        <div class="mb-4 space-y-1 bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg">
            <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" name="email" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Password</label>
            <input type="password" name="password" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white rounded-lg py-2 font-semibold hover:bg-blue-700 transition">Login</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>