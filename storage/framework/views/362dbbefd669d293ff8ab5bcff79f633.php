

<?php $__env->startSection('title', 'WARRITIX - Discover Your Next Concert'); ?>

<?php $__env->startSection('content'); ?>

<!-- =========================
     HERO SECTION
========================= -->
<section class="hero" id="home">
    <div class="hero-content">
        <span class="eyebrow">YOUR LIVE EXPERIENCE STARTS HERE</span>

        <h1>
            Feel The Music.<br>
            <span>Live The Moment.</span>
        </h1>

        <p>
            Discover your favorite concerts, explore exciting events,
            and get your tickets easily with WARRITIX.
        </p>

        <a href="#concerts" class="primary-btn">
            Explore Concerts →
        </a>
    </div>

    <div class="hero-decoration">
        <div class="hero-circle"></div>

        <div class="hero-label">
            <span>LIVE</span>
            <strong>UNFORGETTABLE<br>EXPERIENCES</strong>
        </div>
    </div>
</section>


<!-- =========================
     SEARCH SECTION
========================= -->
<section class="search-section">
    <form class="search-box" id="concertSearch">

        <div class="search-input">
            <label for="searchKeyword">Find your concert</label>
            <input
                type="text"
                id="searchKeyword"
                placeholder="Search artist or event..."
            >
        </div>

        <div class="search-input">
            <label for="searchLocation">Location</label>
            <input
                type="text"
                id="searchLocation"
                placeholder="Search city or venue..."
            >
        </div>

        <button type="submit">Search</button>

    </form>
</section>


<!-- =========================
     CONCERT SECTION
