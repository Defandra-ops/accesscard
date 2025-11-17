<?php $this->load->view("sidebar") ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>MASTER CARD</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="iconly-Home icli svg-color"></i></a>
                    </li>
                    <li class="breadcrumb-item">Extension Data Tables</li>
                    <li class="breadcrumb-item active">Autofill Datatables</li>
                </ol>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("auth/card_table", $result) ?>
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


</div>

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
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('id').value = this.getAttribute('data-id');
            document.getElementById('name').value = this.getAttribute('data-name');
            document.getElementById('unit').value = this.getAttribute('data-unit');
            document.getElementById('card').value = this.getAttribute('data-card');
            document.getElementById('status').value = this.getAttribute('data-status');
        });
    });
</script>