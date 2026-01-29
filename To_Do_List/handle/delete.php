<?php

require_once '../inc/connection.php';
require_once '../App.php';
//id  , submit
if($request->checkGet('id')){
    $id = $request->get('id');
    $query =$conn->prepare("select id from todo where id = :id");
    $query->bindParam(":id",$id,PDO::PARAM_INT);
    $query->execute();
    if($query->rowCount()>0){
        $query =$conn->prepare("delete from todo where id = :id");
        $query->bindParam(":id",$id,PDO::PARAM_INT);
        $output = $query->execute();
        if($output){
            $session->set("success","data deleted successfully");
            $request->header("../index.php");
        }else{
            $session->set("errors",["error"]);
            $request->header("../edit.php?id=$id");
        }
    
    }else{
        $session->set("errors",["not found"]);
        $request->header("../index.php");
    }

}else{
    $session->set("errors",["not found"]);
    $request->header("../index.php");
    

}