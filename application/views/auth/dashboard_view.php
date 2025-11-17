<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3">

<div class="col">
  <div class="card value-chart shadow">
    <div class="card-body">
      <div class="row">
        <div class="col-6">
          <div class="visitor-chart" id="chart-tenant"></div>
        </div>
        <div class="col-6 d-flex align-items-center">
          <div class="text-center w-100">
          <div id="tenant-badge" class="badge bg-secondary" style="box-shadow: 0 0 10px rgba(108, 117, 125, 0.6);">-</div>
            <h5 id="tenant-count" class="mt-2 count">-</h5>
            <p>Tenant</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

  <div class="col">
    <div class="card value-chart shadow">
      <div class="card-body">
        <div class="row">
          <div class="col-6">
            <div class="visitor-chart" id="chart-card"></div>
          </div>
          <div class="col-6 d-flex align-items-center">
            <div class="text-center w-100">
            <div id="card-badge" class="badge bg-secondary" style="box-shadow: 0 0 10px rgba(108, 117, 125, 0.6);">-</div>
              <h5 id="card-count" class="mt-2 count">-</h5>
              <p>Card</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card value-chart shadow">
      <div class="card-body">
        <div class="row">
          <div class="col-6">
            <div class="visitor-chart" id="chart-device"></div>
          </div>
          <div class="col-6 d-flex align-items-center">
            <div class="text-center w-100">
            <div id="device-badge" class="badge bg-secondary" style="box-shadow: 0 0 10px rgba(108, 117, 125, 0.6);">-</div>
              <h5 id="device-count" class="mt-2 count">-</h5>
              <p>Device</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card value-chart shadow">
      <div class="card-body">
        <div class="row">
          <div class="col-6">
            <div class="visitor-chart" id="chart-masuk"></div>
          </div>
          <div class="col-6 d-flex align-items-center">
            <div class="text-center w-100">
            <div id="masuk-badge" class="badge bg-success" style="box-shadow: 0 0 10px rgba(40, 167, 69, 0.6);">-</div>
              <h5 id="masuk-count" class="mt-2 count green">-</h5>
              <p>Masuk Hari Ini</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card value-chart shadow">
      <div class="card-body">
        <div class="row">
          <div class="col-6">
            <div class="visitor-chart" id="chart-gagal"></div>
          </div>
          <div class="col-6 d-flex align-items-center">
            <div class="text-center w-100">
            <div id="gagal-badge" class="badge bg-danger" style="box-shadow: 0 0 10px rgba(220, 53, 69, 0.6);">-</div>
              <h5 id="gagal-count" class="mt-2 count red">-</h5>
              <p>Gagal Hari Ini</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-xl-8 col-lg-7 col-md-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Chart</h5>
      </div>
      <div class="card-body">
        <ul id="chart-statistics-list" class="mb-2 d-flex flex-wrap align-items-center p-0 m-0" style="list-style:none;"></ul>
        <div id="chart-school-performance" style="height: 300px;"></div>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-lg-5 col-md-6">
  <div class="card radial-card text-center" style="padding-top:10px; padding-bottom:10px;">
    <div class="card-body" style="padding-top:10px; padding-bottom:10px;">
      <div class="row justify-content-center" style="margin-top:0; margin-bottom:0;">
        <div class="radial-chart" style="padding-top:5px; padding-bottom:10px;">
          <div class="salesStatsRadialChart" id="salesStatsRadialChart"></div>
          <div class="content-label">
            <p class="mb-0 font-primary">periode</p>
            <h4 id="tanggal-hari-ini"><?= date('d M Y', strtotime('-6 days')) ?> - <?= date('d M Y') ?></h4> 
          </div>
        </div>
        <div class="col-6 radial-text">
          <div class="radial-content">
            <div class="text-center">
              <h4>Total Masuk</h4>
              <h3 id="total-masuk-semua">0 Masuk</h3>
              <hr/>
              <h5 class="progress-widget">
                Device Terbanyak: 
                <span id="top-device-name">-</span>
              </h5> 
              <h5 class="progress-widget">
                Jumlah Masuk Device Ini: 
                <span id="top-device-total">0 Masuk</span>
              </h5>

              <div class="progress sm-progress-bar progress-animate">
                <div class="progress-gradient-primary" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>

              <h5 class="progress-widget">Durasi: <span>7 Hari Terakhir</span></h5>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="row">
<div class="col-xxl-6 col-xl-7 order-xl-1 order-xxl-0 box-col-12">
  <div class="card best-sell">
    <div class="card-header card-no-border pb-3">
      <h3>Report Success</h3>
    </div>
    <div class="card-body pt-0">
      <div class="table-responsive theme-scrollbar">
        <table class="table display table-bordernone mt-0" id="best-sell"style="width:100%">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Unit</th>
              <th>Tanggal</th>
              <th>Nomor Kartu</th>
              <th>Tower</th>
              <th>Mesin</th>
              <th>Jenis</th>
              <th class="text-center">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($result as $row): ?>
              <?php if ($row['status']== 1): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <div class="flex-grow-1">
                      <h6><?= $row['nama'] ?></h6>
                      <p><?= $row['unit'] ?></p>
                    </div>
                  </div>
                </td>
                <td><?= $row['unit'] ?></td>
                <td><?= $row['datetime'] ?></td>
                <td><?= $row['card'] ?></td>
                <td><?= $row['tower'] ?></td>
                <td><?= $row['device'] ?></td>
                <td>
                  <?= $row['jenis'] == 0 ? '<span class="btn bg-light-success border-light-success text-success">Masuk</span>' : '<span class="btn bg-light-danger border-light-danger text-danger">Keluar</span>' ?>
                </td>
                <td class="text-center">
                  <div class="btn bg-light-success border-light-success text-success">Success</div>
                </td>
              </tr>
              <?php endif; ?>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="col-xxl-6 col-xl- order-xl-1 order-xxl-0 box-col-12">
  <div class="card best-sell">
    <div class="card-header card-no-border pb-3">
      <h3>Report Failed</h3>
    </div>
    <div class="card-body pt-0">
      <div class="table-responsive theme-scrollbar">
        <table class="table display table-bordernone mt-0" id="recent-order" style="width:100%">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Unit</th>
              <th>Tanggal</th>
              <th>Nomor Kartu</th>
              <th>Tower</th>
              <th>Mesin</th>
              <th>Jenis</th>
              <th class="text-center">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($result as $row): ?>
              <?php if (!$row['status'] == 0): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <div class="flex-grow-1">
                      <h6><?= $row['nama'] ?></h6>
                      <p><?= $row['unit'] ?></p>
                    </div>
                  </div>
                </td>
                <td><?= $row['unit'] ?></td>
                <td><?= $row['datetime'] ?></td>
                <td><?= $row['card'] ?></td>
                <td><?= $row['tower'] ?></td>
                <td><?= $row['device'] ?></td>
                <td>
                  <?= $row['jenis'] == 0 ? '<span class="btn bg-light-success border-light-success text-success">Masuk</span>' : '<span class="btn bg-light-danger border-light-danger text-danger">Keluar</span>' ?>
                </td>
                <td class="text-center">
                  <div class="btn bg-light-danger border-light-danger text-danger">Failed</div>
                </td>
              </tr>
              <?php endif; ?>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
  .half-circle {
  animation: spin 3s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
</style>