

<?php $__env->startSection('title', 'Payment Result - ' . $order->concert_name); ?>

<?php $__env->startSection('content'); ?>

<div class="page-wrap">

    <div class="checkout-box">

        <div class="detail-card result-box">

            
            <?php if($order->isPaid()): ?>

                <div class="status-icon success">✓</div>
                <h1 class="detail-title">Payment Successful!</h1>
                <p class="detail-desc">
                    Thank you! Your payment has been received and your tickets are confirmed.
                </p>

                <span class="booking-code"><?php echo e($order->code); ?></span>

            
            <?php elseif($order->isPending()): ?>

                <div class="status-icon waiting">...</div>
                <h1 class="detail-title">Waiting for Payment</h1>
                <p class="detail-desc">
                    We haven't received your payment yet. If you already paid, please wait a moment—this page will update automatically.
                </p>

                <span class="booking-code"><?php echo e($order->code); ?></span>

            
            <?php else: ?>

                <div class="status-icon failed">✕</div>
                <h1 class="detail-title">
                    <?php echo e($order->status === 'expired' ? 'Payment Expired' : 'Payment Failed'); ?>

                </h1>
                <p class="detail-desc">
                    <?php echo e($order->status === 'expired'
                        ? 'The payment time limit has passed and your seats were released.'
                        : 'Your payment could not be completed and your seats were released.'); ?>

                    Please choose your seats again.
                </p>

            <?php endif; ?>


            <div class="summary-list">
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
                    <span>Quantity</span>
                    <strong><?php echo e($order->quantity); ?></strong>
                </div>
                <?php if($order->isPaid()): ?>
                    <div class="summary-row">
                        <span>Payment method</span>
                        <strong><?php echo e($order->payment_type ? strtoupper(str_replace('_', ' ', $order->payment_type)) : '-'); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span>Paid at</span>
                        <strong><?php echo e($order->paid_at?->timezone(config('app.timezone'))->format('d M Y, H:i')); ?></strong>
                    </div>
                <?php endif; ?>
            </div>

            <div class="panel-total">
                <span><?php echo e($order->isPaid() ? 'Total paid' : 'Total'); ?></span>
                <strong>Rp<?php echo e(number_format($order->total, 0, ',', '.')); ?></strong>
            </div>


            <div class="result-actions">
                <?php if($order->isPaid()): ?>

                    <a href="<?php echo e(url('/')); ?>" class="modal-submit">Back to Home</a>

                <?php elseif($order->isPending()): ?>

                    <a href="<?php echo e(route('orders.finish', $order)); ?>" class="modal-submit btn-outline">Check Status</a>
                    <a href="<?php echo e(route('orders.pay', $order)); ?>" class="modal-submit">Continue Payment</a>

                <?php else: ?>

                    <a href="<?php echo e(url('/')); ?>" class="modal-submit btn-outline">Back to Home</a>
                    <a href="<?php echo e(route('concerts.show', $order->concert_slug)); ?>" class="modal-submit">Choose Seats Again</a>

                <?php endif; ?>
            </div>

        </div>

    </div>
</div>

<?php if($order->isPending()): ?>
<script>
    // Otomatis refresh setiap 4 detik selama status masih pending
    setTimeout(function () {
        window.location.reload();
    }, 4000);
</script>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/orders/finish.blade.php ENDPATH**/ ?>