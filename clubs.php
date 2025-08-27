<?php
include "includes/db.php";
include "includes/auth.php";
checkLogin(); // Ensure student is logged in

$user_id = currentUserId();

// Fetch all clubs
$clubs_query = "SELECT c.*, 
                (SELECT COUNT(*) FROM memberships m WHERE m.user_id=$user_id AND m.club_id=c.id) AS joined
                FROM clubs c";
$clubs_result = mysqli_query($conn, $clubs_query);
?>

<?php include "includes/header.php"; ?>

<h2 class="text-3xl font-semibold text-gray-900 mb-6 text-center">Available Clubs</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php while ($club = mysqli_fetch_assoc($clubs_result)): ?>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-md p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($club['name']); ?></h3>
                <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($club['description']); ?></p>
            </div>
            <?php if ($club['joined']): ?>
                <button disabled class="w-full bg-gray-400 text-white py-2 rounded-lg cursor-not-allowed">Joined</button>
            <?php else: ?>
                <form method="POST" action="join.php">
                    <input type="hidden" name="club_id" value="<?php echo $club['id']; ?>">
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Join</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

<?php include "includes/footer.php"; ?>