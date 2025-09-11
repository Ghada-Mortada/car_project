<?php
include "design/header.php";
include "design/sidebar.php";

?>

<?php 

if(!isset($_GET['page'])){
    include "includes/users/user_view.php";
}
elseif($_GET['page'] == "add"){
    include "includes/users/user_add.php";
}
elseif($_GET['page'] == "edit"){
    include "includes/users/user_edit.php";
}
?>









<!-- <?php
include "design/footer.php";
?> -->
