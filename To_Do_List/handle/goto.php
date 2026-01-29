<?php

require_once '../inc/connection.php';
require_once '../App.php';
//id  , submit
if($request->checkGet('id') && $request->checkGet("name")){
    $id = $request->get('id');
    $status = $request->get('name');
  

    $query =$conn->prepare("select id from todo where id = :id");
    $query->bindParam(":id",$id,PDO::PARAM_INT);
    $query->execute();
    
    if($query->rowCount()>0){
        $query =$conn->prepare("update todo set `status` =:status where id = :id");
        $query->bindParam(":status",$status,PDO::PARAM_STR);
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
        $session->set("errors",["not found"]);
        $request->header("../index.php");
    }
}
else{

    //redirect index
    $request->header("../index.php");
}