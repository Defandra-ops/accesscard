<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="Admiro admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities." />
    <meta name="keywords"
        content="admin template, Admiro admin template, best javascript admin, dashboard template, bootstrap admin template, responsive admin template, web app" />
    <meta name="author" content="pixelstrap" />
    <title>DIP - Accescard</title>
    
    <!-- Favicon icon-->
    <link rel="icon" href="<?= base_url(); ?>assets/images/favicon.png" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= base_url(); ?>assets/images/favicon.png" type="image/x-icon" />
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&amp;display=swap"
        rel="stylesheet" />
    <!-- Flag icon css -->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/vendors/flag-icon.css" />
    <!-- iconly-icon-->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/iconly-icon.css" />
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/bulk-style.css" />
    <!-- iconly-icon-->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/themify.css" />
    <!--fontawesome-->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/fontawesome-min.css" />
    <!-- Whether Icon css-->

    <link rel="stylesheet" type="text/css"
        href="<?= base_url(); ?>assets/css/vendors/weather-icons/weather-icons.min.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/scrollbar.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/datatable-extension.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/swiper-bundle.min.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/slick-theme.css" />
    <!-- App css -->
    <link id="color" rel="stylesheet" href="<?= base_url(); ?>assets/css/color-1.css" media="screen" />
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/style.css?d=<?php echo time(); ?>" />
    <link href="<?= base_url(); ?>assets/css/selectize.bootstrap3.min.css?d=<?php echo time(); ?>" rel="stylesheet" />
</head>

