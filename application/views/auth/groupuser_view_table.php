<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-3 card-no-border d-flex justify-content-between align-items-center">
                </div>
                <div class="card-body">
                <h3 class="mb-3"><?= ucfirst($group_name); ?> - Access Menu</h3>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#setMenuModal">
                        Set Menu
                    </button><br></br>
                    <div class="dt-ext table-responsive">
                    <table class="display" id="fixed-header-footer">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Menu</th>
                                    <th width="30%">Sub menu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($result)) :
                                    $i = 1;
                                    foreach ($result as $row) : ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= htmlspecialchars($row['menu_title']) ?></td>
                                            <td><?= htmlspecialchars($row['submenu_title']) ?></td>
                                        </tr>
                                <?php endforeach;
                                else : ?>
                                    <tr><td colspan="3" class="text-center">No data available</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="setMenuModal" tabindex="-1" aria-labelledby="setMenuModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 450px;">
    <div class="modal-content">

      <div class="modal-header py-2 px-3">
        <h5 class="modal-title fs-5" id="setMenuModalLabel">
          Set Menu for Group: <strong><?= htmlspecialchars($group['title']) ?></strong>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= base_url(); ?>auth/groupuser/saveMenu" method="post" novalidate>
        <div class="modal-body p-3">
          <input type="hidden" name="group_id" value="<?= $group['id'] ?>"> <!-- perbaiki value dari 'group_id' literal -->

          <div class="container">
            <div class="row row-cols-1">
              <?php
              $submenus = $this->db->get('sub_menu')->result();
              foreach ($submenus as $submenu):
                  $this->db->where('submenu_id', $submenu->id);
                  $menus = $this->db->get('menu')->result();
                  if (count($menus) == 0) continue;

                  $icon_class = !empty($submenu->image) ? $submenu->image : 'bi bi-dot';
              ?>
                <div class="col mb-2">
                  <div class="d-flex align-items-center mb-1" style="gap: 10px;">
                    <i class="<?= htmlspecialchars($icon_class) ?>"></i>
                    <strong><?= htmlspecialchars($submenu->title) ?></strong>
                  </div>

                  <?php foreach ($menus as $menu):
                    $checked = in_array($menu->id, $checked_menu_ids) ? 'checked' : '';
                  ?>
                    <div class="form-check ms-3 mb-1">
                      <input class="form-check-input" type="checkbox"
                             value="<?= $menu->id ?>"
                             id="menu_<?= $menu->id ?>"
                             name="menu_ids[]"
                             <?= $checked ?>>
                      <label class="form-check-label" for="menu_<?= $menu->id ?>">
                        <?= htmlspecialchars($menu->title) ?>
                      </label>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="modal-footer px-3 py-2">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>

    </div>
  </div>
</div>

