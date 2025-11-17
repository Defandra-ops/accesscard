<?php $this->load->view("sidebar") ?>

<div style="height:80px">

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>MASTER GROUP MANAGEMENT</h2>
            </div>
            <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                <i class="iconly-Home icli svg-color"></i></a>
                </li>
                <li class="breadcrumb-item active">Auth</li>
                <li class="breadcrumb-item"><a href="<?= base_url('auth/groupcard') ?>">groupcard</a></li>
            </ol>
        </div>

        </div>
    </div>
</div>

</div>

<?php
$data['result'] = $result;
$data['item'] = $item;
?>
<?php $this->load->view("auth/group_table", $data) ?>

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
<script>
    $(document).ready(function () {
        <?php foreach ($result as $i => $row): ?>
            $('#fixed-header-footer-<?= $i ?>').DataTable({
                fixedHeader: true,
                responsive: true
            });
        <?php endforeach; ?>
    });
</script>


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


    document.addEventListener('DOMContentLoaded', function () {
    const addModal = document.getElementById('addModal');

    if (addModal) {
        addModal.addEventListener('shown.bs.modal', function () {
            const device = $('#select-device')[0];
            const tower = $('#select-tower')[0];

            if (device && !device.selectize) {
                $(device).selectize({
                    sortField: 'text',
                    placeholder: 'Search device...'
                });
            }

            if (tower && !tower.selectize) {
                $(tower).selectize({
                    sortField: 'text',
                    placeholder: 'Search tower...'
                });
            }
        });
    }

    $('#addModal').on('hidden.bs.modal', function () {
        $('#select-device')[0]?.selectize?.clear();
        $('#select-tower')[0]?.selectize?.clear();
    });
});
document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editModal');
    const newTowerInput = document.getElementById('new-tower-name');
    if (editModal) {
        editModal.addEventListener('shown.bs.modal', function () {
            const select = $('#edit-select-tower')[0];

            if (select && !select.selectize) {
                $(select).selectize({
                    sortField: 'text',
                    placeholder: 'Select Tower'
                });
            }
        });


        const newTowerInput = document.getElementById('new-tower-name');
        const alertBox = document.getElementById('edit-tower-name-alert');

        if (newTowerInput) {
            newTowerInput.addEventListener('input', function () {
                const newName = newTowerInput.value.trim().toLowerCase();
                const existingNames = <?= json_encode(array_map('strtolower', array_column($result, 'name'))) ?>;

                if (existingNames.includes(newName)) {
                    alertBox.classList.remove('d-none');
                } else {
                    alertBox.classList.add('d-none');
                }
            });
        }
    }
}); 
                
    document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.delete-group-btn');
    const deleteModalEl = document.getElementById('confirmDeleteModal');
    const deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;
    const deleteIdInput = document.getElementById('delete-id');

    if (deleteButtons && deleteModal && deleteIdInput) {
        deleteButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                deleteIdInput.value = id;
                deleteModal.show();
            });
        });
    }

    const actionType = document.getElementById('action-type');
    const towerForm = document.getElementById('tower-form');
    const deviceForm = document.getElementById('device-form');

    if (actionType && towerForm && deviceForm) {
        actionType.addEventListener('change', function () {
            const type = this.value;
            towerForm.classList.add('d-none');
            deviceForm.classList.add('d-none');

            towerForm.querySelectorAll('[required]').forEach(el => el.removeAttribute('required'));
            deviceForm.querySelectorAll('[required]').forEach(el => el.removeAttribute('required'));

            if (type === 'tower') {
                towerForm.classList.remove('d-none');
                const towerInput = towerForm.querySelector('input[name="tower_name"]');
                if (towerInput) {
                    towerInput.setAttribute('required', 'required');
                }
            } else if (type === 'device') {
                deviceForm.classList.remove('d-none');
                const deviceSelect = deviceForm.querySelector('select[name="device_id"]');
                const towerSelect = deviceForm.querySelector('select[name="tower_id"]');
                if (deviceSelect) {
                    deviceSelect.setAttribute('required', 'required');
                }
                if (towerSelect) {
                    towerSelect.setAttribute('required', 'required');
                }
            }
        });
    } else {
        console.warn('Action type tidak di temukan');
    }

    const towerNameInput = document.getElementById('tower_name_input');
    const alertBox = document.getElementById('tower-name-alert');
    const addButton = document.getElementById('addButton');

    if (towerNameInput) {
        let timeout = null;

        towerNameInput.addEventListener('input', function () {
            const name = this.value.trim();

            clearTimeout(timeout);
            timeout = setTimeout(() => {
                if (name.length === 0) {
                    alertBox.classList.add('d-none');
                    addButton.disabled = false;
                    return;
                }
                
                $.ajax({
                    url: '<?= base_url('auth/groupcard/checkTowerName') ?>',
                    method: 'POST',
                    data: { tower_name: name },
                    success: function (res) {
                        const json = JSON.parse(res);
                        if (json.exists) {
                            alertBox.classList.remove('d-none');
                            addButton.disabled = true;
                        } else {
                            alertBox.classList.add('d-none');
                            addButton.disabled = false;
                        }
                    },
                    error: function () {
                        console.error("Gagal memeriksa nama tower.");
                        alertBox.classList.add('d-none');
                        addButton.disabled = false;
                    }
                })            }, 400);
        });
    }
});

  
</script>
