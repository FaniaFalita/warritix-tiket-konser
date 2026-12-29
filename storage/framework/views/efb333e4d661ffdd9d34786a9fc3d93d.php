


<?php $__env->startSection('content'); ?>

<style>
    .tickets-page {
        background: #0F101C;
        min-height: 100vh;
        padding: 45px 0 70px;
        color: #F9FAFB;
    }

    .tickets-container {
        width: 92%;
        max-width: 1250px;
        margin: 0 auto;
    }

    .tickets-heading {
        margin-bottom: 32px;
    }

    .tickets-brand {
        color: #7868FF;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .tickets-heading h1 {
        color: #FFFFFF;
        font-size: 32px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .tickets-heading p {
        color: #A1A1B5;
        font-size: 15px;
        margin: 0;
    }

    .tickets-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .ticket-card {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 240px;
        gap: 30px;
        align-items: center;
        background: #191A2A;
        border: 1px solid #303149;
        border-radius: 16px;
        padding: 26px 30px;
        transition: border-color 0.2s, transform 0.2s;
    }

    .ticket-card:hover {
        border-color: #7868FF;
        transform: translateY(-2px);
    }

    .ticket-order-info {
        min-width: 0;
    }

    .ticket-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 13px;
    }

    .ticket-code {
        color: #A1A1B5;
        font-size: 13px;
    }

    .ticket-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .status-paid {
        color: #4ADE80;
        background: rgba(34, 197, 94, 0.12);
        border-color: rgba(34, 197, 94, 0.25);
    }

    .status-pending {
        color: #FACC15;
        background: rgba(234, 179, 8, 0.12);
        border-color: rgba(234, 179, 8, 0.25);
    }

    .status-expired {
        color: #A1A1AA;
        background: rgba(161, 161, 170, 0.12);
        border-color: rgba(161, 161, 170, 0.25);
    }

    .status-failed {
        color: #F87171;
        background: rgba(239, 68, 68, 0.12);
        border-color: rgba(239, 68, 68, 0.25);
    }

    .status-default {
        color: #C4B5FD;
        background: rgba(139, 92, 246, 0.12);
        border-color: rgba(139, 92, 246, 0.25);
    }

    .ticket-concert-name {
        color: #FFFFFF;
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 20px;
        overflow-wrap: anywhere;
    }

    .ticket-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px 24px;
    }

    .ticket-detail-label {
        color: #85869D;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .ticket-detail-value {
        color: #E5E7EB;
        font-size: 14px;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .ticket-payment {
        border-left: 1px solid #303149;
        padding-left: 28px;
        min-height: 125px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .payment-label {
        color: #85869D;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .payment-total {
        color: #FFFFFF;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .payment-success {
        color: #4ADE80;
        font-size: 13px;
        font-weight: 600;
    }

    .payment-expired {
        color: #A1A1AA;
        font-size: 13px;
        font-weight: 600;
    }

    .payment-failed {
        color: #F87171;
        font-size: 13px;
        font-weight: 600;
    }

    .payment-button {
        display: inline-block;
        width: fit-content;
        background: #6557E8;
        color: #FFFFFF;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s;
    }

    .payment-button:hover {
        background: #5142D0;
    }

    /* Tombol View E-Ticket */
    .ticket-button {
        display: inline-block;
        width: fit-content;
        background: transparent;
        color: #A99EFF;
        border: 1px solid #7868FF;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-top: 12px;
        transition: all 0.2s;
    }

    .ticket-button:hover {
        background: #6557E8;
        color: #FFFFFF;
    }

    .tickets-empty {
        background: #191A2A;
        border: 1px solid #303149;
        border-radius: 16px;
        padding: 55px 25px;
        text-align: center;
    }

    .tickets-empty h2 {
        color: #FFFFFF;
        font-size: 21px;
        font-weight: 700;
        margin: 15px 0 8px;
    }

    .tickets-empty p {
        color: #A1A1B5;
        font-size: 14px;
    }

    .tickets-empty a {
        display: inline-block;
        margin-top: 20px;
        padding: 11px 22px;
        background: #6557E8;
        color: white;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
    }

    @media (max-width: 700px) {
        .tickets-page {
            padding: 30px 0 50px;
        }

        .tickets-container {
            width: 90%;
        }

        .tickets-heading h1 {
            font-size: 27px;
        }

        .ticket-card {
            grid-template-columns: 1fr;
            gap: 22px;
            padding: 22px 20px;
        }

        .ticket-concert-name {
            font-size: 19px;
        }

        .ticket-payment {
            border-left: none;
            border-top: 1px solid #303149;
            padding-left: 0;
            padding-top: 20px;
            min-height: auto;
        }

        .ticket-details {
            grid-template-columns: 1fr 1fr;
            gap: 15px 12px;
        }
    }

    @media (max-width: 380px) {
        .ticket-details {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="tickets-page">
    <div class="tickets-container">

        <div class="tickets-heading">
            <div class="tickets-brand">WARRITIX</div>
            <h1>My Tickets</h1>
            <p>Manage and view all your concert ticket orders.</p>
        </div>

        <?php if($orders->isEmpty()): ?>

            <div class="tickets-empty">
                <div style="font-size: 45px;">🎫</div>
                <h2>No tickets yet</h2>
                <p>You haven't made any concert bookings.</p>

                <a href="<?php echo e(route('home')); ?>">
                    Explore Concerts
                </a>
            </div>

        <?php else: ?>

            <div class="tickets-list">

                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $status = strtolower($order->status);

                        $statusClass = match($status) {
                            'paid' => 'status-paid',
                            'pending' => 'status-pending',
                            'expired' => 'status-expired',
                            'failed' => 'status-failed',
                            default => 'status-default',
                        };
                    ?>

                    <div class="ticket-card">

                        <div class="ticket-order-info">

                            <div class="ticket-meta">
                                <span class="ticket-code">
                                    Order #<?php echo e($order->code); ?>

                                </span>

                                <span class="ticket-status <?php echo e($statusClass); ?>">
                                    <?php echo e(ucfirst($status)); ?>

                                </span>
                            </div>

                            <h2 class="ticket-concert-name">
                                <?php echo e($order->concert_name); ?>

                            </h2>

                            <div class="ticket-details">

                                <div>
                                    <div class="ticket-detail-label">
                                        Ticket Type
                                    </div>
                                    <div class="ticket-detail-value">
                                        <?php echo e($order->ticket_type); ?>

                                    </div>
                                </div>

                                <div>
                                    <div class="ticket-detail-label">
                                        Quantity
                                    </div>
                                    <div class="ticket-detail-value">
                                        <?php echo e($order->quantity); ?> ticket(s)
                                    </div>
                                </div>

                                <div>
                                    <div class="ticket-detail-label">
                                        Order Date
                                    </div>
                                    <div class="ticket-detail-value">
                                        <?php echo e($order->created_at->format('d M Y, H:i')); ?>

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="ticket-payment">

                            <div class="payment-label">
                                Total Payment
                            </div>

                            <div class="payment-total">
                                Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                            </div>

                            <?php if($status === 'pending'): ?>

                                <a href="<?php echo e(route('orders.pay', $order)); ?>"
                                   class="payment-button">
                                    Continue Payment
                                </a>

                            <?php elseif($status === 'paid'): ?>

                                <div class="payment-success">
                                    ✓ Payment Successful
                                </div>

                                <?php if($order->tickets->isNotEmpty()): ?>
                                    <a href="<?php echo e(route('tickets.show', $order->tickets->first()->id)); ?>"
                                       class="ticket-button">
                                        View E-Ticket →
                                    </a>
                                <?php endif; ?>

                            <?php elseif($status === 'expired'): ?>

                                <div class="payment-expired">
                                    Order Expired
                                </div>

                            <?php elseif($status === 'failed'): ?>

                                <div class="payment-failed">
                                    Payment Failed
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/orders/index.blade.php ENDPATH**/ ?>