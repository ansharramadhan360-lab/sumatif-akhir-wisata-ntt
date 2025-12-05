// Data destinasi lengkap
const destinationsData = [
    {
        id: 1,
        title: "Labuan Bajo",
        location: "Flores, NTT",
        category: "pulau",
        image: "aset/LABUAN BAJO.jpg",
        description: "Gerbang menuju Taman Nasional Komodo dengan pemandangan sunset yang memukau dan aktivitas diving terbaik.",
        rating: 4.8,
        reviews: 2150,
        price: "Rp 500.000",
        badge: "Populer",
        details: {
            description: "Labuan Bajo adalah kota kecil yang terletak di ujung barat Pulau Flores. Kota ini merupakan gerbang utama menuju Taman Nasional Komodo yang terkenal dengan hewan purba Komodo. Selain sebagai titik awal perjalanan ke Pulau Komodo, Labuan Bajo sendiri menawarkan pesona alam yang memukau.",
            highlights: [
                "Sunset di Bukit Cinta",
                "Diving dan snorkeling",
                "Island hopping",
                "Makan seafood segar"
            ],
            facilities: ["Bandara", "Hotel", "Restoran", "Tour Agency"],
            activities: ["Diving", "Snorkeling", "Fishing", "Photography"],
            bestTime: "April - Oktober"
        }
    },
    {
        id: 2,
        title: "Pulau Komodo",
        location: "Taman Nasional Komodo",
        category: "komodo",
        image: "aset/komodo.jpg",
        description: "Habitat asli komodo dengan pemandangan savana yang menakjubkan dan satwa liar yang unik.",
        rating: 4.9,
        reviews: 1890,
        price: "Rp 750.000",
        badge: "UNESCO",
        details: {
            description: "Pulau Komodo adalah salah satu dari tiga pulau besar di Taman Nasional Komodo yang menjadi habitat asli komodo, hewan purba yang hanya ditemukan di Indonesia. Pulau ini memiliki lanskap savana yang indah dengan bukit-bukit yang memukau.",
            highlights: [
                "Melihat komodo di habitat asli",
                "Trekking di Pulau Padar",
                "Snorkeling di Pink Beach",
                "Panorama savana yang menakjubkan"
            ],
            facilities: ["Ranger Guide", "Information Center", "Toilet", "Rest Area"],
            activities: ["Wildlife Watching", "Trekking", "Photography", "Snorkeling"],
            bestTime: "Juli - September"
        }
    },
    {
        id: 3,
        title: "Pink Beach",
        location: "Pulau Komodo",
        category: "pantai",
        image: "aset/pantai pink.jpg",
        description: "Pantai dengan pasir berwarna pink yang unik di dunia, hasil dari serpihan karang merah.",
        rating: 4.7,
        reviews: 1650,
        price: "Rp 300.000",
        badge: "Unik",
        details: {
            description: "Pantai Pink atau Pink Beach adalah salah satu dari tujuh pantai berpasir pink di dunia. Warna pink pada pasir berasal dari serpihan karang merah yang bercampur dengan pasir putih. Airnya yang jernih membuat pantai ini ideal untuk snorkeling.",
            highlights: [
                "Pasir berwarna pink alami",
                "Snorkeling dengan ikan berwarna-warni",
                "Pemandangan bawah laut yang indah",
                "Spot foto yang instagramable"
            ],
            facilities: ["Snorkeling Gear", "Toilet", "Gazebo", "Warung"],
            activities: ["Snorkeling", "Swimming", "Photography", "Sunbathing"],
            bestTime: "April - November"
        }
    },
    {
        id: 4,
        title: "Kelimutu",
        location: "Ende, Flores",
        category: "budaya",
        image: "aset/kelimutu.jpg",
        description: "Gunung dengan tiga danau kawah berwarna berbeda yang berubah-ubah sesuai musim.",
        rating: 4.6,
        reviews: 1280,
        price: "Rp 150.000",
        badge: "Misterius",
        details: {
            description: "Gunung Kelimutu terkenal dengan tiga danau kawahnya yang masing-masing memiliki warna berbeda dan dapat berubah seiring waktu. Fenomena alam yang unik ini dikeramatkan oleh penduduk setempat dan menjadi daya tarik wisata utama di Flores.",
            highlights: [
                "Tiga danau warna berbeda",
                "Sunrise di puncak Kelimutu",
                "Pemandangan alam yang dramatis",
                "Budaya lokal masyarakat Ende"
            ],
            facilities: ["Parking Area", "Guide", "Toilet", "Warung"],
            activities: ["Trekking", "Photography", "Cultural Tour", "Nature Watching"],
            bestTime: "Juli - September (pagi hari)"
        }
    },
    {
        id: 5,
        title: "Waerebo",
        location: "Manggarai, Flores",
        category: "budaya",
        image: "aset/waerebo manggarai.jpg",
        description: "Desa tradisional di atas awan dengan rumah kerucut yang unik dan budaya yang masih autentik.",
        rating: 4.7,
        reviews: 1200,
        price: "Rp 300.000",
        badge: "UNESCO",
        details: {
            description: "Waerebo adalah desa tradisional Manggarai yang terletak di ketinggian 1.200 meter di atas permukaan laut. Desa ini terkenal dengan rumah adat berbentuk kerucut yang disebut Mbaru Niang. Waerebo telah diakui UNESCO sebagai warisan budaya dunia.",
            highlights: [
                "Rumah kerucut tradisional (Mbaru Niang)",
                "Budaya Manggarai yang autentik",
                "Pemandangan pegunungan yang indah",
                "Trekking melalui hutan yang asri"
            ],
            facilities: ["Homestay", "Traditional Food", "Guide", "Cultural Show"],
            activities: ["Cultural Tour", "Trekking", "Photography", "Traditional Craft"],
            bestTime: "Mei - September"
        }
    },
    {
        id: 6,
        title: "Pantai Waingapu",
        location: "Sumba Timur",
        category: "pantai",
        image: "aset/waingapu.avif",
        description: "Pantai dengan ombak yang cocok untuk surfing dan budaya Sumba yang masih autentik.",
        rating: 4.4,
        reviews: 950,
        price: "Rp 200.000",
        badge: "Surfing",
        details: {
            description: "Pantai Waingapu menawarkan ombak yang konsisten yang cocok untuk surfing. Selain keindahan pantainya, daerah ini juga kaya akan budaya Sumba dengan tradisi megalitik yang masih terjaga.",
            highlights: [
                "Ombak yang bagus untuk surfing",
                "Budaya Sumba yang kaya",
                "Pantai berpasir putih",
                "Sunset yang memukau"
            ],
            facilities: ["Surfing Equipment", "Homestay", "Restaurant", "Cultural Center"],
            activities: ["Surfing", "Cultural Tour", "Beach Walking", "Photography"],
            bestTime: "Maret - November (untuk surfing)"
        }
    },
    {
        id: 7,
        title: "Raja Ampat",
        location: "Papua Barat",
        category: "pulau",
        image: "aset/raja ampat.jpg",
        description: "Surga bawah laut dengan keanekaragaman hayati terbaik di dunia.",
        rating: 4.9,
        reviews: 1850,
        price: "Rp 1.200.000",
        badge: "Eksotis",
        details: {
            description: "Raja Ampat adalah kepulauan yang terdiri dari lebih dari 1.500 pulau kecil di Papua Barat. Dikenal sebagai surga bagi penyelam karena memiliki keanekaragaman hayati bawah laut tertinggi di dunia.",
            highlights: [
                "Diving dengan ikan pari manta",
                "Snorkeling di Wayag",
                "Sunset di Pianemo",
                "Bird watching"
            ],
            facilities: ["Dive Resort", "Liveaboard", "Restaurant", "Tour Guide"],
            activities: ["Diving", "Snorkeling", "Island Hopping", "Bird Watching"],
            bestTime: "Oktober - April"
        }
    },
    {
        id: 8,
        title: "Bukit Cinta Labuan Bajo",
        location: "Labuan Bajo, Flores",
        category: "pulau",
        image: "aset/LABUAN BAJO.jpg",
        description: "Spot terbaik untuk melihat sunset dengan pemandangan teluk yang memukau.",
        rating: 4.5,
        reviews: 980,
        price: "Rp 50.000",
        badge: "Sunset",
        details: {
            description: "Bukit Cinta adalah salah satu spot terbaik untuk melihat sunset di Labuan Bajo. Dari puncak bukit, Anda dapat melihat pemandangan teluk Labuan Bajo yang indah dengan pulau-pulau kecil di kejauhan.",
            highlights: [
                "Sunset yang spektakuler",
                "Pemandangan 360 derajat",
                "Spot foto romantis",
                "Akses mudah"
            ],
            facilities: ["Parking", "Warung", "Photo Spot", "Guide"],
            activities: ["Photography", "Sunset Viewing", "Hiking", "Nature Watching"],
            bestTime: "Sore hari (16:00 - 18:00)"
        }
    }
];

