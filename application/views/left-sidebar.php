 <!--sidebar start-->
 <aside>
  <div id="sidebar"  class="nav-collapse ">
    <!-- sidebar menu start-->
    <ul class="sidebar-menu" id="nav-accordion">
     <li><?php echo anchor('Dashboard', '<i class="fa fa-dashboard"></i><span>Dashboard</span>');?></li>
     

     <li class="sub-menu">
      <a href="javascript:;" >
        <i class="fa fa-users"></i>
        <span>Users</span>

      </a>
      <ul class="sub">        
        <li><?php echo anchor('Users/usersList', 'All Users') ?></li>
        <li><?php echo anchor('Users/WaiterList', 'Waiters') ?></li>
        <li><?php echo anchor('Users/RaterList', 'Raters') ?></li>       
      </ul>
    </li>
      <li class="sub-menu">
      <a href="javascript:;" >
        <i class="fa fa-home"></i>
        <span>Positions</span>
      </a>
      <ul class="sub">        
        <li><?php echo anchor('Users/AllPositions', 'All Positions') ?></li>
        <li><?php echo anchor('Users/AddPosition', 'Add Positions') ?></li>       
      </ul>
       </li>
      <li><?php echo anchor('Users/AllBusiness', '<i class="fa fa-briefcase"></i><span>Business</span>') ?></li>
      <li><?php echo anchor('Users/Alljobs', '<i class="fa fa-envelope"></i><span>Jobs</span>');?></li>




    
    
</ul>
<!-- sidebar menu end-->
</div>
</aside>
<!--sidebar end-->
