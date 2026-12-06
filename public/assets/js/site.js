/* Shelly Maroc — progressive enhancements. No dependencies. */
(function () {
    'use strict';

    var doc = document;
    var root = doc.documentElement;

    // Expose that JS is available so reveal animations can start hidden.
    root.classList.add('has-js');

    /* ------------------------------------------------------------------
       Mobile navigation
       ------------------------------------------------------------------ */
    var menuToggle = doc.querySelector('.menu-toggle');
    var mobileNav = doc.getElementById('mobile-nav');

    function closeMenu() {
        if (!mobileNav || !menuToggle) return;
        mobileNav.classList.remove('is-open');
        mobileNav.hidden = true;
        menuToggle.setAttribute('aria-expanded', 'false');
    }

    function openMenu() {
        if (!mobileNav || !menuToggle) return;
        mobileNav.hidden = false;
        mobileNav.classList.add('is-open');
        menuToggle.setAttribute('aria-expanded', 'true');
    }

    if (menuToggle && mobileNav) {
        menuToggle.addEventListener('click', function () {
            if (mobileNav.hidden) {
                openMenu();
            } else {
                closeMenu();
            }
        });

        mobileNav.addEventListener('click', function (event) {
            if (event.target.closest('a')) closeMenu();
        });

        doc.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeMenu();
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 980) closeMenu();
        });
    }

    /* ------------------------------------------------------------------
       Language switcher: close on outside click / Escape
       ------------------------------------------------------------------ */
    var switchers = doc.querySelectorAll('.lang-switcher');

    doc.addEventListener('click', function (event) {
        switchers.forEach(function (switcher) {
            if (!switcher.contains(event.target)) switcher.removeAttribute('open');
        });
    });

    doc.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        switchers.forEach(function (switcher) {
            switcher.removeAttribute('open');
        });
    });

    /* ------------------------------------------------------------------
       Product catalog filters and sorting
       ------------------------------------------------------------------ */
    var categoryButtons = doc.querySelectorAll('.catalog-category[data-filter]');
    var productCards = Array.prototype.slice.call(doc.querySelectorAll('.product-card[data-category]'));
    var productGrid = doc.querySelector('.product-grid-wide');
    var productCount = doc.querySelector('[data-product-count]');
    var emptyState = doc.querySelector('[data-filter-empty]');
    var categoryInputs = doc.querySelectorAll('[data-filter-category]');
    var tagInputs = doc.querySelectorAll('[data-filter-tag]');
    var clearFilters = doc.querySelector('[data-clear-filters]');
    var sortProducts = doc.querySelector('[data-sort-products]');
    var selectedFilterCount = doc.querySelector('[data-selected-filter-count]');

    if (categoryButtons.length && productCards.length && productGrid) {
        var activeCategory = 'all';
        var countTemplate = productCount ? productCount.getAttribute('data-count-template') || ':count' : ':count';

        function setActiveCategory(category) {
            activeCategory = category;
            categoryButtons.forEach(function (button) {
                var isActive = button.getAttribute('data-filter') === category;
                button.classList.toggle('is-active', isActive);
                button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        }

        function sortCatalog() {
            var sort = sortProducts ? sortProducts.value : 'featured';
            var sortedCards = productCards.slice();

            if (sort === 'name-asc' || sort === 'name-desc') {
                var nameDirection = sort === 'name-asc' ? 1 : -1;
                sortedCards.sort(function (first, second) {
                    return first.dataset.name.localeCompare(second.dataset.name, root.lang) * nameDirection;
                });
            } else if (sort === 'price-asc' || sort === 'price-desc') {
                var priceDirection = sort === 'price-asc' ? 1 : -1;
                sortedCards.sort(function (first, second) {
                    var firstPrice = Number(first.dataset.price) || 0;
                    var secondPrice = Number(second.dataset.price) || 0;

                    if (firstPrice === 0 && secondPrice !== 0) return 1;
                    if (secondPrice === 0 && firstPrice !== 0) return -1;
                    if (firstPrice !== secondPrice) return (firstPrice - secondPrice) * priceDirection;
                    return Number(first.dataset.sortOrder) - Number(second.dataset.sortOrder);
                });
            } else {
                sortedCards.sort(function (first, second) {
                    return Number(first.dataset.sortOrder) - Number(second.dataset.sortOrder);
                });
            }

            sortedCards.forEach(function (card) {
                productGrid.appendChild(card);
            });
        }

        function applyCatalogFilters() {
            var selectedCategories = Array.prototype.filter.call(categoryInputs, function (input) {
                return input.checked;
            }).map(function (input) {
                return input.value;
            });
            var selectedTags = Array.prototype.filter.call(tagInputs, function (input) {
                return input.checked;
            }).map(function (input) {
                return input.value;
            });
            var visible = 0;

            productCards.forEach(function (card) {
                var cardCategory = card.dataset.category;
                var cardTags = (card.dataset.tags || '').split(/\s+/);
                var matchesCategory = activeCategory === 'all' || cardCategory === activeCategory;
                var matchesCategoryFacets = selectedCategories.length === 0 || selectedCategories.indexOf(cardCategory) !== -1;
                var matchesTags = selectedTags.length === 0 || selectedTags.some(function (tag) {
                    return cardTags.indexOf(tag) !== -1;
                });
                var matches = matchesCategory && matchesCategoryFacets && matchesTags;

                card.hidden = !matches;
                if (matches) visible++;
            });

            if (productCount) productCount.textContent = countTemplate.replace(':count', String(visible));
            if (emptyState) emptyState.hidden = visible !== 0;

            var selectedCount = selectedCategories.length + selectedTags.length;
            if (selectedFilterCount) {
                selectedFilterCount.textContent = String(selectedCount);
                selectedFilterCount.hidden = selectedCount === 0;
            }
        }

        categoryButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                categoryInputs.forEach(function (input) {
                    input.checked = false;
                });
                setActiveCategory(button.getAttribute('data-filter'));
                applyCatalogFilters();
            });
        });

        Array.prototype.forEach.call(categoryInputs, function (input) {
            input.addEventListener('change', function () {
                setActiveCategory('all');
                applyCatalogFilters();
            });
        });

        Array.prototype.forEach.call(tagInputs, function (input) {
            input.addEventListener('change', applyCatalogFilters);
        });

        if (clearFilters) {
            clearFilters.addEventListener('click', function () {
                categoryInputs.forEach(function (input) {
                    input.checked = false;
                });
                tagInputs.forEach(function (input) {
                    input.checked = false;
                });
                setActiveCategory('all');
                applyCatalogFilters();
            });
        }

        if (sortProducts) sortProducts.addEventListener('change', sortCatalog);
        applyCatalogFilters();
    }

    /* ------------------------------------------------------------------
       Submit feedback: prevent accidental double submissions
       ------------------------------------------------------------------ */
    doc.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var button = form.querySelector('button[type="submit"]');
            if (!button) return;
            window.setTimeout(function () {
                button.disabled = true;
            }, 10);
        });
    });

    /* ------------------------------------------------------------------
       Newsletter (front-end confirmation only)
       ------------------------------------------------------------------ */
    var newsletter = doc.querySelector('[data-newsletter]');

    if (newsletter) {
        newsletter.addEventListener('submit', function (event) {
            event.preventDefault();
            var status = newsletter.querySelector('[data-newsletter-status]');
            var input = newsletter.querySelector('input[type="email"]');

            if (status) {
                status.textContent = newsletter.getAttribute('data-success') || '✓';
                status.classList.add('is-success');
            }

            if (input) input.value = '';
        });
    }

    /* ------------------------------------------------------------------
       Product gallery thumbnails
       ------------------------------------------------------------------ */
    var thumbs = doc.querySelectorAll('[data-product-thumb]');
    var mainImage = doc.getElementById('product-main-image');

    if (thumbs.length && mainImage) {
        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                mainImage.src = thumb.getAttribute('data-src');

                thumbs.forEach(function (other) {
                    var isActive = other === thumb;
                    other.classList.toggle('is-active', isActive);
                    other.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });
            });
        });
    }

    /* ------------------------------------------------------------------
       Reveal on scroll
       ------------------------------------------------------------------ */
    var revealItems = doc.querySelectorAll('.reveal');

    if (revealItems.length) {
        if (!('IntersectionObserver' in window)) {
            revealItems.forEach(function (item) {
                item.classList.add('is-visible');
            });
        } else {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

            revealItems.forEach(function (item) {
                observer.observe(item);
            });
        }
    }
})();