<body class="dark-only" data-theme="dark-only">
    <!-- page-wrapper Start-->
    <!-- tap on top starts-->
    <div class="tap-top"><i class="iconly-Arrow-Up icli"></i></div>
    <!-- tap on tap ends-->
    <!-- loader-->
    <div class="loader-wrapper">
        <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
    </div>
    <div class="page-wrapper horizontal-sidebar" id="pageWrapper">

        <header class="page-header row">
            <div class="logo-wrapper d-flex align-items-center col-auto"><a href="index.html"><img
                        src="<?= base_url(); ?>images/image.png" alt="logo" style="height: 40px;" /><span
                        style="font-size: 18px;color: #f0eaea;font-family: ui-monospace;">ACCESS CARD</span></a>
                <a class=" close-btn toggle-sidebar" href="javascript:void(0)">
                    <svg class="svg-color">
                        <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#Category"></use>
                    </svg></a>
            </div>
            <div class="page-main-header col">
                <div class="header-left">
                    <form class="form-inline search-full col" action="#" method="get">
                        <div class="form-group w-100">
                            <div class="Typeahead Typeahead--twitterUsers">
                                <div class="u-posRelative">
                                    <input class="demo-input Typeahead-input form-control-plaintext w-100" type="text"
                                        placeholder="Search Admiro .." name="q" title="" autofocus="autofocus" />
                                    <div class="spinner-border Typeahead-spinner" role="status"><span
                                            class="sr-only">Loading...</span></div><i class="close-search"
                                        data-feather="x"></i>
                                </div>
                                <div class="Typeahead-menu"></div>
                            </div>
                        </div>
                    </form>
                    <div class="form-group-header d-lg-block d-none">
                        <div class="Typeahead Typeahead--twitterUsers">
                            <div class="u-posRelative d-flex align-items-center">
                                <input class="demo-input py-0 Typeahead-input form-control-plaintext w-100" type="text"
                                    placeholder="Type to Search..." name="q" title="" /><i
                                    class="search-bg iconly-Search icli"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="nav-right">
                    <ul class="header-right">

                        <li class="search d-lg-none d-flex"> <a href="javascript:void(0)">
                                <svg>
                                    <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#Search"></use>
                                </svg></a></li>



                        <li><a class="full-screen" href="javascript:void(0)">
                                <svg>
                                    <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#scanfull"></use>
                                </svg></a></li>
                        <li class="custom-dropdown"><a href="javascript:void(0)">
                                <svg>
                                    <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#bookmark"></use>
                                </svg></a>
                            <div class="custom-menu bookmark-dropdown py-0 overflow-hidden">
                                <h3 class="title bg-primary-light dropdown-title">Bookmark</h3>
                                <ul>
                                    <li>
                                        <form class="mb-0">
                                            <div class="input-group">
                                                <input class="form-control" type="text"
                                                    placeholder="Search Bookmark..." /><span class="input-group-text">
                                                    <svg class="svg-color">
                                                        <use
                                                            href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#Search">
                                                        </use>
                                                    </svg></span>
                                            </div>
                                        </form>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2 btn-activity-primary"><a href="index.html">
                                                <svg class="svg-color">
                                                    <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#cube">
                                                    </use>
                                                </svg></a></div>
                                        <div class="d-flex justify-content-between align-items-center w-100"><a
                                                href="index.html">Dashboard</a>
                                            <svg class="svg-color icon-star">
                                                <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#star"></use>
                                            </svg>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2 btn-activity-secondary"><a href="to-do.html">
                                                <svg class="svg-color">
                                                    <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#check">
                                                    </use>
                                                </svg></a></div>
                                        <div class="d-flex justify-content-between align-items-center w-100"><a
                                                href="to-do.html">To-do</a>
                                            <svg class="svg-color icon-star">
                                                <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#star"></use>
                                            </svg>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2 btn-activity-danger"><a href="apex_chart.html">
                                                <svg class="svg-color">
                                                    <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#pie">
                                                    </use>
                                                </svg></a></div>
                                        <div class="d-flex justify-content-between align-items-center w-100"><a
                                                href="apex_chart.html">Chart</a>
                                            <svg class="svg-color icon-star">
                                                <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#star"></use>
                                            </svg>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="cloud-design"><a class="cloud-mode">
                                <svg class="climacon climacon_cloudDrizzle" id="cloudDrizzle" version="1.1"
                                    viewBox="15 15 70 70">
                                    <g class="climacon_iconWrap climacon_iconWrap-cloudDrizzle">
                                        <g class="climacon_wrapperComponent climacon_wrapperComponent-drizzle">
                                            <path
                                                class="climacon_component climacon_component-stroke climacon_component-stroke_drizzle climacon_component-stroke_drizzle-left"
                                                d="M42.001,53.644c1.104,0,2,0.896,2,2v3.998c0,1.105-0.896,2-2,2c-1.105,0-2.001-0.895-2.001-2v-3.998C40,54.538,40.896,53.644,42.001,53.644z">
                                            </path>
                                            <path
                                                class="climacon_component climacon_component-stroke climacon_component-stroke_drizzle climacon_component-stroke_drizzle-middle"
                                                d="M49.999,53.644c1.104,0,2,0.896,2,2v4c0,1.104-0.896,2-2,2s-1.998-0.896-1.998-2v-4C48.001,54.54,48.896,53.644,49.999,53.644z">
                                            </path>
                                            <path
                                                class="climacon_component climacon_component-stroke climacon_component-stroke_drizzle climacon_component-stroke_drizzle-right"
                                                d="M57.999,53.644c1.104,0,2,0.896,2,2v3.998c0,1.105-0.896,2-2,2c-1.105,0-2-0.895-2-2v-3.998C55.999,54.538,56.894,53.644,57.999,53.644z">
                                            </path>
                                        </g>
                                        <g class="climacon_wrapperComponent climacon_wrapperComponent-cloud">
                                            <path
                                                class="climacon_component climacon_component-stroke climacon_component-stroke_cloud"
                                                d="M63.999,64.944v-4.381c2.387-1.386,3.998-3.961,3.998-6.92c0-4.418-3.58-8-7.998-8c-1.603,0-3.084,0.481-4.334,1.291c-1.232-5.316-5.973-9.29-11.664-9.29c-6.628,0-11.999,5.372-11.999,12c0,3.549,1.55,6.729,3.998,8.926v4.914c-4.776-2.769-7.998-7.922-7.998-13.84c0-8.836,7.162-15.999,15.999-15.999c6.004,0,11.229,3.312,13.965,8.203c0.664-0.113,1.336-0.205,2.033-0.205c6.627,0,11.998,5.373,11.998,12C71.997,58.864,68.655,63.296,63.999,64.944z">
                                            </path>
                                        </g>
                                    </g>
                                </svg>
                                <h3>15</h3>
                            </a></li>
                        <li class="profile-nav custom-dropdown">
                            <div class="user-wrap">
                                <div class="user-img"><img src="<?= base_url(); ?>assets/images/profile.png"
                                        alt="user" /></div>
                                <div class="user-content">
                                    <h6><?php echo $this->session->userdata('name'); ?></h6>
                                    <p class="mb-0"><i class="fa-solid fAdmina-chevron-down"></i></p>
                                </div>
                            </div>
                            <div class="custom-menu overflow-hidden">
                                <ul class="profile-body">
                                    <li class="d-flex">
                                        <svg class="svg-color">
                                            <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#Profile"></use>
                                        </svg><a class="ms-2" href="user-profile.html">Account</a>
                                    </li>
                                    <li class="d-flex">
                                        <svg class="svg-color">
                                            <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#Message"></use>
                                        </svg><a class="ms-2" href="letter-box.html">Inbox</a>
                                    </li>
                                    <li class="d-flex">
                                        <svg class="svg-color">
                                            <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#Document"></use>
                                        </svg><a class="ms-2" href="to-do.html">Task</a>
                                    </li>
                                    <li class="d-flex">
                                        <svg class="svg-color">
                                            <use href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#Login"></use>
                                        </svg><a class="ms-2" href="<?= base_url('login')?>">Log Out</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        <!-- Page Body Start-->
        <div class="page-body-wrapper">
            <!-- Page sidebar start-->
            <aside class="page-sidebar iconcolor-sidebar" data-sidebar-layout="iconcolor-sidebar">
                <div class="left-arrow disabled" id="left-arrow"><i data-feather="arrow-left"></i></div>
                <div class="main-sidebar" id="main-sidebar">

                    <ul class="sidebar-menu" id="simple-bar">
                        <li class="pin-title sidebar-main-title">
                            <div>
                                <h5 class="sidebar-title f-w-700">Pinned</h5>
                            </div>
                        </li>
                        <li class="sidebar-main-title">
                            <div>
                                <h5 class="lan-1 f-w-700 sidebar-title">General</h5>
                            </div>
                        </li>
                        <?php $menu = $this->MMenu->getMenuGroup($this->session->userdata('group_id'), "1");
                        if (isset($menu)) {
                            // echo $this->uri->segment(3);
                            $curr = $this->MMenu->getSubMenu2($this->uri->segment(2));
                            // echo $this->uri->segment(2) . "cek";
                            //echo var_dump($menu);
                        ?>
                            <?php foreach ($menu as $key => $row) {
                            ?>
                                <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link"
                                        href="javascript:void(0)">
                                        <svg class="stroke-icon">
                                            <use
                                                href="<?= base_url(); ?>assets/svg/iconly-sprite.svg#<?= trim($row['image']); ?>">
                                            </use>
                                        </svg>
                                        <h6><?= $row['title'] ?></h6><span class="badge">3</span><i
                                            class="iconly-Arrow-Right-2 icli"></i>
                                    </a>
                                    <ul class="sidebar-submenu">
                                        <?php $menu2 = $this->MMenu->getSubMenu($this->session->userdata('group_id'), $row['id']);
                                        $x2 = count($menu2) - 1;
                                        foreach ($menu2 as $key2 => $rowx) {
                                            if (isset($rowx['title'])) { ?>
                                                <li> <a
                                                        href="<?= base_url() . $rowx['folder'] . "/" . $rowx['url']; ?>"><?= $rowx['title']; ?></a>
                                                </li>
                                        <?php }
                                        }
                                        ?>
                                    </ul>
                                </li>
                        <?php }
                        } ?>

                    </ul>
                </div>
                <!-- <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div> -->
            </aside>
            <div style="height:90px">
            </div>
            <div class="page-body">


                <!-- Page sidebar end-->