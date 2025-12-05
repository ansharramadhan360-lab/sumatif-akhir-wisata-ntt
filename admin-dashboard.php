<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Sample data for dashboard
$stats = [
    'destinations' => 124,
    'users' => 1554,
    'photos' => 312,
    'reviews' => 856
];

$recent_activities = [
    [
        'type' => 'user',
        'icon' => 'fa-user-plus',
        'title' => 'User baru mendaftar',
        'description' => 'Akun: <b>Ali abdillah muttawwab</b>',
        'time' => '4 menit lalu',
        'color' => '#2c5aa0'
    ],
    [
        'type' => 'destination',
        'icon' => 'fa-map-marker-alt',
        'title' => 'Destinasi baru ditambahkan',
        'description' => 'Pantai Liang Bala',
        'time' => '5 jam lalu',
        'color' => '#ff6b6b'
    ],
    [
        'type' => 'review',
        'icon' => 'fa-star',
        'title' => 'Review baru',
        'description' => 'Labuan Bajo ★★★★★',
        'time' => '2 hari lalu',
        'color' => '#ffc107'
    ],
    [
        'type' => 'photo',
        'icon' => 'fa-camera',
        'title' => 'Foto baru diunggah',
        'description' => '15 foto oleh Ansari',
        'time' => '3 hari lalu',
        'color' => '#17a2b8'
    ]
];

