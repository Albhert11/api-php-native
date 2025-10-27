<?php
    $password = "223611195";

    $has= password_hash($password, PASSWORD_DEFAULT);

    if ($has) {echo"$has";}

    ?>