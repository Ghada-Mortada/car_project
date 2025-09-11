<?php
$id = $_GET['id'];
$select_services = $connect->query("SELECT * FROM services WHERE id = '$id'");
$services_details = $select_services->fetch_assoc();

?>

<form method="post" action="function/services/edit_mysql.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $services_details['id'];?>">
  <div class="form-group">

    <label for="exampleInputEmail1">name</label>
    <input type="text" name="name"  class="form-control" id="exampleInputEmail1" placeholder="name" value="<?php echo $services_details['name'];?>">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">price</label>
    <input type="number" name="price" class="form-control" id="exampleInputEmail1" placeholder="price" value="<?php echo $services_details['price'];?>">
  </div>

    <div class="form-group">
    <label for="exampleInputEmail1">duration</label>
    <input type="text" name="duration"  class="form-control" id="exampleInputEmail1" placeholder="duration" value="<?php echo $services_details['duration'];?>">
  </div>



  <div class="form-group">
    <label for="exampleInputEmail1">Image</label>
    <input type="file" name="img[]" class="form-control" id="exampleInputEmail1" multiple >
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1"> description</label>
    <input type="text" name="description"  placeholder="description" class="form-control" id="exampleInputEmail1" value="<?php echo $services_details['description'];?>" >
  </div>

   

<div class="form-check form-check-inline">
  <input type="radio"  name="status" value="0">
  <label for="status">available</label><br>
  <input type="radio" name="status" value="1">
  <label for="status">booked</label><br>
  
</div>
<br>
  <input type="submit" name="submit" class="btn btn-primary" value="Edit services">

</form>
<br><br>
