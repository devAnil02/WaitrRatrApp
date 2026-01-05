<link href="https://cdn.datatables.net/1.10.9/css/jquery.dataTables.min.css" rel="stylesheet">
<section id="main-content">
  <section class="wrapper site-min-height">
    <!-- page start-->
    <section class="panel">
      <header class="panel-heading">User Details</header>
      <div class="panel-body">      
        <div class="adv-table table-responsive">
        
         
                        <table cellpadding="0" cellspacing="0" border="1" class="display table-bordered" id="hidden-table-info1">
                            <tbody>
                               <?php $record = $singleUser_info; 
                                //print_r($record); die;
                               // foreach($singleUser_info as $record){
                              ?>


                            
                                <tr>
                                   <td>Name:</td> <td><?php echo $record->fullname; ?></td>
                                <tr>
                                   <td>ZipCode:</td><td><?php echo $record->zipCode; ?></td>
                                </tr>
                                  <tr>
                                     <td>Genre:</td><td><?php echo ($record->userType == 2)?"Waiter":"Rater"; ?></td>
                                </tr>
                                    <tr>
                                     <td>QRCode:</td><td><img src ="<?php echo $record->QRCode;?>" width = "100px"/> </td>
                                </tr>
                                    <tr>
                                     <td>Profile Pic:</td><td><img src = "<?php echo empty($record->profilePic)?base_url('public/resImages').'/default.jpg':$record->profilePic; ?>" width = "200px"/></td>
                                </tr>
                                <tr>
                                      <td>Date Created:</td><td><?php echo $record->date_created; ?></td>
                                </tr>
                         
                             
                             <?php// } ?>
                            </tbody>
                        </table>
                      

                        <br>
                        <a href="<?php echo base_url('Users/usersList') ?>" class="btn btn-success">Back to user List</a>
                    </div>
                  </div>

                </section>
    </section>
</section>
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