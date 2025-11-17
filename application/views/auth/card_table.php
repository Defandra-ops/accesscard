    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header pb-3 card-no-border">
                        <h3>TABLE CARD</h3>
                    </div>
                    <div class="card-body">
                        <div class="dt-ext table-responsive">
                            <table class="display" id="fixed-header-footer">
                                <button type="button" onclick="location.href='card/inputCard';"
                                    class="btn btn-primary ml-3">Add Card</button><br><br>
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>NO UID</th>
                                        <th>OTP</th>
                                        <th>unit</th>
                                        <th>Pemilik</th>
                                        <th width="10%">Status</th>
                                        <th width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($result as $row) { ?>
                                        <tr>
                                            <td><?= $i; ?></td>
                                            <td><?= $row['number'] ?></td>
                                            <td><?= $row['otp'] ?></td>
                                            <td><?= $row['unit'] ?></td>
                                            <td><?= $row['nama'] ?></td>
                                            <td align="center"><?php if ($row['status'] == 1) { ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php } else { ?>
                                                    <span class="badge badge-danger">In Active</span>
                                                <?php } ?>
                                            </td>
                                            <td align="center">
                                                <!-- Edit Button Trigger -->
                                                <button type="button" class="btn btn-warning btn-sm text-white edit-btn"
                                                    data-bs-toggle="modal" data-bs-target="#tooltipmodal"
                                                    data-id="<?= $row['id']; ?>" data-name="<?= $row['nama']; ?>"
                                                    data-unit="<?= $row['unit']; ?>" data-card="<?= $row['number']; ?>"
                                                    data-status="<?= $row['status']; ?>"
                                                    style="padding: 4px 11px; font-size: 11px;">Edit</button>

                                                <!-- View Button -->
                                                <?php if ($row['status'] == 1) { ?>
                                                    <a
                                                        href="card/getDeviceCard/<?= $row['number']; ?>/<?= $row['id_tenant']; ?>">
                                                        <button class="btn btn-success btn-sm"
                                                            style="padding: 4px 12px; font-size: 11px;">View</button>
                                                    </a>
                                                <?php } ?>
                                            </td>
                                            <!-- Edit Modal -->

                                            </td>
                                        </tr>
                                    <?php
                                        $i++;
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>


    <div class="modal fade" id="tooltipmodal" tabindex="-1" role="dialog" aria-labelledby="tooltipmodal"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title fs-5">Edit Data Card</h3>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="card/updateCard" class="row g-3" method="post">
                        <div class="col-md-12">
                            <label class="form-label">Name</label>
                            <input class="form-control" id="id" name="id" type="text" placeholder="Enter your name"
                                required readonly hidden>
                            <input class="form-control" id="name" name="name" type="text" placeholder="Enter your name"
                                required readonly>
                            <div class="valid-feedback">Looks good!</div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Unit</label>
                            <input class="form-control" id="unit" name="unit" type="text"
                                placeholder="Enter your surname" required readonly>
                            <div class="valid-feedback">Looks good!</div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Number Card</label>
                                <input class="form-control" id="card" name="card" type="text" placeholder="Unit"
                                    required readonly>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="1" <?= ($row['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?= ($row['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                            </select>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                                <button class="btn btn-primary" type="submit">Save changes</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>