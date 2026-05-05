<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();
helper('custom_helper');

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}


$routes = Services::routes();


/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('AuthController\Auth');
$routes->setDefaultMethod('loginForm');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

$routes->get('/', 'AuthController\Auth::loginForm');
$routes->get('logout','AuthController\Auth::logout');

$routes->post('ademin_action', 'AuthController\Auth::login');
$routes->get('dashboard', 'Home\Index::index', ['filter' => 'authentication']);

// <---  Project Section  --->


// Pvsite 



//  String
$routes->group('project', ['filter' => 'authentication'], function ($routes) {

	$routes->get('view_pvsite','Project\Pvsite\Index::index');
	$routes->match(['get', 'post'],'pvsite/action','Project\Pvsite\Index::action');
	$routes->match(['get', 'post'],'pvsite/action/(:num)','Project\Pvsite\Index::action/$1');
	$routes->match(['get', 'post'],'pvsite/copy_action/(:num)','Project\Pvsite\Index::copy_action/$1');
	$routes->post('pvsite/DTpvsite', 'Project\Pvsite\Index::DTpvsite');
	$routes->post('pvsite/delete', 'Project\Pvsite\Index::delete');

	$routes->get('view_string', 'Project\String\Index::view_string');
	$routes->match(['get', 'post'],'string/action', 'Project\String\Index::action');
	$routes->get('string/action/(:num)', 'Project\String\Index::action/$1');
	$routes->match(['get', 'post'],'string/pvmodule', 'Project\String\Index::pvmodule');
	$routes->post('string/DTstring', 'Project\String\Index::DTstring');
	$routes->post('string/DTpvmodule', 'Project\String\Index::DTpvmodule');
	$routes->post('string/update_pvmodule', 'Project\String\Index::update_pvmodule');
	$routes->post('string/pvmodule_dropdown', 'Project\String\Index::pvmodule_dropdown');
	$routes->post('string/delete', 'Project\String\Index::delete');
	$routes->get('string/copy_action/(:num)', 'Project\String\Index::copy_action/$1');

	//Pvmodule
	$routes->get('view_pvmodule', 'Project\Pvmodule\Index::index');
	$routes->post('pvmodule/DTpvmodule', 'Project\Pvmodule\Index::DTpvmodule');
	$routes->match(['get', 'post'],'pvmodule/action', 'Project\Pvmodule\Index::action');
	$routes->get('pvmodule/action/(:num)', 'Project\Pvmodule\Index::action/$1');
	$routes->post('pvmodule/addstring', 'Project\Pvmodule\Index::addstring');
	$routes->post('pvmodule/addpvmoduledb', 'Project\Pvmodule\Index::addpvmoduledb');
	$routes->post('pvmodule/delete', 'Project\Pvmodule\Index::delete');
	$routes->get('pvmodule/copy_action/(:num)', 'Project\Pvmodule\Index::copy_action/$1');

	//Mountsyst
	$routes->get('view_mountsyst', 'Project\Mountsyst\Index::index');
	$routes->post('mountsyst/DTmountsyst', 'Project\Mountsyst\Index::DTmountsyst');
	$routes->match(['get', 'post'],'mountsyst/action', 'Project\Mountsyst\Index::action');
	$routes->get('mountsyst/action/(:num)', 'Project\Mountsyst\Index::action/$1');
	$routes->get('mountsyst/copy_action/(:num)', 'Project\Mountsyst\Index::copy_action/$1');
	$routes->post('mountsyst/delete', 'Project\Mountsyst\Index::delete');
	$routes->post('mountsyst/calculation', 'Project\Mountsyst\Index::calculation');

	//Generatorplane
	$routes->get('view_generatorplane', 'Project\Generatorplane\Index::index');
	$routes->post('generatorplane/DTgeneratorplane', 'Project\Generatorplane\Index::DTgeneratorplane');
	$routes->match(['get', 'post'],'generatorplane/action', 'Project\Generatorplane\Index::action');
	$routes->get('generatorplane/action/(:num)', 'Project\Generatorplane\Index::action/$1');
	$routes->get('generatorplane/copy_action/(:num)', 'Project\Generatorplane\Index::copy_action/$1');
	$routes->post('generatorplane/delete', 'Project\Generatorplane\Index::delete');
	$routes->post('generatorplane/addpvmodule', 'Project\Generatorplane\Index::addpvmodule');
	$routes->post('generatorplane/addstring', 'Project\Generatorplane\Index::addstring');
	$routes->post('generatorplane/calculation', 'Project\Generatorplane\Index::calculation');

	//Battery
	$routes->get('view_battery', 'Project\Battery\Index::index');
	$routes->post('battery/DTbattery', 'Project\Battery\Index::DTbattery');
	$routes->match(['get', 'post'],'battery/action', 'Project\Battery\Index::action');
	$routes->get('battery/action/(:num)', 'Project\Battery\Index::action/$1');
	$routes->get('battery/copy_action/(:num)', 'Project\Battery\Index::copy_action/$1');
	$routes->post('battery/delete', 'Project\Battery\Index::delete');
	$routes->post('battery/addinverter', 'Project\Battery\Index::addinverter');
	$routes->post('battery/calculation', 'Project\Battery\Index::calculation');

	//Chargingstation
	$routes->get('chargingstation', 'Project\Chargingstation\Index::index');
	$routes->post('chargingstation/DTchargingstation', 'Project\Chargingstation\Index::DTchargingstation');
	$routes->match(['get', 'post'],'chargingstation/action', 'Project\Chargingstation\Index::action');
	$routes->get('chargingstation/action/(:num)', 'Project\Chargingstation\Index::action/$1');
	$routes->get('chargingstation/copy_action/(:num)', 'Project\Chargingstation\Index::copy_action/$1');
	$routes->post('chargingstation/delete', 'Project\Chargingstation\Index::delete');
	$routes->post('chargingstation/addpvmodule', 'Project\Chargingstation\Index::addpvmodule');
	$routes->post('chargingstation/calculation', 'Project\Chargingstation\Index::calculation');

	//Ems
	$routes->get('ems', 'Project\Ems\Index::index');
	$routes->post('ems/DTems', 'Project\Ems\Index::DTems');
	$routes->match(['get', 'post'],'ems/action', 'Project\Ems\Index::action');
	$routes->get('ems/action/(:num)', 'Project\Ems\Index::action/$1');
	$routes->get('ems/copy_action/(:num)', 'Project\Ems\Index::copy_action/$1');
	$routes->post('ems/delete', 'Project\Ems\Index::delete');
	$routes->post('ems/addpvmodule', 'Project\Ems\Index::addpvmodule');
	$routes->post('ems/calculation', 'Project\Ems\Index::calculation');

	// Inverter
	$routes->get('view_inverter', 'Project\Inverter\Index::index');
	$routes->post('inverter/DTinverter', 'Project\Inverter\Index::DTinverter');
	$routes->match(['get', 'post'],'inverter/action/(:num)','Project\Inverter\Index::action/$1');
	$routes->match(['get', 'post'],'inverter/action','Project\Inverter\Index::action');
	$routes->get('inverter/copy_action/(:num)', 'Project\Inverter\Index::copy_action/$1');
	$routes->post('inverter/delete', 'Project\Inverter\Index::delete');
});



