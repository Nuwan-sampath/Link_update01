<?php
session_start();

// 1. Protection Guard: Kick unauthorized users out
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.html");
    exit();
}

// 2. Fetch session metrics
$userName = htmlspecialchars($_SESSION['user_name']);
$userType = htmlspecialchars($_SESSION['user_type']); // 'customer' or 'provider'
$userEmail = isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : 'Not Available';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Dashboard - Link Building Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #2d5db1;
            --dark-blue: #1a3a6c;
            --light-bg: #f4f7fe;
            --text-gray: #555;
            --accent-green: #2ecc71;
            --accent-purple: #9b59b6;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar Navigation --- */
        .sidebar {
            width: 260px;
            background: var(--dark-blue);
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar-brand h2 {
            font-size: 22px;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            list-style: none;
            flex-grow: 1;
        }

        .nav-links li {
            margin-bottom: 15px;
        }

        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover, .nav-links a.active {
            background: var(--primary-blue);
            color: white;
        }

        .logout-btn {
            color: #ff7675;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            font-weight: bold;
            transition: 0.3s;
        }

        /* --- Main Content Area --- */
        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .header-profile {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .welcome-meta h1 {
            color: var(--dark-blue);
            font-size: 26px;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .badge.customer { background: #e0f2fe; color: #0284c7; }
        .badge.provider { background: #dcfce7; color: #16a34a; }

        .profile-avatar {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar-circle {
            width: 50px;
            height: 50px;
            background: var(--primary-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        /* --- Dynamic Smart Widgets --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .card.blue .card-icon { background: #e0f2fe; color: var(--primary-blue); }
        .card.green .card-icon { background: #dcfce7; color: var(--accent-green); }
        .card.purple .card-icon { background: #f3e8ff; color: var(--accent-purple); }

        .card-info h3 { font-size: 14px; color: #777; margin-bottom: 5px; }
        .card-info p { font-size: 22px; font-weight: bold; color: var(--dark-blue); }

        /* --- Content Panels --- */
        .panel {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .panel h2 { margin-bottom: 20px; color: var(--dark-blue); font-size: 20px; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; }
            .main-content { padding: 20px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2><i class="fas fa-link"></i> Link Building</h2>
            <ul class="nav-links">
                <li><a href="#" class="active"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
                <li><a href="#"><i class="fas fa-user-cog"></i> Profile Settings</a></li>
                <li><a href="#"><i class="fas fa-envelope"></i> Messages</a></li>
                <?php if ($userType === 'provider'): ?>
                    <li><a href="#"><i class="fas fa-briefcase"></i> My Gigs / Tasks</a></li>
                <?php else: ?>
                    <li><a href="#"><i class="fas fa-search"></i> Browse Providers</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    </aside>

    <main class="main-content">
        
        <header class="header-profile">
            <div class="welcome-meta">
                <h1>Welcome Back, <?php echo $userName; ?>!</h1>
                <span class="badge <?php echo $userType; ?>">
                    <i class="fas <?php echo ($userType === 'provider') ? 'fa-tools' : 'fa-user'; ?>"></i> 
                    <?php echo ($userType === 'provider') ? 'Service Provider' : 'Customer Account'; ?>
                </span>
            </div>
            <div class="profile-avatar">
                <div class="avatar-circle">
                    <?php echo strtoupper(substr($userName, 0, 1)); ?>
                </div>
            </div>
        </header>

        <section class="dashboard-grid">
            
            <?php if ($userType === 'provider'): ?>
                <div class="card blue">
                    <div class="card-icon"><i class="fas fa-tasks"></i></div>
                    <div class="card-info">
                        <h3>Active Contracts</h3>
                        <p>4 Active</p>
                    </div>
                </div>
                <div class="card green">
                    <div class="card-icon"><i class="fas fa-wallet"></i></div>
                    <div class="card-info">
                        <h3>Total Earnings</h3>
                        <p>$1,240.00</p>
                    </div>
                </div>
                <div class="card purple">
                    <div class="card-icon"><i class="fas fa-star"></i></div>
                    <div class="card-info">
                        <h3>Performance Rating</h3>
                        <p>4.9 / 5.0</p>
                    </div>
                </div>

            <?php else: ?>
                <div class="card blue">
                    <div class="card-icon"><i class="fas fa-file-invoice"></i></div>
                    <div class="card-info">
                        <h3>My Project Orders</h3>
                        <p>2 In Progress</p>
                    </div>
                </div>
                <div class="card green">
                    <div class="card-icon"><i class="fas fa-check-double"></i></div>
                    <div class="card-info">
                        <h3>Completed Jobs</h3>
                        <p>18 Total</p>
                    </div>
                </div>
                <div class="card purple">
                    <div class="card-icon"><i class="fas fa-heart"></i></div>
                    <div class="card-info">
                        <h3>Saved Professionals</h3>
                        <p>7 Saved</p>
                    </div>
                </div>
            <?php endif; ?>

        </section>

        <section class="panel">
            <?php if ($userType === 'provider'): ?>
                <h2><i class="fas fa-bolt"></i> Service Provider Management Console</h2>
                <p style="color: var(--text-gray);">Manage your customer backlink inquiries, update your service pricing, or view active orders waiting for optimization work files.</p>
            <?php else: ?>
                <h2><i class="fas fa-search-plus"></i> Find Verified Link Building Experts</h2>
                <p style="color: var(--text-gray);">Post a new optimization project brief or search our verified marketplace to hire a provider to build secure domain authority links.</p>
            <?php endif; ?>
        </section>

    </main>

</body>
</html>