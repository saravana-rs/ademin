<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Custom extends BaseConfig
{
	public $contacttype = [
							'1' => 'Customer', 
							'2' => 'Staff', 
							'3' => 'Supplier',
							'4' => 'Sitelocation',
							'5' => 'Electrician',
							'6' => 'Partner',
						];

	public $status 	= [
						'1' => 'Active',
						'2' => 'Inactive',
					];


    public  $generatingtoken =[
			'username'=>"eturnity_2024",
			'password'=>"Deb@2425#"
		];

	public $eventname 	= [
							'1' => 'Add',
							'2' => 'Edit',
							'3' => 'Delete',
							'4' => 'Copy',
						];
						
	public $mode 		= [
							'1' => 'Automatic',
							'2' => 'Manual',
						];


}