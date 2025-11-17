<?php $this->load->view("sidebar") ?>

<div style="height: 80px;">
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>MASTER INPUT USER</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="iconly-Home icli svg-color"></i></a>
                    </li>
                    <li class="breadcrumb-item"><a href="<?= base_url('auth/user') ?>">user</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('auth/user/add') ?>">add</a></li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="right_col rounded-left" role="main">
    <div class="container-fluid">
        <div class="row ml-1">
            <div class="col-lg-10">
                <div class="col-xl-6 m-5">
                    <div class="card">
                        <div class="card-header card-no-border pb-3">
                            <h4 class="mb-0">Form Input User</h4>
                        </div>

                        <div class="card-body">
                            <form action="<?= site_url('auth/user/save'); ?>" method="post" class="row g-3 needs-validation" novalidate>
                                
                                <div class="col-md-12">
                                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="username" name="username" required placeholder="Masukkan username...">
                                    <div class="invalid-feedback">Username wajib diisi.</div>
                                </div>

                                <div class="col-md-12">
                                    <label for="group_id" class="form-label">Title / Role <span class="text-danger">*</span></label>
                                    <select class="form-control selectpicker" data-live-search="true" id="group_id" name="group_id" required>
                                        <option value="" disabled selected>Pilih Title / Role...</option>
                                        <?php if (!empty($groups)): ?>
                                            <?php foreach ($groups as $group): ?>
                                                <option value="<?= $group['id'] ?>"><?= htmlspecialchars($group['description']) ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <div class="invalid-feedback">Silakan pilih title / role.</div>
                                </div>

                                <div class="col-md-12">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required placeholder="Masukkan email...">
                                    <div class="invalid-feedback">Email wajib diisi.</div>
                                </div>

                                <div class="col-md-12">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password...">
                                    <div class="invalid-feedback">Password wajib diisi.</div>
                                </div>

                                <div class="col-md-12">
                                    <label for="confirm_password" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Ulangi password...">
                                    <small id="passwordMismatch" class="text-danger d-none">Password tidak sama</small>
                                </div>

                                <div class="col-12 text-end mt-3">
                                    <button type="submit" class="btn btn-primary" id="submitBtn">Add User</button>
                                    <a href="<?= site_url('auth/user'); ?>" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div> 
                    </div> 
                </div> 
            </div> 
        </div>
    </div>
</div>

<?php $this->load->view("footer") ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordMismatchMessage = document.getElementById('passwordMismatch');
    const submitBtn = document.getElementById('submitBtn');
    let userStartedTyping = false;

    function validatePasswordMatch(live = false) {
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (live && !userStartedTyping) return;

        if (password !== confirmPassword || confirmPassword === '') {
            passwordMismatchMessage.classList.remove('d-none');
            confirmPasswordInput.classList.add('is-invalid');
            submitBtn.disabled = true;
            return false;
        } else {
            passwordMismatchMessage.classList.add('d-none');
            confirmPasswordInput.classList.remove('is-invalid');
            submitBtn.disabled = false; 
            return true;
        }
    }

    function validateRequiredFields() {
        let isValid = true;

        const fields = [passwordInput, confirmPasswordInput];
        fields.forEach(field => {
            if (field.value.trim() === '') {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });

        return isValid;
    }

    confirmPasswordInput.addEventListener('input', function () {
        userStartedTyping = true;
        validatePasswordMatch(true);
    });

    passwordInput.addEventListener('input', function () {
        if (userStartedTyping) {
            validatePasswordMatch(true);
        }
    });

    form.addEventListener('submit', function (e) {
        const isPasswordValid = validatePasswordMatch();
        const isFieldsValid = validateRequiredFields();

        if (!isFieldsValid || !isPasswordValid) {
            e.preventDefault();
        }
    });


    submitBtn.disabled = true;
});
</script>


<?php $this->load->view("footer") ?>
