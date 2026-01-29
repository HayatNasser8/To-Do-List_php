<?php
namespace  Route\To_Do_List\classes\validation;
require_once 'Validator.php';
use Route\To_Do_List\classes\validation\Validator;
class Str implements Validator{ 
    public function check($key,$value){
        if(is_numeric($value)){
            return "$key is must be string";
        }else{
            return false;
        }
    }
}

?>