// Testimonials data
const testimonialsData = [
    {
        name: "Budi Santoso",
        role: "Travel Blogger",
        image: "https://randomuser.me/api/portraits/men/32.jpg",
        text: "Pengalaman diving di Labuan Bajo benar-benar luar biasa! Airnya jernih, ikan-ikan berwarna-warni, dan pemandangan bawah lautnya memukau. Pasti akan kembali lagi!",
        rating: 5
    },
    {
        name: "Sari Dewi",
        role: "Photographer",
        image: "https://randomuser.me/api/portraits/women/44.jpg",
        text: "Kelimutu adalah tempat yang sangat mistis dan indah. Melihat tiga danau dengan warna berbeda dalam satu tempat adalah pengalaman yang tidak terlupakan. Sunrise-nya juga spektakuler!",
        rating: 5
    },
    {
        name: "Ahmad Rizki",
        role: "Adventure Traveler",
        image: "https://randomuser.me/api/portraits/men/67.jpg",
        text: "Waerebo memberikan pengalaman budaya yang autentik. Tinggal di rumah kerucut tradisional dan belajar tentang budaya Manggarai adalah highlight perjalanan saya di Flores.",
        rating: 4
    },
    {
        name: "Lisa Anggraeni",
        role: "Tourist",
        image: "https://randomuser.me/api/portraits/women/68.jpg",
        text: "Pink Beach sangat unik! Saya tidak pernah melihat pantai dengan pasir berwarna pink sebelumnya. Snorkeling-nya juga menyenangkan dengan banyak ikan berwarna-warni.",
        rating: 5
    }
];

