/**
 * KostiN - Main Client JavaScript
 */
document.addEventListener('DOMContentLoaded', function () {
    const inputLocation = document.getElementById('searchLocation');
    const selectType = document.getElementById('searchType');
    const selectPrice = document.getElementById('searchPrice');
    const btnSearch = document.getElementById('btnHeroSearch');
    const typeTabs = document.querySelectorAll('#typeFilterTabs .filter-tab');
    const cityPills = document.querySelectorAll('.city-pill');
    const cards = document.querySelectorAll('#kostListContainer .kost-card');
    const visibleCountEl = document.getElementById('visibleCount');
    const noResultsState = document.getElementById('noResultsState');
    const btnReset = document.getElementById('btnResetFilters');

    let currentSelectedType = '';

    function filterKostItems() {
        if (!cards || cards.length === 0) return;
        
        const query = (inputLocation ? inputLocation.value : '').toLowerCase().trim();
        const activeType = currentSelectedType || (selectType ? selectType.value : '');
        const maxPrice = (selectPrice && selectPrice.value) ? parseInt(selectPrice.value, 10) : Infinity;

        let matchCount = 0;

        cards.forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const address = card.getAttribute('data-address') || '';
            const type = card.getAttribute('data-type') || '';
            const price = parseInt(card.getAttribute('data-price') || '0', 10);

            const matchesQuery = !query || name.includes(query) || address.includes(query);
            const matchesType = !activeType || type.toLowerCase() === activeType.toLowerCase();
            const matchesPrice = price <= maxPrice;

            if (matchesQuery && matchesType && matchesPrice) {
                card.style.display = 'flex';
                matchCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCountEl) {
            visibleCountEl.textContent = matchCount;
        }

        if (noResultsState) {
            noResultsState.style.display = (matchCount === 0 && cards.length > 0) ? 'block' : 'none';
        }
    }

    // Filter tab clicks
    typeTabs.forEach(tab => {
        tab.addEventListener('click', function () {
            typeTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentSelectedType = this.getAttribute('data-type') || '';
            if (selectType) selectType.value = currentSelectedType;
            filterKostItems();
        });
    });

    // City pills clicks
    cityPills.forEach(pill => {
        pill.addEventListener('click', function () {
            const city = this.getAttribute('data-city') || '';
            if (inputLocation) inputLocation.value = city;
            cityPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            filterKostItems();
            
            // Smooth scroll to catalog
            const catalogSection = document.getElementById('catalog');
            if (catalogSection) {
                catalogSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Inputs change listeners
    if (inputLocation) {
        inputLocation.addEventListener('input', filterKostItems);
    }
    if (selectType) {
        selectType.addEventListener('change', function () {
            currentSelectedType = this.value;
            typeTabs.forEach(tab => {
                tab.classList.toggle('active', (tab.getAttribute('data-type') || '') === currentSelectedType);
            });
            filterKostItems();
        });
    }
    if (selectPrice) {
        selectPrice.addEventListener('change', filterKostItems);
    }

    // Hero search button
    if (btnSearch) {
        btnSearch.addEventListener('click', function () {
            filterKostItems();
            const catalogSection = document.getElementById('catalog');
            if (catalogSection) {
                catalogSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Reset button
    if (btnReset) {
        btnReset.addEventListener('click', function () {
            if (inputLocation) inputLocation.value = '';
            if (selectType) selectType.value = '';
            if (selectPrice) selectPrice.value = '';
            currentSelectedType = '';
            typeTabs.forEach(tab => {
                tab.classList.toggle('active', (tab.getAttribute('data-type') || '') === '');
            });
            cityPills.forEach(p => p.classList.remove('active'));
            filterKostItems();
        });
    }

    // Initial check in case URL has query parameters
    const urlParams = new URLSearchParams(window.location.search);
    const cityParam = urlParams.get('city');
    if (cityParam && inputLocation) {
        inputLocation.value = cityParam;
        filterKostItems();
    }
});
