<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Kreait\Firebase\Factory;

class Firebase_lib {
    protected $auth;

    public function __construct() {
        // Path ke file JSON yang kamu simpan sebelumnya
        $keyPath = APPPATH . 'config/firebase_key.json';

        $factory = (new Factory())->withServiceAccount($keyPath);

        $this->auth = $factory->createAuth();
    }

    public function getAuth() {
        return $this->auth;
    }
}