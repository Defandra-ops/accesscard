<div class="mb-3 d-flex gap-4">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">Add Tower / Add Device</button>
    <button class="btn btn-primary edit-tower-btn" data-bs-toggle="modal" data-bs-target="#editModal">Edit Tower</button>
</div>

<div class="right_col rounded-left" role="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
            <?php foreach ($result as $index => $row): ?>
                    <?php $devicesGroup = $item[$index] ?? []; ?>
                    <div class="card mb-4">
                        <div class="card-header pb-2 card-no-border">
                            <h5 class="mb-0"><?= htmlspecialchars($row['name']) ?></h5>
                        </div>
                        <div class="card-body">
                            <div class="dt-ext table-responsive">
                                <table class="display" id="fixed-header-footer-<?= $index ?>">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Device</th>
                                            <th>Position</th>
                                            <th>Detail</th>
                                            <th>IP</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($devicesGroup)): ?>
                                            <?php $i = 1; foreach ($devicesGroup as $rowx): ?>
                                                <tr>
                                                    <td><?= $i++ ?></td>
                                                    <td><?= htmlspecialchars($rowx['device']) ?></td>
                                                    <td><?= htmlspecialchars($rowx['lokasi']) ?></td>
                                                    <td><?= htmlspecialchars($rowx['detail']) ?></td>
                                                    <td><?= htmlspecialchars($rowx['ip']) ?></td>
                                                    <td>
                                                        <span class="badge <?= $rowx['status'] ? 'bg-success' : 'bg-secondary' ?>">
                                                            <?= $rowx['status'] ? 'Active' : 'Inactive' ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="#" class="badge bg-danger text-white p-2 delete-btn"
                                                        data-id="<?= intval($rowx['group_detail_id']) ?>">
                                                        Delete
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="7" class="text-center">No devices assigned</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Tower / Device -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        
        <form action="<?= site_url('auth/groupcard/add') ?>" method="POST" class="modal-content" id="addForm">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">Add Tower or Device</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="form-group mb-3">
                    <label>Action Type</label>
                    <select id="action-type" name="action_type" class="form-control" required>
                        <option value="">Choose</option>
                        <option value="tower">Add Tower</option>
                        <option value="device">Add Device</option>
                    </select>
                </div>

                <div id="tower-form" class="d-none">
                    <div class="form-group mb-3">
                        <label>Tower Name</label>
                        <input type="text" name="tower_name" id="tower_name_input" class="form-control" required />
                        <div id="tower-name-alert" class="d-none text-danger" role="alert">
                            Nama tower sudah digunakan.
                        </div>
                    </div>
                </div>

                <div id="device-form" class="d-none">
                    <div class="form-group mb-3">
                        <label>Select Device</label>
                        <select id="select-device" name="device_id" class="form-control" required>
                            <option value="">Select Device</option>
                            <?php foreach ($devices as $d): ?>
                                <option value="<?= $d['id']; ?>">
                                    <?= htmlspecialchars($d['device']) ?>
                                    <?= !empty($d['tower_name']) ? ' - Tower: ' . htmlspecialchars($d['tower_name']) : '' ?>
                                    <?= !empty($d['lokasi']) ? ' - ' . htmlspecialchars($d['lokasi']) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label>Select Tower</label>
                        <select id="select-tower" name="tower_id" class="form-control" required>
                            <option value="">Select Tower</option>
                            <?php foreach ($result as $t): ?>
                                <option value="<?= $t['id']; ?>"><?= htmlspecialchars($t['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-success" id="addButton">Add</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Tower -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="<?= site_url('auth/groupcard/edit') ?>" method="POST" class="modal-content" id="editForm">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Tower</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="form-group mb-3">
                    <label>Select Tower to Edit</label>
                    <select id="edit-select-tower" name="tower_id" class="form-control" required>
                        <option value="">Select Tower</option>
                        <?php foreach ($result as $t): ?>
                            <option value="<?= $t['id']; ?>"><?= htmlspecialchars($t['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>New Tower Name</label>
                    <input type="text" name="new_tower" id="new-tower-name" class="form-control" required />
                    <div id="edit-tower-name-alert" class="d-none text-danger mt-1">
                       <!-- Nama tower sudah digunakan. -->
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="edit-submit-btn">Save Change</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Confirm Delete -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="deleteForm" method="POST" action="<?= site_url('auth/groupcard/delete') ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete this device?
                <input type="hidden" id="delete-id" name="id" value="">
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<style>
    .bootstrap-select .dropdown-menu {
        max-height: 200px;
        overflow-y: auto;
    }
    .selectize-dropdown.form-control {
        z-index: 1056 !important;
    }
</style>
