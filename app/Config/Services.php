<?php

namespace Config;

use App\Services\Eturnity_api;
use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function eturnityApi($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('eturnityApi');
        }

        return new Eturnity_api();
    }
}
