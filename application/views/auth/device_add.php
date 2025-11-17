<?php $this->load->view("sidebar") ?>

<div style="height:10px"></div>
<div class="clearfix"></div>

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>MASTER GROUP MANAGEMENT</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="iconly-Home icli svg-color"></i></a>
                    </li>
                    <li class="breadcrumb-item active"><a href="<?= base_url('auth/device') ?>">device</a></li>
                    <li class="breadcrumb-item active"><a href="<?= base_url('auth/device/add') ?>">add</a></li>
                </ol>
            </div>
        </div>
    </div>
</div>


<div class="right_col rounded-left" role="main">
    <div class="container-fluid">
        <div class="row ml-1">
            <div class="col-lg-12">
                <div class="col-xl-4 m-5">
                    <div class="card">
                        <div class="card-header card-no-border pb-3">
                            <h4 class="mb-0">Form Input Device</h4>
                        </div>

                        <div class="card-body">
                            <form action="<?= site_url('auth/device/save'); ?>" method="post" class="row g-3" novalidate>
                                <div class="col-md-12">
                                    <label for="device_name" class="form-label">Device Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="device_name" name="device_name" placeholder="Enter Device Name" required>
                                    <div class="valid-feedback">Looks good!</div>
                                </div>

                                <div class="col-md-12">
                                    <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="position" name="position" placeholder="Enter Position" required>
                                    <div class="valid-feedback">Looks good!</div>
                                </div>

                                <div class="col-md-12">
                                    <label for="ip" class="form-label">IP Address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ip" name="ip" placeholder="Enter IP Address" required>
                                    <div class="valid-feedback">Looks good!</div>
                                </div>

                                <div class="col-md-12">
                                    <label for="detail" class="form-label">Detail <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="detail" name="detail" placeholder="Enter Detail" required>
                                    <div class="valid-feedback">Looks good!</div>
                                </div>

                                <div class="col-12 text-right mt-3">
                                    <button type="submit" class="btn btn-primary">Save Device</button>
                                    <a href="<?= site_url('auth/device'); ?>" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div> 
                    </div> 
                </div> 
            </div> 
        </div> 
    </div> 
</div> 

<?php $this->load->view("footer") ?>