// Cockpit
$routes->get('cockpit/view_cockpit', 'Project\Cockpit\Index::index' ,['filter' => 'authentication']);
$routes->post('cockpit/overview_project', 'Project\Cockpit\Index::overview_project');



// END  

// <---  Items Section  --->
$routes->group('items', ['filter' => 'authentication'], function ($routes) {
	//Pvmoduledb
	$routes->get('view_pvmoduledb', 'Items\Pvmodule\Index::index');
	$routes->match(['get', 'post'],'pvmodule/action', 'Items\Pvmodule\Index::action');
	$routes->get('pvmodule/action/(:num)', 'Items\Pvmodule\Index::action/$1');
	$routes->post('pvmodule/DTpvmoduledb', 'Items\Pvmodule\Index::DTpvmoduledb');
	$routes->post('pvmodule/delete', 'Items\Pvmodule\Index::delete');
	$routes->get('pvmodule/copy_action/(:num)', 'Items\Pvmodule\Index::copy_action/$1');

	//Optimizerdb
	$routes->get('optimizerdb', 'Items\Optimizer\Index::index');
	$routes->match(['get', 'post'],'optimizer/action', 'Items\Optimizer\Index::action');
	$routes->get('optimizer/action/(:num)', 'Items\Optimizer\Index::action/$1');
	$routes->post('optimizer/DToptimizerdb', 'Items\Optimizer\Index::DToptimizerdb');
	$routes->post('optimizer/delete', 'Items\Optimizer\Index::delete');
	$routes->get('optimizer/copy_action/(:num)', 'Items\Optimizer\Index::copy_action/$1');

	//Invdb
	$routes->get('view_invdb', 'Items\Invdb\Index::index');
	$routes->post('invdb/DTinvdb', 'Items\Invdb\Index::DTinvdb');
	$routes->match(['get', 'post'],'add_invdb', 'Items\Invdb\Index::action');
	$routes->post('invdb/delete', 'Items\Invdb\Index::delete');
	$routes->get('invdb/action/(:num)', 'Items\Invdb\Index::action/$1');
	$routes->get('invdb/copy_action/(:num)', 'Items\Invdb\Index::copy_action/$1');

	//  Batdb items
	$routes->get('view_batdb', 'Items\Batdb\Index::index');
	$routes->post('batdb/DTbatdb', 'Items\Batdb\Index::DTbatdb');
	$routes->match(['get', 'post'],'add_batdb','Items\Batdb\Index::action');
	$routes->post('batdb/delete', 'Items\Batdb\Index::delete');
	$routes->get('batdb/action/(:num)', 'Items\Batdb\Index::action/$1');
	$routes->get('batdb/copy_action/(:num)', 'Items\Batdb\Index::copy_action/$1');

	//  Mountsystdb items
	$routes->get('view_mountsystdb', 'Items\Mountsystdb\Index::index');
	$routes->post('mountsystdb/DTmountsystdb', 'Items\Mountsystdb\Index::DTmountsystdb');
	$routes->match(['get', 'post'],'add_mountsystdb','Items\Mountsystdb\Index::action');
	$routes->post('mountsystdb/delete', 'Items\Mountsystdb\Index::delete');
	$routes->get('mountsystdb/action/(:num)', 'Items\Mountsystdb\Index::action/$1');
	$routes->get('mountsystdb/copy_action/(:num)', 'Items\Mountsystdb\Index::copy_action/$1');

	// Chargingstationdb
	$routes->get('view_chargingstationdb', 'Items\Chargingstationdb\Index::index');
	$routes->post('chargingstationdb/DTchargingstationdb', 'Items\Chargingstationdb\Index::DTchargingstationdb');
	$routes->match(['get', 'post'],'add_chargingstationdb', 'Items\Chargingstationdb\Index::action');
	$routes->match(['get', 'post'],'chargingstationdb/action/(:num)', 'Items\Chargingstationdb\Index::action/$1');
	$routes->match(['get', 'post'],'chargingstationdb/copy_action/(:num)', 'Items\Chargingstationdb\Index::copy_action/$1');
	$routes->post('chargingstationdb/delete', 'Items\Chargingstationdb\Index::delete');

	// Chargingstationdb
	$routes->get('view_chargingstationdb', 'Items\Chargingstationdb\Index::index');
	$routes->post('chargingstationdb/DTchargingstationdb', 'Items\Chargingstationdb\Index::DTchargingstationdb');
	$routes->match(['get', 'post'],'add_chargingstationdb', 'Items\Chargingstationdb\Index::action');
	$routes->match(['get', 'post'],'chargingstationdb/action/(:num)', 'Items\Chargingstationdb\Index::action/$1');
	$routes->match(['get', 'post'],'chargingstationdb/copy_action/(:num)', 'Items\Chargingstationdb\Index::copy_action/$1');
	$routes->post('chargingstationdb/delete', 'Items\Chargingstationdb\Index::delete');

	// Emsdb
	$routes->get('view_emsdb', 'Items\Emsdb\Index::index');
	$routes->post('emsdb/DTemsdb', 'Items\Emsdb\Index::DTemsdb');
	$routes->match(['get', 'post'],'add_emsdb', 'Items\Emsdb\Index::action');
	$routes->match(['get', 'post'],'emsdb/action/(:num)', 'Items\Emsdb\Index::action/$1');
	$routes->match(['get', 'post'],'emsdb/copy_action/(:num)', 'Items\Emsdb\Index::copy_action/$1');
	$routes->post('emsdb/delete', 'Items\Emsdb\Index::delete');

});
// Gakdb items
$routes->get('items/view_gakdb', 'Items\Gakdb\Index::index');
$routes->post('gakdb/DTgakdb', 'Items\Gakdb\Index::DTgakdb');
$routes->match(['get', 'post'],'items/add_gakdb','Items\Gakdb\Index::action');
$routes->post('gakdb/delete', 'Items\Gakdb\Index::delete');
$routes->get('gakdb/action/(:num)', 'Items\Gakdb\Index::action/$1');
$routes->get('gakdb/copy_action/(:num)', 'Items\Gakdb\Index::copy_action/$1');

