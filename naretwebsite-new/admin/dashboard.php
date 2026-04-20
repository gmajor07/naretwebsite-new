<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$stats = [
    'services' => $conn->query("SELECT COUNT(*) FROM services")->fetch_row()[0],
    'carousel' => $conn->query("SELECT COUNT(*) FROM carousel_images")->fetch_row()[0],
    'works'    => $conn->query("SELECT COUNT(*) FROM recent_works")->fetch_row()[0],
    'clients'  => $conn->query("SELECT COUNT(*) FROM clients")->fetch_row()[0],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — NARET Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary:       #1558d6;
            --primary-hover: #1248b3;
            --secondary:     #3b82f6;
            --dark-bg:       #0f172a;
            --surface:       #f8faff;
            --border-subtle: rgba(21,88,214,0.1);
            --shadow-sm:     0 2px 12px rgba(21,88,214,0.09);
            --shadow-md:     0 8px 32px rgba(21,88,214,0.14);
            --text-main:     #0f172a;
            --text-muted:    #64748b;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        /* Stat Cards */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-sm);
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: all 0.25s ease;
            text-decoration: none;
            color: inherit;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: rgba(21,88,214,0.22);
            color: inherit;
        }
        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .stat-icon.blue   { background: rgba(21,88,214,0.1);  color: var(--primary); }
        .stat-icon.green  { background: rgba(16,185,129,0.1);  color: #059669; }
        .stat-icon.purple { background: rgba(139,92,246,0.1); color: #7c3aed; }
        .stat-icon.orange { background: rgba(249,115,22,0.1); color: #ea580c; }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
            margin: 0 0 4px;
        }
        .stat-label {
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin: 0;
        }
        .stat-link {
            font-size: 0.78rem;
            color: var(--primary);
            font-weight: 500;
            margin-top: 2px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* Page header */
        .page-header {
            padding: 2rem 0 1.5rem;
            border-bottom: 1px solid var(--border-subtle);
            margin-bottom: 2rem;
        }
        .page-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 0 4px;
        }
        .page-header p {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Quick links card */
        .quick-links-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-top: 2rem;
        }
        .quick-links-card .card-header-custom {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-subtle);
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--text-main);
        }
        .quick-links-card .list-group-item {
            border: none;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.75rem 1.5rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: var(--text-main);
            text-decoration: none;
            transition: background 0.2s ease;
        }
        .quick-links-card .list-group-item:last-child { border-bottom: none; }
        .quick-links-card .list-group-item:hover {
            background: var(--surface);
            color: var(--primary);
        }
        .quick-links-card .list-group-item .bi {
            color: var(--primary);
            font-size: 1rem;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="page-header">
        <h2>Dashboard</h2>
        <p>Welcome back! Here's an overview of your website content.</p>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-2">
        <div class="col-md-6 col-xl-3">
            <a href="manage_services.php" class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                <div>
                    <p class="stat-label">Services</p>
                    <p class="stat-value"><?php echo $stats['services']; ?></p>
                    <span class="stat-link">Manage <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="manage_carousel.php" class="stat-card">
                <div class="stat-icon green"><i class="bi bi-images"></i></div>
                <div>
                    <p class="stat-label">Carousel Images</p>
                    <p class="stat-value"><?php echo $stats['carousel']; ?></p>
                    <span class="stat-link">Manage <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="manage_works.php" class="stat-card">
                <div class="stat-icon purple"><i class="bi bi-briefcase-fill"></i></div>
                <div>
                    <p class="stat-label">Recent Works</p>
                    <p class="stat-value"><?php echo $stats['works']; ?></p>
                    <span class="stat-link">Manage <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="manage_client_images.php" class="stat-card">
                <div class="stat-icon orange"><i class="bi bi-people-fill"></i></div>
                <div>
                    <p class="stat-label">Clients</p>
                    <p class="stat-value"><?php echo $stats['clients']; ?></p>
                    <span class="stat-link">Manage <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="quick-links-card">
        <div class="card-header-custom">Quick Links</div>
        <div>
            <a href="edit_header_content.php" class="list-group-item"><i class="bi bi-pencil-square"></i> Edit Page Headings</a>
            <a href="manage_content.php"      class="list-group-item"><i class="bi bi-eye-fill"></i> Vision &amp; Mission</a>
            <a href="videos.php"              class="list-group-item"><i class="bi bi-play-circle-fill"></i> Manage Videos</a>
            <a href="manage_about.php"        class="list-group-item"><i class="bi bi-info-circle-fill"></i> About Contents</a>
            <a href="visitor_stats.php"       class="list-group-item"><i class="bi bi-bar-chart-fill"></i> Website Visitor Stats</a>
            <a href="view_customers.php"      class="list-group-item"><i class="bi bi-person-lines-fill"></i> View Customers</a>
            <a href="logout.php"              class="list-group-item"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
