

<?php

$id = $_GET['id'];
$select_staff = $connect->query ("SELECT * FROM staff WHERE id = '$id'");
$staff_details = $select_staff->fetch_assoc();
?>



<form method="post" action="function/staff/edit_mysql.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $staff_details['id']; ?>">
  <div class="form-group">

    <label for="exampleInputEmail1">name</label>
    <input type="text" name="name"  class="form-control" id="exampleInputEmail1" placeholder="name" value="<?php echo $staff_details['name']; ?>">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" name="email" class="form-control" id="exampleInputEmail1" placeholder="email address" value="<?php echo $staff_details['email']; ?>">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1"> Position</label>
    <input type="text" name="position"  placeholder="position" class="form-control" id="exampleInputEmail1"  value="<?php echo $staff_details['position']; ?>">
  </div>

      <div class="form-group">
    <label for="exampleInputEmail1">Phone</label>
    <input type="text" name="phone"  class="form-control" id="exampleInputEmail1" placeholder="phone" value="<?php echo $staff_details['phone']; ?>">
  </div>

 <div class="form-group">
    <label for="exampleInputEmail1">Hire_Date</label>
    <input type="text" name="hire_date"  class="form-control" id="exampleInputEmail1" placeholder="hire_date" value="<?php echo $staff_details['hire_date']; ?>">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Salary</label>
    <input type="text" name="salary"  class="form-control" id="exampleInputEmail1" placeholder="salary" value="<?php echo $staff_details['salary']; ?>">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Image</label>
    <input type="file" name="img[]" class="form-control" id="exampleInputEmail1" multiple >
  </div>
  <div class="form-group">
    <label for="exampleFormControlSelect1">status</label>
    <select name="status" class="form-control" id="exampleFormControlSelect1">
      <option value="0" >active</option>
      <option value="1" >inactive</option>
      

    </select>
  </div>

  <input type="submit" name="submit" class="btn btn-primary" value="Edit staff">
<!--   <button type="submit" class="btn btn-primary">Submit</button> -->
</form>
<br><br>
