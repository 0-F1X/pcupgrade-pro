
<?php if (!empty($carouselProducts)): ?>
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="eyebrow">DÉCOUVREZ</span>
            <h2 class="fw-bold mt-2">Nos produits</h2>
        </div>

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-danger pc-prev" aria-label="Précédent">
                &#10094;
            </button>
            <button type="button" class="btn btn-outline-danger pc-next" aria-label="Suivant">
                &#10095;
            </button>
        </div>
    </div>

    <div class="pc-carousel">
        <div class="pc-track">
            <?php foreach ($carouselProducts as $product): ?>
                <div class="pc-carousel-item">
                    <?php require __DIR__ . '/product-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.pc-carousel {
    overflow: hidden;
    width: 100%;
}

.pc-track {
    display: flex;
    gap: 24px;
    will-change: transform;
}

.pc-carousel-item {
    flex: 0 0 280px;
}

.pc-carousel-item .product-card {
    width: 100%;
}

@media (max-width: 576px) {
    .pc-carousel-item {
        flex-basis: 240px;
    }
}
</style>


<script>
document.querySelectorAll('.pc-carousel').forEach(carousel => {
    const track = carousel.querySelector('.pc-track');
    const section = carousel.closest('section');
    const prev = section.querySelector('.pc-prev');
    const next = section.querySelector('.pc-next');

    if (track.dataset.initialized) return;
    track.dataset.initialized = 'true';

    const gap = 24;
    const item = track.querySelector('.pc-carousel-item');

    if (!item) return;

    function getStep() {
        return item.getBoundingClientRect().width + gap;
    }

    function getMaxPosition() {
        return Math.max(0, track.scrollWidth - carousel.clientWidth);
    }

    let position = 0;

    function update() {
        const max = getMaxPosition();

        position = Math.max(0, Math.min(position, max));
        track.style.transform = `translateX(-${position}px)`;

        prev.disabled = position <= 0;
        next.disabled = position >= max - 1;
    }

    prev.addEventListener('click', () => {
        position -= getStep();
        update();
    });

    next.addEventListener('click', () => {
        position += getStep();
        update();
    });

    window.addEventListener('resize', update);

    update();
});
</script>

<?php endif; ?>
