<?php
session_start();
include "../config/db.php";

// Only user access
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['id'];

// Fetch events user has NOT registered for yet
$events = $conn->query("
    SELECT * FROM events 
    WHERE id NOT IN (
        SELECT event_id FROM registrations WHERE user_id = $user_id
    )
    ORDER BY event_date DESC
");

// Safely get username
$username = isset($_SESSION['name']) ? $_SESSION['name'] : 'User';
?>

<?php include "../includes/header.php"; ?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold text-white" href="#">Event Portal</a>

        <!-- Mobile Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser" aria-controls="navbarUser" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Right-side Navs -->
        <div class="collapse navbar-collapse" id="navbarUser">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-white active" href="view_events.php">View Events</a>
                </li>
                <li class="nav-item">
                    <span class="nav-link fw-semibold text-white"><?= htmlspecialchars($username); ?></span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="../auth/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mt-3">

    <h2 class="mb-4 text-center">🎫 Available Events</h2>

    <?php if ($events->num_rows == 0) { ?>
        <div class="alert alert-info text-center">
            You have registered for all available events or no events exist.
        </div>
    <?php } else { ?>
        <div class="row g-4">
            <?php while ($e = $events->fetch_assoc()) { ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 p-3">
                        <div class="card-body d-flex flex-column">
                            <h4 class="card-title"><?= htmlspecialchars($e['title']); ?></h4>
                            <p class="card-text text-muted"><?= htmlspecialchars($e['description']); ?></p>
                            <p class="mt-auto mb-3">
                                📅 <strong>Date:</strong> <?= htmlspecialchars($e['event_date']); ?><br>
                                📍 <strong>Location:</strong> <?= htmlspecialchars($e['location']); ?>
                            </p>
                            <a href="register_event.php?event_id=<?= $e['id']; ?>" class="btn btn-primary w-100">
                                Register
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>

</div>

<?php include "../includes/footer.php"; ?>
