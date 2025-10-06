<!DOCTYPE html>
<html lang="en">
<head>
    <title>IN453 — Unit 3 Assignment</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🚀 Data Access Application Part 2</h1>
        <div class="user-info">
            <span>👤 Logged in as: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
            <a href="?logout=1" class="logout-btn">🚪 Logout</a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="card err"><strong>⚠️ Error:</strong> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>🔐 Access Permissions</h2>
        <p>Available tables: <strong><?= implode(', ', $availableTables) ?: 'None' ?></strong></p>
    </div>

    <?php if (in_array('IN453A', $availableTables)): ?>
        <div class="card">
            <h2>📊 Database Records (IN453A)</h2>
            <div class="count"><?= (int)$rowCount ?></div>
            <p class="count-description">Total rows in database</p>
        </div>
    <?php endif; ?>

    <div class="grid">
        <?php if (in_array('IN453B', $availableTables)): ?>
            <div class="card">
                <h2>👥 User Directory (IN453B)</h2>
                <ul id="names">
                    <?php foreach ($names as $n): ?>
                        <li>👤 <?= htmlspecialchars($n) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (in_array('IN453C', $availableTables)): ?>
            <div class="card">
                <h2>📱 Applications (IN453C)</h2>
                <ul>
                    <?php foreach ($apps as $a): ?>
                        <li>🔧 <?= htmlspecialchars($a) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>