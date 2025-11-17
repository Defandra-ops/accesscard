<div class="container-fluid">
  <div class="row">
    <div class="col-sm-12">
      <div class="card">
      
      <?php
        $page = $this->uri->segment(2);
        $status = ($page === 'report') ? '1' : '0';
        $judul = ($status == 1) ? 'TABEL REPORT SUCCESS' : 'TABEL REPORT FAILED';
      ?> 
        
      <input type="hidden" id="statusFilter" value="<?= $status ?>">
      <div class="card-header pb-3 card-no-border">  
        <h3><?= $judul; ?></h3>
      </div>

      <div class="card-body">
        <div class="mb-3 d-flex gap-2">
          <button id="exportPdf" class="btn btn-danger ml-3">PDF</button>
          <button id="exportExcel" class="btn btn-success ml-3">Excel</button>
        </div>

        <div class="d-flex align-items-center gap-2 mb-3">
          <input type="date" id="start_date" class="form-control" style="width: 180px;" />
          <span>s.d.</span>
          <input type="date" id="end_date" class="form-control" style="width: 180px;" />
          <button id="clearFilterBtn" class="btn btn-primary">Reset</button>
        </div>
 
        <div class="dt-ext table-responsive">
          <table class="display" id="fixed-header-footer">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama</th>
                <th>Unit</th>
                <th>Tgl</th>
                <th>Nomor Kartu</th>
                <th>Tower</th>
                <th>Nama Mesin</th>
                <th>Image</th>
                <th width="5%">Jenis</th>
                <th width="5%">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1; foreach ($result as $row): ?>
              <tr>
                <td><?= $i++; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['unit']; ?></td>
                <td><?= $row['datetime']; ?></td>
                <td><?= $row['card']; ?></td>
                <td><?= $row['tower']; ?></td>
                <td><?= $row['device']; ?></td>
                <td align="center">
                  <?php if (!empty($row['img'])): ?>
                    <img src="<?= base_url('auth/report/' . $row['img']); ?>" alt="image" style="width:50px; cursor:pointer;" class="zoom-img" data-img="<?= base_url('uploads/images/' . $row['img']); ?>">
                  <?php else: ?>
                    <span class="text-muted">No Image</span>
                  <?php endif; ?>
                </td>

                <td align="center">
                  <span class="badge badge-<?= $row['jenis'] ? 'danger' : 'success' ?>">
                    <?= $row['jenis'] ? 'Keluar' : 'Masuk' ?>
                  </span>
                </td>
                <td align="center">
                  <span class="badge badge-<?= $row['status'] ? 'success' : 'danger' ?>">
                    <?= $row['status'] ? 'Success' : 'Failed' ?>
                  </span>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="imageZoomLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body text-center p-0">
        <img src="" id="zoomedImage" class="img-fluid rounded" style="max-height: 90vh;">
      </div>
    </div>
  </div>
</div>


<script>
  document.addEventListener('DOMContentLoaded', function () {
    const zoomImgs = document.querySelectorAll('.zoom-img');
    const zoomModal = new bootstrap.Modal(document.getElementById('imageZoomModal'));
    const zoomedImage = document.getElementById('zoomedImage');

    zoomImgs.forEach(img => {
      img.addEventListener('click', () => {
        zoomedImage.src = img.dataset.img;
        zoomModal.show();
      });
    });
  });
</script>

