<?php
// users/edit.php
require_once '../config/database.php';

// Check if an ID was provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Fetch the existing user data
$sql = "SELECT * FROM users WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// If user doesn't exist, stop execution
if (!$user) {
    die("User not found!");
}

// Check if form was submitted for an update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Basic validation
    if (!empty($name) && !empty($email)) {
        // Prepare SQL update statement
        $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        try {
            // Execute the statement with updated values
            $stmt->execute([
                ':name' => $name, 
                ':email' => $email, 
                ':id' => $id
            ]);
            
            // Redirect back to the list
            header("Location: index.php");
            exit;
        } catch(PDOException $e) {
            $error = "Error updating user. Note: Email must be unique.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit User</h2>
        
        <?php if (isset($error)): ?>
            <div style="color: #e74c3c; margin-bottom: 15px; padding: 10px; background: #fdf0ed; border-radius: 6px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="edit.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
            <div class="form-group">
                <label for="name">Name</label>
                <!-- Pre-fill the input with the current user's name -->
                <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <!-- Pre-fill the input with the current user's email -->
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            
            <button type="submit" class="btn">Update User</button>
            <a href="index.php" class="btn" style="background-color: #95a5a6;">Cancel</a>
        </form>
    </div>
</body>
</html>
