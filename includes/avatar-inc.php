<?php
$user_id = $_SESSION['user_id'];

// Fetch user data from the database
$query = "SELECT avatar FROM users WHERE id = ?";
if ($stmt = $conn->prepare($query)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($avatar);
    $stmt->fetch();
    $stmt->close();
}
?>