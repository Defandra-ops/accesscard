<?php $this->load->view("sidebar") ?>
<!-- /top navigation -->
<div style="height:80px">

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>MASTER READER DECRYPT</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="iconly-Home icli svg-color"></i></a>
                    </li>
                    <li class="breadcrumb-item">auth</li>
                    <li class="breadcrumb-item"><a href="<?= base_url('auth/reader') ?>">reader</a></li>
                </ol>
            </div>
        </div>
    </div>
</div>

</div>

<?php $this->load->view("auth/reader_table", $result) ?>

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

$(document).ready(function () {
    $('.edit-btn').on('click', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const ip = $(this).data('ip');
        const status = $(this).data('status');

        $('#edit-id').val(id);
        $('#edit-name').val(name);
        $('#edit-ip').val(ip);
        $('#edit-status').val(status);
    });

    $('.delete-btn').on('click', function () {
        const id = $(this).data('id');
        $('#delete-id').val(id);
    });
});
</script>