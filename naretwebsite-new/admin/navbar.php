<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
    :root {
        --primary:        #1558d6;
        --dark-bg:        #0f172a;
        --border-subtle:  rgba(255,255,255,0.08);
    }
    body { font-family: 'Inter', sans-serif; }

    .admin-navbar {
        background: var(--dark-bg);
        border-bottom: 1px solid var(--border-subtle);
        position: sticky;
        top: 0;
        z-index: 9999;
        box-shadow: 0 2px 16px rgba(0,0,0,0.3);
    }
    .admin-navbar .navbar-brand {
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: -0.01em;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .admin-navbar .navbar-brand .brand-badge {
        background: var(--primary);
        color: #fff;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        vertical-align: middle;
    }
    .admin-navbar .nav-link {
        color: rgba(255,255,255,0.7) !important;
        font-size: 0.85rem;
        font-weight: 500;
        padding: 0.5rem 0.75rem !important;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    .admin-navbar .nav-link:hover,
    .admin-navbar .nav-link.active {
        color: #fff !important;
        background: rgba(255,255,255,0.08);
    }
    .admin-navbar .dropdown-menu {
        background: #1e293b;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        padding: 6px;
        min-width: 210px;
    }
    .admin-navbar .dropdown-item {
        color: rgba(255,255,255,0.75);
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 8px;
        padding: 7px 12px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .admin-navbar .dropdown-item:hover {
        background: rgba(21,88,214,0.25);
        color: #fff;
    }
    .admin-navbar .navbar-toggler {
        border-color: rgba(255,255,255,0.2);
    }
    .admin-navbar .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255%2C255%2C255%2C0.7%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    .divider-item {
        border-top: 1px solid rgba(255,255,255,0.08);
        margin: 4px 0;
    }
</style>

<nav class="navbar navbar-expand-lg admin-navbar">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            NARET Admin <span class="brand-badge">Panel</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="visitor_stats.php"><i class="bi bi-bar-chart me-1"></i>Visitors</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_customers.php"><i class="bi bi-people me-1"></i>Customers</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-pencil me-1"></i>Content
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="edit_header_content.php"><i class="bi bi-type-h1"></i> Edit Headings</a></li>
                        <li><a class="dropdown-item" href="manage_content.php"><i class="bi bi-eye"></i> Vision &amp; Mission</a></li>
                        <li><a class="dropdown-item" href="videos.php"><i class="bi bi-play-circle"></i> Videos</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-megaphone me-1"></i>Call-to-Action
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="manage_cta_image.php"><i class="bi bi-images"></i> CTA Images</a></li>
                        <li><a class="dropdown-item" href="manage_cta_content.php"><i class="bi bi-file-text"></i> CTA Content</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-info-circle me-1"></i>About
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="manage_about.php"><i class="bi bi-card-text"></i> About Contents</a></li>
                        <li><a class="dropdown-item" href="manage_about_image.php"><i class="bi bi-image"></i> About Images</a></li>
                        <li><a class="dropdown-item" href="manage_about_points.php"><i class="bi bi-list-check"></i> About Points</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-grid me-1"></i>Others
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="manage_client_images.php"><i class="bi bi-people"></i> Client Images</a></li>
                        <li><a class="dropdown-item" href="manage_services_category.php"><i class="bi bi-tags"></i> Categories</a></li>
                        <li><a class="dropdown-item" href="manage_fumigation.php"><i class="bi bi-wind"></i> Fumigation</a></li>
                        <li><a class="dropdown-item" href="manage_deci.php"><i class="bi bi-box"></i> Container Desiccants</a></li>
                        <li><a class="dropdown-item" href="edit_deci_content.php"><i class="bi bi-pencil-square"></i> Desiccants Header</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="changepass.php"><i class="bi bi-key"></i> Change Password</a></li>
                        <li><hr class="divider-item"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>