// Global variables
let currentFilter = 'all';
let displayedDestinations = 6;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize destinations
    renderDestinations();
    
    // Initialize testimonials
    renderTestimonials();
    
    // Initialize filter buttons
    initializeFilterButtons();
    
    // Initialize load more button
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', loadMoreDestinations);
    }
    
    // Initialize search
    const searchBtn = document.getElementById('searchBtn');
    const searchInput = document.getElementById('searchInput');
    
    if (searchBtn && searchInput) {
        searchBtn.addEventListener('click', performSearch);
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    }
    
    // Initialize modal
    initializeModal();
    
    // Initialize hero slider
    initializeHeroSlider();
    
    // Initialize mobile menu
    initializeMobileMenu();
});

// Generate stars HTML
function generateStars(rating) {
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 !== 0;
    const emptyStars = 5 - Math.ceil(rating);
    
    let stars = '';
    for (let i = 0; i < fullStars; i++) stars += '<i class="fas fa-star"></i>';
    if (hasHalfStar) stars += '<i class="fas fa-star-half-alt"></i>';
    for (let i = 0; i < emptyStars; i++) stars += '<i class="far fa-star"></i>';
    
    return stars;
}

// Render destinations function
function renderDestinations(filter = 'all') {
    const container = document.getElementById('destinationsGrid');
    if (!container) return;
    
    currentFilter = filter;
    let filteredData = destinationsData;
    
    if (filter !== 'all') {
        filteredData = destinationsData.filter(dest => dest.category === filter);
    }
    
    // Reset displayed count when filter changes
    if (filter !== currentFilter) {
        displayedDestinations = 6;
    }
    
    // Show only first 6 items initially
    const initialData = filteredData.slice(0, displayedDestinations);
    
    if (initialData.length === 0) {
        container.innerHTML = `
            <div class="no-results" style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                <h3 style="color: #666; margin-bottom: 0.5rem;">Tidak ada destinasi ditemukan</h3>
                <p style="color: #999;">Coba filter lain</p>
            </div>
        `;
        if (loadMoreBtn) loadMoreBtn.style.display = 'none';
        return;
    }
    
    container.innerHTML = initialData.map(dest => `
        <div class="destination-card fade-in" data-category="${dest.category}">
            <div class="destination-image">
                <img src="${dest.image}" alt="${dest.title}" loading="lazy">
                <div class="destination-badge">${dest.badge}</div>
            </div>
            <div class="destination-content">
                <h3 class="destination-title">${dest.title}</h3>
                <div class="destination-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>${dest.location}</span>
                </div>
                <p class="destination-description">${dest.description}</p>
                <div class="destination-rating">
                    <div class="rating-stars">
                        ${generateStars(dest.rating)}
                    </div>
                    <span class="rating-text">${dest.rating} (${dest.reviews} review)</span>
                </div>
                <div class="destination-price">Mulai dari ${dest.price}</div>
                <button class="btn-primary destination-detail-btn" data-id="${dest.id}">
                    <i class="fas fa-info-circle"></i>
                    <span>Lihat Detail</span>
                </button>
            </div>
        </div>
    `).join('');
    
    // Add event listeners to detail buttons
    document.querySelectorAll('.destination-detail-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            showDestinationModal(id);
        });
    });
    
    // Update load more button visibility
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if (loadMoreBtn) {
        loadMoreBtn.style.display = filteredData.length > displayedDestinations ? 'block' : 'none';
        loadMoreBtn.setAttribute('data-filter', filter);
    }
    
    // Trigger fade-in animation
    setTimeout(() => {
        document.querySelectorAll('.destination-card').forEach(card => {
            card.classList.add('visible');
        });
    }, 100);
}

