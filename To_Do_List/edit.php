<?php
require_once 'inc/header.php';
require_once 'inc/connection.php';
require_once 'App.php'; 
?>
<?php 
//$session->destroy();
if($request->checkGet("id")){
    $id = $request->get("id");
    $query = $conn->prepare("select * from todo where id =:id");
    $query->bindParam(":id",$id,PDO::PARAM_INT);
     $query->execute();
    if($query->rowCount() > 0){
        $todo = $query->fetch(PDO::FETCH_ASSOC);
    }else{
        //$session->set("errors",["not found id"]);
        $request->header("index.php");
    }
}else{
    //$session->set("errors",["not found"]);
    $request->header("index.php");
}

?>

<body class="container w-50 mt-5">
<?php
require_once 'inc/errors.php';
require_once 'inc/success.php';
?>
    <form action="handle/edit.php?id=<?= $id ?>" method="post">
            <textarea type="text" class="form-control"  name="title" id="" placeholder="enter your note here"><?= $todo['title'] ?></textarea>
            <div class="text-center">
                <button type="submit" name="submit" class="form-control text-white bg-info mt-3 " >Update</button>
            </div>  
    </form>
</body>
</html>