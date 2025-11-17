<?php $this->load->view("sidebar") ?>
<!-- /top navigation -->
<div style="height:60px">
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>MASTER USER</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="iconly-Home icli svg-color"></i></a>
                    </li>
                    <li class="breadcrumb-item">auth</li>
                    <li class="breadcrumb-item"><a href="<?= base_url('auth/user') ?>">user</a></li>
                </ol>
            </div>
        </div>
    </div>
</div>

</div>

<?php $this->load->view("auth/user_table") ?>

<div class="card-body position-relative common-flex">
    <div class="toast-container position-fixed top-0 end-0 p-3 toast-index toast-rtl">
        <div class="toast hide toast fade" id="liveToast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header"><i class="toast-icons toast-primary" data-feather="bell"></i><strong
                    class="me-auto">Success</strong><small class="text-success">just now</small>
                <button class="btn-close" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div id="texts" class="toast-body toast-dark"></div>
        </div>
    </div>
    <div class="toast-container position-fixed top-0 end-0 p-3 toast-index toast-rtl">
        <div class="toast hide toast fade" id="liveToastf" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header"><i class="toast-icons toast-danger" data-feather="bell"></i><strong
                    class="me-auto">Failed</strong><small class="text-danger">just now</small>
                <button class="btn-close" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body toast-dark" id="textf"></div>
        </div>
    </div>

<div class="clearfix"></div>
<!-- footer content -->
<?php $this->load->view("footer") ?>
<!-- /footer content -->

<script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/custom.js?v=1"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"
    integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<script>

    <?php if ($this->session->flashdata('msg')) { ?>
        var toastLive = document.getElementById("liveToast");
        var toast = new bootstrap.Toast(toastLive);
        document.getElementById("texts").innerHTML = '<?php echo  $this->session->flashdata('msg'); ?>';
        toast.show();
    <?php } elseif ($this->session->flashdata('failed')) { ?>
        var toastLive = document.getElementById("liveToastf");
        var toast = new bootstrap.Toast(toastLive);
        document.getElementById("textf").innerHTML = '<?php echo  $this->session->flashdata('failed'); ?>';
        toast.show();
    <?php } ?>


const editUserModal = document.getElementById('editUserModal');

if (editUserModal) {
  editUserModal.addEventListener('shown.bs.modal', function () {
    const selectTitle = $('#edit-group-id')[0];

    if (selectTitle && !selectTitle.selectize) {
      $(selectTitle).selectize({
        sortField: 'text',
        placeholder: 'Search title...'
      });
    }
  });

  $('#editUserModal').on('hidden.bs.modal', function () {
    const selectizeInstance = $('#edit-group-id')[0]?.selectize;
    if (selectizeInstance) {
      selectizeInstance.clear();
    }
  });
}


document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-user-btn');
    const deleteButtons = document.querySelectorAll('.delete-user-btn');

    editButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('edit-id').value = this.dataset.id;
            document.getElementById('edit-username').value = this.dataset.username;
            document.getElementById('edit-email').value = this.dataset.email;
            document.getElementById('new-password').value = '';
            document.getElementById('confirm-password').value = '';
            document.getElementById('password-match-msg').style.display = 'none';
            document.getElementById('submit-edit-user').disabled = false;

            const groupIdSelect = document.getElementById('edit-group-id');
            const groupId = this.dataset.groupId;
            groupIdSelect.value = groupId;

            $('#editUserModal').modal('show');
        });
    });

    const newPasswordInput = document.getElementById('new-password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    const passwordMatchMsg = document.getElementById('password-match-msg');
    const submitEditBtn = document.getElementById('submit-edit-user');

    function validateEditPasswordMatch() {
        const password = newPasswordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (password !== confirmPassword && password !== '' && confirmPassword !== '') {
            passwordMatchMsg.style.display = 'block';
            confirmPasswordInput.classList.add('is-invalid');
            submitEditBtn.disabled = true;
        } else {
            passwordMatchMsg.style.display = 'none';
            confirmPasswordInput.classList.remove('is-invalid');
            submitEditBtn.disabled = false;
        }
    }

    newPasswordInput.addEventListener('input', validateEditPasswordMatch);
    confirmPasswordInput.addEventListener('input', validateEditPasswordMatch);


        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                document.getElementById('delete-id').value = this.dataset.id;
                $('#deleteUserModal').modal('show');
            });
        });
    });
</script>