document.addEventListener('DOMContentLoaded', () => {

    // --- DARK MODE LOGIC ---
    const themeToggleBtn = document.getElementById('theme-toggle');
    if (themeToggleBtn) {
        const sunIcon = document.getElementById('theme-toggle-sun-icon');
        const moonIcon = document.getElementById('theme-toggle-moon-icon');
        const htmlEl = document.documentElement;

        function toggleTheme() {
            htmlEl.classList.toggle('dark');
            const isDarkMode = htmlEl.classList.contains('dark');
            localStorage.setItem('theme', isDarkMode ? 'dark' : 'light');
            updateIcons();
        }

        function updateIcons() {
            if (htmlEl.classList.contains('dark')) {
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        }
        themeToggleBtn.addEventListener('click', toggleTheme);

        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
            htmlEl.classList.add('dark');
        }
        updateIcons();
    }

    // --- SHOW/HIDE PASSWORD LOGIC ---
    const togglePasswordButtons = document.querySelectorAll('.toggle-password');
    togglePasswordButtons.forEach(button => {
        button.addEventListener('click', function() {
            const passwordInput = this.previousElementSibling;
            const showIcon = this.children[0];
            const hideIcon = this.children[1];
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                showIcon.classList.add('hidden');
                hideIcon.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                showIcon.classList.remove('hidden');
                hideIcon.classList.add('hidden');
            }
        });
    });

    // --- SCROLL ANIMATION LOGIC ---
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.fade-in-section').forEach(section => {
        observer.observe(section);
    });

    // --- SWIPER CAROUSEL LOGIC ---
    const productCarousel = document.querySelector('.product-carousel');
    if (productCarousel) {
        new Swiper('.product-carousel', {
            loop: true,
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: {
                640: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                1024: { slidesPerView: 4 },
            }
        });
    }

    // --- LIVE FILTERING LOGIC ---
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productListContainer = document.getElementById('product-list');

    function loadProducts(seri = 'all') {
        if(productListContainer) {
           productListContainer.innerHTML = '<p class="text-center col-span-4 text-gray-500 dark:text-gray-400">Memuat produk...</p>';
           fetch(`/toko-hotwheels/ajax/filter_produk.php?seri=${seri}`)
            .then(response => response.text())
            .then(data => {
                productListContainer.innerHTML = data;
            })
            .catch(error => console.error('Error:', error));
        }
    }
    if(productListContainer) {
        loadProducts(); 
    }
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            filterButtons.forEach(btn => {
                btn.classList.remove('active', 'bg-red-700', 'text-white');
                btn.classList.add('bg-gray-200', 'dark:bg-gray-700', 'text-gray-800', 'dark:text-gray-200');
            });
            button.classList.add('active', 'bg-red-700', 'text-white');
            button.classList.remove('bg-gray-200', 'dark:bg-gray-700', 'text-gray-800', 'dark:text-gray-200');
            const seri = button.dataset.seri;
            loadProducts(seri);
        });
    });
});