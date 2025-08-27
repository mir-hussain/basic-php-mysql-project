<?php
include "../includes/db.php";
include "../includes/auth.php";
checkAdmin();

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);

    if (empty($name) || empty($desc)) {
        $errors[] = "All fields are required.";
    } else {
        $insert_query = "INSERT INTO clubs (name, description) VALUES ('$name', '$desc')";
        if (mysqli_query($conn, $insert_query)) {
            $success = "Club added successfully!";
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="w-[400px] mx-auto mt-12 bg-white border border-gray-200 rounded-2xl shadow-md p-8">
    <h2 class="text-3xl font-semibold mb-6 text-center">Admin Dashboard</h2>

    <?php if (!empty($errors)): ?>
        <div class="mb-4 space-y-1 bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 mb-1">Club Name</label>
            <input type="text" name="name" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
        <div>
            <label class="block text-gray-700 mb-1">Description</label>
            <textarea name="description" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Add Club</button>
    </form>
</div>

<?php include "../includes/footer.php"; ?>