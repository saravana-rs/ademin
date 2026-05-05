
   

    <div id="top">
        <div class="wrapper">
            <a href="<?= base_url("dashboard") ?>" title="" class="logo">
                <img height="100" width="200" src="<?= base_url() ?>/assets/public/images/ademin_new_logo2.0.jpg" alt="ADEmin logo" />
            </a>
            <!-- Right top nav -->
            <nav>
                <div class="mainNav">
                    <!-- Main nav -->
                    <ul class="nav">
                        <li class="dropdown">
                            <a href="#" title="">
                            <img src="<?= base_url('/assets/public/images/icons/mainnav/dashboard.png') ?>" alt="Dashboard Icon" />
                            <span><?= lang('messages.Items'); ?></span>
                            </a>

                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>items/view_invdb"><?= lang('messages.InvdbMenu'); ?></a></li>
                                <!-- <li><a href="<?= base_url() ?>items/view_gakdb">Gakdb</a></li> -->
                                <li><a href="<?= base_url() ?>items/view_pvmoduledb"><?= lang('messages.PvmoduledbMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>items/view_mountsystdb"><?= lang('messages.MountsysdbMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>items/view_batdb"><?= lang('messages.BatdbMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>items/optimizerdb"><?= lang('messages.OptimizerdbMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>items/view_chargingstationdb"><?= lang('messages.ChargingstationdbMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>items/view_emsdb"><?= lang('messages.EmsdbMenu'); ?></a></li>
                            </ul>
                        </li> 
                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span><?= lang('messages.Project'); ?></span>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>cockpit/view_cockpit"><?= lang('messages.CockpitMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>project/view_pvsite"><?= lang('messages.PvsiteMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>project/view_string"><?= lang('messages.StringMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>project/view_pvmodule"><?= lang('messages.PvmoduleMenu'); ?></a></li>
                                <!-- <li><a href="<?= base_url() ?>project/view_gak">Gak</a></li> -->
                                <li><a href="<?= base_url() ?>project/view_inverter"><?= lang('messages.InverterMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>project/view_mountsyst"><?= lang('messages.MountsystMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>project/view_generatorplane"><?= lang('messages.GeneratorMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>project/view_battery"><?= lang('messages.BatteryMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>project/chargingstation"><?= lang('messages.ChargingstationMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>project/ems"><?= lang('messages.EmsMenu'); ?></a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span><?= lang('messages.Contacts'); ?></span>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>contact/view_contact"><?= lang('messages.ContactsMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>contact/view_user"><?= lang('messages.UserMenu'); ?></a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span><?= lang('messages.Various'); ?></span>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>various/view_logbook"><?= lang('messages.LogbookMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>various/view_contacttype"><?= lang('messages.ContacttypeMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>various/view_spdtype"><?= lang('messages.spdtypeMenu'); ?></a></li>
                                <li><a href="<?= base_url() ?>various/view_constructiontype"><?= lang('messages.ConstructiontypeMenu'); ?></a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="<?= base_url() ?>export/view_export" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span><?= lang('messages.Export'); ?></span>
                            </a>
                            <ul class="sub-menu">
                                <!-- <li><a href="<?= base_url() ?>requests/view_esti">ESTI</a></li>
                                <li><a href="<?= base_url() ?>requests/view_eea">EEA</a></li>
                                <li><a href="<?= base_url() ?>requests/view_keveiv">Keveiv</a></li> -->
                            </ul>
                        </li>


                        <li class="dropdown">
                            <a href="javascript:void(0);" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span>Uploads</span>
                            </a>
                            <ul class="sub-menu">
                                <li><a href="<?= base_url() ?>uploads/abacus">Abacus</a></li>
                                <!-- <li><a href="<?= base_url() ?>contact/view_user"></a></li> -->
                            </ul>
                        </li>

                        <li class="dropdown">
                            <a href="<?= base_url() ?>settings/viewsettings" title="">
                                <img src="<?= base_url() ?>/assets/public/images/icons/mainnav/dashboard.png" alt="" /><span><?= lang('messages.Settings'); ?></span>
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
                              <span><?= lang('messages.Logout'); ?></span>
                           </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
