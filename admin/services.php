<?php
include "design/header.php";
include "design/sidebar.php";

?>

<?php 

if(!isset($_GET['page'])){
    include "includes/services/services_view.php";
}
elseif($_GET['page'] == "add"){
    include "includes/services/services_add.php";
}
elseif($_GET['page'] == "edit"){
    include "includes/services/services_edit.php";
}
?>









<!-- <?php
include "design/footer.php";
?> -->
