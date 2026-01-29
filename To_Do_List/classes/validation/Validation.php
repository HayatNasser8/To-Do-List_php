<?php
namespace Route\To_Do_List\classes\validation;
require_once 'Required.php';
require_once 'Str.php';
// use Route\To_Do_List\classes\validation\Required;
// use Route\To_Do_List\classes\validation\Str;
class Validation{
    private $errors = [];
    public function validate($key,$value,$rules){
        foreach($rules as $rule){
            $rule = "Route\To_Do_List\classes\validation\\".$rule;
            $obj = new $rule ;
            $error = $obj->check($key,$value);

            if($error != false){
                $this->errors[] = $error;
            }
            //return $this->errors; 
        }
    }
    public function getError(){
        return $this->errors; 
    }
}


?>