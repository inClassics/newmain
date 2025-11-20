     <h5 class="inc__main-title-header">Here you can manage your news labels</h5>

     <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/manage-labels-in-admin.jpg']); ?>

     <p class="inc__flex-text"><span class="material-icons">add_circle</span><strong>To create a new label, press the plus icon</strong></p>
     <p class="inc__flex-text"><span class="material-icons">edit</span><strong>To edit a label, press the pencil icon</strong></p>
     <p class="inc__flex-text"><span class="material-icons">toggle_on</span><strong>To publish/unpublish a label, press the toggle button. If it's gray, the label won't be displayed on the website</strong></p>
     <p class="inc__flex-text"><span class="material-icons">delete</span><strong>To delete a label, click the bin icon</strong></p>
     <p class="inc__note">This operation cannot be undone and the label will be permanently deleted. If you want to hide a label from your website, simply turn it off</p>

     <div class="contacts_page_content">
         <div class="contacts_page_content_inner">
             <div class="accordion_items accordion_items_js">
                 <div class="accordion_item accordion_item_js">
                     <a class="accordion_item_title accordion_item_title_js" href="#">
                         About Labels
                     </a>
                     <div class="accordion_item_content accordion_item_content_js">
                         <div class="content_text">

                             <p>You can add a label to your article. A label will be displayed on your article.</p>

                             <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/news-label.jpg']); ?>


                             <p>It will also create a filter on your news page, which visitors can use to filter your articles by the label.</p>
                             <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/news-label-filter.gif']); ?>


                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <h5>Learn More</h5>
     <div class="inc__learn-more-btns">
         <a href="https://inclassics.com/news-blog-management#ig__labels-tutorial" class="btn btn-simple-2" target="_blank">News Labels Tutorial</a>
         <a href="https://inclassics.com/news-blog-management" class="btn btn-simple-2" target="_blank">Full News/Blog tutorial</a>
     </div>