// Initialize filter buttons
function initializeFilterButtons() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            // Get filter value
            const filter = this.getAttribute('data-filter');
            // Reset displayed count
            displayedDestinations = 6;
            // Render destinations with filter
            renderDestinations(filter);
        });
    });
}

// Load more destinations
function loadMoreDestinations() {
    const filter = this.getAttribute('data-filter') || 'all';
    let filteredData = destinationsData;
    
    if (filter !== 'all') {
        filteredData = destinationsData.filter(dest => dest.category === filter);
    }
    
    const container = document.getElementById('destinationsGrid');
    const currentCount = container.children.length;
    
    // Load next 6 items
    const nextData = filteredData.slice(currentCount, currentCount + 6);
    
    nextData.forEach(dest => {
        const card = document.createElement('div');
        card.className = 'destination-card fade-in';
        card.setAttribute('data-category', dest.category);
        card.innerHTML = `
            <div class="destination-image">
                <img src="${dest.image}" alt="${dest.title}" loading="lazy">
                <div class="destination-badge">${dest.badge}</div>
            </div>
            <div class="destination-content">
                <h3 class="destination-title">${dest.title}</h3>
                <div class="destination-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>${dest.location}</span>
                </div>
                <p class="destination-description">${dest.description}</p>
                <div class="destination-rating">
                    <div class="rating-stars">
                        ${generateStars(dest.rating)}
                    </div>
                    <span class="rating-text">${dest.rating} (${dest.reviews} review)</span>
                </div>
                <div class="destination-price">Mulai dari ${dest.price}</div>
                <button class="btn-primary destination-detail-btn" data-id="${dest.id}">
                    <i class="fas fa-info-circle"></i>
                    <span>Lihat Detail</span>
                </button>
            </div>
        `;
        container.appendChild(card);
        
        // Add event listener to the new button
        const detailBtn = card.querySelector('.destination-detail-btn');
        detailBtn.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            showDestinationModal(id);
        });
        
        // Trigger fade-in animation
        setTimeout(() => {
            card.classList.add('visible');
        }, 100);
    });
    
    // Update displayed count
    displayedDestinations = currentCount + nextData.length;
    
    // Hide button if no more items
    if (displayedDestinations >= filteredData.length) {
        this.style.display = 'none';
    }
}

