<?php
require_once '../inc/connection.php';
require_once '../App.php';

//submit
// if($request->checkPost("submit")){
//     //catch
//     $title = $request->clean($request->post("title"));
//     // $val->validate('title',$title,["Required","Str"]);
//     // $err = $val->getError();
//     // var_dump($err);
//     //validation
//     $val->validate("title",$title,["Required","Str"]);
//     //print_r($title);
//     $errors = $val->getError();

//     if(empty($errors)){
//         $query =$conn->prepare("insert into todo(`title`) values(:title)");
//         $query->bindParam(":title",$title,PDO::PARAM_STR);
//         $output = $query->execute();
//         if($output){
//             $session->set("success","data inserted successfully");
//             $request->header("../index.php");
//         }else{
//             $session->set("errors",$errors);
//             $request->header("../index.php");
//         } 
//         $request->header("../index.php");
//     }
//     else{
//         //storg error on session 
//     $session->set("errors",$errors);
//          //redirect index
//     $request->header("../index.php");

//     }
// }else{
    
//     $request->header("../index.php");
// }
// //insert
// //return rerros


// if($request->checkPost("submit")){
//     //catch
//     $title = $request->clean($request->post("title"));
//     //validation
//     $val->validate("title", $title, ["Required", "Str"]);
//     $errors = $val->getError();
//     if(empty($errors)){
//         $query = $conn->prepare("insert into todo(`title`) values(:title)");
//         $query->bindParam(":title", $title, PDO::PARAM_STR);
//         $output = $query->execute();
//         if($output){
//             $session->set("success", "data inserted successfully");
//             $request->header("../index.php");
//         } else {
//             $session->set("errors", $errors);
//             $request->header("../index.php");
//         }
//     } else {
//         //store error in session
//         $session->set("errors", $errors);
//         //redirect to index
//         $request->header("../index.php");
//     }
// } else {
//     $request->header("../index.php");
// }
