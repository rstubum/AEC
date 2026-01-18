<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function generate_ticket_code($length = 8)
{
    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    return substr(str_shuffle($characters), 0, $length);
}
