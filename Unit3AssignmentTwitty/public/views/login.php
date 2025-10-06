<!DOCTYPE html>
<html lang="en">
<head>
    <title>IN453 - Unit 3 Assignment</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
<div class="container">
    <h1>🔐 Data Access Application Login</h1>

    <?php if (isset($error)): ?>
        <div class="card err">
            <strong>⚠️ Error:</strong> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="../index.php">
            <div class="form-group">
                <label>Server:</label>
                <label>
                    <input type="text" name="server" placeholder=".\SQLEXPRESS" required
                           value="<?= htmlspecialchars($_POST['server'] ?? '') ?>">
                </label>
            </div>
            <div class="form-group">
                <label>Database:</label>
                <label>
                    <input type="text" name="database" placeholder="IN453" value="IN453" required>
                </label>
            </div>
            <div class="form-group">
                <label>Username:</label>
                <label>
                    <input type="text" name="username" placeholder="Enter username" required
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </label>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <label>
                    <input type="password" name="password" placeholder="Enter password" required>
                </label>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</div>
</body>
</html>