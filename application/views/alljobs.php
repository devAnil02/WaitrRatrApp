<link href="https://cdn.datatables.net/1.10.9/css/jquery.dataTables.min.css" rel="stylesheet">
<section id="main-content">
  <section class="wrapper site-min-height">
    <!-- page start-->
    <section class="panel">
      <header class="panel-heading">All Jobs</header>
      <div class="panel-body">    	
        <div class="adv-table table-responsive">
          <?php  echo form_open('Users/delete_users'); ?> 
          <table cellpadding="0" cellspacing="0" border="0" class="display table table-bordered" id="hidden-table-info">
            <thead>
              <tr>
                <th style="width:4%">Id</th>
                <th style="width:6%">JobId</th>
                <th>CreatorName</th>
                <th>BuisnessName</th>
                <th>Location</th>  
                <th>Position</th>  
                <th>Status</th>  
                <th>Date Created</th>                       
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              
             <?php     
                 $sid =1;
 
             foreach ($alljobs as $jobss) {
              ?>
              <tr>
                 <td><?php echo $sid; ?></td>
                 <td><?php echo $jobss->id; ?></td>
                 <td><?php echo $jobss->fullname; ?></td>
                 <td><?php echo $jobss->buisnessName; ?></td>
                  <td><?php echo $jobss->buisnessAddress; ?></td>   
                 <td><?php echo $jobss->positionName; ?></td>
                 <td><?php echo ($jobss->active == 0)?"<span style='color:red;'>InActive</span>":"<span style='color:green;'>Active</span>"; ?></td>     
                  <td><?php echo $d = date('d-M-Y g:i a',strtotime($jobss->date_created)); ?></td>            
                <td>                                                    
                  <a href="<?php echo base_url('Users/deleteall').'/'.$jobss->id.'?action=jobList'; ?>" name="delete" onclick="return confirm('Are You Sure?')" class="btn btn-success">Delete</a> 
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