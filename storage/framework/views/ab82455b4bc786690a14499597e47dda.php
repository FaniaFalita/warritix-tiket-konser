

<?php $__env->startSection('title', 'Kelola Konser - WARRITIX'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .admin-concert-page {
        background: #10111b;
        min-height: 75vh;
        padding: 55px 8% 80px;
        color: #fff;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 35px;
    }

    .admin-eyebrow {
        color: #9275ff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .admin-header h1 {
        font-size: 32px;
        font-weight: 800;
        margin: 10px 0;
        color: #fff;
    }

    .admin-header p {
        color: #a5a6b5;
        font-size: 14px;
    }

    .admin-add-btn {
        display: inline-block;
        background: #9275ff;
        color: #fff;
        padding: 13px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        transition: .3s;
        white-space: nowrap;
    }

    .admin-add-btn:hover {
        background: #7857e8;
        color: #fff;
        transform: translateY(-2px);
    }

    .admin-success {
        background: #2ecc711a;
        border: 1px solid #2ecc7155;
        color: #6fe09a;
        padding: 15px 18px;
        border-radius: 9px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .admin-table-card {
        background: #191b2a;
        border: 1px solid #2b2d3e;
        border-radius: 13px;
        overflow: hidden;
    }

    .admin-table-heading {
        padding: 22px 24px;
        border-bottom: 1px solid #2b2d3e;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .admin-table-heading h2 {
        color: #fff;
        font-size: 17px;
        font-weight: 700;
    }

    .admin-table-heading span {
        color: #a5a6b5;
        font-size: 12px;
    }

    .admin-table-scroll {
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .admin-table th {
        background: #202232;
        color: #a5a6b5;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: left;
        padding: 17px 20px;
        font-weight: 700;
    }

    .admin-table td {
        padding: 18px 20px;
        border-top: 1px solid #2b2d3e;
        color: #d8d8e4;
        font-size: 13px;
        vertical-align: middle;
    }

    .admin-table tbody tr {
        transition: .2s;
    }

    .admin-table tbody tr:hover {
        background: #202232;
    }

    .concert-poster {
        width: 65px;
        height: 85px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #ffffff22;
        display: block;
    }

    .poster-uploaded-label,
    .poster-default-label {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .poster-uploaded-label {
        background: #2ecc711a;
        border: 1px solid #2ecc7144;
        color: #6fe09a;
    }

    .poster-default-label {
        background: #9275ff22;
        border: 1px solid #9275ff44;
        color: #c0b3ff;
    }

    .concert-name {
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .concert-artist {
        color: #a5a6b5;
        font-size: 12px;
    }

    .concert-category {
        display: inline-block;
        background: #9275ff22;
        border: 1px solid #9275ff44;
        color: #c0b3ff;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
    }

    .concert-price {
        color: #c0b3ff;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-active,
    .status-inactive {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-active {
        background: #2ecc711a;
        border: 1px solid #2ecc7144;
        color: #6fe09a;
    }

    .status-inactive {
        background: #ffffff0d;
        border: 1px solid #ffffff22;
        color: #a5a6b5;
    }

    .admin-action-edit {
        color: #b6a5ff;
        margin-right: 13px;
        font-weight: 600;
        font-size: 12px;
    }

    .admin-action-edit:hover {
        color: #fff;
    }

    .admin-action-delete {
        color: #ff7195;
        background: transparent;
        border: none;
        cursor: pointer;
        font: inherit;
        font-size: 12px;
        font-weight: 600;
    }

    .admin-action-delete:hover {
        color: #ff9db5;
    }

    .admin-action-activate {
        color: #6fe09a;
        background: transparent;
        border: none;
        cursor: pointer;
        font: inherit;
        font-size: 12px;
        font-weight: 600;
    }

    .admin-action-activate:hover {
        color: #a0ffc0;
    }

    .admin-empty {
        text-align: center;
        padding: 45px 20px !important;
        color: #a5a6b5 !important;
    }

    .admin-pagination {
        margin-top: 25px;
    }

    .admin-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        color: #a5a6b5;
    }

    .admin-pagination nav span,
    .admin-pagination nav a {
        color: #c0b3ff;
    }

    .admin-pagination nav a:hover {
        color: #fff;
    }

    @media (max-width: 768px) {
        .admin-concert-page {
            padding: 35px 5% 60px;
        }

        .admin-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .admin-header h1 {
            font-size: 26px;
        }

        .admin-table-heading {
            padding: 18px;
        }
    }
</style>

<div class="admin-concert-page">

    <div class="admin-header">
        <div>
            <span class="admin-eyebrow">WARRITIX ADMIN PANEL</span>

            <h1>Kelola Konser</h1>

            <p>
                Manage your concerts and keep your events up to date.
            </p>
        </div>

        <a href="<?php echo e(route('admin.concerts.create')); ?>" class="admin-add-btn">
            + Tambah Konser
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="admin-success">
            ✓ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="admin-table-card">

        <div class="admin-table-heading">
            <h2>Daftar Konser</h2>

            <span>
                <?php echo e($concerts->total()); ?> konser terdaftar
            </span>
        </div>

        <div class="admin-table-scroll">
            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Poster</th>
                        <th>Konser</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Harga Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $concerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $concert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <?php if($concert->image_path): ?>
                                    <img
                                        src="<?php echo e(asset('storage/' . $concert->image_path)); ?>"
                                        alt="Poster <?php echo e($concert->name); ?>"
                                        class="concert-poster"
                                    >

                                    <span class="poster-uploaded-label">
                                        Poster Upload
                                    </span>
                                <?php else: ?>
                                    <span class="poster-default-label">
                                        <?php echo e($concert->poster ?? 'Poster bawaan'); ?>

                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="concert-name">
                                    <?php echo e($concert->name); ?>

                                </div>

                                <div class="concert-artist">
                                    <?php echo e($concert->artist); ?>

                                </div>
                            </td>

                            <td>
                                <?php echo e($concert->date); ?>

                            </td>

                            <td>
                                <span class="concert-category">
                                    <?php echo e($concert->category); ?>

                                </span>
                            </td>

                            <td>
                                <span class="concert-price">
                                    Rp<?php echo e(number_format($concert->price, 0, ',', '.')); ?>

                                </span>
                            </td>

                            <td>
                                <?php if($concert->is_active): ?>
                                    <span class="status-active">
                                        ● Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="status-inactive">
                                        ● Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td style="white-space: nowrap;">
                                <a
                                    href="<?php echo e(route('admin.concerts.edit', $concert)); ?>"
                                    class="admin-action-edit"
                                >
                                    Edit
                                </a>

                                <?php if($concert->is_active): ?>

                                    <form
                                        action="<?php echo e(route('admin.concerts.destroy', $concert)); ?>"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Yakin ingin menonaktifkan konser ini?')"
                                    >
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button type="submit" class="admin-action-delete">
                                            Nonaktifkan
                                        </button>
                                    </form>

                                <?php else: ?>

                                    <form
                                        action="<?php echo e(route('admin.concerts.activate', $concert)); ?>"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Aktifkan kembali konser ini?')"
                                    >
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>

                                        <button type="submit" class="admin-action-activate">
                                            Aktifkan Kembali
                                        </button>
                                    </form>

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="admin-empty">
                                Belum ada data konser.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>

    <div class="admin-pagination">
        <?php echo e($concerts->links()); ?>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/admin/concerts/index.blade.php ENDPATH**/ ?>