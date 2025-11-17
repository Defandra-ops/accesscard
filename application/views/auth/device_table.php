<div class="right_col rounded-left" role="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header pb-3 card-no-border">
                        <h2>Table Device</h2>
                    </div>
                    <div class="card-body">
                        <button type="button" onclick="location.href='device/add';"
                        class="btn btn-primary ml-3">Add Device</button>
                        </button>

                        <div class="d-flex justify-content-end mb-3">
                            <label for="searchInput" class="me-2">Search:</label>
                            <input type="text" id="searchInput" class="form-control form-control-sm" style="max-width: 230px;" placeholder="">
                        </div>

                        <div class="card-box table-responsive">
                          <table id="deviceTable" class="table table-striped table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Name Device</th>
                                        <th>Position</th>
                                        <th>IP</th>
                                        <th>Detail</th>
                                        <th>Status Device</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result as $i => $row) : ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= htmlspecialchars($row['device']) ?></td>
                                            <td><?= htmlspecialchars($row['lokasi']) ?></td>
                                            <td><?= htmlspecialchars($row['ip']) ?></td>
                                            <td><?= htmlspecialchars($row['detail']) ?></td>
                                            <td class="text-center">
                                                <img id="img<?= $i ?>" src="<?= base_url(); ?>images/ld.gif" height="25" width="25">
                                                <span id="on<?= $i ?>" class="badge bg-success" hidden data-ip="<?= $row['ip'] ?>">Online</span>
                                                <span id="off<?= $i ?>" class="badge bg-danger" hidden data-ip="<?= $row['ip'] ?>">Offline</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="#" class="badge bg-warning text-white p-2 edit-btn"
                                                   data-bs-toggle="modal" data-bs-target="#editDeviceModal"
                                                   data-id="<?= $row['id'] ?>"
                                                   data-name="<?= htmlspecialchars($row['device'], ENT_QUOTES) ?>"
                                                   data-lokasi="<?= htmlspecialchars($row['lokasi'], ENT_QUOTES) ?>"
                                                   data-ip="<?= htmlspecialchars($row['ip'], ENT_QUOTES) ?>"
                                                   data-detail="<?= htmlspecialchars($row['detail'], ENT_QUOTES) ?>"
                                                   data-status="<?= $row['status'] ?>">Edit</a>

                                                <a href="#" class="badge bg-danger text-white p-2 delete-btn"
                                                   data-bs-toggle="modal" data-bs-target="#deleteDeviceModal"
                                                   data-id="<?= $row['id'] ?>">Delete</a>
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
</div> 

<!-- Modal Edit Device -->
<div class="modal fade" id="editDeviceModal" tabindex="-1" aria-labelledby="editDeviceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"> 
    <form action="<?= site_url('auth/device/update'); ?>" method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Device</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body row g-3">
        <input type="hidden" name="id" id="edit-id">
        <div class="col-md-12">
          <label class="form-label">Device Name</label>
          <input type="text" class="form-control" name="device_name" id="edit-name" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">Position</label>
          <input type="text" class="form-control" name="device_location" id="edit-position" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">IP Address</label>
          <input type="text" class="form-control" name="device_ip" id="edit-ip" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">Detail</label>
          <input type="text" class="form-control" name="device_detail" id="edit-detail" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">Status</label>
          <select name="device_status" class="form-control" id="edit-status" required>
            <option value="1">Active</option>
            <option value="0">Un Active</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="deleteDeviceModal" tabindex="-1" aria-labelledby="deleteDeviceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= site_url('auth/device/delete'); ?>" method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Device</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this device?</p>
                <input type="hidden" name="id" id="delete-id">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" type="submit">Delete</button>
            </div>
        </form>
    </div>
</div>


