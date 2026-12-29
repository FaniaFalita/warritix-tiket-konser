

<?php $__env->startSection('title', 'Edit Konser - WARRITIX'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .concert-form-page {
        max-width: 1000px;
        margin: 45px auto 70px;
        padding: 0 24px;
        color: #fff;
    }

    .concert-form-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #a5a6b5;
        text-decoration: none;
        font-size: 14px;
        transition: .2s;
    }

    .concert-form-back:hover {
        color: #9275ff;
    }

    .concert-form-heading {
        margin: 22px 0 28px;
    }

    .concert-form-heading h1 {
        color: #fff;
        font-size: 30px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .concert-form-heading p {
        color: #a5a6b5;
        margin: 0;
        font-size: 14px;
    }

    .concert-form-card {
        background: #191b2a;
        border: 1px solid #2b2d3e;
        border-radius: 16px;
        padding: 32px;
    }

    .concert-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .concert-form-group {
        min-width: 0;
    }

    .concert-form-group label {
        display: block;
        color: #e8e8f0;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .concert-form-group label span {
        color: #9293a5;
        font-weight: 400;
    }

    .concert-form-control {
        display: block;
        width: 100%;
        min-height: 46px;
        box-sizing: border-box;
        padding: 12px 14px;
        color: #fff;
        background: #10111b;
        border: 1px solid #35374b;
        border-radius: 8px;
        outline: none;
        font-family: inherit;
        font-size: 14px;
        transition: border-color .2s, box-shadow .2s;
    }

    .concert-form-control::placeholder {
        color: #77798d;
    }

    .concert-form-control:focus {
        border-color: #9275ff;
        box-shadow: 0 0 0 3px rgba(146, 117, 255, .13);
    }

    .concert-form-control option {
        background: #191b2a;
        color: #fff;
    }

    textarea.concert-form-control {
        min-height: 125px;
        resize: vertical;
    }

    .concert-form-description {
        margin-top: 22px;
    }

    .poster-section {
        margin-top: 26px;
        padding: 22px;
        background: #141522;
        border: 1px solid #303246;
        border-radius: 12px;
    }

    .poster-section-title {
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .poster-section-subtitle {
        color: #9293a5;
        font-size: 13px;
        margin: 0 0 18px;
    }

    .poster-choice {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .poster-choice-option {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 12px 16px;
        border: 1px solid #3a3c50;
        border-radius: 9px;
        background: #191b2a;
        color: #e8e8f0;
        font-size: 14px;
        cursor: pointer;
    }

    .poster-choice-option:has(input:checked) {
        border-color: #9275ff;
        background: rgba(146, 117, 255, .10);
    }

    .poster-choice-option input {
        accent-color: #9275ff;
    }

    .poster-option-content {
        display: none;
    }

    .poster-option-content.active {
        display: block;
    }

    .poster-current-wrapper,
    .poster-preview-wrapper {
        margin-top: 16px;
    }

    .poster-current,
    .poster-preview {
        width: 220px;
        max-width: 100%;
        max-height: 300px;
        object-fit: contain;
        display: block;
        border-radius: 10px;
        border: 1px solid #35374b;
        background: #10111b;
    }

    .poster-preview-label {
        color: #a5a6b5;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .poster-help {
        color: #9293a5;
        font-size: 12px;
        margin-top: 9px;
    }

    .concert-form-alert {
        background: rgba(255, 113, 149, .10);
        border: 1px solid rgba(255, 113, 149, .35);
        color: #ff9bb3;
        padding: 16px 20px;
        border-radius: 10px;
        margin-bottom: 22px;
        font-size: 14px;
    }

    .concert-form-alert ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .concert-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
        padding-top: 24px;
        border-top: 1px solid #2b2d3e;
    }

    .concert-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-height: 44px;
        padding: 11px 22px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .concert-btn-cancel {
        color: #d0d0dc;
        background: #252738;
        border: 1px solid #3a3c50;
    }

    .concert-btn-cancel:hover {
        background: #303247;
        color: #fff;
    }

    .concert-btn-save {
        color: #fff;
        background: #9275ff;
        border: 1px solid #9275ff;
    }

    .concert-btn-save:hover {
        background: #7857e8;
        border-color: #7857e8;
    }

    @media (max-width: 650px) {
        .concert-form-page {
            margin-top: 28px;
            padding: 0 16px;
        }

        .concert-form-card {
            padding: 22px 18px;
        }

        .concert-form-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .concert-form-heading h1 {
            font-size: 25px;
        }

        .concert-form-actions {
            flex-direction: column-reverse;
        }

        .concert-btn {
            width: 100%;
            box-sizing: border-box;
        }

        .poster-choice {
            flex-direction: column;
        }
    }
</style>

<div class="concert-form-page">

    <a href="<?php echo e(route('admin.concerts.index')); ?>" class="concert-form-back">
        &larr; Kembali ke Kelola Konser
    </a>

    <div class="concert-form-heading">
        <h1>Edit Konser</h1>
        <p>Perbarui informasi konser yang sudah terdaftar di WARRITIX.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="concert-form-alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.concerts.update', $concert)); ?>"
          method="POST"
          enctype="multipart/form-data"
          class="concert-form-card">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="concert-form-grid">

            <div class="concert-form-group">
                <label for="name">Nama Konser</label>
                <input class="concert-form-control" type="text" id="name" name="name"
                       value="<?php echo e(old('name', $concert->name)); ?>" required
                       placeholder="Contoh: Summer Music Festival">
            </div>

            <div class="concert-form-group">
                <label for="artist">Artis / Performer</label>
                <input class="concert-form-control" type="text" id="artist" name="artist"
                       value="<?php echo e(old('artist', $concert->artist)); ?>" required
                       placeholder="Contoh: Various Artists">
            </div>

            <div class="concert-form-group">
                <label for="location">Lokasi</label>
                <input class="concert-form-control" type="text" id="location" name="location"
                       value="<?php echo e(old('location', $concert->location)); ?>" required
                       placeholder="Contoh: Jakarta International Stadium">
            </div>

            <div class="concert-form-group">
                <label for="category">Kategori Musik</label>
                <select class="concert-form-control" id="category" name="category" required>
                    <option value="">-- Pilih Kategori Musik --</option>

                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category); ?>"
                            <?php if(old('category', $concert->category) === $category): echo 'selected'; endif; ?>>
                            <?php echo e($category); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="concert-form-group">
                <label for="date">Tanggal Konser</label>
                <input class="concert-form-control" type="text" id="date" name="date"
                       value="<?php echo e(old('date', $concert->date)); ?>" required
                       placeholder="Contoh: 15 December 2026">
            </div>

            <div class="concert-form-group">
                <label for="time">Waktu Konser</label>
                <input class="concert-form-control" type="text" id="time" name="time"
                       value="<?php echo e(old('time', $concert->time)); ?>" required
                       placeholder="Contoh: 16:00 WIB">
            </div>

            <div class="concert-form-group">
                <label for="price">Harga Mulai (Rp)</label>
                <input class="concert-form-control" type="number" id="price" name="price"
                       value="<?php echo e(old('price', $concert->price)); ?>" min="0" required
                       placeholder="Contoh: 350000">
            </div>

            <div class="concert-form-group">
                <label for="latitude">Latitude Maps <span>(Opsional, untuk Peta Venue)</span></label>
                <input class="concert-form-control" type="number" step="any" id="latitude" name="latitude"
                       value="<?php echo e(old('latitude', $concert->latitude)); ?>"
                       placeholder="Contoh: -6.125556">
            </div>

            <div class="concert-form-group">
                <label for="longitude">Longitude Maps <span>(Opsional, untuk Peta Venue)</span></label>
                <input class="concert-form-control" type="number" step="any" id="longitude" name="longitude"
                       value="<?php echo e(old('longitude', $concert->longitude)); ?>"
                       placeholder="Contoh: 106.860278">
            </div>

        </div> 

        
        <div class="poster-section" style="margin-top: 24px;">
            <h3 class="poster-section-title">Kapasitas Tempat Duduk per Section</h3>
            <p class="poster-section-subtitle">
                Atur jumlah kursi yang tersedia untuk masing-masing kategori tiket pada konser ini.
            </p>

            <div class="concert-form-grid">
                <?php
                    $sections = [
                        'festival' => ['label' => 'Section Festival (Baris I, J, K, L)', 'default' => 40],
                        'silver'   => ['label' => 'Section Silver (Baris F, G, H)', 'default' => 30],
                        'gold'     => ['label' => 'Section Gold (Baris C, D, E)', 'default' => 30],
                        'vip'      => ['label' => 'Section VIP (Baris A, B)', 'default' => 20],
                    ];

                    $savedSeats = is_array($concert->section_seats)
                        ? $concert->section_seats
                        : json_decode($concert->section_seats ?? '{}', true);
                ?>

                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="concert-form-group">
                        <label for="section_seats_<?php echo e($key); ?>"><?php echo e($info['label']); ?></label>
                        <input
                            class="concert-form-control"
                            type="number"
                            min="1"
                            id="section_seats_<?php echo e($key); ?>"
                            name="section_seats[<?php echo e($key); ?>]"
                            value="<?php echo e(old('section_seats.' . $key, $savedSeats[$key] ?? $info['default'])); ?>"
                        >
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="poster-section">
            <h3 class="poster-section-title">Poster Konser</h3>
            <p class="poster-section-subtitle">
                Pilih poster bawaan WARRITIX atau unggah gambar poster sendiri.
            </p>

            <?php
                $currentPosterSource = old(
                    'poster_source',
                    $concert->image_path ? 'upload' : 'default'
                );
            ?>

            <div class="poster-choice">
                <label class="poster-choice-option">
                    <input type="radio" name="poster_source" value="default"
                        <?php if($currentPosterSource === 'default'): echo 'checked'; endif; ?>>
                    Poster Bawaan
                </label>

                <label class="poster-choice-option">
                    <input type="radio" name="poster_source" value="upload"
                        <?php if($currentPosterSource === 'upload'): echo 'checked'; endif; ?>>
                    Upload Poster Sendiri
                </label>
            </div>

            <div id="defaultPosterSection" class="poster-option-content">
                <div class="concert-form-group">
                    <label for="poster">Pilihan Poster</label>
                    <select class="concert-form-control" id="poster" name="poster">
                        <option value="">-- Pilih Poster --</option>
                        <option value="poster-one" <?php if(old('poster', $concert->poster) == 'poster-one'): echo 'selected'; endif; ?>>Poster 1</option>
                        <option value="poster-two" <?php if(old('poster', $concert->poster) == 'poster-two'): echo 'selected'; endif; ?>>Poster 2</option>
                        <option value="poster-three" <?php if(old('poster', $concert->poster) == 'poster-three'): echo 'selected'; endif; ?>>Poster 3</option>
                    </select>
                </div>
            </div>

            <div id="uploadPosterSection" class="poster-option-content">
                <?php if($concert->image_path): ?>
                    <div class="poster-current-wrapper">
                        <p class="poster-preview-label">Poster yang sedang digunakan:</p>
                        <img
                            src="<?php echo e(asset('storage/' . $concert->image_path)); ?>"
                            alt="Poster <?php echo e($concert->name); ?>"
                            class="poster-current"
                        >
                    </div>
                <?php endif; ?>

                <div class="concert-form-group" style="margin-top: 18px;">
                    <label for="poster_image">
                        Ganti Poster
                        <span>(Opsional jika poster lama ingin dipertahankan)</span>
                    </label>

                    <input
                        class="concert-form-control"
                        type="file"
                        id="poster_image"
                        name="poster_image"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <p class="poster-help">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal ukuran file 5 MB.
                        Kosongkan jika ingin tetap menggunakan poster yang sekarang.
                    </p>
                </div>

                <div id="posterPreviewWrapper" class="poster-preview-wrapper" style="display: none;">
                    <p class="poster-preview-label">Preview Poster Baru:</p>
                    <img id="posterPreview" class="poster-preview" src="" alt="Preview poster baru">
                </div>
            </div>
        </div>

        <div class="concert-form-grid" style="margin-top: 22px;">
            <div class="concert-form-group">
                <label for="tag">Label / Tag <span>(Opsional)</span></label>
                <input class="concert-form-control" type="text" id="tag" name="tag"
                       value="<?php echo e(old('tag', $concert->tag)); ?>"
                       placeholder="Contoh: POPULAR">
            </div>

            <div class="concert-form-group">
                <label for="poster_text">Teks pada Poster <span>(Opsional)</span></label>
                <input class="concert-form-control" type="text" id="poster_text" name="poster_text"
                       value="<?php echo e(old('poster_text', $concert->poster_text)); ?>"
                       placeholder="Contoh: MUSIC FESTIVAL">
            </div>
        </div>

        <div class="concert-form-group concert-form-description">
            <label for="description">Deskripsi Konser <span>(Opsional)</span></label>
            <textarea class="concert-form-control" id="description" name="description"
                      rows="5"
                      placeholder="Tuliskan deskripsi konser..."><?php echo e(old('description', $concert->description)); ?></textarea>
        </div>

        <div class="concert-form-actions">
            <a href="<?php echo e(route('admin.concerts.index')); ?>" class="concert-btn concert-btn-cancel">
                Batal
            </a>

            <button type="submit" class="concert-btn concert-btn-save">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const posterSourceInputs = document.querySelectorAll('input[name="poster_source"]');

    const defaultSection = document.getElementById('defaultPosterSection');
    const uploadSection = document.getElementById('uploadPosterSection');

    const posterSelect = document.getElementById('poster');
    const posterFile = document.getElementById('poster_image');

    const previewWrapper = document.getElementById('posterPreviewWrapper');
    const previewImage = document.getElementById('posterPreview');

    function updatePosterSource() {
        const selected = document.querySelector('input[name="poster_source"]:checked');
        const source = selected ? selected.value : 'default';

        defaultSection.classList.toggle('active', source === 'default');
        uploadSection.classList.toggle('active', source === 'upload');

        posterSelect.required = source === 'default';
        posterFile.required = false;
    }

    posterSourceInputs.forEach(function (input) {
        input.addEventListener('change', updatePosterSource);
    });

    posterFile.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) {
            previewWrapper.style.display = 'none';
            previewImage.src = '';
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
            posterFile.value = '';
            previewWrapper.style.display = 'none';
            previewImage.src = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 5 MB.');
            posterFile.value = '';
            previewWrapper.style.display = 'none';
            previewImage.src = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            previewImage.src = e.target.result;
            previewWrapper.style.display = 'block';
        };
        
        reader.readAsDataURL(file);
    });
    
    updatePosterSource();
});

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/admin/concerts/edit.blade.php ENDPATH**/ ?>