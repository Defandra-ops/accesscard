<div class="container-fluid">
  <div class="row">
    <div class="col-sm-12">
      <div class="card">
        <div class="card-header pb-2 card-no-border d-flex justify-content-between align-items-center">
          <h3>TABLE GROUP USER</h3>
          <?php if ($this->session->userdata('group_id') == 1):?>
          <?php endif; ?>
        </div>

        <div class="card-body">
            <div class="dt-ext table-responsive">
            <table class="display" id="fixed-header-footer">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                Add Group User
                </button><br><br>
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th>Title</th>
                  <th width="30%">Description</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; ?>
                <?php if (!empty($result)): ?>
                  <?php foreach ($result as $row): ?>
                    <tr>
                      <td><?= $i++; ?></td>
                      <td><?= htmlspecialchars($row['title']); ?></td>
                      <td><?= htmlspecialchars($row['description']); ?></td>
                      <td class="text-center">
                        <div style="display: inline-flex; align-items: center; gap: 5px;">
                          <a href="<?= site_url('auth/groupuser/view/' . $row['id']); ?>">
                            <button type="button" class="btn btn-success btn-sm" style="padding: 4px 7px; font-size: 11px;">View</button>
                          </a>
                          <?php if ($this->session->userdata('group_id') == 1): ?>
                            <a href="#" class="badge bg-danger text-white p-2 delete-groupuser-btn"
                                data-bs-toggle="modal" data-bs-target="#deleteGroupUserModal"
                                data-id="<?= $row['id'] ?>">Delete
                            </a>
                          <?php endif; ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center">No data available</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Modal Add Groupuser -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <form action="<?= site_url('auth/groupuser/add') ?>" method="POST" class="modal-content" id="addForm">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Add Group User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="title" class="form-label">Title</label>
          <input type="text" class="form-control" name="title" id="title" required placeholder="">
        </div>
        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <input type="text" class="form-control" name="description" id="description" required placeholder="">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Group User</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Delete Group User -->
<div class="modal fade" id="deleteGroupUserModal" tabindex="-1" role="dialog" aria-labelledby="deleteGroupUserLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="POST" action="<?= site_url('auth/groupuser/delete') ?>" class="modal-content" id="deleteGroupUserForm">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteGroupUserLabel">Delete Group User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="delete-groupuser-id">
        <p>Are you sure you want to delete this group user?</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger">Delete</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('deleteGroupUserModal');
  const deleteForm = document.getElementById('deleteGroupUserForm');
  const deleteGroupUserIdInput = document.getElementById('delete-groupuser-id');

  document.body.addEventListener('click', function(e) {
    if (e.target.matches('.delete-groupuser-btn')) {
      e.preventDefault();
      const id = e.target.getAttribute('data-id');
      deleteGroupUserIdInput.value = id;
      deleteForm.action = '<?= site_url('auth/groupuser/delete'); ?>/' + id;
      const bsModal = new bootstrap.Modal(modal);
      bsModal.show();
    }
  });
});
</script>
