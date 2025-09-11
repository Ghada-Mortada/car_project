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
            <th>subject</th>
            <th>status</th>
            <th>view</th>

        </tr>
    </thead>
    <tbody>

    <?php 


   $select_msg = $connect -> query("SELECT * FROM messages");
 $counter = 1;
   foreach($select_msg as $row_msg):


    



   ?>


        <tr>
             <td><?php echo$counter++ ?></td>
            <td><?php echo$row_msg['name']  ?></td>
            <td><?php echo$row_msg['email'] ?></td>
            <td><?php echo$row_msg['subject'] ?></td>
            <td class="msg_status"><?php if($row_msg['status'] == 0){echo "unread";}else{echo"read";} ?></td>
            <td>

            <!-- Button trigger modal -->
<button type="button" class="btn btn-primary view_message" data-toggle="modal" data-target="#exampleModal<?php echo$row_msg['id'] ?>" msg-id="<?php echo$row_msg['id'] ?>"  >
 view message
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal<?php echo$row_msg['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">message from <span class="text-primary"><?php echo$row_msg['name'] ?></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <?php echo$row_msg['message'] ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="function/messages/delete_message.php?id=<?php echo$row_msg['id'] ?>" class="btn btn-danger">Delete message</a>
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


