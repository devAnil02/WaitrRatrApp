<link href="https://cdn.datatables.net/1.10.9/css/jquery.dataTables.min.css" rel="stylesheet">
<section id="main-content">
  <section class="wrapper site-min-height">
    <!-- page start-->
    <section class="panel">
      <header class="panel-heading">All Business</header>
      <div class="panel-body">    	
        <div class="adv-table table-responsive">
          <?php  echo form_open('Users/delete_users'); ?> 
          <table cellpadding="0" cellspacing="0" border="0" class="display table table-bordered" id="hidden-table-info">
            <thead>
              <tr>
                <th style="width:4%">Id</th>
                <th style="width:10%">BusinessId</th>
                <th>BuisnessName</th>
                <th>BuisnessAddress</th>
                <th>latitude</th>  
                <th>longitude</th>  
                <th>Date Created</th>                       
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              
             <?php     
                 $sid =1;
             foreach ($AllBusiness as $business) {
              ?>
              <tr>
               <td><?php echo $sid; ?></td>
                <td><?php echo $business->id; ?></td>
                <td><?php echo $business->buisnessName; ?></td>
                <td><?php echo $business->buisnessAddress; ?></td>  
                 <td><?php echo empty($business->latitude)?"Not Available":$business->latitude; ?></td>
                 <td><?php echo empty($business->longitude)?"Not Available":$business->longitude; ?></td>     
                  <td><?php echo $d = date('d-M-Y g:i a',strtotime($business->Date_created)); ?></td>            
                <td>                                                    
                  <a href="<?php echo base_url('Users/deleteall').'/'.$business->id.'?action=BusinessList'; ?>" name="delete" onclick="return confirm('Are You Sure?')" class="btn btn-success">Delete</a> 
                </td>
              </tr>
              <?php $sid++; } ?>            
            </tbody>
          </table>
        </form>
      </div>
    </div>
  </section>
  <!-- page end-->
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
<script type="text/javascript">
countUp(<?php echo $CountUser; ?>);
countUp2(<?php echo $CountRatings; ?>);
countUp3(<?php echo $CountTips; ?>);
</script>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>

<script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="https://cdn.datatables.net/1.10.8/js/dataTables.bootstrap.min.js " type="text/javascript"></script>

<script type="text/javascript">
$(document).ready(function(){
  $('#hidden-table-info').DataTable();
});
</script>