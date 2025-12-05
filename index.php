<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NTT Explorer - Portal Wisata Nusa Tenggara Timur</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="aset/favicon.ico">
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
                    <li><a href="#home" class="nav-link">Beranda</a></li>
                    <li><a href="#categories" class="nav-link">Kategori</a></li>
                    <li><a href="#destinations" class="nav-link">Destinasi</a></li>
                    <li><a href="#about" class="nav-link">Tentang</a></li>
                    <li><a href="#contact" class="nav-link">Kontak</a></li>
                    <?php if(isset($_SESSION['user'])): ?>
                        <li><a href="profile.php" class="nav-link login-btn">
                            <i class="fas fa-user"></i>
                            <span>Profil</span>
                        </a></li>
                        <li><a href="logout.php" class="nav-link logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="nav-link login-btn">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Login</span>
                        </a></li>
                    <?php endif; ?>
                </ul>
                <div class="nav-toggle">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-particles" id="particles"></div>
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-award"></i>
                <span>Destinasi Terbaik Indonesia</span>
            </div>
            <h1 class="hero-title">
                <span class="title-line">Jelajahi Keindahan</span>
                <span class="title-line highlight">Nusa Tenggara Timur</span>
            </h1>
            <p class="hero-subtitle">Temukan destinasi wisata menakjubkan di Flores, Sumba, dan pulau-pulau eksotis NTT dengan pengalaman tak terlupakan</p>
            <div class="hero-search">
                <div class="search-box">
                    <div class="search-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <input type="text" id="searchInput" placeholder="Cari destinasi wisata, aktivitas, atau lokasi...">
                    <button id="searchBtn">
                        <span>Cari</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="hero-stats">
                <div class="stat-item" data-count="50">
                    <h3>0</h3>
                    <p>Destinasi</p>
                </div>
                <div class="stat-item" data-count="25000">
                    <h3>0</h3>
                    <p>Wisatawan</p>
                </div>
                <div class="stat-item" data-count="22">
                    <h3>0</h3>
                    <p>Kabupaten</p>
                </div>
            </div>
            <div class="hero-scroll">
                <div class="scroll-indicator">
                    <span>Scroll untuk eksplorasi</span>
                    <div class="scroll-arrow">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-slider">
            <div class="slide active">
                <img src="aset/raja ampat.jpg" alt="Raja Ampat">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h3>Nusa Tenggara Timur</h3>
                    <p>Surga bawah laut dengan keanekaragaman hayati terbaik di dunia</p>
                </div>
            </div>
            <div class="slide">
                <img src="aset/kelimutu.jpg" alt="Kelimutu">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h3>Kelimutu</h3>
                    <p>Gunung dengan tiga danau kawah berwarna yang misterius</p>
                </div>
            </div>
            <div class="slide">
                <img src="aset/LABUAN BAJO.jpg" alt="Labuan Bajo">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h3>Labuan Bajo</h3>
                    <p>Gerbang menuju Taman Nasional Komodo</p>
                </div>
            </div>
        </div>
        <div class="slider-controls">
            <button class="prev-btn"><i class="fas fa-chevron-left"></i></button>
            <button class="next-btn"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="slider-indicators">
            <span class="indicator active" data-slide="0"></span>
            <span class="indicator" data-slide="1"></span>
            <span class="indicator" data-slide="2"></span>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="categories">
        <div class="container">
            <h2 class="section-title">Kategori Wisata</h2>
            <div class="categories-grid">
                <div class="category-card" data-category="pantai">
                    <div class="category-icon">
                        <i class="fas fa-umbrella-beach"></i>
                    </div>
                    <h3>Pantai</h3>
                    <p>Pantai-pantai eksotis di NTT dengan pasir pink dan air jernih</p>
                </div>
                <div class="category-card" data-category="pulau">
                    <div class="category-icon">
                        <i class="fas fa-mountain"></i>
                    </div>
                    <h3>Pulau</h3>
                    <p>Pulau-pulau menakjubkan di Flores dan sekitarnya</p>
                </div>
                <div class="category-card" data-category="komodo">
                    <div class="category-icon">
                        <i class="fas fa-dragon"></i>
                    </div>
                    <h3>Komodo</h3>
                    <p>Habitat asli komodo dan satwa liar lainnya</p>
                </div>
                <div class="category-card" data-category="budaya">
                    <div class="category-icon">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <h3>Budaya</h3>
                    <p>Warisan budaya Flores dan tradisi lokal</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">Tentang NTT Explorer</h2>
            <div class="about-content">
                <div class="about-text">
                    <h2>Jelajahi Keindahan Nusa Tenggara Timur</h2>
                    <p>NTT Explorer adalah platform wisata yang didedikasikan untuk memperkenalkan keindahan alam dan budaya Nusa Tenggara Timur kepada dunia. Dari keajaiban Taman Nasional Komodo hingga keunikan budaya Sumba, kami menghadirkan pengalaman wisata yang autentik dan berkesan.</p>
                    <p>Kami berkomitmen untuk mempromosikan pariwisata berkelanjutan yang menghargai alam dan budaya lokal.</p>
                    <div class="stats">
                        <div class="stat">
                            <h3>50+</h3>
                            <p>Destinasi Wisata</p>
                        </div>
                        <div class="stat">
                            <h3>25K+</h3>
                            <p>Wisatawan Per Tahun</p>
                        </div>
                        <div class="stat">
                            <h3>22</h3>
                            <p>Kabupaten/Kota</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="aset/LABUAN BAJO.jpg" alt="Labuan Bajo">
                </div>
            </div>
        </div>
    </section>

    <!-- Destinations Section -->
    <section id="destinations" class="destinations">
        <div class="container">
            <h2 class="section-title">Destinasi Populer</h2>
            <div class="filter-tabs">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="pantai">Pantai</button>
                <button class="filter-btn" data-filter="pulau">Pulau</button>
                <button class="filter-btn" data-filter="komodo">Komodo</button>
                <button class="filter-btn" data-filter="budaya">Budaya</button>
            </div>
            <div class="destinations-grid" id="destinationsGrid">
                <!-- Destinasi akan dimuat via JavaScript -->
            </div>
            <div class="load-more">
                <button class="btn-primary" id="loadMoreBtn">Lihat Lebih Banyak</button>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <h2 class="section-title">Kata Mereka Tentang NTT</h2>
            <div class="testimonials-slider">
                <div class="testimonial-track" id="testimonialTrack">
                    <!-- Testimoni akan dimuat via JavaScript -->
                </div>
                <div class="testimonial-controls">
                    <button class="testimonial-prev"><i class="fas fa-chevron-left"></i></button>
                    <div class="testimonial-indicators" id="testimonialIndicators">
                        <!-- Indicators akan dibuat via JavaScript -->
                    </div>
                    <button class="testimonial-next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Hubungi Kami</h2>
            <?php
            // Tampilkan pesan sukses jika ada
            if (isset($_SESSION['contact_success'])): 
                unset($_SESSION['contact_success']);
            ?>
                <div class="success-message" style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 2rem; text-align: center;">
                    <?= isset($_SESSION['contact_message']) ? $_SESSION['contact_message'] : 'Pesan berhasil dikirim!' ?>
                    <?php unset($_SESSION['contact_message']); ?>
                </div>
            <?php endif; ?>
            
            <?php
            // Tampilkan error jika ada
            if (isset($_SESSION['contact_errors'])): 
                $errors = $_SESSION['contact_errors'];
                unset($_SESSION['contact_errors']);
            ?>
                <div class="error-message" style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 2rem;">
                    <h4>Mohon perbaiki kesalahan berikut:</h4>
                    <ul>
                        <?php foreach($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Alamat</h4>
                            <p>Jl. El Tari No. 1, Borong<br>Nusa Tenggara Timur 85111</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Telepon</h4>
                            <p>+6281 239 121 745</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>info@nttexplorer.com</p>
                            <p>ansharramadhan360@gmail.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Jam Operasional</h4>
                            <p>Senin - Jumat: 08:00 - 17:00 WITA</p>
                            <p>Sabtu: 08:00 - 12:00 WITA</p>
                        </div>
                    </div>
                </div>
                <form class="contact-form" method="POST" action="process_contact.php">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Nama Lengkap" required 
                               value="<?= isset($_SESSION['contact_data']['name']) ? htmlspecialchars($_SESSION['contact_data']['name']) : '' ?>">
                        <?php unset($_SESSION['contact_data']['name']); ?>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" required
                               value="<?= isset($_SESSION['contact_data']['email']) ? htmlspecialchars($_SESSION['contact_data']['email']) : '' ?>">
                        <?php unset($_SESSION['contact_data']['email']); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" name="subject" placeholder="Subjek" required
                               value="<?= isset($_SESSION['contact_data']['subject']) ? htmlspecialchars($_SESSION['contact_data']['subject']) : '' ?>">
                        <?php unset($_SESSION['contact_data']['subject']); ?>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Pesan Anda" rows="5" required><?= isset($_SESSION['contact_data']['message']) ? htmlspecialchars($_SESSION['contact_data']['message']) : '' ?></textarea>
                        <?php unset($_SESSION['contact_data']['message']); ?>
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Destination Modal -->
    <div id="destinationModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-mountain"></i> NTT Explorer</h3>
                    <p>Platform wisata khusus Nusa Tenggara Timur untuk menemukan destinasi terbaik.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Destinasi Populer</h4>
                    <ul>
                        <li><a href="#" data-filter="pulau">Labuan Bajo</a></li>
                        <li><a href="#" data-filter="budaya">Ende</a></li>
                        <li><a href="#" data-filter="budaya">Manggarai</a></li>
                        <li><a href="#" data-filter="pantai">Sumba</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Bantuan</h4>
                    <ul>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#privacy">Kebijakan Privasi</a></li>
                        <li><a href="#terms">Syarat & Ketentuan</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Mitra Kami</h4>
                    <ul>
                        <li><a href="#">Dinas Pariwisata NTT</a></li>
                        <li><a href="#">Tour Guide Bersertifikat</a></li>
                        <li><a href="#">Hotel & Resort</a></li>
                        <li><a href="#">Transportasi Wisata</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> NTT Explorer. All rights reserved. By Ansar.</p>
            </div>
        </div>
    </footer>

    <!-- Particles.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    
    <!-- Main JavaScript -->
    <script src="js/script.js"></script>
    
    <script>
        // Initialize particles
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof particlesJS !== 'undefined') {
                particlesJS('particles', {
                    particles: {
                        number: { value: 80 },
                        color: { value: '#ffffff' },
                        shape: { type: 'circle' },
                        opacity: { value: 0.5 },
                        size: { value: 3 },
                        line_linked: {
                            enable: true,
                            distance: 150,
                            color: '#ffffff',
                            opacity: 0.4,
                            width: 1
                        },
                        move: {
                            enable: true,
                            speed: 2,
                            direction: 'none',
                            random: false,
                            straight: false,
                            out_mode: 'out',
                            bounce: false
                        }
                    },
                    interactivity: {
                        detect_on: 'canvas',
                        events: {
                            onhover: { enable: true, mode: 'repulse' },
                            onclick: { enable: true, mode: 'push' },
                            resize: true
                        }
                    },
                    retina_detect: true
                });
            }

            // Counter animation for stats
            const statItems = document.querySelectorAll('.stat-item');
            statItems.forEach(item => {
                const count = parseInt(item.getAttribute('data-count'));
                const h3 = item.querySelector('h3');
                let current = 0;
                const increment = Math.ceil(count / 50);
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= count) {
                        current = count;
                        clearInterval(timer);
                    }
                    h3.textContent = current.toLocaleString();
                }, 30);
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') return;
                    
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Filter destinations links in footer
            document.querySelectorAll('.footer-section a[data-filter]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const filter = this.getAttribute('data-filter');
                    const filterBtn = document.querySelector(`.filter-btn[data-filter="${filter}"]`);
                    if (filterBtn) {
                        filterBtn.click();
                        document.getElementById('destinations').scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>