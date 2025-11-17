<div class="right_col rounded-left" role="main">
    <!-- top tiles -->
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h2>Master Tenant</h2>
            </div>

            <div class="title_right">
                <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
                    <div class="input-group">
                        <!-- <input type="text" class="form-control" placeholder="Search for...">
                    <span class="input-group-btn">
                        <button class="btn btn-secondary" type="button">Go!</button>
                    </span> -->
                    </div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Table Tenant</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                            </li>
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                                    aria-expanded="false"><i class="fa fa-wrench"></i></a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="#">Settings 1</a>
                                    <a class="dropdown-item" href="#">Settings 2</a>
                                </div>
                            </li>
                            <li><a class="close-link"><i class="fa fa-close"></i></a>
                            </li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box table-responsive">

                                    <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="5%">No</th>
                                                <th>Nama</th>
                                                <th>Unit</th>
                                                <th>Tgl Lahir</th>
                                                <th>Janis kelamin</th>
                                                <th>Tower/Cluster</th>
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
                                                    <td><?= $row['nama'] ?></td>
                                                    <td><?= $row['unit'] ?></td>
                                                    <td><?= $row['dob'] ?></td>
                                                    <td><?php if ($row['sex']) {
                                                            echo "Pria";
                                                        } else {
                                                            echo "Wanita";
                                                        } ?></td>
                                                    <td><?= $row['tower'] ?></td>
                                                    <td align="center"><?php if ($row['xactive'] == 1) { ?>
                                                            <span class="badge badge-success">Active</span>
                                                        <?php } else { ?>
                                                            <span class="badge badge-danger">Un Active</span>
                                                        <?php }; ?>
                                                    </td>
                                                    <td align="center">
                                                        <span class="badge badge-warning p-2"><a href="#">
                                                            </a>Update</span>
                                                        <span class=" badge badge-danger  p-2"><a href="#"></a>Delete</span>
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
        </div>
    </div>
</div