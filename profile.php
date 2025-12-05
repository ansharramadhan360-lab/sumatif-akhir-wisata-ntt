<?php
session_start();

// Redirect jika belum login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - NTT Explorer</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .profile-container {
            max-width: 1000px;
            margin: 100px auto 50px;
            padding: 0 20px;
        }

        .profile-header {
            background: linear-gradient(135deg, #2c5aa0, #ff6b6b);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid white;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #2c5aa0;
        }

        .profile-info h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .profile-info p {
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .profile-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .profile-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .profile-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .profile-section h2 {
            color: #2c5aa0;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #666;
            font-weight: 500;
        }

        .info-value {
            color: #333;
            font-weight: 600;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 2rem;
            color: #2c5aa0;
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }

        .profile-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .btn-secondary {
            background: transparent;
            color: #2c5aa0;
            border: 2px solid #2c5aa0;
            padding: 1rem 2rem;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            background: #2c5aa0;
            color: white;
        }

        .btn-danger {
            background: transparent;
            color: #ff6b6b;
            border: 2px solid #ff6b6b;
            padding: 1rem 2rem;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-danger:hover {
            background: #ff6b6b;
            color: white;
        }

        .recent-activity {
            margin-top: 2rem;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2c5aa0, #ff6b6b);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .profile-content {
                grid-template-columns: 1fr;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
                padding: 2rem;
            }
            
            .profile-actions {
                flex-direction: column;
            }
            
            .btn-secondary, .btn-danger {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <h2><i class="fas fa-mountain"></i> NTT Explorer</h2>
                </div>
                <ul class="nav-menu">
                    <li><a href="index.php" class="nav-link">Beranda</a></li>
                    <li><a href="index.php#destinations" class="nav-link">Destinasi</a></li>
                    <li><a href="index.php#about" class="nav-link">Tentang</a></li>
                    <li><a href="index.php#contact" class="nav-link">Kontak</a></li>
                    <?php if($user['role'] === 'admin'): ?>
                        <li><a href="admin-dashboard.php" class="nav-link login-btn">
                            <i class="fas fa-cog"></i>
                            <span>Admin</span>
                        </a></li>
                    <?php endif; ?>
                    <li><a href="logout.php" class="nav-link logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a></li>
                </ul>
                <div class="nav-toggle">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>

    <!-- Profile Content -->
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="profile-info">
                <h1><?= htmlspecialchars($user['username']) ?></h1>
                <p><?= htmlspecialchars($user['email'] ?? $user['username'] . '@example.com') ?></p>
                <p><i class="fas fa-calendar"></i> Member sejak: <?= $user['login_time'] ?></p>
                <div class="profile-badge">
                    <i class="fas fa-user-tag"></i>
                    <?= ucfirst($user['role']) ?>
                </div>
            </div>
        </div>

        <div class="profile-stats">
            <div class="stat-card">
                <h3>5</h3>
                <p>Destinasi Dikunjungi</p>
            </div>
            <div class="stat-card">
                <h3>12</h3>
                <p>Foto Diunggah</p>
            </div>
            <div class="stat-card">
                <h3>3</h3>
                <p>Review Ditulis</p>
            </div>
            <div class="stat-card">
                <h3>150</h3>
                <p>Poin Loyalty</p>
            </div>
        </div>

        <div class="profile-content">
            <div class="profile-section">
                <h2><i class="fas fa-user-circle"></i> Informasi Akun</h2>
                <div class="info-item">
                    <span class="info-label">Username</span>
                    <span class="info-value"><?= htmlspecialchars($user['username']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Role</span>
                    <span class="info-value"><?= ucfirst($user['role']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value" style="color: #28a745;">
                        <i class="fas fa-check-circle"></i> Aktif
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Bergabung</span>
                    <span class="info-value"><?= $user['login_time'] ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last Login</span>
                    <span class="info-value"><?= date('Y-m-d H:i:s') ?></span>
                </div>
            </div>

            <div class="profile-section">
                <h2><i class="fas fa-history"></i> Aktivitas Terbaru</h2>
                <div class="recent-activity">
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div>
                                <h4>Melihat Labuan Bajo</h4>
                                <p>2 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div>
                                <h4>Memberi rating untuk Komodo</h4>
                                <p>1 hari yang lalu</p>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-comment"></i>
                            </div>
                            <div>
                                <h4>Mengirim pesan kontak</h4>
                                <p>3 hari yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="profile-actions">
            <a href="index.php" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
            <?php if($user['role'] === 'admin'): ?>
                <a href="admin-dashboard.php" class="btn-secondary">
                    <i class="fas fa-cog"></i> Panel Admin
                </a>
            <?php endif; ?>
            <a href="logout.php" class="btn-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-mountain"></i> NTT Explorer</h3>
                    <p>Platform wisata khusus Nusa Tenggara Timur.</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> NTT Explorer. By Ansar.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script>
        // Mobile menu toggle
        const navToggle = document.querySelector('.nav-toggle');
        const navMenu = document.querySelector('.nav-menu');
        
        if (navToggle && navMenu) {
            navToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
                navToggle.classList.toggle('active');
            });
        }
    </script>
</body>
</html>