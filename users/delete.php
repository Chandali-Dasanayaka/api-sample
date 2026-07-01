<?php
// users/delete.php
require_once '../config/database.php';

// Check if an ID was provided
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    
    // Prepare the DELETE statement
    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    try {
        // Execute the deletion
        $stmt->execute([':id' => $id]);
    } catch(PDOException $e) {
        die("Error deleting user: " . $e->getMessage());
    }
}

// Redirect back to the users list
header("Location: index.php");
exit;
?>
