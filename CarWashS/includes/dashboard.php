<?php
// Dashboard - Main landing page for Car Wash System
// Ensure session is started and user is authenticated
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

include 'db_connect.php';

// Get statistics
$stats = [];

// Total Services
$sql = "SELECT COUNT(*) as total FROM services";
$res = mysqli_query($conn, $sql);
$stats['services'] = mysqli_fetch_assoc($res)['total'] ?? 0;

// Total Clients
$sql = "SELECT COUNT(*) as total FROM client";
$res = mysqli_query($conn, $sql);
$stats['clients'] = mysqli_fetch_assoc($res)['total'] ?? 0;

// Total Staff
$sql = "SELECT COUNT(*) as total FROM staff";
$res = mysqli_query($conn, $sql);
$stats['staff'] = mysqli_fetch_assoc($res)['total'] ?? 0;

// Total Bookings (if booking table exists)
$sql = "SELECT COUNT(*) as total FROM bookings";
$res = mysqli_query($conn, $sql);
$stats['bookings'] = mysqli_fetch_assoc($res)['total'] ?? 0;

// Recent bookings for dashboard
$recent_bookings = [];
$sql = "SELECT b.booking_id, c.client_name, s.name as service_name, b.scheduled_at AS booking_date FROM bookings b 
        JOIN client c ON b.client_id = c.client_id 
        JOIN services s ON b.service_id = s.service_id 
        ORDER BY b.scheduled_at DESC LIMIT 5";
$res = mysqli_query($conn, $sql);
if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $recent_bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - The Crew Car Wash</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'navigation.php'; ?>

    <main class="main-content">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="header-content">
                <h1>Welcome, <?php echo strtoupper($_SESSION['username']); ?>!</h1>
                <p class="header-subtitle">Welcome to The Crew Car Wash Management System</p>
            </div>
            <div class="header-actions">
                <button class="btn secondary" onclick="location.href='book_service.php'">
                    <span class="icon"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16M8 14h8m-4-7V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z"/>
</svg>
</span> Book Service
                </button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon services"><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-droplet-half" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M7.21.8C7.69.295 8 0 8 0q.164.544.371 1.038c.812 1.946 2.073 3.35 3.197 4.6C12.878 7.096 14 8.345 14 10a6 6 0 0 1-12 0C2 6.668 5.58 2.517 7.21.8m.413 1.021A31 31 0 0 0 5.794 3.99c-.726.95-1.436 2.008-1.96 3.07C3.304 8.133 3 9.138 3 10c0 0 2.5 1.5 5 .5s5-.5 5-.5c0-1.201-.796-2.157-2.181-3.7l-.03-.032C9.75 5.11 8.5 3.72 7.623 1.82z"/>
  <path fill-rule="evenodd" d="M4.553 7.776c.82-1.641 1.717-2.753 2.093-3.13l.708.708c-.29.29-1.128 1.311-1.907 2.87z"/>
</svg></div>
                <div class="stat-content">
                    <h3>Total Services</h3>
                    <p class="stat-value"><?php echo $stats['services']; ?></p>
                    <a href="homepage.php" class="stat-link">View all →</a>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon clients"><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
  <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
</svg></div>
                <div class="stat-content">
                    <h3>Total Clients</h3>
                    <p class="stat-value"><?php echo $stats['clients']; ?></p>
                    <a href="client.php" class="stat-link">Manage clients →</a>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon staff"><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
  <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
</svg></div>
                <div class="stat-content">
                    <h3>Staff Members</h3>
                    <p class="stat-value"><?php echo $stats['staff']; ?></p>
                    <a href="staff.php" class="stat-link">View staff →</a>
                </div>
            </div>

            <div class="stat-card" onclick="location.href='book_service.php'" style="cursor:pointer">
                <div class="stat-icon bookings"><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-clipboard-check-fill" viewBox="0 0 16 16">
  <path d="M6.5 0A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0zm3 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5z"/>
  <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1A2.5 2.5 0 0 1 9.5 5h-3A2.5 2.5 0 0 1 4 2.5zm6.854 7.354-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708.708"/>
</svg></div>
                <div class="stat-content">
                    <h3>Total Bookings</h3>
                    <a href="book_service.php" class="stat-value" style="text-decoration:none;color:inherit"><?php echo $stats['bookings']; ?></a>
                    <div style="margin-top:6px"><a href="book_service.php" class="stat-link">View bookings →</a></div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions-section">
            <h2>Quick Actions</h2>
            <div class="quick-actions">
                <a href="client.php" class="quick-action-card">
                    <span class="action-icon"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
</svg></span>
                    <span class="action-title">Add Client</span>
                    <span class="action-desc">Register new client</span>
                </a>
                <a href="staff.php" class="quick-action-card">
                    <span class="action-icon"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
</svg></span>
                    <span class="action-title">Add Staff</span>
                    <span class="action-desc">Hire new staff member</span>
                </a>
                <a href="homepage.php" class="quick-action-card">
                    <span class="action-icon"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
</svg></span>
                    <span class="action-title">Add Service</span>
                    <span class="action-desc">Create new service</span>
                </a>
                <a href="book_service.php" class="quick-action-card">
                    <span class="action-icon"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none" viewBox="0 0 24 24"> <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16M8 14h8m-4-7V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z"/> </svg></span>
                    <span class="action-title">Book Service</span>
                    <span class="action-desc">Schedule appointment</span>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <h2>Recent Bookings</h2>
            <?php if (!empty($recent_bookings)): ?>
                <div class="activity-list">
                    <?php foreach ($recent_bookings as $booking): ?>
                        <div class="activity-item">
                            <div class="activity-avatar"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none" viewBox="0 0 24 24"> <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16M8 14h8m-4-7V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z"/> </svg></div>
                            <div class="activity-details">
                                <h4><?php echo htmlspecialchars($booking['client_name']); ?></h4>
                                <p><?php echo htmlspecialchars($booking['service_name']); ?></p>
                                <span class="activity-time"><?php echo ($booking['booking_date']); ?></span>
                            </div>
                            <div class="activity-status">
                                <span class="badge badge-success">Scheduled</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="muted">No recent bookings. <a href="book_service.php">Create one now</a></p>
            <?php endif; ?>
        </div>
    </main>

    <script src="carw.js"></script>
</body>
</html>
