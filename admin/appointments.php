
<?php


include "design/header.php";
include "design/sidebar.php";

?>







  <table class="table table-hover table-success table-bordered">
    <thead>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>email</th>
            <th>data</th>
              <th>time</th>
            <th>status</th>
            <th>view</th>

        </tr>
    </thead>
    <tbody>

    <?php 


   $select_appointments = $connect -> query("SELECT * FROM appointments");
 $counter = 1;
   foreach($select_appointments as $row_appointments):


    



   ?>


        <tr>
             <td><?php echo$counter++ ?></td>
            <td><?php echo$row_appointments['name']  ?></td>
            <td><?php echo$row_appointments['email'] ?></td>
            <td><?php echo$row_appointments['appointment_date'] ?></td>
            <td><?php echo$row_appointments['appointment_time'] ?></td>
            <td class="appointments_status"><?php if($row_appointments['status'] == 0){echo "unread";}else{echo"read";} ?></td>
            <td>

            <!-- Button trigger modal -->
<button type="button" class="btn btn-primary view_appointments" data-toggle="modal" data-target="#exampleModal<?php echo$row_appointments['id'] ?>" appointments-id="<?php echo$row_appointments['id'] ?>"  >
 view appointments
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal<?php echo$row_appointments['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Appointments from <span class="text-primary"><?php echo$row_appointments['name'] ?></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <?php echo$row_appointments['appointments'] ?>
     
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="function/delete_appointments.php?id=<?php echo$row_appointments['id'] ?>" class="btn btn-danger">Delete appointments</a>
      </div>
    </div>
  </div>
</div>



            </td>
        </tr>


        <?php endforeach ?>

    </tbody>





  </table>








</div>



<!-- <?php

include "design/footer.php";

?> -->


























