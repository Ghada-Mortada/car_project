<div class="
<?php

if(isset($_GET['alert'])){

    echo "bravo alert alert-success";
}

?>
">

<?php

if(isset($_GET['alert'])){

    echo $_GET['alert'];
}

?>

</div>
<a href="?page=add" class="btn btn-primary mb-3">Add staff</a>
<table class="table table-hover table-bordered table-striped table-dark">
<thead>
    <tr>
        <th>id</th>
        <th>name</th>
        <th>email</th>
        <th>position</th>
        <th>phone</th>
        <th>hire_date</th>
        <th>salary</th>
        <th>img</th>
        <th>status</th>
        <th>Edit / Delete</th>
    </tr>
<thead>
<tbody>
    <?php
    $select_staff=$connect->query("SELECT*FROM staff");
    $counter=1;
    foreach ($select_staff as $row_staff): 
      $imgs = explode(",",$row_staff['img']); 
    ?>
    <tr>
        
        <td><?php echo$counter++ ?></td>
        <td><?php echo $row_staff['name'] ?></td>
        <td><?php echo $row_staff['email']?></td>
        <td><?php echo $row_staff['position']?></td>
        <td><?php echo $row_staff['phone']?></td>
        <td><?php echo $row_staff['hire_date']?></td>
        <td><?php echo $row_staff['salary']?></td>
        <td><img src="images/<?php echo$imgs[0]  ?>" style="width:80px;height:80px;border-radius:50%;"></td>

          <td>
          <?php 
          if($row_staff['status'] == 0){echo"active";}
        elseif($row_staff['status'] == 1){echo"inactive";}
        ?>
      </td>
        
       

        <td>

        <a href="?page=edit&id=<?php echo$row_staff['id'] ?>" class="btn btn-warning">Edit</a>
        

        <!-- Button trigger modal -->
<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModal<?php echo$row_staff['id'] ?>">
  Delete
</button>
    </td>
<!-- Modal -->
<div class="modal fade text-body" id="exampleModal<?php echo$row_staff['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete <span class="text-danger"><?php echo$row_staff['name']  ?></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure to delete <span class="text-danger"><?php echo$row_staff['name']  ?></span> ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="function/staff/delete_mysql.php?id=<?php echo$row_staff['id'] ?>" class="btn btn-danger">Confirm</a>
        
      </div>
    </div>
  </div>
</div>


        </td>
    </tr>

    <?php endforeach ?>


</tbody>
</table>
        
        