========================= -->
<section class="concert-section" id="concerts">

    <div class="section-heading">
        <div>
            <span class="eyebrow">DON'T MISS OUT</span>
            <h2>Upcoming Concerts</h2>
            <p>Find the perfect event for your next experience.</p>
        </div>

        <button type="button" class="view-all" id="viewAllBtn">
            View All →
        </button>
    </div>

    <!-- CATEGORY FILTER -->
    <div class="category-filters">
        <button type="button" class="filter-btn active"
                data-filter="all">
            All Concerts
        </button>

        <?php $__currentLoopData = ($categories ?? ['Pop', 'RnB', 'Festival', 'K-POP', 'Rock & Metal', 'Hip Hop / Rap', 'Dangdut']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" class="filter-btn"
                    data-filter="<?php echo e(strtolower(str_replace(['&', ' '], ['', ''], $cat))); ?>">
                <?php echo e($cat === 'RnB' ? 'R&B' : $cat); ?>

            </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <p id="searchResult" class="search-result" aria-live="polite"></p>

    <!-- CONCERT CARDS -->
    <div class="concert-grid" id="concertGrid">

        <?php $__empty_1 = true; $__currentLoopData = $concerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $concert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <?php
                $categoryFilter = strtolower(
                    str_replace(['&', ' '], ['', ''], $concert->category)
                );

                $categoryLabel = strtoupper($concert->category);
            ?>

            <article
                class="concert-card"
                data-concert
                data-name="<?php echo e($concert->name); ?>"
                data-artist="<?php echo e($concert->artist); ?>"
                data-location="<?php echo e($concert->location); ?>"
                data-date="<?php echo e($concert->date); ?>"
                data-category="<?php echo e($categoryFilter); ?>"
                data-price="<?php echo e($concert->price); ?>"
                data-description="<?php echo e($concert->description); ?>"
            >

                <!-- CONCERT POSTER -->
                <div
                    class="concert-poster <?php echo e($concert->image_path ? 'uploaded-poster' : $concert->poster); ?>"
                    <?php if($concert->image_path): ?>
                        style="
                            background-image:
                                linear-gradient(
                                    to top,
                                    rgba(0, 0, 0, 0.75),
                                    rgba(0, 0, 0, 0.05)
                                ),
                                url('<?php echo e(asset('storage/' . $concert->image_path)); ?>');
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                        "
                    <?php endif; ?>
                >

                    <?php if($concert->tag): ?>
                        <span class="poster-tag">
                            <?php echo e($concert->tag); ?>

                        </span>
                    <?php endif; ?>

                    <button
                        type="button"
                        class="favorite-btn"
                        aria-label="Add <?php echo e($concert->name); ?> to favorites"
                        aria-pressed="false"
                    >
                        ♡
                    </button>

                    <div class="poster-text">
                        <small>LIVE MUSIC EVENT</small>

                        <h3>
                            <?php echo nl2br(e($concert->poster_text ?? $concert->name)); ?>

                        </h3>
                    </div>

                </div>


                <!-- CONCERT INFORMATION -->
                <div class="concert-info">

                    <span class="category">
                        <?php echo e($categoryLabel); ?>

                    </span>

                    <h3><?php echo e($concert->name); ?></h3>

                    <p>📍 <?php echo e($concert->location); ?></p>

                    <p>📅 <?php echo e($concert->date); ?></p>


                    <div class="concert-bottom">

                        <div>
                            <small>Starting from</small>

                            <strong>
                                Rp<?php echo e(number_format($concert->price, 0, ',', '.')); ?>

                            </strong>
                        </div>

                        <a
                            href="<?php echo e(route('concerts.show', $concert->slug)); ?>"
                            class="ticket-btn"
                        >
                            Details
                        </a>

                    </div>

                </div>

            </article>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <p>
                No concerts available at the moment.
            </p>

        <?php endif; ?>

    </div>


    <p id="noConcerts" hidden>
        No concerts found. Try another search.
    </p>

</section>


<!-- =========================
     JAVASCRIPT
     (Modal login/register ada di partials/auth-modals.blade.php)
========================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const cards = [...document.querySelectorAll('[data-concert]')];

    const searchForm = document.getElementById('concertSearch');
    const keywordInput = document.getElementById('searchKeyword');
    const locationInput = document.getElementById('searchLocation');

    const searchResult = document.getElementById('searchResult');
    const noConcerts = document.getElementById('noConcerts');

    let activeCategory = 'all';


    // SEARCH AND FILTER

    function filterConcerts() {
        const keyword = keywordInput.value.trim().toLowerCase();
        const location = locationInput.value.trim().toLowerCase();

        let visibleCount = 0;

        cards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const artist = card.dataset.artist.toLowerCase();
            const venue = card.dataset.location.toLowerCase();
            const category = card.dataset.category.toLowerCase();

            const matchesKeyword =
                name.includes(keyword) ||
                artist.includes(keyword) ||
                category.includes(keyword);

            const matchesLocation = venue.includes(location);

            const matchesCategory =
                activeCategory === 'all' ||
                category === activeCategory;

            const visible =
                matchesKeyword &&
                matchesLocation &&
                matchesCategory;

            card.hidden = !visible;

            if (visible) visibleCount++;
        });

        searchResult.textContent =
            keyword || location || activeCategory !== 'all'
                ? visibleCount + ' concert(s) found.'
                : '';

        noConcerts.hidden = visibleCount !== 0;
    }


    searchForm.addEventListener('submit', function (event) {
        event.preventDefault();

        filterConcerts();

        document.getElementById('concerts').scrollIntoView({
            behavior: 'smooth'
        });
    });


    keywordInput.addEventListener('input', filterConcerts);
    locationInput.addEventListener('input', filterConcerts);


    // CATEGORY FILTER BUTTONS

    document.querySelectorAll('[data-filter]').forEach(button => {
        button.addEventListener('click', function () {
            activeCategory = this.dataset.filter;

            document.querySelectorAll('[data-filter]').forEach(item => {
                item.classList.toggle('active', item === this);
            });

            filterConcerts();
        });
    });


    // VIEW ALL BUTTON

    document.getElementById('viewAllBtn').addEventListener(
        'click',
        function () {
            keywordInput.value = '';
            locationInput.value = '';
            activeCategory = 'all';

            document.querySelectorAll('[data-filter]').forEach(button => {
                button.classList.toggle(
                    'active',
                    button.dataset.filter === 'all'
                );
            });

            filterConcerts();

            document.getElementById('concerts').scrollIntoView({
                behavior: 'smooth'
            });
        }
    );


    // FAVORITE BUTTONS

    document.querySelectorAll('.favorite-btn').forEach(button => {
        button.addEventListener('click', function () {
            const isFavorite =
                this.getAttribute('aria-pressed') === 'true';

            this.setAttribute('aria-pressed', String(!isFavorite));
            this.innerHTML = isFavorite ? '♡' : '♥';

            this.classList.toggle('is-favorite', !isFavorite);

            this.setAttribute(
                'aria-label',
                (isFavorite ? 'Add ' : 'Remove ') +
                this.closest('[data-concert]').dataset.name +
                (isFavorite ? ' to favorites' : ' from favorites')
            );
        });
    });


    // INITIAL STATE

    filterConcerts();

});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/home.blade.php ENDPATH**/ ?>