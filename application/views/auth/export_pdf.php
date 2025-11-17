<?php
  $judul = ($status == '1') ? 'TABEL REPORT SUCCESS' : 'TABEL REPORT FAILED';
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?= $judul; ?></title>

  <style>
    body {
      font-family: Arial, sans-serif;
    }

    h3 {
      text-align: center;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 12px;
    }

    th, td {
      border: 1px solid #000;
      padding: 5px;
      text-align: left;
    }

    @media print {
      .no-print {
        display: none;
      }
    }
  </style>
</head>
<body>

  <div class="no-print" style="margin-bottom: 20px;">
    <button onclick="window.print()" class="btn btn-danger">Export to PDF</button>
  </div>
  <h3><?= $judul; ?></h3>
  <?php if (!empty($start) && !empty($end)): ?>
    <p style="text-align:center; margin-top: -10px; margin-bottom: 20px;">
      Periode: <?= date('d M Y', strtotime($start)); ?> s/d <?= date('d M Y', strtotime($end)); ?>
    </p>
  <?php endif; ?>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Unit</th>
        <th>Tgl</th>
        <th>Kartu</th>
        <th>Tower</th>
        <th>Mesin</th>
        <th>Jenis</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($result)): ?>
        <?php $i = 1; foreach ($result as $row): ?>
          <tr>
            <td><?= $i++; ?></td>
            <td><?= $row['nama'] ?? '-'; ?></td>
            <td><?= $row['unit'] ?? '-'; ?></td>
            <td><?= $row['datetime'] ?? '-'; ?></td>
            <td><?= $row['card'] ?? '-'; ?></td>
            <td><?= $row['tower'] ?? '-'; ?></td>
            <td><?= $row['device'] ?? '-'; ?></td>
            <td><?= isset($row['jenis']) ? ($row['jenis'] ? 'Keluar' : 'Masuk') : '-'; ?></td>
            <td><?= isset($row['status']) ? ($row['status'] ? 'Success' : 'Failed') : '-'; ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="9">Data tidak tersedia</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <script>
    window.onafterprint = function () {
      window.location.href = "<?= base_url('auth/report') ?>";
    };
  </script>

</body>
</html>
