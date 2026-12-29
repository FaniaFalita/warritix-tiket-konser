

<!-- =========================
     LOGIN MODAL
========================= -->
<div class="modal" id="loginModal"
     role="dialog" aria-modal="true"
     aria-labelledby="loginTitle">

    <div class="modal-content">

        <button type="button" class="close-modal"
                data-close="loginModal"
                aria-label="Close login">&times;</button>

        <h2 id="loginTitle">Welcome Back!</h2>

        <p>Login to your WARRITIX account.</p>

        <?php if(old('auth_form') === 'login' && $errors->any()): ?>
            <p class="form-error"><?php echo e($errors->first()); ?></p>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="auth_form" value="login">

            <label for="loginEmail">Email</label>
            <input type="email" id="loginEmail" name="email"
                   value="<?php echo e(old('auth_form') === 'login' ? old('email') : ''); ?>"
                   placeholder="Your email" required>

            <label for="loginPassword">Password</label>
            <div style="position: relative; width: 100%;">
                <input type="password" id="loginPassword" name="password" placeholder="Your password" required style="padding-right: 40px;">
                <span class="toggle-password" onclick="togglePasswordVisibility('loginPassword', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #a5a6b5;">👁️</span>
            </div>

            <button type="submit" class="modal-submit">
                Login
            </button>

        </form>

        <p class="modal-switch">
            Don't have an account?
            <a href="#" data-switch="registerModal"
               data-current="loginModal">Sign Up</a>
        </p>

    </div>
</div>


<!-- =========================
     REGISTER MODAL
========================= -->
<div class="modal" id="registerModal"
     role="dialog" aria-modal="true"
     aria-labelledby="registerTitle">

    <div class="modal-content">

        <button type="button" class="close-modal"
                data-close="registerModal"
                aria-label="Close registration">&times;</button>

        <h2 id="registerTitle">Create Account</h2>

        <p>Join WARRITIX and discover amazing concerts.</p>

        <?php if(old('auth_form') === 'register' && $errors->any()): ?>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p class="form-error"><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <form id="registerForm" method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="auth_form" value="register">

            <label for="registerName">Full Name</label>
            <input type="text" id="registerName" name="name"
                   value="<?php echo e(old('auth_form') === 'register' ? old('name') : ''); ?>"
                   placeholder="Your full name"
                   minlength="2" required>

            <label for="registerEmail">Email</label>
            <input type="email" id="registerEmail" name="email"
                   value="<?php echo e(old('auth_form') === 'register' ? old('email') : ''); ?>"
                   placeholder="Your email" required>

            <label for="registerPassword">Password</label>
            <div style="position: relative; width: 100%;">
                <input type="password" id="registerPassword" name="password" placeholder="Minimum 8 characters" minlength="8" required style="padding-right: 40px;">
                <span class="toggle-password" onclick="togglePasswordVisibility('registerPassword', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #a5a6b5;">👁️</span>
            </div>

            <label for="registerPasswordConfirm">Confirm Password</label>
            <input type="password" id="registerPasswordConfirm" name="password_confirmation"
                   placeholder="Repeat your password" minlength="8" required>

            <button type="submit" class="modal-submit">
                Create Account
            </button>

        </form>

        <p class="modal-switch">
            Already have an account?
            <a href="#" data-switch="loginModal"
               data-current="registerModal">Login</a>
        </p>

    </div>
</div>


<script>
(function () {

    function openModal(id) {
        document.querySelectorAll('.modal').forEach(function (modal) {
            modal.classList.remove('active');
        });

        var modal = document.getElementById(id);

        if (modal) {
            modal.classList.add('active');

            var input = modal.querySelector('input:not([type="hidden"])');

            if (input) {
                setTimeout(function () { input.focus(); }, 100);
            }
        }
    }

    function closeModal(id) {
        var modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('active');
        }
    }

    window.openModal = openModal;
    window.closeModal = closeModal;

    window.togglePasswordVisibility = function (inputId, iconElement) {
        var passwordInput = document.getElementById(inputId);

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            iconElement.textContent = '🙈';
        } else {
            passwordInput.type = 'password';
            iconElement.textContent = '👁️';
        }
    };

    document.addEventListener('DOMContentLoaded', function () {

        // Tombol pembuka modal (navbar)
        document.querySelectorAll('[data-open-modal]').forEach(function (button) {
            button.addEventListener('click', function () {
                openModal(this.dataset.openModal);
            });
        });

        // Tombol tutup
        document.querySelectorAll('[data-close]').forEach(function (button) {
            button.addEventListener('click', function () {
                closeModal(this.dataset.close);
            });
        });

        // Klik di luar kotak modal
        document.querySelectorAll('.modal').forEach(function (modal) {
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal(modal.id);
                }
            });
        });

        // Tombol Escape
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(function (modal) {
                    modal.classList.remove('active');
                });
            }
        });

        // Pindah antara login dan register
        document.querySelectorAll('[data-switch]').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                closeModal(this.dataset.current);
                openModal(this.dataset.switch);
            });
        });

        // Buka otomatis: ada error dari form, atau diarahkan dari halaman yang butuh login
        var failedForm = <?php echo json_encode(old('auth_form'), 15, 512) ?>;
        var params = new URLSearchParams(window.location.search);

        if (failedForm === 'login' || params.get('login')) {
            openModal('loginModal');
        } else if (failedForm === 'register') {
            openModal('registerModal');
        }
    });

})();
</script><?php /**PATH /home/kelom989/public_html/kelompok6/warritix-tiket-konser/resources/views/profile/partials/auth-modals.blade.php ENDPATH**/ ?>