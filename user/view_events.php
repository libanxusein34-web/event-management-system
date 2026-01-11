<?php
session_start();
include "../config/db.php";

/* =========================
   USER ONLY
========================= */
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['id'];
$username = isset($_SESSION['name']) ? $_SESSION['name'] : 'User';

/* =========================
   SEARCH / FILTER
========================= */
$search = $_GET['search'] ?? '';
$filter_status = $_GET['status'] ?? '';

// Only show events that the user has registered for
$query = "
    SELECT e.*, r.status AS registration_status 
    FROM events e
    INNER JOIN registrations r ON r.event_id = e.id
    WHERE r.user_id = ?
";
$params = [$user_id];
$types = "i";

// Search by title or location
if ($search) {
    $query .= " AND (e.title LIKE ? OR e.location LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

// Event status filter
if ($filter_status && in_array($filter_status, ['pending','approved','rejected'])) {
    $query .= " AND e.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

$query .= " ORDER BY e.event_date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$events = $stmt->get_result();
?>

<?php include "../includes/header.php"; ?>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="dashboard.php">Event Portal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="userNavbar">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-white" href="dashboard.php">Dashboard</a>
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

<div class="container mt-3">
    <h2 class="mb-4">🎫 My Registered Events</h2>

    <!-- SEARCH / FILTER FORM -->
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Search by title or location">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="pending" <?= $filter_status=='pending' ? 'selected' : '' ?>>Pending</option>
                <option value="approved" <?= $filter_status=='approved' ? 'selected' : '' ?>>Approved</option>
                <option value="rejected" <?= $filter_status=='rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <?php if ($events->num_rows === 0) { ?>
        <div class="alert alert-info text-center">No events found.</div>
    <?php } else { ?>
        <div class="row g-4">
        <?php while ($e = $events->fetch_assoc()) { ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm p-3">

                    <h4><?= htmlspecialchars($e['title']) ?></h4>
                    <p class="text-muted"><?= htmlspecialchars($e['description']) ?></p>

                    <p>
                        📅 <strong>Date:</strong> <?= htmlspecialchars($e['event_date']) ?><br>
                        📍 <strong>Location:</strong> <?= htmlspecialchars($e['location']) ?>
                    </p>

                    <!-- EVENT STATUS -->
                    <p>
                        <strong>Event Status:</strong>
                        <?php if ($e['status'] === 'approved') { ?>
                            <span class="badge bg-success">Approved</span>
                        <?php } elseif ($e['status'] === 'rejected') { ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php } else { ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php } ?>
                    </p>

                    <!-- USER REGISTRATION STATUS -->
                    <?php if ($e['registration_status'] === 'approved') { ?>
                        <span class="badge bg-success">✅ Registration Approved</span>
                    <?php } elseif ($e['registration_status'] === 'rejected') { ?>
                        <span class="badge bg-danger">❌ Registration Rejected</span>
                    <?php } elseif ($e['registration_status'] === 'pending') { ?>
                        <span class="badge bg-warning text-dark">⏳ Registration Pending</span>
                    <?php } ?>

                </div>
            </div>
        <?php } ?>
        </div>
    <?php } ?>
</div>

<?php include "../includes/footer.php"; ?>
