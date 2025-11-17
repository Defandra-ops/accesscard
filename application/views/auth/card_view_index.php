<?php $this->load->view("sidebar") ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>Device Management Card</h2>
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


<?php $this->load->view("auth/card_view_table", $result, $card, $item, $id) ?>


<div class="clearfix"></div>
<!-- footer content -->
<?php $this->load->view("footer") ?>
<script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/custom.js?v=1"></script>
<!-- /footer content -->
<script>
    <?php if ($this->session->flashdata('msg')) { ?>

        //alert("cek");
        new PNotify({
            title: 'Success!',
            text: '<?php echo  $this->session->flashdata('msg'); ?> ',
            type: 'success',
            styling: 'bootstrap3'
        })

    <?php } elseif ($this->session->flashdata('failed')) { ?>
        new PNotify({
            title: 'Oh No!',
            text: '<?php echo  $this->session->flashdata('failed'); ?> ',
            type: 'error',
            styling: 'bootstrap3'
        })
    <?php } ?>
</script>