//  END

$routes->group('contact', ['filter' => 'authentication'], function ($routes) {
	// <--- Contact section  --->
	$routes->get('view_contact', 'Contact\Index::view_contact');
	$routes->match(['get', 'post'],'action', 'Contact\Index::action');
	$routes->get('action/(:num)', 'Contact\Index::action/$1');
	$routes->post('DTcontact', 'Contact\Index::DTcontact');
	$routes->post('delete', 'Contact\Index::delete');
	$routes->get('export/(:num)', 'Contact\Index::export/$1');
	$routes->get('copy_action/(:num)', 'Contact\Index::copy_action/$1');

	// <--- User section --->
	$routes->get('view_user', 'Contact\User\Index::index');
	$routes->match(['get', 'post'],'user/action', 'Contact\User\Index::action');
	$routes->get('user/action/(:num)', 'Contact\User\Index::action/$1');
	$routes->post('user/DTuser', 'Contact\User\Index::DTuser');
	$routes->match(['get', 'post'],'user/password', 'Contact\User\Index::password');
	$routes->match(['get', 'post'],'user/status', 'Contact\User\Index::status');
	$routes->get('user/password/(:num)', 'Contact\User\Index::password/$1');
	$routes->get('user/status/(:num)', 'Contact\User\Index::status/$1');

	// END
});

