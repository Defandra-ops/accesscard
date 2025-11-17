<?php $this->load->view("sidebar") ?>
<!-- /top navigation -->
<div style="height:80px">

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>MASTER DEVICE</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="iconly-Home icli svg-color"></i></a></li>
                    </li>
                    <li class="breadcrumb-item">auth</li>
                    <li class="breadcrumb-item"><a href="<?= base_url('auth/device') ?>">device</a></li>
                </ol>
            </div>
        </div>
    </div>
</div>

</div>

<?php $this->load->view("auth/device_table", $result) ?>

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
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#deviceTable tbody tr');

    searchInput.addEventListener('keyup', function () {
        const filter = searchInput.value.toLowerCase();
        rows.forEach(row => {
            let match = false;
            for (let i = 0; i < row.cells.length; i++) {
                const cellText = row.cells[i].textContent.toLowerCase();
                if (cellText.includes(filter)) {
                    match = true;
                    break;
                }
            }
            row.style.display = match ? '' : 'none';
        });
    });

    document.querySelectorAll('.sortable').forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function () {
            const columnIndex = parseInt(this.getAttribute('data-column'));
            const sortedRows = Array.from(rows).sort((a, b) => {
                const aText = a.cells[columnIndex].textContent.trim().toLowerCase();
                const bText = b.cells[columnIndex].textContent.trim().toLowerCase();
                return aText.localeCompare(bText);
            });
            const tbody = document.querySelector('#deviceTable tbody');
            tbody.innerHTML = '';
            sortedRows.forEach(r => tbody.appendChild(r));
        });
    });

    document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('edit-id').value = this.getAttribute('data-id');
        document.getElementById('edit-name').value = this.getAttribute('data-name');
        document.getElementById('edit-position').value = this.getAttribute('data-lokasi');
        document.getElementById('edit-ip').value = this.getAttribute('data-ip');
        document.getElementById('edit-detail').value = this.getAttribute('data-detail');
        document.getElementById('edit-status').value = this.getAttribute('data-status');
    });
});

    const deleteButtons = document.querySelectorAll('[data-bs-target="#deleteDeviceModal"]');
    const deleteIdInput = document.getElementById('delete-id');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function(){
            const id = this.getAttribute('data-id');
            deleteIdInput.value = id;
        });
    });

    <?php foreach ($result as $i => $row): ?>
        (function(index) {
            const xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4) {
                    document.getElementById("img" + index).hidden = true;
                    if (xhr.status == 200 && xhr.responseText.trim() === "Sukses") {
                        document.getElementById("on" + index).hidden = false;
                    } else {
                        document.getElementById("off" + index).hidden = false;
                    }
                }
            };
            xhr.open("GET", "<?= site_url('auth/device/status?ip=') . $row['ip'] ?>", true);
            xhr.send();
        })(<?= $i ?>);
    <?php endforeach; ?>
});

</script>