// Search function
function performSearch() {
    const searchInput = document.getElementById('searchInput');
    const query = searchInput.value.toLowerCase().trim();
    
    if (!query) {
        currentFilter = 'all';
        displayedDestinations = 6;
        renderDestinations('all');
        
        // Reset filter buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
            if (btn.getAttribute('data-filter') === 'all') {
                btn.classList.add('active');
            }
        });
        return;
    }
    
    const filteredData = destinationsData.filter(dest => 
        dest.title.toLowerCase().includes(query) ||
        dest.location.toLowerCase().includes(query) ||
        dest.description.toLowerCase().includes(query) ||
        dest.category.toLowerCase().includes(query) ||
        dest.badge.toLowerCase().includes(query)
    );
    
    const container = document.getElementById('destinationsGrid');
    
    if (filteredData.length === 0) {
        container.innerHTML = `
            <div class="no-results" style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                <h3 style="color: #666; margin-bottom: 0.5rem;">Tidak ada hasil ditemukan</h3>
                <p style="color: #999;">Coba gunakan kata kunci lain</p>
                <button class="btn-primary" onclick="resetSearch()" style="margin-top: 1rem;">
                    Tampilkan Semua Destinasi
                </button>
            </div>
        `;
        
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        if (loadMoreBtn) loadMoreBtn.style.display = 'none';
        return;
    }
    
    container.innerHTML = filteredData.map(dest => `
        <div class="destination-card fade-in" data-category="${dest.category}">
            <div class="destination-image">
                <img src="${dest.image}" alt="${dest.title}" loading="lazy">
                <div class="destination-badge">${dest.badge}</div>
            </div>
            <div class="destination-content">
                <h3 class="destination-title">${dest.title}</h3>
                <div class="destination-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>${dest.location}</span>
                </div>
                <p class="destination-description">${dest.description}</p>
                <div class="destination-rating">
                    <div class="rating-stars">
                        ${generateStars(dest.rating)}
                    </div>
                    <span class="rating-text">${dest.rating} (${dest.reviews} review)</span>
                </div>
                <div class="destination-price">Mulai dari ${dest.price}</div>
                <button class="btn-primary destination-detail-btn" data-id="${dest.id}">
                    <i class="fas fa-info-circle"></i>
                    <span>Lihat Detail</span>
                </button>
            </div>
        </div>
    `).join('');
    
    // Add event listeners
    document.querySelectorAll('.destination-detail-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            showDestinationModal(id);
        });
    });
    
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if (loadMoreBtn) loadMoreBtn.style.display = 'none';
    
    // Trigger fade-in animation
    setTimeout(() => {
        document.querySelectorAll('.destination-card').forEach(card => {
            card.classList.add('visible');
        });
    }, 100);
}

// Reset search function
function resetSearch() {
    const searchInput = document.getElementById('searchInput');
    searchInput.value = '';
    currentFilter = 'all';
    displayedDestinations = 6;
    
    // Reset filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.getAttribute('data-filter') === 'all') {
            btn.classList.add('active');
        }
    });
    
    renderDestinations('all');
}

// Initialize modal
function initializeModal() {
    const modal = document.getElementById('destinationModal');
    const closeBtn = document.querySelector('.close');
    
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
    }
    
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
    
    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'block') {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
}

