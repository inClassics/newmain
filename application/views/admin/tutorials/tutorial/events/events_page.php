 <h4 class="inc__main-title-header">Here you can edit and manage your events page</h4>

 <p>There are three tabs where you can manage your page: Main, Content and SEO</p>
 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-tabs.gif']); ?>


 <h5 class="inc__h-bg">Main Tab</h5>


 <p class="inc__bold">
     Menu
 </p>

 <p>In the menu field you can choose the navigation menu where you page will appear.</p>
 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/menu-choice.jpg']); ?>



 <?php $this->load->view('admin/tutorials/common/texts/nav_menu_details.php'); ?>


 <p class="inc__bold">
     Parent Item
 </p>

 <p>In the main navigation menu you can create a dropdown menu by choosing a parent item of your page.</p>

 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/general/dropdown-item.jpg']); ?>


 <?php $this->load->view('admin/tutorials/common/texts/nav_menu_dropdown_details.php'); ?>


 <p class="inc__bold">
     Image
 </p>

 <p>You can choose a background image for your page that will be displayd when visitors visit this page.</p>

 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-bg.jpg']); ?>


 <p class="inc__bold">
     Status
 </p>

 <p>When the status is "Yes", your page will be published on your website, when status is "No", your page will be hidden from the website</p>
 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/general/simple-page-status.jpg']); ?>


 <h5 class="inc__h-bg">CONTENT Tab</h5>


 <h5>In the CONTENT tab you can add and edit:</h5>

 <ul>
     <li>The name of the page </li>
     <li>The URL (alias) of the page
         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-name-alias.jpg']); ?>



     </li>
     <li>The main Title of the page (if you want it to be different from the name)
         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-h1.jpg']); ?>

     </li>


 </ul>

 <h5 class="inc__h-bg">SEO Tab</h5>

 <?php $this->load->view('admin/tutorials/common/texts/seo_info.php'); ?>

 <h5>Learn More</h5>
 <div class="inc__learn-more-btns">
     <a href="https://inclassics.com/events-management" class="btn btn-simple-2" target="_blank">See Full Events Page Tutorial</a>
 </div>