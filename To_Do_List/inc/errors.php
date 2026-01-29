<?php
if($session->check("errors")):
    foreach($session->get("errors") as $error):?>
        <div class="alert alert-danger">
        <?= $error  ?>
        </div>

        
        <?php
    endforeach;
endif;
$session->remove("errors");
?>