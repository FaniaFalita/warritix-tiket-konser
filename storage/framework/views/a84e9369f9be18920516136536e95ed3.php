

<?php $__env->startSection('title', 'Payment - ' . $order->concert_name); ?>

<?php $__env->startSection('content'); ?>

<div class="page-wrap">

    <a href="<?php echo e(route('concerts.show', $order->concert_slug)); ?>" class="back-link">← Back to concert details</a>

    <div class="checkout-box">

        <div class="detail-card">
            <span class="eyebrow">STEP 3 OF 3</span>
            <h1 class="detail-title">Payment</h1>
            <p class="detail-desc">Review your order, then continue to payment.</p>

            <div class="countdown-box">
                Complete your payment within
                <strong id="countdown"
                        data-remaining="<?php echo e(max(0, $order->expires_at->timestamp - now()->timestamp)); ?>">--:--</strong>
            </div>

            <div class="summary-list">
                <div class="summary-row">
                    <span>Order code</span>
                    <strong><?php echo e($order->code); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Concert</span>
                    <strong><?php echo e($order->concert_name); ?></strong>
                </div>
                <?php if($concert): ?>
                    <div class="summary-row">
                        <span>Date &amp; time</span>
                        <strong><?php echo e($concert['date']); ?>, <?php echo e($concert['time']); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span>Venue</span>
                        <strong><?php echo e($concert['location']); ?></strong>
                    </div>
                <?php endif; ?>
                <div class="summary-row">
                    <span>Ticket type</span>
                    <strong><?php echo e($order->ticket_type); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Seats</span>
                    <strong><?php echo e(implode(', ', $order->seat_list)); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Price per ticket</span>
                    <strong>Rp<?php echo e(number_format($order->unit_price, 0, ',', '.')); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Quantity</span>
                    <strong><?php echo e($order->quantity); ?></strong>
                </div>
            </div>

            <div class="panel-total">
                <span>Total</span>
                <strong>Rp<?php echo e(number_format($order->total, 0, ',', '.')); ?></strong>
            </div>

            <?php if($error): ?>
                <p class="form-error" style="margin-top: 18px;"><?php echo e($error); ?></p>
            <?php endif; ?>

            <?php if(! $error && $paymentUrl): ?>
                <a href="<?php echo e($paymentUrl); ?>"
                   class="modal-submit"
                   id="payButton"
                   style="display: block; text-align: center; text-decoration: none;">
                    Pay Now
                </a>
            <?php else: ?>
                <button type="button" class="modal-submit" id="payButton" disabled>
                    Pay Now
                </button>
            <?php endif; ?>

            <?php if (! (config('doku.is_production'))): ?>
                <p class="panel-note pay-note">Test mode: no real money is charged.</p>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php if (! ($error)): ?>
    <script src="<?php echo e($dokuJsUrl); ?>"></script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ===== Hitung mundur =====
    const countdown = document.getElementById('countdown');
    const payButton = document.getElementById('payButton');

    let remaining = Number(countdown.dataset.remaining);

    function tick() {
        if (remaining <= 0) {
            countdown.textContent = '00:00';
            payButton.disabled = true;
            setTimeout(() => window.location.reload(), 1500);
            return;
        }

        const m = String(Math.floor(remaining / 60)).padStart(2, '0');
        const s = String(remaining % 60).padStart(2, '0');
        countdown.textContent = m + ':' + s;
        remaining--;
        setTimeout(tick, 1000);
    }

    tick();

    // ===== Redirect langsung ke halaman pembayaran resmi DOKU =====
    <?php if (! ($error)): ?>
    const paymentUrl = <?php echo json_encode($paymentUrl, 15, 512) ?>;

    payButton.addEventListener('click', function () {
        if (paymentUrl) {
            payButton.disabled = true;
            payButton.textContent = 'Redirecting to DOKU...';
            window.location.href = paymentUrl;
        }
    });
    <?php endif; ?>
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/orders/pay.blade.php ENDPATH**/ ?>