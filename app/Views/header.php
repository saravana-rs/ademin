<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta name="title" content="ADEmin Panel">
    <meta name="description" content="ADEmin Panel">
    <meta name="keywords" content="ADEmin Panel">
    <meta http-equiv="cache-control" content="no-cache" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <meta http-equiv="cache-control" content="max-age=0" /> 
    <meta http-equiv="expires" content="0" /> 
    <meta http-equiv="pragma" content="no-cache" />
    <title>ADEmin</title>
    <link rel="icon" href="" type="image/x-icon" />
    <link href="<?= base_url() ?>/assets/public/css/styles.css?v=0.1" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>/assets/public/css/fileupload_style.css">
    <link href='https://fonts.googleapis.com/css?family=Ubuntu:300,400,700,400italic' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Oswald:400,300,700' rel='stylesheet' type='text/css'>
    <script  src="<?php echo base_url('/assets/js/jquery-1.9.1.min.js'); ?>"></script>
    <link rel="stylesheet" href="https://harvesthq.github.io/chosen/chosen.css">
</head>
<body>
    <div id="top">
        <div class="wrapper">
            <a href="<?= base_url() ?>" title="" class="logo">
                <img height="100" width="200" src="<?= base_url() ?>/assets/public/images/ademin-logo.png" alt="ADEmin logo" />
            </a>
            <!-- Right top nav -->
            <nav>
                <div class="mainNav">
                    <!-- Main nav -->
                    <ul class="nav">
                        <li class="dropdown">
                            <a href="#" title="">
                            <img src="<?= base_url('/assets/public/images/icons/mainnav/dashboard.png') ?>" alt="Dashboard Icon" />
<span>ITEMS</span>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>items/view_invdb">InvdbMenu</a></li>
                                <li><a href="<?= base_url() ?>items/view_gakdb">GakdbMenu</a></li>
                                <li><a href="<?= base_url() ?>items/view_pvmoduledb">PvmoduledbMenu</a></li>
                                <li><a href="<?= base_url() ?>items/view_mountsystdb">MountsystdbMenu</a></li>
                                <li><a href="<?= base_url() ?>items/view_batdb">BatdbMenu</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>public/images/icons/mainnav/dashboard.png" alt="" /><span>PROJECT</span>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>cockpit/view_cockpit">CockpitMenu</a></li>
                                <li><a href="<?= base_url() ?>project/view_project">ProjectMenu</a></li>
                                <li><a href="<?= base_url() ?>project/view_pvsite">PvsiteMenu</a></li>
                                <li><a href="<?= base_url() ?>project/view_string">StringMenu</a></li>
                                <li><a href="<?= base_url() ?>project/view_gak">GakMenu</a></li>
                                <li><a href="<?= base_url() ?>project/view_inverter">InverterMenu</a></li>
                                <li><a href="<?= base_url() ?>project/view_mountsyst">MountsystMenu</a></li>
                                <li><a href="<?= base_url() ?>project/view_generatorplane">GeneratorPlaneMenu</a></li>
                                <li><a href="<?= base_url() ?>project/view_battery">BatteryMenu</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span>CONTACTS</span>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>contacts/view_contact">ContactMenu</a></li>
                                <li><a href="<?= base_url() ?>contacts/view_user">UserMenu</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span>VARIOUS</span>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>requests/view_esti">ESTI</a></li>
                                <li><a href="<?= base_url() ?>requests/view_eea">EEA</a></li>
                                <li><a href="<?= base_url() ?>requests/view_keveiv">Keveiv</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span>Export</span>
                            </a>
                            <ul class="sub-menu">
                                <!-- <li><a href="<?= base_url() ?>requests/view_esti">ESTI</a></li>
                                <li><a href="<?= base_url() ?>requests/view_eea">EEA</a></li>
                                <li><a href="<?= base_url() ?>requests/view_keveiv">Keveiv</a></li> -->
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span>Setting</span>
                            </a>
                            <ul class="sub-menu">
                                <!-- <li><a href="<?= base_url() ?>requests/view_esti">ESTI</a></li>
                                <li><a href="<?= base_url() ?>requests/view_eea">EEA</a></li>
                                <li><a href="<?= base_url() ?>requests/view_keveiv">Keveiv</a></li> -->
                            </ul>
                        </li>
                        <li>
                           <a href="<?php echo base_url() ?>logout" title="">
                            <img src="<?= base_url('/assets/public/images/icons/mainnav/logout.png') ?>"  alt="" />
                              <span>Logout</span>
                           </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</body>
</html>
