

<?php $__env->startSection('title', 'Choose Seats - ' . $concert['name']); ?>

<?php $__env->startSection('content'); ?>

<div class="page-wrap">

    <a href="<?php echo e(route('concerts.show', $concert['slug'])); ?>" class="back-link">← Back to concert details</a>

    <div class="detail-layout">

        
        <div class="detail-main">

            <div class="detail-card">
                <span class="eyebrow">STEP 2 OF 3</span>
                <h1 class="detail-title">Choose Your Seats</h1>
                <p class="detail-desc">
                    <?php echo e($concert['name']); ?> &middot; <?php echo e($category['label']); ?> section &middot;
                    select <strong><?php echo e($quantity); ?></strong> seat<?php echo e($quantity > 1 ? 's' : ''); ?>.
                </p>

                <?php if($errors->any()): ?>
                    <p class="form-error"><?php echo e($errors->first()); ?></p>
                <?php endif; ?>

                <div class="seat-map">

                    <div class="stage-bar">STAGE</div>

                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowLabel => $seats): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="seat-row">
                            <span class="row-label"><?php echo e($rowLabel); ?></span>

                            <?php $__currentLoopData = $seats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button"
                                        class="seat <?php echo e($seat['taken'] ? 'taken' : ''); ?> <?php echo e($seat['number'] === intdiv($perRow, 2) ? 'aisle-after' : ''); ?>"
                                        data-seat="<?php echo e($seat['id']); ?>"
                                        aria-label="Seat <?php echo e($seat['id']); ?><?php echo e($seat['taken'] ? ' (taken)' : ''); ?>"
                                        <?php echo e($seat['taken'] ? 'disabled' : ''); ?>>
                                    <?php echo e($seat['number']); ?>

                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <span class="row-label"><?php echo e($rowLabel); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

                <div class="seat-legend">
                    <span><i class="seat-dot"></i> Available</span>
                    <span><i class="seat-dot selected"></i> Selected</span>
                    <span><i class="seat-dot taken"></i> Taken</span>
                </div>
            </div>

        </div>


        
        <aside class="ticket-panel">

            <h2>Your Selection</h2>
            <p class="panel-note"><?php echo e($concert['name']); ?><br><?php echo e($concert['date']); ?> &middot; <?php echo e($concert['time']); ?></p>

            <div class="summary-list">
                <div class="summary-row">
                    <span>Ticket type</span>
                    <strong><?php echo e($category['label']); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Price per ticket</span>
                    <strong>Rp<?php echo e(number_format($category['price'], 0, ',', '.')); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Seats needed</span>
                    <strong><?php echo e($quantity); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Selected seats</span>
                    <strong id="selectedList">-</strong>
                </div>
            </div>

            <div class="panel-total">
                <span>Total</span>
                <strong id="seatTotal">Rp0</strong>
            </div>

            <p class="panel-note" id="seatHint" aria-live="polite"></p>

            <form method="POST"
                  action="<?php echo e(route('concerts.checkout', $concert['slug'])); ?>"
                  id="seatForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="category" value="<?php echo e($categoryKey); ?>">
                <input type="hidden" name="quantity" value="<?php echo e($quantity); ?>">
                <div id="seatInputs"></div>

                <button type="submit" class="modal-submit" id="continueBtn" disabled>
                    Continue to Checkout
                </button>
            </form>

        </aside>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const maxSeats  = <?php echo json_encode($quantity, 15, 512) ?>;
    const unitPrice = <?php echo json_encode($category['price'], 15, 512) ?>;

    const seatButtons = [...document.querySelectorAll('.seat:not(.taken)')];
    const selected    = [];

    const listEl     = document.getElementById('selectedList');
    const totalEl    = document.getElementById('seatTotal');
    const hintEl     = document.getElementById('seatHint');
    const inputsEl   = document.getElementById('seatInputs');
    const continueEl = document.getElementById('continueBtn');

    const rupiah = amount =>
        new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(amount);

    function render() {
        const sorted = [...selected].sort((a, b) =>
            a.localeCompare(b, undefined, { numeric: true })
        );

        listEl.textContent = sorted.length ? sorted.join(', ') : '-';
        totalEl.textContent = rupiah(unitPrice * selected.length);

        inputsEl.innerHTML = '';
        sorted.forEach(seat => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'seats[]';
            input.value = seat;
            inputsEl.appendChild(input);
        });

        const remaining = maxSeats - selected.length;

        continueEl.disabled = remaining !== 0;

        hintEl.textContent = remaining > 0
            ? 'Select ' + remaining + ' more seat' + (remaining > 1 ? 's' : '') + '.'
            : 'All seats selected. You can continue.';
    }

    seatButtons.forEach(button => {
        button.addEventListener('click', function () {
            const seat = this.dataset.seat;
            const index = selected.indexOf(seat);

            if (index > -1) {
                selected.splice(index, 1);
                this.classList.remove('selected');
            } else {
                if (selected.length >= maxSeats) {
                    hintEl.textContent =
                        'You can only select ' + maxSeats + ' seat' + (maxSeats > 1 ? 's' : '') +
                        '. Unselect one first.';
                    return;
                }

                selected.push(seat);
                this.classList.add('selected');
            }

            render();
        });
    });

    render();
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/concerts/seats.blade.php ENDPATH**/ ?>