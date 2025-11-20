 <h5 class="inc__main-title-header">Here you can manage your homeslides</h5>
 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Hero%20management/new/homeslides-admin.jpg']); ?>


 <p class="inc__flex-text"><span class="material-icons">add_circle</span><strong>To create a new home slide, press the plus icon</strong></p>
 <p class="inc__flex-text"><span class="material-icons">edit</span><strong>To edit a home slide, press the pencil icon</strong></p>
 <p class="inc__flex-text"><span class="material-icons">toggle_on</span><strong>To publish/unpublish a home slide, press the toggle button. If it's gray, the home slide won't be displayed on the website</strong></p>
 <p class="inc__flex-text"><span class="material-icons">delete</span><strong>To delete a home slide, click the bin icon</strong></p>
 <p class="inc__note">This operation cannot be undone and the slide will be permanently deleted. If you want to hide a home page slide from your website, simply turn it off</p>
 <p class="inc__flex-text"><span class="material-icons">drag_indicator</span><strong>To change the order of the home slides, click and hold the dragg icon and drag the slide to the desired position</strong></p>

 <div class="contacts_page_content">
     <div class="contacts_page_content_inner">
         <div class="accordion_items accordion_items_js">
             <div class="accordion_item accordion_item_js">
                 <a class="accordion_item_title accordion_item_title_js" href="#">
                     About Home Slides
                 </a>
                 <div class="accordion_item_content accordion_item_content_js">
                     <div class="content_text">
                         <div>
                             <p>The main image of the website (the image you see at the top of your homepage) is called the hero image. It is the first thing visitors see when they come to your website.</p>

                             <p class="inc__note">Use your hero image space to show your image or video so the visitor knows exactly what the site is about when they land on your homepage.</p>

                             <p class="inc__note">Also use this space to display the most important information - latest news, reviews, upcoming concerts etc.</p>

                             <ul>
                                 <li>Your website can have a single image
                                     <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Hero%20management/new/homeslide-single-image.jpg']); ?>

                                 </li>
                                 <li>You can add multiple hero images to create a slider
                                     <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Hero%20management/new/hero-slider.gif']); ?>

                                 </li>
                                 <li>Hero image can contain a link to a video
                                     <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Hero%20management/new/hero-video-link.gif']); ?>

                                 </li>
                                 <li>It can also be a looping video that plays in the background
                                     <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Hero%20management/new/hero-video-bg.gif']); ?>


                                 </li>
                                 <li>It can contain a text and buttons with links
                                     <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Hero%20management/new/homeslide-buttons.jpg']); ?>

                                 </li>
                                 <li>You can insert news articles into your slider
                                     <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Hero%20management/new/homeslide-news.jpg']); ?>

                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>

 <h5>Learn More</h5>
 <div class="inc__learn-more-btns">
     <a href="https://inclassics.com/hero-image-management" class="btn btn-simple-2" target="_blank">Full Hero Image Management</a>
 </div>