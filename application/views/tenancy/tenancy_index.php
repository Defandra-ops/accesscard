<?php $this->load->view("sidebar") ?>
<!-- top navigation -->
<?php $this->load->view("header") ?>
<!-- /top navigation -->
<div style="height:60px">

</div>

<?php $this->load->view("tenancy/tenancy_table", $result) ?>


<div class="clearfix"></div>
<!-- footer content -->
<?php $this->load->view("footer") ?>
<!-- /footer content -->