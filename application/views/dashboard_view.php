<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

?>
<!--main content start-->
<section id="main-content">
  <section class="wrapper">
    <!--state overview start-->
   <div class="row state-overview">
     <a href="<?php echo site_url('Users/usersList') ?>">      
        <div class="col-lg-4 col-sm-4 col-xs-12">                          
          <section class="panel">
            <div class="symbol logoblue">
              <i class="fa fa-users"></i>
            </div>
            <div class="value">
 
              <h1 class="count"><?php echo  $totalUsers; ?></h1>
      
              <p>All Users</p>
            </div>
          </section>          
        </div>
      </a>       
     <a href="<?php echo site_url('Users/WaiterList') ?>">
        <div class="col-lg-4 col-sm-4 col-xs-12">      
          <section class="panel">
            <div class="symbol logoblue">
              <!-- <i class="fa fa-users"></i>-->
              <img src="public/images/ic_waiter.png" alt="waiter" />
            </div>
            <div class="value">
  
              <h1 class="count2"><?php echo  $waiters; ?></h1>
      
              <p>Waiters</p>
            </div>
          </section>          
        </div>
      </a>
      <a href="<?php echo site_url('Users/RaterList') ?>">      
        <div class="col-lg-4 col-sm-4 col-xs-12">                          
          <section class="panel">
            <div class="symbol logoblue">
              <!-- <i class="fa fa-users"></i> -->
              <img src="public/images/ic_rater.png" alt="rater" />
            </div>
            <div class="value">

              <h1 class="count3"><?php echo  $raters; ?></h1>
            
              <p>Raters</p>
            </div>
          </section>          
        </div>
      </a>   

   </div>
    <div class="row">

            <div class="col-lg-9 col-sm-12 col-xs-12">                 
                

                <div id="chart_wrap">
                  <div id="chart">
                    <div id="piechart" style="width: 100%; height: 500px;"></div>
                  </div>
                </div>

            </div>
        </div>   
        </section>
      </section>
    </body>
    </html>
	<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<?php


$ch_data = $ch_data . "['Waiters'," . $waiters . "],";
$ch_data = $ch_data . "['Raters'," . $raters . "],";
//$ch_data = $ch_data . "['Landlords'," . $lande . "],";

$ch_data = rtrim($ch_data, ',');

?>
<script type="text/javascript">
    google.load("visualization", "1", {packages: ["corechart"]});
    google.setOnLoadCallback(drawChart);
    function drawChart() {
        var data = google.visualization.arrayToDataTable([
            ['Waiters', 'Raters'],
<?php echo $ch_data; ?>
        ]);
        var options = {
            title: 'Total %Users',
            is3D: true,
            slices: {
                0: {color: '#6DBB4A'},
                1: {color: '#bfbfbf'},
              // /  2: {color: '#3D404D'},
               // 3: {color: '#6DBB4A'}
                // 2: {color: '#3D404D'}
            }
        };
        var chart = new google.visualization.PieChart(document.getElementById('piechart'));
        chart.draw(data, options);
    }
</script>
    <script src="<?php echo base_url();?>/public/js/jquery.js"></script>
    <script src="<?php echo base_url();?>/public/js/jquery-1.8.3.min.js"></script>
    <script src="<?php echo base_url();?>/public/js/bootstrap.min.js"></script>
    <script class="include" type="text/javascript" src="<?php echo base_url();?>/public/js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="<?php echo base_url();?>/public/js/jquery.scrollTo.min.js"></script>
    <script src="<?php echo base_url();?>/public/js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>/public/js/jquery.sparkline.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>/public/assets/jquery-easy-pie-chart/jquery.easy-pie-chart.js"></script>
    <script src="<?php echo base_url();?>/public/js/owl.carousel.js" ></script>
    <script src="<?php echo base_url();?>/public/js/jquery.customSelect.min.js" ></script>
    <script src="<?php echo base_url();?>/public/js/respond.min.js" ></script>
    <script class="include" type="text/javascript" src="<?php echo base_url();?>/public/js/jquery.dcjqaccordion.2.7.js"></script>

    <!--common script for all pages-->
    <script src="<?php echo base_url();?>/public/js/common-scripts.js"></script>

    <!--script for this page-->
    <script src="<?php echo base_url();?>/public/js/sparkline-chart.js"></script>
    <script src="<?php echo base_url();?>/public/js/easy-pie-chart.js"></script>
    <script src="<?php echo base_url();?>/public/js/count.js"></script>

    <script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/dataTables.bootstrap.min.js " type="text/javascript"></script>

    <script type="text/javascript">
    $(document).ready(function(){
      $('#hidden-table-info').DataTable();
    });
    </script>


    