<form method="post" action="function/services/add_mysql.php" enctype="multipart/form-data">
  <div class="form-group">

    <label for="exampleInputEmail1">name</label>
    <input type="text" name="name"  class="form-control" id="exampleInputEmail1" placeholder="name">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">price</label>
    <input type="number" name="price" class="form-control" id="exampleInputEmail1" placeholder="price">
  </div>

    <div class="form-group">
    <label for="exampleInputEmail1">duration</label>
    <input type="text" name="duration"  class="form-control" id="exampleInputEmail1" placeholder="duration">
  </div>



  <div class="form-group">
    <label for="exampleInputEmail1">Image</label>
    <input type="file" name="img[]" class="form-control" id="exampleInputEmail1" multiple >
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1"> description</label>
    <input type="text" name="description"  placeholder="description" class="form-control" id="exampleInputEmail1" >
  </div>

   

<div class="form-check form-check-inline">
  <input type="radio"  name="status" value="0">
  <label for="status">available</label><br>
  <input type="radio" name="status" value="1">
  <label for="status">booked</label><br>
  
</div>
<br>
  <input type="submit" name="submit" class="btn btn-primary" value="Add services">

</form>
<br><br>
