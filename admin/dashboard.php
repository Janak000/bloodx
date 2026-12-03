<?php
session_start();
require_once __DIR__ . '/../conn.php';

if (empty($_SESSION['loggedin'])) {
    header('Location: ../login.php');
    exit;
}

$stats = [
    'Users' => null,
    'Donors' => null,
    'Hospitals' => null,
    'Reservations' => null,
    'Messages' => null,
];

if ($conn) {
    $map = [
        'Users' => 'users',
        'Donors' => 'donor_details',
        'Hospitals' => 'hospitals',
        'Reservations' => 'reservation',
        'Messages' => 'contact_query',
    ];
    foreach ($map as $label => $table) {
        $res = @mysqli_query($conn, "SELECT COUNT(*) AS c FROM `$table`");
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $stats[$label] = (int) $row['c'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - BloodX</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f7f7f9; }
        .navbar-brand span { font-weight: 800; }
        .stat-card { border: 0; border-radius: 16px; box-shadow: 0 8px 24px rgba(0,0,0,.05); }
        .stat-value { font-size: 2rem; font-weight: 800; color: #dc3545; }
        .stat-label { color: #6c757d; font-size: .85rem; text-transform: uppercase; letter-spacing: .05em; }
    </style>
</head>
<body>
<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="../home.php"><span style="color:#dc3545;">Blood</span><span style="color:#ff1744;">X</span> Admin</a>
        <div>
            <span class="text-muted mr-3">Signed in as <?php echo htmlspecialchars($_SESSION['username'] ?? 'admin'); ?></span>
            <a class="btn btn-outline-danger btn-sm" href="../logout.php">Log out</a>
        </div>
    </div>
</nav>

<main class="container py-5">
    <h1 class="h3 mb-4">Dashboard</h1>

    <?php if (!$conn): ?>
        <div class="alert alert-warning">
            <strong>Database not connected.</strong>
            Add <code>DB_HOST</code>, <code>DB_PORT</code>, <code>DB_NAME</code>, <code>DB_USER</code> and
            <code>DB_PASSWORD</code> in Vercel project settings, then redeploy to see live statistics.
        </div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($stats as $label => $value): ?>
            <div class="col-md-4 col-lg-2 mb-3">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <div class="stat-value"><?php echo $value === null ? '–' : $value; ?></div>
                        <div class="stat-label"><?php echo htmlspecialchars($label); ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h2 class="h5">Quick links</h2>
                    <p class="text-muted mb-3">Manage the public site from here.</p>
                    <a class="btn btn-danger btn-sm" href="../home.php">View site</a>
                    <a class="btn btn-outline-danger btn-sm" href="../need_blood.php">Find donors</a>
                    <a class="btn btn-outline-secondary btn-sm" href="../contact_us.php">Messages</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h2 class="h5">Database</h2>
                    <p class="text-muted mb-0">
                        <?php echo $conn ? 'Connected.' : 'Waiting for connection settings.'; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
