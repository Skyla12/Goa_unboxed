<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Map - Goa Unboxed</title>
    <link rel="stylesheet" href="../css/project.css">
    <link rel="stylesheet" href="../css/map.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKVBCEY6Y+5q9ctdTXL2aem4ZgF1FhFZCSftd1LZCfmhktB+0Z1Pp2ylkG8R3rj7lzPJw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <header>
        <nav class="navbar">
            <a href="../project.html" class="logo">
                <img src="../images/logobg.png" alt="Goa Unboxed Logo">
                <span>Goa Unboxed</span>
            </a>
            <div class="nav-right">
                <ul class="nav-links">
                    <li><a href="../project.html">Home</a></li>
                    <li><a href="map.php" class="active-page">Heritage Map</a></li>
                    <li><a href="speak.php">Speak Konkani</a></li>
                    <li><a href="../content.html">Community</a></li>
                </ul>
                <div class="user-pill" id="user-pill">
                    <a class="pill-login" href="../login.html">Log in</a>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="map-hero">
            <div class="map-hero-text">
                <p class="eyebrow">Interactive Goa Atlas</p>
                <h1>Navigate sun-soaked coasts, spice-scented lanes, and sacred forts.</h1>
                <p>Use curated filters, save your favourites, and unlock stories behind every pin.</p>
                <div class="map-hero-stats">
                    <article>
                        <span>45</span>
                        Heritage forts & citadels
                    </article>
                    <article>
                        <span>30</span>
                        Churches & convents
                    </article>
                    <article>
                        <span>55</span>
                        Beaches, villages & nature sites
                    </article>
                </div>
            </div>
            <div class="map-hero-card">
                <div class="card-top">
                    <p class="card-label">Signature trail</p>
                    <span class="card-pill">Half-day</span>
                </div>
                <h3>North Goa Coastal Loop</h3>
                <div class="route-stops">
                    <span>Chapora Fort</span>
                    <span>Anjuna Flea Market</span>
                    <span>Calangute Heritage Lane</span>
                </div>
                <p class="card-description">Sunrise vistas, bohemian bazaars, and sunset serenades along the coast.</p>
                <div class="card-meta">
                    <div>
                        <strong>7 km</strong>
                        <span>Walk + drive</span>
                    </div>
                    <div>
                        <strong>3 hrs</strong>
                        <span>Suggested pace</span>
                    </div>
                    <div>
                        <strong>4 stops</strong>
                        <span>Photo-worthy</span>
                    </div>
                </div>
                <button class="btn primary" onclick="document.getElementById('search-input').focus()">Plan this trail</button>
            </div>
        </section>

        <section class="map-layout">
            <aside class="sidebar-container">
                <div class="sidebar-head">
                    <h2>Explore Heritage</h2>
                    <p>Search by keyword or tap a lens to highlight new stories.</p>
                </div>

                <div class="search-box">
                    <input type="text" id="search-input" placeholder="Search locations...">
                    <span class="search-icon">🔍</span>
                </div>

                <div class="filter-box">
                    <h3>Categories</h3>
                    <div class="filter-options">
                        <button class="filter-btn" data-category="all">All</button>
                        <button class="filter-btn" data-category="forts">Forts</button>
                        <button class="filter-btn" data-category="churches">Churches</button>
                        <button class="filter-btn" data-category="temples">Temples</button>
                        <button class="filter-btn" data-category="beaches">Beaches</button>
                        <button class="filter-btn" data-category="museums">Museums</button>
                        <button class="filter-btn" data-category="nature">Nature</button> 
                    </div>
                </div>

                <div class="location-list">
                    <div class="list-heading">
                        <h3>Featured Stops</h3>
                        <p>Tap to preview details and load the map.</p>
                    </div>
                    <ul class="scrollable-list" id="locations-list"></ul>
                </div>
            </aside>

            <div class="map-container">
                <iframe 
                id="map-iframe"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d246348.1670983488!2d73.72251145804357!3d15.498220042121345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bbfba106336b741%3A0xeaf887ff62f34092!2sGoa!5e0!3m2!1sen!2sin!4v1678886830588!5m2!1sen!2sin&iwloc=0" 
                allowfullscreen="" 
                loading="lazy">
                </iframe>

                <div class="info-panel" id="info-panel" hidden>
                    <div class="info-panel-header">
                        <img id="info-main-image" src="" alt="Location">
                        <button class="info-close-btn" onclick="closeInfoPanel()">✕</button>
                    </div>
                    <div class="info-panel-content">
                        <h2 id="info-title">Location Name</h2>
                        <span class="info-category-badge" id="info-category">Category</span>

                        <div class="info-details">
                            <div class="info-detail-item">
                                <span class="info-detail-icon">📍</span>
                                <span id="info-location">Description goes here...</span>
                            </div>
                            <div class="info-detail-item">
                                <span class="info-detail-icon">🕐</span>
                                <span id="info-timings">Timings</span>
                            </div>
                            <div class="info-detail-item">
                                <span class="info-detail-icon">💰</span>
                                <span id="info-entry">Entry fee</span>
                            </div>
                            <div class="info-detail-item">
                                <span class="info-detail-icon">⭐</span>
                                <span id="info-highlight">Best time to visit</span>
                            </div>
                        </div>

                        <div class="info-map-link">
                            <a id="info-map-link" class="btn primary" href="https://www.google.com/maps" target="_blank" rel="noopener noreferrer">View on Google Maps</a>
                            <a id="info-share-link" class="btn primary" href="../content.html?share=photo" target="_blank" rel="noopener noreferrer">Share photos for this place</a>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-compact" style="text-align:center;">
            <span>&copy; 2025 Goa Unboxed. All rights reserved.</span>
        </div>
    </footer>

    <script>
        let heritageLocations = [];
        let currentFilter = '';
        let filteredLocations = [];
        const defaultMapEmbedUrl = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d246348.1670983488!2d73.72251145804357!3d15.498220042121345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bbfba106336b741%3A0xeaf887ff62f34092!2sGoa!5e0!3m2!1sen!2sin!4v1678886830588!5m2!1sen!2sin&iwloc=0";

        function normalizeAssetPath(path) {
            if (!path) return '';
            const trimmed = String(path).trim();
            if (!trimmed) return '';
            if (trimmed.startsWith('http://') || trimmed.startsWith('https://') || trimmed.startsWith('data:')) {
                return trimmed;
            }
            if (trimmed.startsWith('/') || trimmed.startsWith('../')) {
                return trimmed;
            }
            const relative = trimmed.startsWith('./') ? trimmed.slice(2) : trimmed;
            return `../${relative}`;
        }

        async function loadLocations() {
            try {
                const res = await fetch('../api/get_locations.php?v=' + new Date().getTime(), { cache: 'no-store' });
                const data = await res.json();
                heritageLocations = Array.isArray(data)
                    ? data.map(location => ({
                        ...location,
                        image_url: normalizeAssetPath(location.image_url),
                        gallery: Array.isArray(location.gallery)
                            ? location.gallery.map(normalizeAssetPath)
                            : []
                    }))
                    : [];
                filteredLocations = [...heritageLocations];
                renderLocations(heritageLocations);
                setupEventListeners();
            } catch (e) {
                console.error('Failed to load locations', e);
                const listContainer = document.getElementById('locations-list');
                listContainer.innerHTML = '<li class="no-results">Failed to load locations.</li>';
            }
        }

        function renderLocations(locations) {
            const listContainer = document.getElementById('locations-list');

            if (!locations || locations.length === 0) {
                listContainer.innerHTML = '<li class="no-results">No locations found matching your search.</li>';
                return;
            }

            listContainer.innerHTML = locations.map(location => {
                const img = resolveLocationImage(location);
                const title = location.name || location.title || 'Untitled';
                const category = location.category || 'general';
                const subtitle = location.location_name || '';
                return `
                <li class="location-item" data-id="${location.id}" onclick="showLocationInfo(${location.id})">
                    <img src="${img}" alt="${title}">
                    <div class="location-info">
                        <h3>${title}</h3>
                        <p>${subtitle}</p>
                        <span class="location-category">${category}</span>
                    </div>
                </li>`;
            }).join('');
        }

        function showLocationInfo(locationId) {
            const location = heritageLocations.find(loc => String(loc.id) === String(locationId));
            if (!location) return;

            const mainImage = resolveLocationImage(location);
            const title = location.name || location.title || 'Untitled';
            const category = (location.category || 'general').toUpperCase();
            const address = location.location_name || location.location_text || 'Description goes here...';
            const timings = location.timings || '';
            const entry = location.entry_fee || '';
            const highlight = location.highlight || '';
            const mapUrl = getLocationEmbedUrl(location);

            document.getElementById('info-main-image').src = mainImage;
            document.getElementById('info-title').textContent = title;
            document.getElementById('info-category').textContent = category;

            document.getElementById('info-location').textContent = address;
            document.getElementById('info-timings').textContent = timings;
            document.getElementById('info-entry').textContent = entry;
            document.getElementById('info-highlight').textContent = highlight;

            document.getElementById('map-iframe').src = mapUrl || defaultMapEmbedUrl;
            const mapLinkElement = document.getElementById('info-map-link');
            if (mapLinkElement) {
                mapLinkElement.href = buildLocationMapLink(location);
            }
            const shareLinkElement = document.getElementById('info-share-link');
            if (shareLinkElement) {
                shareLinkElement.href = buildPhotoShareLink(location);
            }

            const infoPanel = document.getElementById('info-panel');
            infoPanel.hidden = false;
            infoPanel.classList.add('active');

            document.querySelectorAll('.location-item').forEach(item => {
                item.classList.remove('active');
            });
            const activeItem = document.querySelector(`[data-id="${locationId}"]`);
            if (activeItem) activeItem.classList.add('active');
        }

        function closeInfoPanel() {
            const infoPanel = document.getElementById('info-panel');
            infoPanel.classList.remove('active');
            infoPanel.hidden = true;
            document.querySelectorAll('.location-item').forEach(item => {
                item.classList.remove('active');
            });
            document.getElementById('map-iframe').src = defaultMapEmbedUrl;
        }

        function resolveLocationImage(location) {
            const placeholder = 'https://via.placeholder.com/140x120?text=Goa';
            if (!location || !location.image_url) {
                return placeholder;
            }
            return location.image_url;
        }

        function buildLocationMapLink(location) {
            if (!location) {
                return 'https://www.google.com/maps';
            }
            const raw = (location.map_embed_url || '').trim();
            const latLngMatch = raw.match(/!3d(-?[0-9.]+)!4d(-?[0-9.]+)/);
            if (latLngMatch) {
                const [, lat, lng] = latLngMatch;
                return `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
            }
            const querySource = `${location.name || location.title || ''} ${location.location_name || ''}`.trim();
            if (querySource.length > 0) {
                return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(querySource)}`;
            }
            if (raw.startsWith('http')) {
                return raw.replace('/maps/embed', '/maps');
            }
            return 'https://www.google.com/maps';
        }

        function buildPhotoShareLink(location) {
            const params = new URLSearchParams({ share: 'photo' });
            const place = `${location?.name || location?.title || ''} ${location?.location_name || ''}`.trim();
            if (place.length > 0) {
                params.set('location', place);
            }
            return `../content.html?${params.toString()}`;
        }

        function getLocationEmbedUrl(location) {
            const raw = (location.map_embed_url || '').trim();
            if (raw && raw.startsWith('https://www.google.com/maps/embed')) {
                return raw;
            }
            if (raw && raw.startsWith('https://www.google.com/maps')) {
                return raw.includes('output=embed') ? raw : `${raw}${raw.includes('?') ? '&' : '?'}output=embed`;
            }
            const querySource = `${location.name || location.title || ''} ${location.location_name || location.location_text || ''}`.trim();
            if (querySource.length > 0) {
                return `https://www.google.com/maps?q=${encodeURIComponent(querySource)}&output=embed`;
            }
            return defaultMapEmbedUrl;
        }

        function openImageModal(imageSrc) {
            window.open(imageSrc, '_blank');
        }

        function setupEventListeners() {
            const searchInput = document.getElementById('search-input');
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                filteredLocations = heritageLocations.filter(location => {
                    const title = (location.name || location.title || '').toLowerCase();
                    const address = (location.location_name || '').toLowerCase();
                    const description = (location.location_text || '').toLowerCase();
                    const category = (location.category || '').toLowerCase();
                    const matchesSearch = title.includes(searchTerm) ||
                                          address.includes(searchTerm) ||
                                          description.includes(searchTerm) ||
                                          category.includes(searchTerm);
                    const matchesFilter = currentFilter === '' || category === currentFilter;
                    return matchesSearch && matchesFilter;
                });
                renderLocations(filteredLocations);
            });

            const filterButtons = document.querySelectorAll('.filter-btn');
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const clickedCategory = this.getAttribute('data-category');
                    const shouldClear = currentFilter === clickedCategory;
                    currentFilter = shouldClear ? '' : clickedCategory;
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    if (!shouldClear) {
                        this.classList.add('active');
                    }
                    
                    const searchTerm = searchInput.value.toLowerCase();
                    filteredLocations = heritageLocations.filter(location => {
                        const title = (location.name || location.title || '').toLowerCase();
                        const address = (location.location_name || '').toLowerCase();
                        const description = (location.location_text || '').toLowerCase();
                        const category = (location.category || '').toLowerCase();
                        const matchesSearch = searchTerm === '' || 
                                              title.includes(searchTerm) ||
                                              address.includes(searchTerm) ||
                                              description.includes(searchTerm);
                        const matchesFilter = currentFilter === '' || category === currentFilter;
                        return matchesSearch && matchesFilter;
                    });
                    
                    renderLocations(filteredLocations);
                });
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadLocations();
            checkAuthStatus();
        });

        let isAuthenticated = false;
        let userProfile = null;

        async function checkAuthStatus() {
            try {
                const res = await fetch('../api/auth_status.php', {
                    cache: 'no-store',
                    credentials: 'include'
                });
                const payload = await res.json();
                isAuthenticated = payload.authenticated === true;
                userProfile = payload.user || null;
            } catch (error) {
                console.warn('Unable to fetch auth status', error);
                isAuthenticated = false;
                userProfile = null;
            }
            updateUserPill();
        }

        function updateUserPill() {
            const pill = document.getElementById('user-pill');
            if (!pill) return;

            if (!isAuthenticated) {
                pill.innerHTML = '<a class="pill-login" href="../login.html">Log in</a>';
                return;
            }

            const initials = (userProfile?.name || 'Member')
                .split(' ')
                .map(part => part.charAt(0))
                .join('')
                .slice(0, 2)
                .toUpperCase();

            pill.innerHTML = `
                <div class="pill-avatar">${initials}</div>
                <div class="pill-info">
                    <span class="pill-name">${userProfile?.name || 'Member'}</span>
                    <button class="pill-logout" onclick="logout()">Log out</button>
                </div>`;
        }

        async function logout() {
            try {
                await fetch('../api/logout.php', { method: 'POST', credentials: 'include' });
            } catch (error) {
                console.error('Logout failed', error);
            }
            isAuthenticated = false;
            userProfile = null;
            updateUserPill();
        }
    </script>
</body>
</html>

