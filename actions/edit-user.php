<?php

    include "../classes/User.php";     //inherit the class file
    $user = new User;                  //instanstiate an object
    $user->update($_POST, $_FILES);    //call the update() function

?>