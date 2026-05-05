<?php



function getUserID($id = '')
{
	$userDetails = getuserdetails($id);

	if ($userDetails) {
		return $userDetails['user_id'];
	} else {
		return false;
	}
}


function getuserdetails($id = '')
{

	$users = new \App\Models\Common\Users;

	if ($id != '') {
		$userid = $id;
	} else {
		$userid = getSiteDetails('user_id');
	}

	if (isset($userid)) {
		$result = $users->getUsers('row', ['users'], ['user_id' => $userid]);
		if ($result) {
			return $result;
		} else {
			return false;
		}
	} else {
		return false;
	}

}

function getSiteDetails($data = '')
{
	if ($data != '')
		return isset(session()->get('sitedetails')[$data]) ? session()->get('sitedetails')[$data] : '';
	else
		return session()->get('sitedetails');
}




function get_eternity_config()
{
	// Load the configuration file
	 $base_url = 'https://instance-2.eturnity.io/ext_api/';
	 $username = 'hassler_ext_api_user';
	 $password = 'Nra7x6w8%B';

	return [
		'baseUrl' => $base_url,
		'username' => $username,
		'password' => $password,
	];
}

