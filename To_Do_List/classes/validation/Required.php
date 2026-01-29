<?php
namespace  Route\To_Do_List\classes\validation;
require_once 'Validator.php';
use Route\To_Do_List\classes\validation\Validator;
class Required implements Validator{
    public function check($key,$value){
        if(empty($value)){
            return "$key is required";
        }else{
            return false;
        }
    }
}

?>