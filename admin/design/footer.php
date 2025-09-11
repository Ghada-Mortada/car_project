<?php

 require "function/connect.php";
?>


<div class="col-xl-3 col-md-6">
 <div class="card">
<div class="card-block">
    <div class="row align-items-center">
<div class="col-8">
    <h4 class="text-c-purple">$30200</h4>
    <h6 class="text-muted m-b-0">All Earnings</h6>
    </div>
               
<div class="col-4 text-right">
 <i class="fa fa-bar-chart f-28"></i>
    </div>
    </div>
     </div>
        <div class="card-footer bg-c-purple">
        <div class="row align-items-center">
<div class="col-9">
     <p class="text-white m-b-0">% change</p>
    </div>
    <div class="col-3 text-right">
      <i class="fa fa-line-chart text-white f-16"></i>
    </div>
    </div>
            
 </div>
     </div>
 </div>
 <div class="col-xl-3 col-md-6">
<div class="card">
     <div class="card-block">
    <div class="row align-items-center">
    <div class="col-8">
    <h4 class="text-c-green">290+</h4>
    <h6 class="text-muted m-b-0">Page Views</h6>
    </div>
     <div class="col-4 text-right">
          <i class="fa fa-file-text-o f-28"></i>
     </div>
 </div> </div><div class="card-footer bg-c-green">
 <div class="row align-items-center">
    <div class="col-9">
          <p class="text-white m-b-0">% change</p>
      </div>
     <div class="col-3 text-right">
         <i class="fa fa-line-chart text-white f-16"></i>
     </div>
    </div>
        </div>
         </div>
        </div>
    <div class="col-xl-3 col-md-6">
    <div class="card">
      <div class="card-block">
     <div class="row align-items-center">
       <div class="col-8">
     <h4 class="text-c-red">145</h4>
         <h6 class="text-muted m-b-0">Task Completed</h6>
         </div>
         <div class="col-4 text-right">
             <i class="fa fa-calendar-check-o f-28"></i>
         </div>
     </div>
     </div>
     <div class="card-footer bg-c-red">
         <div class="row align-items-center">
        <div class="col-9">
         <p class="text-white m-b-0">% change</p>
        </div>
     <div class="col-3 text-right">
      <i class="fa fa-line-chart text-white f-16"></i>
     </div>
         </div>
     </div>
     </div>
    </div>
 <div class="col-xl-3 col-md-6">
    <div class="card">
    <div class="card-block">
     <div class="row align-items-center">
     <div class="col-8">
    <h4 class="text-c-blue">500</h4>
    <h6 class="text-muted m-b-0">Downloads</h6>
    </div>
    <div class="col-4 text-right">
    <i class="fa fa-hand-o-down f-28"></i>
    </div>
    </div>
    </div>
    <div class="card-footer bg-c-blue">
    <div class="row align-items-center">
    <div class="col-9">
     <p class="text-white m-b-0">% change</p>
    </div>
    <div class="col-3 text-right">
    <i class="fa fa-line-chart text-white f-16"></i>
     </div>
    </div>
    </div>
     </div>
    </div>

                                            
                                            <!--end footer-->
                                            
                                            
                                            <!-- Required Jquery -->
    <script type="text/javascript" src="assets/js/jquery/jquery.min.js"></script>
    <script type="text/javascript" src="assets/js/jquery-ui/jquery-ui.min.js "></script>
    <script type="text/javascript" src="assets/js/popper.js/popper.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap/js/bootstrap.min.js "></script>
    <script type="text/javascript" src="assets/pages/widget/excanvas.js "></script>
    <!-- waves js -->
    <script src="assets/pages/waves/js/waves.min.js"></script>
    <!-- jquery slimscroll js -->
    <script type="text/javascript" src="assets/js/jquery-slimscroll/jquery.slimscroll.js "></script>
    <!-- modernizr js -->
    <script type="text/javascript" src="assets/js/modernizr/modernizr.js "></script>
    <!-- slimscroll js -->
    <script type="text/javascript" src="assets/js/SmoothScroll.js"></script>
    <script src="assets/js/jquery.mCustomScrollbar.concat.min.js "></script>
    <!-- Chart js -->
    <script type="text/javascript" src="assets/js/chart.js/Chart.js"></script>
    <!-- amchart js -->
    <script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
    <script src="assets/pages/widget/amchart/gauge.js"></script>
    <script src="assets/pages/widget/amchart/serial.js"></script>
    <script src="assets/pages/widget/amchart/light.js"></script>
    <script src="assets/pages/widget/amchart/pie.min.js"></script>
    <script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>
    <!-- menu js -->
    <script src="assets/js/pcoded.min.js"></script>
    <script src="assets/js/vertical-layout.min.js "></script>
    <!-- custom js -->
    <script type="text/javascript" src="assets/pages/dashboard/custom-dashboard.js"></script>
    <script type="text/javascript" src="assets/js/script.js "></script>


    <script>
        $("document").ready(function(){
            $(".view_message").click(function(){
                $(this).closest("tr").find(".msg_status").html("read");

                var msg_id = $(this).atr("msg_id");

                $.post("admin/function/messages/message_status.php",
                    {
                        Nmsg_id:msg_id
                    },function(data){
                        $(".msg_count").html(data);
                    });
            })
        })
    </script>
</body>

</html>
