  <h4 class="inc__main-title-header">Here you can create and edit your media recordings</h4>

  <div class="contacts_page_content">
      <div class="contacts_page_content_inner">
          <div class="accordion_items accordion_items_js">
              <div class="accordion_item accordion_item_js">
                  <a class="accordion_item_title accordion_item_title_js" href="#">
                      About
                  </a>
                  <div class="accordion_item_content accordion_item_content_js">
                      <div class="content_text">
                          <p class="inc__bold">Your media records are displayed in two ways:</p>

                          <ul>
                              <li>In the list on the <a target="_blank" href="https://demo.inclassics.com/media">media page</a> with the brief information

                                  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-display-list.gif']); ?>

                              </li>

                              <li>As a <a target="_blank" href="https://demo.inclassics.com/media/demo-recording">full page with detailed information</a> including link to the recording, text content, images etc.
                                  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-display-full-article.gif']); ?>

                              </li>
                          </ul>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>


  <h5>There are two tabs where you can add information: CONTENT and INFO</h5>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-tabs.gif']); ?>


  <h5 class="inc__h-bg">CONTENT Tab</h5>

  <p class="inc__bold">Source</p>
  <p>Add a link to your recording. Read more about accepted links and formats in the full article: <a target="_blank" href="https://inclassics.com/media-management#supportedlinks">Supported Links</a></p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-link.jpg']); ?>



  <p class="inc__bold">Image</p>
  <p>Add image to be displayed in the list</p>
  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-image.jpg']); ?>


  <p class="inc__bold">Images</p>
  <p>You can also add the gallery of images to be displayed on your media page</p>
  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-images.jpg']); ?>


  <p class="inc__bold">Status</p>
  <p>If the status is "YES", your recording will be published on the website. If "NOT", the recording will not be published</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-status.jpg']); ?>



  <p class="inc__bold">Name</p>
  <p>The name of your recording</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-name.jpg']); ?>



  <p class="inc__bold">Alias</p>
  <p>A part of the link in the address bar. By default it is the same as the name</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-alias.jpg']); ?>


  <p class="inc__bold">Preview</p>
  <p>A short text that is displayed in the list</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-preview.jpg']); ?>

  <p class="inc__bold">Content</p>
  <p>Text content about your recording</p>
  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-content.jpg']); ?>


  <h5 class="inc__h-bg">INFO tab</h5>
  <p class="inc__bold">Date</p>
  <p>In the date field you can define the order in which your recordings are displayed in the list. The recordings are displayed chronologically, so changing the date will affect the order in which your recordings are displayed</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-date.jpg']); ?>


  <p class="inc__bold">Title(h1)</p>
  <p>Alternative title of your recording, if you want it to be different from the title specified in the <strong>Content</strong> tab</p>

  <p class="inc__bold">SEO Title, Keywords, Description</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Media/new/media-info-tab.jpg']); ?>

  <?php $this->load->view('admin/tutorials/common/texts/seo_info.php'); ?>
  <h5>Learn More</h5>
  <div class="inc__learn-more-btns">
      <a href="https://inclassics.com/media-management" class="btn btn-simple-2" target="_blank">See Full Media Page Tutorial</a>
  </div>