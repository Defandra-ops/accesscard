<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-3 card-no-border">
                    <h3>TABLE READER DECRYPT</h3>
                </div>
                <div class="card-body">
                    <div class="dt-ext table-responsive">
                        <button type="button" onclick="location.href='reader/add';"
                            class="btn btn-primary ml-3">Add Reader</button><br><br>
                        <table class="display" id="fixed-header-footer">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Reader</th>
                                    <th>IP</th>
                                    <th>Status</th>
                                    <th width="15%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($result as $row): ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $row['name']; ?></td>
                                    <td><?= $row['ip']; ?></td>
                                    <td align="center">
                                        <span class="badge badge-<?= $row['status'] ? 'success' : 'danger' ?>">
                                            <?= $row['status'] ? 'Active' : 'Un Active' ?>
                                        </span>
                                    </td>
                                    <td align="center">
                                    <a href="#" class="badge bg-warning text-white p-2 edit-btn" data-bs-toggle="modal" data-bs-target="#editReaderModal"
                                               data-id="<?= $row['id'] ?>" data-name="<?= $row['name'] ?>"
                                               data-ip="<?= $row['ip'] ?>" data-status="<?= $row['status'] ?>">
                                                Edit
                                            </a>
                                        </span>
                                            <a href="#" class="badge bg-danger text-white p-2 delete-btn" data-bs-toggle="modal" data-bs-target="#deleteReaderModal"
                                               data-id="<?= $row['id'] ?>">
                                                Delete
                                            </a>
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


<div class="modal fade" id="editReaderModal" tabindex="-1" aria-labelledby="editReaderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?= site_url('auth/reader/update'); ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Reader Decrypt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit-id">
                <div class="form-group">
                    <label>Reader Name</label>
                    <input type="text" name="name" id="edit-name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>IP</label>
                    <input type="text" name="ip" id="edit-ip" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit-status" class="form-control">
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


<div class="modal fade" id="deleteReaderModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="<?= site_url('auth/reader/delete'); ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Reader Decrypt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="delete-id">
                <p>Are you sure you want to delete this reader decrypt?</p>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger">Delete</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>




