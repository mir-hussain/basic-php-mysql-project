<?php
include "includes/db.php";
include "includes/auth.php";
checkLogin();

$user_id = currentUserId();

// Fetch memberships
$query = "SELECT c.* FROM clubs c 
          JOIN memberships m ON c.id = m.club_id 
          WHERE m.user_id = $user_id";
$result = mysqli_query($conn, $query);
?>

<?php include "includes/header.php"; ?>

<h2 class="text-3xl font-semibold text-gray-900 mb-6 text-center">My Clubs</h2>

<?php if (mysqli_num_rows($result) == 0): ?>
    <p class="text-center text-gray-600">You have not joined any clubs yet.</p>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php while ($club = mysqli_fetch_assoc($result)): ?>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-md p-6">
                <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($club['name']); ?></h3>
                <p class="text-gray-600"><?php echo htmlspecialchars($club['description']); ?></p>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php include "includes/footer.php"; ?>