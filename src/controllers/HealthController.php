<?php
namespace Src\Controllers;

class HealthController extends BaseController {
    public function show() { $this->ok([ 'status' => 'ok',
            'version' => '1.0.0',
            'app_env' => $this->config['app']['env'] ?? 'production',
            'time' => date('c')]);}
    }