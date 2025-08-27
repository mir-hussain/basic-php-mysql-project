<?php
include "includes/db.php";
include "includes/auth.php";
checkLogin();

$user_id = currentUserId();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['club_id'])) {
    $club_id = intval($_POST['club_id']);

    // Check if already joined
    $check_query = "SELECT * FROM memberships WHERE user_id=$user_id AND club_id=$club_id";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) == 0) {
        $insert_query = "INSERT INTO memberships (user_id, club_id) VALUES ($user_id, $club_id)";
        mysqli_query($conn, $insert_query);
        $_SESSION['message'] = "Successfully joined the club!";
    } else {
        $_SESSION['message'] = "You have already joined this club.";
    }
}

header("Location: clubs.php");
exit();