// <--- Various section  --->
$routes->group('various', ['filter' => 'authentication'], function ($routes) {
	// Various Logbook
	$routes->get('view_logbook', 'Various\Logbook\Index::index', ['filter' => 'authentication']);
	$routes->post('logbook/DTlogbook', 'Various\Logbook\Index::DTlogbook', ['filter' => 'authentication']);
	$routes->match(['get', 'post'],'logbook/action', 'Various\Logbook\Index::action', ['filter' => 'authentication']);

	// Various Contacttype
	$routes->get('view_contacttype', 'Various\Contacttype\Index::index');
	$routes->post('contact_type/DTcontact_type', 'Various\Contacttype\Index::DTcontact_type');
	$routes->match(['get', 'post'],'contact_type/action', 'Various\Contacttype\Index::action');
	$routes->get('contact_type/action/(:num)', 'Various\Contacttype\Index::action/$1');

	// Various SPD type 
	$routes->get('view_spdtype', 'Various\Spdtype\Index::index');
	$routes->post('spdtype/DTspdtype', 'Various\Spdtype\Index::DTspdtype');
	$routes->match(['get', 'post'],'add_spdtype', 'Various\Spdtype\Index::action');
	$routes->match(['get', 'post'],'spdtype/action/(:num)', 'Various\Spdtype\Index::action/$1');

	// Various Constructiontype 
	$routes->get('view_constructiontype', 'Various\Constructiontype\Index::index');
	$routes->post('constructiontype/DTconstructiontype','Various\Constructiontype\Index::DTconstructiontype');
	$routes->match(['get', 'post'],'add_constructiontype', 'Various\Constructiontype\Index::action');
	$routes->match(['get', 'post'],'constructiontype/action', 'Various\Constructiontype\Index::action');
	$routes->get('constructiontype/action/(:num)', 'Various\Constructiontype\Index::action/$1');
});

// <--- Export section --->
$routes->group('export', ['filter' => 'authentication'], function ($routes) {
	$routes->get('view_export', 'Export\Index::index');
	$routes->post('add_type', 'Export\Index::add_type');
	$routes->match(['get', 'post'],'index', 'Export\Index::index');
	$routes->get('export_logbook', 'Export\Index::view_history');
	$routes->post('DThistory', 'Export\Index::DThistory');
});




// <--- Upload section --->
$routes->group('uploads', ['filter' => 'authentication'], function ($routes) {
	$routes->get('abacus','Uploads\Abacus\Index::index');
	$routes->match(['get', 'post'],'abacus/action','Uploads\Abacus\Index::action');

});

// END

// <--- Settings section  --->
$routes->match(['get', 'post'],'settings/viewsettings', 'Settings\Index::index', ['filter' => 'authentication']);
// END


// Ajax 
$routes->post('/ajax/get_project_variant', 'Common\Ajax::get_project_variants');
$routes->post('/ajax/get_project_revenue', 'Common\Ajax::get_project_revenue');
$routes->post('ajax/get_contact', 'Common\Ajax::get_contactdetails');
$routes->post('ajax/site_linked_string', 'Common\Ajax::site_linked_string');
$routes->post('ajax/site_startup_date', 'Common\Ajax::site_startup_date');

$routes->post('ajax/pvsite_coordinates', 'Common\Ajax::pvsite_coordinates');



// Location
$routes->post('/ajax/location_dt', 'Common\Ajax::location_api_geo');
$routes->post('ajax/getting_coordinates', 'Common\Ajax::getting_coordinates');
$routes->post('ajax/getting_lotnumber', 'Common\Ajax::getting_lotnumber');
$routes->post('ajax/getting_high_correction', 'Common\Ajax::getting_high_correction');


// Webhook_listener
$routes->match(['get', 'post'],'webhook_listener', 'Common\Ajax::webhook_listener');
$routes->get('project_status', 'Common\Ajax::project_status');

// Cron 
$routes->get('site_computervalues','Common\Cron::site');


//Generate-token
$routes->match(['get', 'post'],'generate-token','Common\Ajax::generateToken');


//Sync contacts
$routes->get('googlecontacts/add', 'Googlecontacts::addContact');
$routes->get('googlecontacts/oauth2callback', 'Googlecontacts::oauth2callback');




