<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-3 card-no-border">
                    <h3>No Card <?= $card; ?></h3><br>
                    <h3>Table Device Yang Bisa Di Akses kartu</h3>
                </div>
                <div class="card-body">
                    <div class="dt-ext table-responsive">
                        <table class="display" id="fixed-header-footer">
                            <button type="button" class="btn btn-primary btn-sm text-white edit-btn"
                                data-bs-toggle="modal" data-bs-target="#tooltipmodal">Set Card</button><br><br>
                            <thead>
                                <tr>
                                    <th width="3%">No</th>
                                    <th>Name Device</th>
                                    <th>Position</th>
                                    <th> Details</th>
                                    <th>IP</th>
                                    <th width="10%" align="center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($result as $row) { ?>
                                    <tr>
                                        <td>
                                            <?= $i; ?>
                                        </td>
                                        <td><?= $row['device'] ?></td>
                                        <td><?= $row['lokasi'] ?></td>
                                        <td><?= $row['detail'] ?></td>
                                        <td><?= $row['ip'] ?></td>

                                        <td align="center"><?php if ($row['status'] == 1) {
                                                            ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php } else { ?>
                                                <span class="badge badge-danger">Un Active</span>
                                            <?php } ?>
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


<div class="modal fade" id="tooltipmodal" tabindex="-1" role="dialog" aria-labelledby="tooltipmodal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title fs-5">Device Management</h3>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form class="" action="<?= base_url(); ?>auth/card/editDevice" method="post" novalidate>
                <div class="modal-body">
                    <div class="container">
                        <div class="row row-cols-1">
                            <?php
                            $i = 1;
                            foreach ($item as $rowi) { ?>

                                <div class="form-check m-1 ">

                                    <input class="form-check-input" type="checkbox" value="<?= $rowi['id'] ?>"
                                        id="<?= "device" . $i ?>" name="<?= "device[]" ?>"
                                        <?php if (isset($rowi['number_card']) && $rowi['xstatus']) { ?> checked <?php } ?>>
                                    <label class="form-check-label " for="<?= "device" . $i ?>">
                                        <?= $rowi['device'] . " ($rowi[lokasi])"; ?>
                                    </label>
                                </div>

                            <?php $i++;
                            } ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="text" value="<?= $card; ?>" name="card" hidden>
                    <input type="text" value="<?= $id; ?>" name="id" hidden>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>


        </div>
    </div>
</div>