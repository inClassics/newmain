      <h4 class="inc__main-title-header">Here you can create and edit your articles</h4>

      <p class="inc__note"><span class="material-icons">priority_high</span>If you have <strong>both</strong> news <strong>and</strong> blog pages on your site, make sure you select the <strong>"blog" label</strong> for each blog article</p>

      <p class="inc__bold">There are two types of articles on your website</p>

      <h5 class="inc__h-bg">Articles with a link to an external website</h5>

      <p>When you click on the article card, the user will be redirected to the external link you specified</p>
      <p class="inc__i">This type of article requires the least amount of content</p>
      <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/article-with-link.gif']); ?>





      <div class="contacts_page_content">
          <div class="contacts_page_content_inner">
              <div class="accordion_items accordion_items_js">
                  <div class="accordion_item accordion_item_js">
                      <a class="accordion_item_title accordion_item_title_js" href="#">
                          Article with a Link Details
                      </a>
                      <div class="accordion_item_content accordion_item_content_js">
                          <div class="content_text">

                              <p class="inc__cb">There are two tabs that you can edit: Content and Info</p>


                              <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/news-tabs.gif']); ?>
                              <h5 class="inc__h-bg">CONTENT Tab</h5>
                              <p class="inc__b">To create an article with a link add:</p>
                              <ul>
                                  <li>name</li>
                                  <li>link to the article</li>
                                  <li>image <span class="inc__i">(if your website design requires an image)</span></li>
                              </ul>
                              <p class="inc__important">Make sure that the link you add is a full link to the website that starts with http:// or https://</p>



                              <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/article-with-link.jpg']); ?>

                              <p class="inc__note">Please note, that fields Image(mobile), Hero and Content are not available in the article with a link. <br> If you have added some content to the content block, it won't be displayed while the external link field is not empty</p>

                              <div class="contacts_page_content">
                                  <div class="contacts_page_content_inner">
                                      <div class="accordion_items accordion_items_inner_js">

                                          <div class="accordion_item accordion_item_inner_js">
                                              <a class="accordion_item_title accordion_item_title_inner_js" href="#"> Additional Fields</a>
                                              <div class="accordion_item_content accordion_item_content_inner_js">
                                                  <div class="content_text">
                                                      <h5>There are additional fields you can fill when publishing an article with a link</h5>

                                                      <?php $this->load->view('admin/tutorials/common/texts/article_label.php') ?>
                                                      <?php $this->load->view('admin/tutorials/common/texts/article_date.php') ?>
                                                      <?php $this->load->view('admin/tutorials/common/texts/article_fixed.php') ?>
                                                      <?php $this->load->view('admin/tutorials/common/texts/article_status.php') ?>
                                                      <?php $this->load->view('admin/tutorials/common/texts/article_intro.php') ?>
                                                  </div>
                                              </div>
                                          </div>

                                      </div>
                                  </div>
                              </div>









                              <h5 class="inc__h-bg inc__mt">INFO Tab</h5>
                              <?php $this->load->view('admin/tutorials/common/texts/seo_info.php') ?>


                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>






      <h5 class="inc__h-bg">Article with a full page on your website</h5>

      <p>You can create an article on your page where you can add text, images, videos, links etc.</p>

      <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/article-with-full-page.gif']); ?>

      <div class="contacts_page_content">
          <div class="contacts_page_content_inner">
              <div class="accordion_items accordion_items_js">
                  <div class="accordion_item accordion_item_js">
                      <a class="accordion_item_title accordion_item_title_js" href="#">
                          Article with a Full Page Details
                      </a>
                      <div class="accordion_item_content accordion_item_content_js">
                          <div class="content_text">
                              <p class="inc__cb">There are two tabs that you can edit: Content and Info</p>
                              <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/news-tabs.gif']); ?>

                              <h5 class="inc__h-bg">CONTENT Tab</h5>
                              <p class="inc__cb">To create an article with a page on your website you need to add a name, image and content</p>

                              <p class="inc__bold">Name</p>

                              <P>Write a name for your article</P>

                              <p class="inc__bold">Alias</p>

                              <p>The automatically generated URL of the article (you can change it if you want)</p>
                              <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/article-name-link.jpg']); ?>




                              <p class="inc__bold">Image</p>

                              <p>Add an image for your article (in landscape orientation). This image will be displayed both on desktop and mobile devices</p>

                              <p class="inc__bold">Image (mobile)</p>

                              <p>If you want to display a different image on a mobile device (in portrait orientation), add it here</p>

                              <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/article-img.jpg']); ?>



                              <p class="inc__bold">Content</p>

                              <p>Add content to your article.</p>

                              <p>To learn more about how to create and manage content blocks, scroll down to <a href="#content-blocks">content blocks</a> section</p>

                              <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/News%20Management/new/article-content.jpg']); ?>



                              <div class="contacts_page_content">
                                  <div class="contacts_page_content_inner">
                                      <div class="accordion_items accordion_items_inner_js">

                                          <div class="accordion_item accordion_item_inner_js">
                                              <a class="accordion_item_title accordion_item_title_inner_js" href="#"> Additional Fields</a>
                                              <div class="accordion_item_content accordion_item_content_inner_js">
                                                  <div class="content_text">
                                                      <h5>There are additional fields you can fill when publishing an article with a link</h5>

                                                      <?php $this->load->view('admin/tutorials/common/texts/article_label.php') ?>
                                                      <?php $this->load->view('admin/tutorials/common/texts/article_date.php') ?>
                                                      <?php $this->load->view('admin/tutorials/common/texts/article_fixed.php') ?>
                                                      <?php $this->load->view('admin/tutorials/common/texts/article_status.php') ?>
                                                      <?php $this->load->view('admin/tutorials/common/texts/article_intro.php') ?>
                                                  </div>
                                              </div>
                                          </div>

                                      </div>
                                  </div>
                              </div>



                              <h5 id="content-blocks">Content Blocks</h5>

                              <p>Here you can learn about how to create and manage content blocks</p>

                              <?php $this->load->view('admin/tutorials/common/texts/all_content_blocks.php') ?>




                              <h5 class="inc__h-bg inc__mt">INFO Tab</h5>

                              <?php $this->load->view('admin/tutorials/common/texts/seo_info.php') ?>

                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>