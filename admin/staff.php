<?php
include "design/header.php";
include "design/sidebar.php";

?>

<?php 

if(!isset($_GET['page'])){
    include "includes/staff/staff_view.php";
}
elseif($_GET['page'] == "add"){
    include "includes/staff/staff_add.php";
}
elseif($_GET['page'] == "edit"){
    include "includes/staff/staff_edit.php";
}
?>









<!-- <?php
include "design/footer.php";
?> -->
