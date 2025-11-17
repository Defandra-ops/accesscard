<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="images/favicon.ico" type="image/ico" />

    <title>Gentelella Alela!</title>
   
    <!-- cdn baru untuk chart, range picker V.4xx -->
    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="<?= base_url(); ?>vendors/moment/min/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Bootstrap -->
    <link href="<?= base_url(); ?>vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <!-- Font Awesome -->
    <link href="<?= base_url(); ?>vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?= base_url(); ?>vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="<?= base_url(); ?>vendors/iCheck/skins/flat/green.css" rel="stylesheet">

    <!-- bootstrap-progressbar -->
    <link href="<?= base_url(); ?>vendors/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css"
        rel="stylesheet">
    <!-- JQVMap -->
    <link href="<?= base_url(); ?>vendors/jqvmap/dist/jqvmap.min.css" rel="stylesheet" />
    <!-- bootstrap-daterangepicker -->
    <link href="<?= base_url(); ?>vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

    <link href="<?= base_url(); ?>vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css"
        rel="stylesheet">
    <link href="<?= base_url(); ?>vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css"
        rel="stylesheet">
    <link href="<?= base_url(); ?>vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">


    <!-- Custom Theme Style -->
    <link href="<?= base_url(); ?>build/css/custom.css?d=<?php echo time(); ?>" rel="stylesheet">

    <!-- <link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.9/dist/css/bootstrap-select.min.css">

    <link href="<?= base_url(); ?>vendors/pnotify/dist/pnotify.css" rel="stylesheet">
    <link href="<?= base_url(); ?>vendors/pnotify/dist/pnotify.buttons.css" rel="stylesheet">
    <link href="<?= base_url(); ?>vendors/pnotify/dist/pnotify.nonblock.css" rel="stylesheet">
</head>

<body class="nav-md footer_fixed">
    <div class="container body">
        <div class="main_container">
            <div class="col-md-3 left_col menu_fixed">
                <div class="left_col scroll-view">
                    <div class="navbar nav_title" style="border: 0;">
                        <a href="index.html" class="site_title" style="margin: 10px;"><img
                                src="<?= base_url(); ?>images/image.png" height="35px" width="45px"
                                style="margin: 10px;">
                            <span style="font-size: 18px;">ACCESS CARD</span></a>
                    </div>

                    <div class="clearfix"></div>

                    <!-- menu profile quick info -->
                    <div class="profile clearfix">
                        <!-- <div class="profile_pic">
                            <img src="images/img.jpg" alt="..." class="img-circle profile_img">
                        </div> -->
                        <div class="profile_info">
                            <span>Welcome,</span>
                            <h2><?php echo $this->session->userdata('name'); ?></h2>
                        </div>
                    </div>
                    <!-- /menu profile quick info -->

                    <br />

                    <!-- sidebar menu -->
                    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
                        <div class="menu_section">
                            <?php $menu = $this->MMenu->getMenuGroup($this->session->userdata('group_id'), "1");
                            if (isset($menu)) {
                                // echo $this->uri->segment(3);
                                $curr = $this->MMenu->getSubMenu2($this->uri->segment(2));
                                // echo $this->uri->segment(2) . "cek";
                                //echo var_dump($menu);
                            ?>
                                <h3>Generala</h3>
                                <ul class="nav side-menu">
                                    <?php foreach ($menu as $key => $row) {
                                    ?>
                                        <li><a><i class="<?= trim($row['image']); ?>"></i> <?= $row['title'] ?>
                                                <span class="fa fa-chevron-down"></span></a>
                                            <ul class="nav child_menu">

                                                <?php $menu2 = $this->MMenu->getSubMenu($this->session->userdata('group_id'), $row['id']);
                                                $x2 = count($menu2) - 1;
                                                foreach ($menu2 as $key2 => $rowx) {
                                                    //echo $x2."==".$key2;
                                                    if (isset($rowx['title'])) { ?>
                                                        <li><a
                                                                href="<?= base_url() . $rowx['folder'] . "/" . $rowx['url']; ?>"><?= $rowx['title']; ?></a>
                                                        </li>
                                                <?php }
                                                } ?>
                                            </ul>
                                        </li>
                                <?php }
                                } ?>
                                </ul>

                        </div>
                        <div class="menu_section">
                            <?php $menu = $this->MMenu->getMenuGroup($this->session->userdata('group_id'), "2");
                            if (isset($menu)) {
                                // echo $this->uri->segment(3);
                                $curr = $this->MMenu->getSubMenu2($this->uri->segment(2));
                                // echo $this->uri->segment(2) . "cek";
                                //echo var_dump($menu);
                            ?>
                                <h3>Live On</h3>
                                <ul class="nav side-menu">
                                    <?php foreach ($menu as $key => $row) {
                                    ?>
                                        <li><a><i class="<?= trim($row['image']); ?>"></i> <?= $row['title'] ?>
                                                <span class="fa fa-chevron-down"></span></a>
                                            <ul class="nav child_menu">

                                                <?php $menu2 = $this->MMenu->getSubMenu($this->session->userdata('group_id'), $row['id']);
                                                $x2 = count($menu2) - 1;
                                                foreach ($menu2 as $key2 => $rowx) {
                                                    //echo $x2."==".$key2;
                                                    if (isset($rowx['title'])) { ?>
                                                        <li><a
                                                                href="<?= base_url() . $rowx['folder'] . "/" . $rowx['url']; ?>"><?= $rowx['title']; ?></a>
                                                        </li>
                                                <?php }
                                                } ?>
                                            </ul>
                                        </li>
                                <?php }
                                } ?>
                                </ul>

                        </div>

                    </div>
                    <!-- /sidebar menu -->

                    <!-- /menu footer buttons -->
                    <div class="sidebar-footer hidden-small">
                        <a data-toggle="tooltip" data-placement="top" title="Settings">
                            <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                            <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="Lock">
                            <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="Logout" href="login.html">
                            <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                        </a>
                    </div>
                    <!-- /menu footer buttons -->
                </div>
            </div>