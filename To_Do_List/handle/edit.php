<?php

require_once '../inc/connection.php';
require_once '../App.php';
//id  , submit
if($request->checkGet('id') && $request->checkPost("submit")){
    $id = $request->get('id');
    $title = $request->clean($request->post("title"));
    //validation;
   // $validation->validate("title",$title,["Required","Str"]);
    $errors = $validation->getError();
    var_dump($errors);

    if(empty($errors)){
        $query =$conn->prepare("update todo set `title` =:title where id = :id");
        $query->bindParam(":title",$title,PDO::PARAM_STR);
        $query->bindParam(":id",$id,PDO::PARAM_INT);
        $output = $query->execute();
        if($output){
            $session->set("success","data updated successfuly");
            $request->header("../index.php");
        }else{
            $session->set("errors",["error"]);
            $request->header("../edit.php?id=$id");
        }
    
    }else{
        $session->set("errors",$errors);
         //redirect index
        $request->header("../edit.php?id=$id");
    }


}else{

    //redirect index
    $request->header("../index.php");
}