<?php $this->load->view("sidebar") ?>
<!-- top navigation -->

<div style="height:80px">

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>MASTER REPORT TENANT</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="iconly-Home icli svg-color"></i></a>
                    </li>
                    <li class="breadcrumb-item">Auth</li>
                    <li class="breadcrumb-item"><a href="<?= base_url('auth/report') ?>">report</a></li>
                </ol>
            </div>
        </div>
    </div>
</div>


</div>

<?php $this->load->view("auth/report_table", $result) ?>


<div class="clearfix"></div>
<!-- footer content -->
<?php $this->load->view("footer") ?>
<!-- /footer content -->
<script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/custom.js?v=1"></script>

<script>  
$(document).ready(function () {
  let table = $('#fixed-header-footer').DataTable();

  let initialData = [];

  $('#fixed-header-footer tbody tr').each(function () {
    let rowData = [];
    $(this).find('td').each(function () {
      rowData.push($(this).html());
    });
    initialData.push(rowData);
  });

  function fetchFilteredReport() {
    let start = $('#start_date').val();
    let end = $('#end_date').val();
    let status = $('#statusFilter').val();

    if (!start || !end) return;

    $.ajax({
      url: "<?= base_url('auth/report/get_filtered_report'); ?>",
      method: "GET",
      data: {
        start: start,
        end: end,
        status: status
      },
      dataType: "json",
      success: function (data) {
        table.clear().draw();
        let i = 1;
        data.forEach(row => {
          table.row.add([
            i++,
            row.nama || '-',
            row.unit || '-',
            row.datetime || '-',
            row.card || '-',
            row.tower || '-',
            row.device || '-',
            row.img ? `<img src="<?= base_url('auth/report/img/'); ?>${row.img}" alt="image" style="width:50px; cursor:pointer;" class="zoom-img" data-img="<?= base_url('uploads/images/') ?>${row.img}">` : '<span class="text-muted">No Image</span>',

            `<span class="badge badge-${row.jenis ? 'danger' : 'success'}">${row.jenis ? 'Keluar' : 'Masuk'}</span>`,
            `<span class="badge badge-${row.status ? 'success' : 'danger'}">${row.status ? 'Success' : 'Failed'}</span>`
          ]).draw(false);
        });
      },

      error: function (xhr, status, error) {
        console.error("AJAX Error:", error);
        alert("Terjadi kesalahan saat mengambil data.");
      }
    });
  }


  $('#start_date, #end_date').on('change', function () {
    fetchFilteredReport();
  });


  $('#exportPdf').click(function () {
    let start = $('#start_date').val();
    let end = $('#end_date').val();
    let status = $('#statusFilter').val();

    const url = `<?= base_url('auth/report/export_pdf'); ?>?start=${start}&end=${end}&status=${status}`;
    window.open(url);
  });


  $('#exportExcel').click(function () {
    let start = $('#start_date').val();
    let end = $('#end_date').val();
    let status = $('#statusFilter').val();

    const url = `<?= base_url('auth/report/export_excell'); ?>?start=${start}&end=${end}&status=${status}`;
    window.open(url);
  });

  $('#clearFilterBtn').click(function () {
    $('#start_date').val('');
    $('#end_date').val('');

    table.clear().draw();
    initialData.forEach(row => {
      table.row.add(row).draw(false);
    });
  });
});

</script>

