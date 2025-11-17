<div class="col-xl-4 m-5">
    <div class="card">
        <div class="card-header card-no-border pb-3">
            <span>
                <h3>Reader Decrypt : <?php echo $reader[0]['name'] ?> </h3><img align="center" id="imgL"
                    src="<?= base_url(); ?>images/ld.gif" height="20px" width="20px">
                <span id="on" class=" badge badge-success" hidden>Online</span>
                <span id="off" class=" badge badge-danger" hidden>Offline</span>
            </span>
        </div>
        <div class="card-body">
            <form class="row g-3 needs-validation custom-input validation-forms" novalidate="">
                <div class="col-12">
                    <label class="form-label" for="validationCustom01">First name</label>
                    <input class="form-control" id="validationCustom01" name="card" type="text"
                        placeholder="Scan Card..." required="" autocomplete="off">
                    <div class="invalid-feedback">Please enter your valid </div>
                    <div class="valid-feedback">
                        Looks's Good! </div>
                </div>

                <div class="col-12">
                    <label class="form-label" for="validationCustom06">Unit</label>
                    <select class="form-control" id="validationCustom06" required>
                        <option selected="" disabled="" value="">Pilih Group..</option>
                        <?php
                        foreach ($unit as $row) { ?>
                        <option value="<?= $row['unit'] ?>"> <?= $row['unit'] . " " . $row['nama'] ?>
                        </option>
                        <?php  } ?>
                    </select>
                    <!-- <div class="invalid-feedback">Please select a valid state.</div>
                    <div class="valid-feedback">
                        Looks's Good!</div> -->
                </div>
                <div class="col-12">
                    <label class="form-label" for="validationCustom05">Group</label>
                    <select class="form-control" id="validationCustom05" required="">
                        <option selected="" disabled="" value="">Pilih Group..</option>
                        <?php foreach ($group as $row): ?>
                        <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <!-- <div class="invalid-feedback">Please select a valid state.</div>
                    <div class="valid-feedback">
                        Looks's Good!</div> -->
                </div>

                <div class="col-12 mt-5">
                    <button class="btn btn-primary" type="submit">Submit</button>
                    <button type='reset' id="xReset" class="btn btn-success">Reset</button>
                    <a href="<?= base_url('auth/card'); ?>" class="btn btn-danger">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>