$popular_destinations = [
    [
        'id' => 1,
        'name' => 'Labuan Bajo',
        'location' => 'Flores Barat',
        'rating' => 4.8,
        'visitors' => 2150,
        'image' => 'aset/LABUAN BAJO.jpg',
        'status' => 'active'
    ],
    [
        'id' => 2,
        'name' => 'Kelimutu',
        'location' => 'Ende',
        'rating' => 4.6,
        'visitors' => 1280,
        'image' => 'aset/kelimutu.jpg',
        'status' => 'active'
    ],
    [
        'id' => 3,
        'name' => 'Pink Beach',
        'location' => 'Pulau Komodo',
        'rating' => 4.7,
        'visitors' => 1650,
        'image' => 'aset/pantai pink.jpg',
        'status' => 'active'
    ],
    [
        'id' => 4,
        'name' => 'Waerebo',
        'location' => 'Manggarai',
        'rating' => 4.7,
        'visitors' => 1200,
        'image' => 'aset/waerebo manggarai.jpg',
        'status' => 'active'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NTT Explorer</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        /* Additional admin styles */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .action-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }
        
        .action-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, #2c5aa0, #ff6b6b);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }
        
        .action-card h4 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        
        .action-card p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .recent-users {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-top: 2rem;
        }
        
        .user-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 10px;
            transition: background 0.3s ease;
        }
        
        .user-item:hover {
            background: #f8f9fa;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2c5aa0, #ff6b6b);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .user-info h4 {
            font-size: 1rem;
            color: #333;
            margin-bottom: 0.2rem;
        }
        
        .user-info p {
            font-size: 0.85rem;
            color: #666;
            margin: 0;
        }
        
        .user-role {
            display: inline-block;
            padding: 0.2rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .role-admin {
            background: rgba(44, 90, 160, 0.1);
            color: #2c5aa0;
        }
        
        .role-user {
            background: rgba(255, 107, 107, 0.1);
            color: #ff6b6b;
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-top: 2rem;
        }
        
        .chart-placeholder {
            height: 200px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="admin-sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-compass"></i>
                <h2>NTT Explorer</h2>
            </div>
            <p class="admin-role">Administrator</p>
            <p class="admin-user">Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?></p>
        </div>

        <div class="sidebar-nav">
            <ul>
                <li class="nav-item active"><a href="admin-dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="nav-item"><a href="#"><i class="fas fa-map"></i> Destinasi</a></li>
                <li class="nav-item"><a href="#"><i class="fas fa-image"></i> Galeri</a></li>
                <li class="nav-item"><a href="#"><i class="fas fa-user"></i> Pengguna</a></li>
                <li class="nav-item"><a href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li class="nav-item"><a href="#"><i class="fas fa-chart-bar"></i> Analitik</a></li>
                <li class="nav-item"><a href="#"><i class="fas fa-comments"></i> Review</a></li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <a href="index.php" class="back-to-site">
                <i class="fas fa-arrow-left"></i> Kembali ke Website
            </a>

            <a href="?logout=true" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="admin-main">

        <!-- HEADER -->
        <header class="admin-header">
            <div class="header-left">
                <button id="sidebarToggle" class="sidebar-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>Dashboard</h1>
            </div>

            <div class="header-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari data...">
                </div>

                <div class="notifications">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </div>

                <div class="admin-profile">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['user']['username'], 0, 1)) ?>
                    </div>
                    <span><?= htmlspecialchars($_SESSION['user']['username']) ?></span>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="admin-content">
            <!-- Quick Actions -->
            <div class="quick-actions">
                <div class="action-card" onclick="window.location.href='#'">
                    <div class="action-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <h4>Tambah Destinasi</h4>
                    <p>Tambah destinasi wisata baru</p>
                </div>
                
                <div class="action-card" onclick="window.location.href='#'">
                    <div class="action-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h4>Edit Konten</h4>
                    <p>Edit halaman website</p>
                </div>
                
                <div class="action-card" onclick="window.location.href='#'">
                    <div class="action-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Kelola User</h4>
                    <p>Lihat dan kelola user</p>
                </div>
                
                <div class="action-card" onclick="window.location.href='#'">
                    <div class="action-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Laporan</h4>
                    <p>Lihat laporan statistik</p>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#2c5aa0;">
                        <i class="fas fa-map"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['destinations'] ?></h3>
                        <p>Destinasi Wisata</p>
                        <span class="stat-change positive">+5 minggu ini</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background:#ff6b6b;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['users'] ?></h3>
                        <p>Pengguna Terdaftar</p>
                        <span class="stat-change positive">+12 hari ini</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background:#17a2b8;">
                        <i class="fas fa-image"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['photos'] ?></h3>
                        <p>Foto Galeri</p>
                        <span class="stat-change negative">-3 minggu ini</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background:#28a745;">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['reviews'] ?></h3>
                        <p>Review</p>
                        <span class="stat-change positive">+24 hari ini</span>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="content-grid">
                <div class="content-card">
                    <div class="card-header">
                        <h3>Aktivitas Terbaru</h3>
                        <a href="#" class="view-all">Lihat Semua</a>
                    </div>

                    <div class="activity-list">
                        <?php foreach ($recent_activities as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon" style="background: <?= $activity['color'] ?>">
                                <i class="fas <?= $activity['icon'] ?>"></i>
                            </div>
                            <div class="activity-content">
                                <h4><?= $activity['title'] ?></h4>
                                <p><?= $activity['description'] ?></p>
                                <span class="activity-time"><?= $activity['time'] ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h3>Destinasi Populer</h3>
                        <a href="#" class="view-all">Lihat Semua</a>
                    </div>

                    <div class="popular-destinations">
                        <?php foreach ($popular_destinations as $destination): ?>
                        <div class="destination-item">
                            <img src="<?= $destination['image'] ?>" alt="<?= $destination['name'] ?>" loading="lazy">
                            <div class="destination-info">
                                <h4><?= $destination['name'] ?></h4>
                                <p><?= $destination['location'] ?></p>
                                <div class="rating">
                                    <?php 
                                    $fullStars = floor($destination['rating']);
                                    $hasHalfStar = ($destination['rating'] - $fullStars) > 0;
                                    $emptyStars = 5 - ceil($destination['rating']);
                                    
                                    echo str_repeat('★', $fullStars);
                                    if ($hasHalfStar) echo '½';
                                    echo str_repeat('☆', $emptyStars);
                                    ?>
                                    <span style="color: #666; font-size: 0.8rem; margin-left: 5px;">
                                        (<?= $destination['visitors'] ?>)
                                    </span>
                                </div>
                            </div>
                            <button class="edit-btn"><i class="fas fa-edit"></i></button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="recent-users">
                <div class="card-header">
                    <h3>User Terbaru</h3>
                    <a href="#" class="view-all">Lihat Semua</a>
                </div>
                
                <div class="user-list">
                    <?php
                    $recent_users = [
                        ['name' => 'Ali Abdillah', 'email' => 'ali@example.com', 'role' => 'admin'],
                        ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'role' => 'user'],
                        ['name' => 'Sari Dewi', 'email' => 'sari@example.com', 'role' => 'user'],
                        ['name' => 'Rizki Ahmad', 'email' => 'rizki@example.com', 'role' => 'user']
                    ];
                    
                    foreach ($recent_users as $user):
                    ?>
                    <div class="user-item">
                        <div class="user-avatar">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                        <div class="user-info">
                            <h4><?= $user['name'] ?></h4>
                            <p><?= $user['email'] ?></p>
                        </div>
                        <div class="user-role role-<?= $user['role'] ?>">
                            <?= ucfirst($user['role']) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Chart Section -->
            <div class="chart-container">
                <div class="card-header">
                    <h3>Statistik Pengunjung</h3>
                    <a href="#" class="view-all">Lihat Detail</a>
                </div>
                <div class="chart-placeholder">
                    <i class="fas fa-chart-bar" style="font-size: 2rem; color: #ccc; margin-right: 10px;"></i>
                    <span>Grafik statistik akan ditampilkan di sini</span>
                </div>
            </div>

        </div>
    </div>

    <script src="js/admin.js"></script>
    <script>
        // Initialize sidebar toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('active');
        });
        
        // Initialize navigation active state
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });
        
        // Logout confirmation
        document.querySelector('.logout-btn').addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin logout?')) {
                e.preventDefault();
            }
        });
        
        // Search functionality
        document.querySelector('.search-box input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                alert('Fitur pencarian akan ditampilkan di sini');
            }
        });
        
        // Notification click
        document.querySelector('.notifications').addEventListener('click', function() {
            alert('Notifikasi:\n1. New user registered\n2. New review added\n3. System update available');
        });
    </script>

</body>
</html>