<div class="right_col rounded-left" role="main">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header pb-2 card-no-border">
            <h2>User List</h2>
          </div>

          <div class="card-body">
            <div class="dt-ext table-responsive">
            <table class="display" id="fixed-header-footer">
            <button type="button" onclick="location.href='user/add';"
            class="btn btn-primary ml-3">Add User</button><br><br>
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Title</th>
                    <th>Email</th>
                    <th>Last Login</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $i = 1; foreach ($result as $row): ?>
                    <tr>
                      <td><?= $i++; ?></td>
                      <td><?= htmlspecialchars($row['username']); ?></td>
                      <td><?= htmlspecialchars($row['group_description'] ?? $row['title'] ?? '-'); ?></td>
                      <td><?= htmlspecialchars($row['email']); ?></td>
                      <td><?= (!empty($row['last_login']) && $row['last_login'] != '0000-00-00 00:00:00' && strtotime($row['last_login']) > 0) ? date('Y-m-d H:i:s', strtotime($row['last_login'])) : '-' ?></td>
                      <td class="text-center">
                        <a href="#" class="badge bg-warning text-white p-2 edit-user-btn"
                          data-id="<?= $row['id'] ?>"
                          data-username="<?= htmlspecialchars($row['username']) ?>"
                          data-email="<?= htmlspecialchars($row['email']) ?>"
                          data-group-id="<?= $row['group_id'] ?>">
                          Edit
                        </a>
                        <a href="#" class="badge bg-danger text-white p-2 delete-user-btn" data-id="<?= $row['id'] ?>">
                          Delete
                        </a>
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

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="<?= site_url('auth/user/update'); ?>" method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body row g-3">
        <input type="hidden" name="id" id="edit-id">
        <div class="col-md-12">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" name="username" id="edit-username" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">Title</label>
          <select name="group_id" id="edit-group-id" class="form-control" required>
            <?php foreach ($groups as $group): ?>
              <option value="<?= $group['id'] ?>">
                <?= htmlspecialchars($group['description']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-12">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" id="edit-email" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">New Password (optional)</label>
          <input type="password" class="form-control" name="password" id="new-password">
        </div>
        <div class="col-md-12">
          <label class="form-label">Confirm New Password</label>
          <input type="password" class="form-control" id="confirm-password">
          <small id="password-match-msg" class="text-danger" style="display: none;">Password tidak sama</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" id="submit-edit-user" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Delete User -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="<?= site_url('auth/user/delete'); ?>" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Delete User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="delete-id">
        <p>Are you sure you want to delete this user?</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger">Delete</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

