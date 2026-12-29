


<?php $__env->startSection('content'); ?>

<style>
    .eticket-page {
        min-height: 100vh;
        background: #0F101C;
        color: #F9FAFB;
        padding: 55px 20px 80px;
        box-sizing: border-box;
    }

    .eticket-page * {
        box-sizing: border-box;
    }

    .eticket-wrapper {
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
    }

    .eticket-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .eticket-brand {
        color: #7868FF;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 3px;
        margin-bottom: 10px;
    }

    .eticket-heading h1 {
        color: #FFFFFF;
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .eticket-heading p {
        color: #A1A1B5;
        font-size: 14px;
        margin: 0;
    }

    .eticket-card {
        background: #191A2A;
        border: 1px solid #353650;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
    }

    .eticket-header {
        background: linear-gradient(135deg, #6557E8, #40358F);
        padding: 28px 30px;
        text-align: center;
    }

    .eticket-header h2 {
        color: #FFFFFF;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: 2px;
        margin: 0;
    }

    .eticket-header p {
        color: #E5E1FF;
        font-size: 12px;
        letter-spacing: 1px;
        margin: 7px 0 0;
    }

    .eticket-body {
        padding: 35px;
    }

    .eticket-event {
        text-align: center;
        margin-bottom: 30px;
    }

    .eticket-status {
        display: inline-block;
        color: #4ADE80;
        background: rgba(34, 197, 94, 0.12);
        border: 1px solid rgba(34, 197, 94, 0.3);
        border-radius: 30px;
        padding: 7px 18px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 17px;
    }

    .eticket-event h3 {
        color: #FFFFFF;
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 8px;
        overflow-wrap: anywhere;
    }

    .eticket-event p {
        color: #A99EFF;
        font-size: 15px;
        font-weight: 600;
        margin: 0;
    }

    .eticket-divider {
        border: 0;
        border-top: 1px dashed #484962;
        margin: 25px 0;
    }

    .eticket-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }

    .eticket-detail-label {
        color: #85869D;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .eticket-detail-value {
        color: #FFFFFF;
        font-size: 15px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .eticket-code {
        color: #A99EFF;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .eticket-qr-section {
        text-align: center;
        padding: 15px 0 5px;
    }

    .eticket-qr-section h4 {
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 20px;
    }

    .eticket-qr-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: fit-content;
        min-width: 240px;
        min-height: 240px;
        margin: 0 auto 18px;
        padding: 15px;
        background: #FFFFFF;
        border-radius: 14px;
    }

    .eticket-qr-box img,
    .eticket-qr-box canvas {
        display: block;
        max-width: 100%;
        height: auto;
    }

    .eticket-qr-section p {
        color: #A1A1B5;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .eticket-footer {
        background: #141523;
        border-top: 1px solid #303149;
        padding: 24px 30px;
        text-align: center;
    }

    .eticket-footer-label {
        color: #85869D;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .eticket-footer-code {
        color: #FFFFFF;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: 1px;
        overflow-wrap: anywhere;
    }

    .eticket-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .eticket-button {
        display: inline-block;
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .eticket-button-primary {
        background: #6557E8;
        color: #FFFFFF;
        border: 1px solid #6557E8;
    }

    .eticket-button-primary:hover {
        background: #5142D0;
        color: #FFFFFF;
    }

    .eticket-button-secondary {
        background: transparent;
        color: #C4B5FD;
        border: 1px solid #7868FF;
    }

    .eticket-button-secondary:hover {
        background: #282342;
        color: #FFFFFF;
    }

    @media (max-width: 600px) {
        .eticket-page {
            padding: 35px 15px 55px;
        }

        .eticket-heading h1 {
            font-size: 23px;
        }

        .eticket-header {
            padding: 23px 15px;
        }

        .eticket-body {
            padding: 25px 20px;
        }

        .eticket-event h3 {
            font-size: 22px;
        }

        .eticket-details {
            gap: 20px 12px;
        }

        .eticket-detail-value {
            font-size: 13px;
        }

        .eticket-footer {
            padding: 22px 15px;
        }

        .eticket-footer-code {
            font-size: 14px;
        }

        .eticket-qr-box {
            min-width: 220px;
            min-height: 220px;
        }

        .eticket-actions {
            flex-direction: column;
        }

        .eticket-button {
            text-align: center;
            width: 100%;
        }
    }

    @media print {
        body {
            background: #FFFFFF !important;
        }

        .eticket-page {
            background: #FFFFFF !important;
            color: #111111 !important;
            padding: 0;
            min-height: auto;
        }

        .eticket-heading,
        .eticket-actions {
            display: none !important;
        }

        .eticket-card {
            box-shadow: none;
            border: 1px solid #CCCCCC;
        }

        .eticket-header {
            background: #40358F !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .eticket-status {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .eticket-footer {
            background: #F5F5F5 !important;
        }
    }
</style>

<div class="eticket-page">

    <div class="eticket-wrapper">

        <div class="eticket-heading">
            <div class="eticket-brand">WARRITIX</div>
            <h1>Your E-Ticket</h1>
            <p>Your concert ticket is ready. Enjoy the show!</p>
        </div>

        <div class="eticket-card">

            <div class="eticket-header">
                <h2>WARRITIX</h2>
                <p>OFFICIAL CONCERT E-TICKET</p>
            </div>

            <div class="eticket-body">

                <div class="eticket-event">

                    <span class="eticket-status">
                        <?php echo e(strtoupper($ticket->status)); ?>

                    </span>

                    <h3><?php echo e($ticket->concert_name); ?></h3>

                    <p><?php echo e($ticket->ticket_type); ?></p>

                </div>

                <hr class="eticket-divider">

                <div class="eticket-details">

                    <div>
                        <div class="eticket-detail-label">
                            Ticket Code
                        </div>
                        <div class="eticket-detail-value eticket-code">
                            <?php echo e($ticket->ticket_code); ?>

                        </div>
                    </div>

                    <div>
                        <div class="eticket-detail-label">
                            Seat Number
                        </div>
                        <div class="eticket-detail-value">
                            <?php echo e($ticket->seat ?? 'Free Seating'); ?>

                        </div>
                    </div>

                    <div>
                        <div class="eticket-detail-label">
                            Ticket Type
                        </div>
                        <div class="eticket-detail-value">
                            <?php echo e($ticket->ticket_type); ?>

                        </div>
                    </div>

                    <div>
                        <div class="eticket-detail-label">
                            Ticket Status
                        </div>
                        <div class="eticket-detail-value">
                            <?php echo e(ucfirst($ticket->status)); ?>

                        </div>
                    </div>

                </div>

                <hr class="eticket-divider">

                <div class="eticket-qr-section">

                    <h4>YOUR TICKET QR CODE</h4>

                    <div class="eticket-qr-box">
                        <div id="qrcode"></div>
                    </div>

                    <p>
                        Present this QR Code at the entrance
                        for ticket verification.
                    </p>

                </div>

            </div>

            <div class="eticket-footer">

                <div class="eticket-footer-label">
                    TICKET IDENTIFICATION
                </div>

                <div class="eticket-footer-code">
                    <?php echo e($ticket->ticket_code); ?>

                </div>

            </div>

        </div>

        <div class="eticket-actions">

            <a href="<?php echo e(route('orders.index')); ?>"
               class="eticket-button eticket-button-secondary">
                ← Back to My Tickets
            </a>

            <button onclick="window.print()"
                    class="eticket-button eticket-button-primary">
                Print E-Ticket
            </button>

        </div>

    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const qrContainer = document.getElementById('qrcode');

        if (qrContainer && typeof QRCode !== 'undefined') {
            new QRCode(qrContainer, {
                text: <?php echo json_encode($ticket->ticket_code, 15, 512) ?>,
                width: 210,
                height: 210,
                correctLevel: QRCode.CorrectLevel.H
            });
        }

    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/tickets/show.blade.php ENDPATH**/ ?>