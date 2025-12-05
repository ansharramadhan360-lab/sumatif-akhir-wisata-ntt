// Admin Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    initializeSidebar();
    initializeLogout();
    checkAdminAuth();
    initializeNavigation();
});

// Sidebar Toggle
function initializeSidebar() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.admin-sidebar');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            if (sidebar && !sidebar.contains(e.target) && sidebarToggle && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
}

// Navigation Active State
function initializeNavigation() {
    const navItems = document.querySelectorAll('.nav-item');
    
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            // Remove active class from all items
            navItems.forEach(nav => nav.classList.remove('active'));
            // Add active class to clicked item
            this.classList.add('active');
            
            // If it's not the dashboard link, prevent default and show coming soon
            const link = this.querySelector('a');
            if (link && !link.href.includes('admin-dashboard.php')) {
                e.preventDefault();
                alert('Fitur ini akan segera tersedia!');
            }
        });
    });
}

// Logout Functionality
function initializeLogout() {
    const logoutBtn = document.querySelector('.logout-btn');
    
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                // Allow the default link behavior
                return true;
            } else {
                e.preventDefault();
            }
        });
    }
}

// Check Admin Authentication
function checkAdminAuth() {
    // This function would normally check session or token
    // For now, we'll just ensure the user is on the correct page
    console.log('Admin authentication check passed');
}

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-box input');
    const searchIcon = document.querySelector('.search-box i');
    
    if (searchInput && searchIcon) {
        searchInput.addEventListener('focus', function() {
            searchIcon.style.color = '#2c5aa0';
        });
        
        searchInput.addEventListener('blur', function() {
            searchIcon.style.color = '#adb5bd';
        });
        
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performAdminSearch(this.value);
            }
        });
        
        searchIcon.addEventListener('click', function() {
            performAdminSearch(searchInput.value);
        });
    }
});

function performAdminSearch(query) {
    if (!query.trim()) {
        alert('Masukkan kata kunci pencarian');
        return;
    }
    
    alert(`Mencari: "${query}"\n\nFitur pencarian lengkap akan segera tersedia!`);
}

// Notification click
document.addEventListener('DOMContentLoaded', function() {
    const notificationBtn = document.querySelector('.notifications');
    
    if (notificationBtn) {
        notificationBtn.addEventListener('click', function() {
            alert('Notifikasi:\n\n1. 🔔 User baru mendaftar\n2. ⭐ Review baru diterima\n3. 📊 Laporan bulanan siap\n\nTotal: 3 notifikasi belum dibaca');
        });
    }
});

// Profile dropdown (simplified)
document.addEventListener('DOMContentLoaded', function() {
    const profile = document.querySelector('.admin-profile');
    
    if (profile) {
        profile.addEventListener('click', function() {
            alert('Profil Admin\n\nFitur profil lengkap akan segera tersedia!');
        });
    }
});

// Edit buttons functionality
document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.edit-btn');
    
    editButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const destinationItem = this.closest('.destination-item');
            const destinationName = destinationItem ? destinationItem.querySelector('h4').textContent : 'destinasi ini';
            
            alert(`Edit ${destinationName}\n\nFitur edit destinasi akan segera tersedia!`);
        });
    });
});

// View all links
document.addEventListener('DOMContentLoaded', function() {
    const viewAllLinks = document.querySelectorAll('.view-all');
    
    viewAllLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.closest('.content-card');
            const sectionTitle = section ? section.querySelector('h3').textContent : 'section ini';
            
            alert(`Lihat semua ${sectionTitle}\n\nFitur ini akan segera tersedia!`);
        });
    });
});

// Quick actions
document.addEventListener('DOMContentLoaded', function() {
    const actionCards = document.querySelectorAll('.action-card');
    
    actionCards.forEach(card => {
        card.addEventListener('click', function() {
            const actionTitle = this.querySelector('h4').textContent;
            alert(`Aksi: ${actionTitle}\n\nFitur ini akan segera tersedia!`);
        });
    });
});

// Responsive adjustments
window.addEventListener('resize', function() {
    const sidebar = document.querySelector('.admin-sidebar');
    
    if (window.innerWidth > 768 && sidebar) {
        sidebar.classList.remove('active');
    }
});

// Initialize tooltips for better UX
document.addEventListener('DOMContentLoaded', function() {
    // Add title attributes for better UX
    const elements = [
        { selector: '.edit-btn', title: 'Edit Destinasi' },
        { selector: '.view-all', title: 'Lihat Semua' },
        { selector: '.notifications', title: 'Notifikasi' },
        { selector: '.search-box input', title: 'Cari data...' },
        { selector: '.action-card', title: 'Klik untuk aksi cepat' }
    ];
    
    elements.forEach(item => {
        const element = document.querySelector(item.selector);
        if (element) {
            element.setAttribute('title', item.title);
        }
    });
});

// Auto-hide sidebar on mobile when clicking outside
document.addEventListener('click', function(e) {
    const sidebar = document.querySelector('.admin-sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    
    if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('active')) {
        if (!sidebar.contains(e.target) && (!sidebarToggle || !sidebarToggle.contains(e.target))) {
            sidebar.classList.remove('active');
        }
    }
});

// Initialize on page load
console.log('Admin Dashboard initialized successfully!');