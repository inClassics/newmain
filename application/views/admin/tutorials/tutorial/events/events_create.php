 <h4 class="inc__main-title-header">Here you can create and edit your event</h4>

 <p class="inc__bold">There are two types of events you can display on your website:</p>

 <h5 class="inc__h-bg">Event with/without a link to an external website</h5>
 <p>For these types of events, minimum information is required <i>(name, date, optional image and a link to the event page (or a # instead of a link)</i></p>
 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-link.gif']); ?>

 <div class="contacts_page_content">
     <div class="contacts_page_content_inner">
         <div class="accordion_items accordion_items_js">
             <div class="accordion_item accordion_item_js">
                 <a class="accordion_item_title accordion_item_title_js" href="#">
                     Event with/without Link Details
                 </a>
                 <div class="accordion_item_content accordion_item_content_js">
                     <div class="content_text">
                         <h5 class="inc__h-bg">CONTENT Tab</h5>
                         <p class="inc__bold">Location</p>
                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-link-location.jpg']); ?>

                         <div class="contacts_page_content">
                             <div class="contacts_page_content_inner">
                                 <div class="accordion_items accordion_items_inner_js">

                                     <div class="accordion_item accordion_item_inner_js">
                                         <a class="accordion_item_title accordion_item_title_inner_js" href="#">Locations details & Custom Location Tab</a>
                                         <div class="accordion_item_content accordion_item_content_inner_js">
                                             <div class="content_text">
                                                 <p>You can select a saved venue from the list of venues <i>(only city and country are displayed)</i>.</p>

                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-link-saved-location-city.jpg']); ?>



                                                 <p> If you want to display the venue name, enter it in the <strong>City</strong> field.</p>

                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-link-saved-location-city-field.jpg']); ?>



                                                 <p class="inc__note">If you frequently perform at the same venue, you can save the venue name, address, website, and phone number, and then simply select it from the drop-down menu. If you want to learn more about how to save a venue, see the <a href="https://inclassics.com/locations-management" target="_blenk">Save Locations Management</a> tutorial</p>


                                                 <p>If you don't have a saved venue and want to add the content manually, you can do so in the Custom Location tab</p>
                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-link-custom-location.jpg']); ?>



                                             </div>
                                         </div>
                                     </div>

                                 </div>
                             </div>
                         </div>



                         <p class="inc__bold">Event Date</p>
                         <p>Insert the date and time of the event. <i>Only the date and the year are displayed</i></p>
                         <p class="inc__bold">Event Date End</p>
                         <p>If your event lasts several days (e.g. a festival), insert the end date here if you'd like</p>

                         <p class="inc__note">If you don't know the exact time of the event, you can add 00:01. The time <strong>00:01</strong> is automatically hidden on the website</p>

                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-link-date.jpg']); ?>



                         <p class="inc__bold">Image</p>
                         <p>Add an image to your event if your website design displays images on the event page. Otherwise leave it blank</p>
                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-link-image.jpg']); ?>




                         <p class="inc__bold">Video</p>
                         <p>Leave blank</p>

                         <p class="inc__bold">Tickets</p>
                         <p>Leave blank</p>

                         <p class="inc__bold">Status</p>
                         <p>If the status is "YES", the event will be displayed on your website, if "NO", the event will be hidden</p>

                         <p class="inc__bold">Name</p>
                         <p>The name of your event</p>

                         <p class="inc__bold">Alias</p>
                         <p>The URL of your event. <i>You can leave it at the default value</i></p>

                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-name.jpg']); ?>


                         <p class="inc__bold">External link</p>
                         <p>Link to the page of the event. Clicking on the event's card will redirect the user to the link you provided.</p>

                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-link-external-link.jpg']); ?>


                         <p class="inc__note">If you want to create an event that appears in the list but does not lead to a page, type <strong>#</strong> in the external link field </p>
                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-without-link.jpg']); ?>


                         <h5 class="inc__h-bg">INFO tab</h5>

                         <?php $this->load->view('admin/tutorials/common/texts/seo_info.php') ?>

                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>



 <h5 class="inc__h-bg">Event with a full page on your website</h5>
 <p>Here you can add detailed information about your event, e.g. program, program notes, video, link to ticket sales, etc.</p>

 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-with-page.gif']); ?>
 <div class="contacts_page_content">
     <div class="contacts_page_content_inner">
         <div class="accordion_items accordion_items_js">
             <div class="accordion_item accordion_item_js">
                 <a class="accordion_item_title accordion_item_title_js" href="#">
                     Event with Full Page Details
                 </a>
                 <div class="accordion_item_content accordion_item_content_js">
                     <div class="content_text">
                         <h5 class="inc__h-bg">CONTENT Tab</h5>
                         <p class="inc__bold">Location</p>

                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-location.jpg']); ?>


                         <div class="contacts_page_content">
                             <div class="contacts_page_content_inner">
                                 <div class="accordion_items accordion_items_inner_js">

                                     <div class="accordion_item accordion_item_inner_js">
                                         <a class="accordion_item_title accordion_item_title_inner_js" href="#">Location Details</a>
                                         <div class="accordion_item_content accordion_item_content_inner_js">
                                             <div class="content_text">
                                                 <p>You can select a saved location from your list of venues. If you frequently perform at the same venue, you can save the venue's name, address, website, and phone number, and then simply select it from the drop-down menu. If you want to learn more about how to save a venue, see the <a href="https://inclassics.com/locations-management" target="_blenk">Saved Locations Management</a> tutorial</p>

                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-location.jpg']); ?>

                                                 <p>If you don't have a saved location and just want to add the content manually, you can do it in the Custom Location Tab</p>
                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-custom-loacation.jpg']); ?>

                                             </div>
                                         </div>
                                     </div>

                                 </div>
                             </div>
                         </div>



                         <p class="inc__bold">Event Date</p>
                         <p>Add a date of the event</p>

                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-time.jpg']); ?>

                         <div class="contacts_page_content">
                             <div class="contacts_page_content_inner">
                                 <div class="accordion_items accordion_items_inner_js">

                                     <div class="accordion_item accordion_item_inner_js">
                                         <a class="accordion_item_title accordion_item_title_inner_js" href="#">Date details</a>
                                         <div class="accordion_item_content accordion_item_content_inner_js">
                                             <div class="content_text">
                                                 <p class="inc__note">If you do not know the exact time for your event, write 00:01, in this case the time of the event will not be shown</p>

                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-00-01.jpg']); ?>


                                                 <p class="inc__bold">Event Date End</p>

                                                 <p>You can add the date and time of the end of the event. If the start and end dates are the same, only the time range will be displayed</p>

                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-date-end-same.jpg']); ?>


                                                 <p>If the dates are different, both date and time ranges are displayed</p>


                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-date-end-different.jpg']); ?>


                                                 <p class="inc__note">If you want to hide the time from your range, enter 00:01 as the time. Only the date range will then be displayed on your website</p>

                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-date-end-0001.jpg']); ?>


                                             </div>
                                         </div>
                                     </div>

                                 </div>
                             </div>
                         </div>



                         <p class="inc__bold">Image</p>


                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-image.jpg']); ?>


                         <div class="contacts_page_content">
                             <div class="contacts_page_content_inner">
                                 <div class="accordion_items accordion_items_inner_js">

                                     <div class="accordion_item accordion_item_inner_js">
                                         <a class="accordion_item_title accordion_item_title_inner_js" href="#">Image details</a>
                                         <div class="accordion_item_content accordion_item_content_inner_js">
                                             <div class="content_text">
                                                 <p>Add image to your event. This image will display on both desktop and mobile devices, unless you select a mobile image in the next field</p>

                                                 <p class="inc__bold">Image (mobile)</p>
                                                 <p>If your first image doesn't fit well on a mobile device, select a portrait image that will only display on mobile devices</p>

                                             </div>
                                         </div>
                                     </div>

                                 </div>
                             </div>
                         </div>






                         <p class="inc__bold">Video</p>
                         <p>You can add a video to your event, which will be displayed on your event page</p>

                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-video.gif']); ?>



                         <p class="inc__bold">Tickets</p>
                         <p>You can add a link to the ticket sale</p>
                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-tickets.jpg']); ?>


                         <p class="inc__bold">Status</p>
                         <p>If the status is "YES", the event will be displayed on your website, if "NO", the event will be hidden</p>

                         <p class="inc__bold">Name</p>
                         <p>The name of your event</p>

                         <p class="inc__bold">Alias</p>
                         <p>The URL of your event</p>

                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-name.jpg']); ?>

                         <p class="inc__bold">External link</p>
                         <p>This field must be empty if you want to provide more details about your event (e.g. program, program notes, etc.)</p>
                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-empty-link.jpg']); ?>



                         <p class="inc__bold">Event Block (program details)</p>
                         <p>To add details about your event, click the +EVENT BLOCK button</p>
                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/add-event-block.gif']); ?>


                         <p class="inc__bold">Text Field</p>

                         <p>The easiest way to add a program is to type it in the text field. You can format your program here the same way you'll do in any text editor</p>

                         <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/add-program-text.gif']); ?>


                         <p class="inc__bold">There are other features that will help you save time and create beautiful concert programs on your website:</p>


                         <div class="contacts_page_content">
                             <div class="contacts_page_content_inner">
                                 <div class="accordion_items accordion_items_inner_js">

                                     <div class="accordion_item accordion_item_inner_js">
                                         <a class="accordion_item_title accordion_item_title_inner_js" href="#">Additional Event Features</a>
                                         <div class="accordion_item_content accordion_item_content_inner_js">
                                             <div class="content_text">
                                                 <p class="inc__bold">Composition</p>
                                                 <p>You can select a composition or program from your list of saved compositions/programs. If you often play the same program, you can add information by saving details about the program with just a few clicks</p>

                                                 <p>To learn how to add compositions to your list of saved compositions, see <a href="https://inclassics.com/composers-and-compositions" target="_blank">Saved Compositions Tutorial</a></p>


                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/saved-composition.jpg']); ?>
                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/add-saved-composition.gif']); ?>


                                                 <p class="inc__bold">Title & Subtitle</p>
                                                 <p>You can create a program by adding a title (the composer's name) and a subtitle (the composition). The icon is added according to the design of your website</p>
                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/event-title-subtitle-in-block.jpg']); ?>


                                                 <p class="inc__bold">Persons</p>

                                                 <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/add-saved-persons-to-event.gif']); ?>



                                                 <p>You can select the people you have saved from the list and add them to your event. This is especially useful if you frequently perform with the same artists, orchestras, etc. If you want to learn more about how to save and manage people on your website, see the <a href="https://inclassics.com/persons-management" target="_blank">Saved Persons Tutorial</a></p>

                                             </div>
                                         </div>
                                     </div>

                                 </div>
                             </div>
                         </div>




                         <h5 class="inc__h-bg">INFO tab</h5>

                         <?php $this->load->view('admin/tutorials/common/texts/seo_info.php'); ?>






                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>





 <h5>Learn More</h5>
 <div class="inc__learn-more-btns">
     <a href="https://inclassics.com/events-management" class="btn btn-simple-2" target="_blank">See Full Events Page Tutorial</a>
 </div>