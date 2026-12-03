<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    public string $serverKey    = '';
    public string $clientKey    = '';
    public bool   $isProduction = false;
    public bool   $isSanitized  = true;
    public bool   $is3ds        = true;

    public function __construct()
    {
        parent::__construct();
        $this->serverKey    = env('midtrans.serverKey', '');
        $this->clientKey    = env('midtrans.clientKey', '');
        $this->isProduction = (bool) env('midtrans.isProduction', false);
    }
}