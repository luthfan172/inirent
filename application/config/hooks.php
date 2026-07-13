<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/userguide3/general/hooks.html
|
*/

$hook['post_system'] = array(
    'class'    => 'AutoActivateHook',
    'function' => 'activate_orders',
    'filename' => 'auto_activate.php',
    'filepath' => 'hooks'
);