// Show destination modal
function showDestinationModal(id) {
    const destination = destinationsData.find(d => d.id === id);
    if (!destination) return;
    
    const modal = document.getElementById('destinationModal');
    const content = document.getElementById('modalContent');
    
    content.innerHTML = `
        <div class="modal-destination">
            <div class="modal-image-gallery">
                <div class="main-image">
                    <img src="${destination.image}" alt="${destination.title}" id="mainImage">
                </div>
            </div>
            <div class="modal-content-details">
                <div class="modal-header">
                    <h2>${destination.title}</h2>
                    <div class="modal-badge">${destination.badge}</div>
                </div>
                <div class="modal-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>${destination.location}</span>
                </div>
                <div class="modal-rating">
                    <div class="rating-stars">
                        ${generateStars(destination.rating)}
                    </div>
                    <span class="rating-text">${destination.rating} (${destination.reviews} review)</span>
                </div>
                <div class="modal-price">Mulai dari ${destination.price}</div>
                
                <div class="modal-description">
                    <h3>Deskripsi</h3>
                    <p>${destination.details.description}</p>
                </div>
                
                <div class="modal-highlights">
                    <h3>Highlight</h3>
                    <div class="highlights-list">
                        ${destination.details.highlights.map(highlight => 
                            `<span class="highlight-item"><i class="fas fa-check"></i> ${highlight}</span>`
                        ).join('')}
                    </div>
                </div>
                
                <div class="modal-details-grid">
                    <div class="detail-item">
                        <h4>Fasilitas</h4>
                        <div class="detail-content">
                            ${destination.details.facilities.map(facility => 
                                `<span><i class="fas fa-check-circle"></i> ${facility}</span>`
                            ).join('')}
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <h4>Aktivitas</h4>
                        <div class="detail-content">
                            ${destination.details.activities.map(activity => 
                                `<span><i class="fas fa-star"></i> ${activity}</span>`
                            ).join('')}
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <h4>Waktu Terbaik</h4>
                        <div class="detail-content">
                            <span><i class="fas fa-calendar-alt"></i> ${destination.details.bestTime}</span>
                        </div>
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button class="btn-primary" onclick="bookDestination(${destination.id})">
                        <i class="fas fa-calendar-check"></i>
                        Pesan Sekarang
                    </button>
                    <button class="btn-secondary" onclick="shareDestination('${destination.title}', '${destination.location}')">
                        <i class="fas fa-share"></i>
                        Bagikan
                    </button>
                </div>
            </div>
        </div>
    `;
    
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// Render testimonials
function renderTestimonials() {
    const container = document.getElementById('testimonialTrack');
    const indicators = document.getElementById('testimonialIndicators');
    
    if (!container) return;
    
    container.innerHTML = testimonialsData.map((testimonial, index) => `
        <div class="testimonial-card ${index === 0 ? 'active' : ''}">
            <div class="testimonial-content">
                <div class="quote-icon">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p>"${testimonial.text}"</p>
                <div class="testimonial-author">
                    <img src="${testimonial.image}" alt="${testimonial.name}" loading="lazy">
                    <div class="author-info">
                        <h4>${testimonial.name}</h4>
                        <span>${testimonial.role}</span>
                        <div class="rating">
                            ${generateStars(testimonial.rating)}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
    
    if (indicators) {
        indicators.innerHTML = testimonialsData.map((_, index) => 
            `<span class="indicator ${index === 0 ? 'active' : ''}" data-slide="${index}"></span>`
        ).join('');
    }
    
    // Initialize testimonial slider controls
    initializeTestimonialControls();
}

// Initialize testimonial controls
function initializeTestimonialControls() {
    const prevBtn = document.querySelector('.testimonial-prev');
    const nextBtn = document.querySelector('.testimonial-next');
    const indicators = document.querySelectorAll('.testimonial-indicators .indicator');
    const cards = document.querySelectorAll('.testimonial-card');
    
    let currentSlide = 0;
    
    function showSlide(index) {
        // Update cards
        cards.forEach((card, i) => {
            card.classList.toggle('active', i === index);
        });
        
        // Update indicators
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === index);
        });
        
        currentSlide = index;
    }
    
    // Previous button
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            let newIndex = currentSlide - 1;
            if (newIndex < 0) newIndex = cards.length - 1;
            showSlide(newIndex);
        });
    }
    
    // Next button
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            let newIndex = currentSlide + 1;
            if (newIndex >= cards.length) newIndex = 0;
            showSlide(newIndex);
        });
    }
    
    // Indicator clicks
    indicators.forEach(indicator => {
        indicator.addEventListener('click', function() {
            const index = parseInt(this.getAttribute('data-slide'));
            showSlide(index);
        });
    });
    
    // Auto slide every 5 seconds
    setInterval(() => {
        let newIndex = currentSlide + 1;
        if (newIndex >= cards.length) newIndex = 0;
        showSlide(newIndex);
    }, 5000);
}

// Initialize hero slider
function initializeHeroSlider() {
    const slides = document.querySelectorAll('.slide');
    const indicators = document.querySelectorAll('.slider-indicators .indicator');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    
    if (slides.length === 0) return;
    
    let currentSlide = 0;
    
    function showSlide(index) {
        // Ensure index is within bounds
        if (index < 0) index = slides.length - 1;
        if (index >= slides.length) index = 0;
        
        // Hide all slides
        slides.forEach(slide => {
            slide.classList.remove('active');
        });
        
        // Show current slide
        slides[index].classList.add('active');
        
        // Update indicators
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === index);
        });
        
        currentSlide = index;
    }
    
    // Previous button
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            showSlide(currentSlide - 1);
        });
    }
    
    // Next button
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            showSlide(currentSlide + 1);
        });
    }
    
    // Indicator clicks
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', function() {
            showSlide(index);
        });
    });
    
    // Auto slide every 6 seconds
    setInterval(() => {
        showSlide(currentSlide + 1);
    }, 6000);
    
    // Show first slide
    showSlide(0);
}

// Initialize mobile menu
function initializeMobileMenu() {
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            navToggle.classList.toggle('active');
            
            // Prevent body scroll when menu is open
            if (navMenu.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });
        
        // Close menu when clicking on links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }
}

// Book destination function
function bookDestination(id) {
    const destination = destinationsData.find(d => d.id === id);
    if (destination) {
        alert(`Fitur pemesanan untuk "${destination.title}" akan segera tersedia!\n\nHubungi kami untuk informasi lebih lanjut:\n📞 +6281 239 121 745\n📧 info@nttexplorer.com`);
    }
}

// Share destination function
function shareDestination(title, location) {
    const shareText = `Lihat ${title} di ${location} - NTT Explorer!`;
    const shareUrl = window.location.href;
    
    if (navigator.share) {
        navigator.share({
            title: `NTT Explorer - ${title}`,
            text: shareText,
            url: shareUrl
        }).catch(err => {
            console.log('Error sharing:', err);
            fallbackShare(shareText, shareUrl);
        });
    } else {
        fallbackShare(shareText, shareUrl);
    }
}

// Fallback share function
function fallbackShare(shareText, shareUrl) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(`${shareText}\n${shareUrl}`)
            .then(() => alert('Link telah disalin ke clipboard!'))
            .catch(() => prompt('Salin link ini:', shareUrl));
    } else {
        prompt('Salin link ini:', shareUrl);
    }
}

// Category card click handler
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            if (category) {
                // Update filter buttons
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                    if (btn.getAttribute('data-filter') === category) {
                        btn.classList.add('active');
                    }
                });
                
                // Reset displayed count
                displayedDestinations = 6;
                
                // Render destinations
                renderDestinations(category);
                
                // Scroll to destinations section
                const destinationsSection = document.getElementById('destinations');
                if (destinationsSection) {
                    destinationsSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
});

// Make functions globally available
window.renderDestinations = renderDestinations;
window.showDestinationModal = showDestinationModal;
window.bookDestination = bookDestination;
window.shareDestination = shareDestination;
window.performSearch = performSearch;
window.resetSearch = resetSearch;