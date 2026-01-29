<?php

require_once 'classes/Request.php';
require_once 'classes/Session.php';
require_once 'classes/validation/Validation.php';

use Route\To_Do_List\classes\Request\Request;
use Route\To_Do_List\classes\Session\Session;
use Route\To_Do_List\classes\validation\Validation;


$request = new Request;
$session = new Session;
$val = new Validation;

?>