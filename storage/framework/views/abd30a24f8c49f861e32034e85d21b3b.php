

<?php $__env->startSection('title', $concert['name'] . ' - WARRITIX'); ?>

<?php $__env->startSection('content'); ?>

<?php
    // Menentukan sumber gambar poster
    $posterImage = null;

    if (!empty($concert['image_path'])) {
        // Poster yang di-upload melalui halaman admin
        $posterImage = asset('storage/' . $concert['image_path']);
    } elseif (
        !empty($concert['poster']) &&
        filter_var($concert['poster'], FILTER_VALIDATE_URL)
    ) {
        // Poster yang menggunakan URL
        $posterImage = $concert['poster'];
    }

    // Mempertahankan class poster lama jika tidak ada gambar
    $posterClass = !$posterImage ? ($concert['poster'] ?? '') : '';
?>

<div class="page-wrap">

    <a href="<?php echo e(url('/')); ?>#concerts" class="back-link">
        ← Back to concerts
    </a>

    <div class="detail-layout">

        
        <div class="detail-main">

            
            <div
                class="detail-banner <?php echo e($posterClass); ?>"
                <?php if($posterImage): ?>
                    style="
                        background-image:
                            linear-gradient(
                                to top,
                                rgba(10, 10, 20, 0.85),
                                rgba(10, 10, 20, 0.10)
                            ),
                            url('<?php echo e($posterImage); ?>');
                        background-size: cover;
                        background-position: center;
                        background-repeat: no-repeat;
                    "
                <?php endif; ?>
            >

                <span class="poster-tag">
                    <?php echo e($concert['tag']); ?>

                </span>

                <div class="poster-text">
                    <small>
                        <?php echo e(strtoupper($concert['category'])); ?> CONCERT
                    </small>

                    <h2>
                        <?php echo e($concert['poster_text']); ?>

                    </h2>
                </div>

            </div>

            
            <div class="detail-card">

                <span class="eyebrow">
                    CONCERT INFORMATION
                </span>

                <h1 class="detail-title">
                    <?php echo e($concert['name']); ?>

                </h1>

                <p class="detail-desc">
                    <?php echo e($concert['description']); ?>

                </p>

                <div class="info-grid">

                    <div class="info-item">
                        <small>Artist</small>
                        <strong><?php echo e($concert['artist']); ?></strong>
                    </div>

                    <div class="info-item">
                        <small>Category</small>
                        <strong><?php echo e($concert['category']); ?></strong>
                    </div>

                    <div class="info-item">
                        <small>Date</small>
                        <strong><?php echo e($concert['date']); ?></strong>
                    </div>

                    <div class="info-item">
                        <small>Time</small>
                        <strong><?php echo e($concert['time']); ?></strong>
                    </div>

                    <div class="info-item info-wide">
                        <small>Location</small>
                        <strong><?php echo e($concert['location']); ?></strong>
                    </div>

                </div>
            </div>

            
            <div class="detail-card">

                <h2>Ticket Types</h2>

                <div class="type-list">

                    <?php $__currentLoopData = $ticketTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="type-item">

                            <div>
                                <strong><?php echo e($type['label']); ?></strong>

                                <p><?php echo e($type['description']); ?></p>

                                <ul class="perk-list">
                                    <?php $__currentLoopData = $type['perks']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($perk); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>

                            <span class="type-price">
                                Rp<?php echo e(number_format($type['price'], 0, ',', '.')); ?>

                            </span>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            </div>

            
            <div class="detail-card">

                <h2>Terms &amp; Conditions</h2>

                <ol class="terms-list">

                    <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($term); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </ol>

            </div>

        </div>


        
        <aside class="ticket-panel">

            <h2>Choose Your Ticket</h2>

            <p class="panel-note">
                Select a ticket type, then pick your seats on the next step.
            </p>

            <form
                method="GET"
                action="<?php echo e(route('concerts.seats', $concert['slug'])); ?>"
                id="ticketForm"
            >

                <?php $__currentLoopData = $ticketTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <label class="ticket-option">

                        <input
                            type="radio"
                            name="category"
                            value="<?php echo e($key); ?>"
                            data-price="<?php echo e($type['price']); ?>"
                            <?php echo e($loop->first ? 'checked' : ''); ?>

                            required
                        >

                        <span class="ticket-option-body">

                            <span>
                                <strong><?php echo e($type['label']); ?></strong>

                                <small>
                                    <?php echo e($type['description']); ?>

                                </small>
                            </span>

                            <em>
                                Rp<?php echo e(number_format($type['price'], 0, ',', '.')); ?>

                            </em>

                        </span>

                    </label>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <label for="quantity" class="panel-label">
                    Number of Tickets
                </label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="panel-input"
                    min="1"
                    max="6"
                    value="1"
                    required
                >

                <small class="panel-note">
                    Maximum 6 tickets per order.
                </small>

                <div class="panel-total">

                    <span>Total</span>

                    <strong id="panelTotal">
                        Rp0
                    </strong>

                </div>

                <label class="agree-box">

                    <input
                        type="checkbox"
                        id="agreeTerms"
                        required
                    >

                    <span>
                        I have read and agree to the Terms &amp; Conditions.
                    </span>

                </label>

                <button type="submit" class="modal-submit">
                    Choose Seats →
                </button>

            </form>

        </aside>

    </div>

</div>



<script>
document.addEventListener('DOMContentLoaded', function () {

    const radios = document.querySelectorAll(
        '#ticketForm input[name="category"]'
    );

    const quantity = document.getElementById('quantity');
    const total = document.getElementById('panelTotal');

    const rupiah = amount =>
        new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(amount);

    function updateTotal() {

        const checked = document.querySelector(
            '#ticketForm input[name="category"]:checked'
        );

        let qty = Number(quantity.value);

        if (!checked || !Number.isInteger(qty) || qty < 1) {
            total.textContent = rupiah(0);
            return;
        }

        total.textContent = rupiah(
            Number(checked.dataset.price) * qty
        );
    }

    radios.forEach(radio => {
        radio.addEventListener('change', updateTotal);
    });

    quantity.addEventListener('input', function () {

        if (Number(this.value) > 6) {
            this.value = 6;
        }

        if (this.value !== '' && Number(this.value) < 1) {
            this.value = 1;
        }

        updateTotal();
    });

    updateTotal();

});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\warritix-tiket-konser\resources\views/concerts/show.blade.php ENDPATH**/ ?>