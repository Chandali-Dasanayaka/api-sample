<?php
// users/create.php
require_once '../config/database.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data safely
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Basic validation
    if (!empty($name) && !empty($email)) {
        // Prepare SQL insert statement
        $sql = "INSERT INTO users (name, email) VALUES (:name, :email)";
        $stmt = $pdo->prepare($sql);
        
        try {
            // Execute the statement with our values
            $stmt->execute([':name' => $name, ':email' => $email]);
            
            // Redirect to list page on success
            header("Location: index.php");
            exit;
        } catch(PDOException $e) {
            // Usually this happens if the email already exists due to the UNIQUE constraint
            $error = "Error creating user. Note: Email must be unique.";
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
    <title>Create User</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h2>Create New User</h2>
        
        <?php if (isset($error)): ?>
            <div style="color: #e74c3c; margin-bottom: 15px; padding: 10px; background: #fdf0ed; border-radius: 6px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="create.php" method="POST">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="john@example.com" required>
            </div>
            
            <button type="submit" class="btn">Create User</button>
            <a href="index.php" class="btn" style="background-color: #95a5a6;">Cancel</a>
        </form>
    </div>
</body>
</html>
