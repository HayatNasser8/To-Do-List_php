<?php
namespace Route\To_Do_List\classes\Request;
///Applications/XAMPP/xamppfiles/htdocs/Route/To_Do_List
class Request{
    public function get($key){
        return(isset($_GET[$key]))?$_GET[$key]: "key not correct";
    }

    public function post($key){
        return(isset($_POST[$key]))?$_POST[$key]: "key not correct";
    }

    public function checkPost($key){
        return(isset($_POST[$key]));
    }

    public function checkGet($key){
        return(isset($_GET[$key]));
    }

    public function clean($key){
        return trim(htmlspecialchars($key));
    }

    public function header($file){
        return header("location:$file");
    }

}


?>