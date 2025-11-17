<?php
  $judul = ($status == '1') ? 'TABEL REPORT SUCCESS' : 'TABEL REPORT FAILED';
?>

<h3><?= $judul; ?></h3>

<?php if (!empty($start) && !empty($end)): ?>
    <p style="text-align:center; margin-top: -10px; margin-bottom: 20px;">
      Periode: <?= date('d M Y', strtotime($start)); ?> s/d <?= date('d M Y', strtotime($end)); ?>
    </p>
  <?php endif; ?>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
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
          <td><?= isset($row['nama']) ? $row['nama'] : '-'; ?></td>
          <td><?= isset($row['unit']) ? $row['unit'] : '-'; ?></td>
          <td><?= isset($row['datetime']) ? $row['datetime'] : '-'; ?></td>
          <td><?= isset($row['card']) ? $row['card'] : '-'; ?></td>
          <td><?= isset($row['tower']) ? $row['tower'] : '-'; ?></td>
          <td><?= isset($row['device']) ? $row['device'] : '-'; ?></td>
          <td><?= isset($row['jenis']) ? ($row['jenis'] ? 'Keluar' : 'Masuk') : '-'; ?></td>
          <td><?= isset($row['status']) ? ($row['status'] ? 'Success' : 'Failed') : '-'; ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="9">Data tidak tersedia</td></tr>
    <?php endif; ?>
  </tbody>
</table>
