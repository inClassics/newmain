  <h4 class="inc__main-title-header">Here you can create, edit and manage your discography</h4>

  <p class="inc__bold">There are two tabs – CONTENT and INFO</p>



  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/Screenshot%202023-10-24%20at%2000_04_33.jpg']); ?>
  <h4 class="inc__h-bg">Content Tab</h4>

  <p class="inc__bold">
      In the Content tab you can add all the information about your recording.
  </p>

  <p class="inc__bold">
      Services
  </p>

  <p>
      In the Services field, you can add links to online streaming platforms and stores where your visitors can listen to and buy your music.
  </p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/discography-services.gif']); ?>

  <p class="inc__note">
      <span style="color: red" class="material-icons-outlined">
          priority_high
      </span>
      If you have added a link to the Services field, but it's not displayed on the page, it means that you need to add an image to the <a href="/qm/albums_services/create">Music Services</a> tab. Details on how to add a new service provider can be found here: <a href="https://inclassics.com/discography-page-management#inc__troubleshooting">
          Music Services Troubleshooting
      </a>
  </p>

  <p class="inc__bold">
      Spotify
  </p>

  <p>
      To add a link to Spotify:
  </p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/embed-spotify.gif']); ?>


  <ul>
      <li><strong>go to Spotify</strong></li>
      <li><strong>find</strong> an album you want to add</li>
      <li>click on the <strong>three-dot</strong> icon </li>
      <li>go to <strong>share, embed album </strong></li>
      <li>click on <strong>show code</strong> checkmark</li>
      <li><strong>select and copy the link that is in between the quotes </strong> (<span style="color:#16a085;">"..."</span>) of the <span style="color:#16a085;">src=</span> Don't copy the quotes, just the link
          <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/spotify-embed-code.jpg']); ?>

      </li>
      <li><strong>paste</strong> a link to your Spotify field</li>
  </ul>


  <p class="inc__bold">
      Image
  </p>
  <p>Choose a cover image for your recording</p>

  <p class="inc__bold">
      Performers
  </p>
  <p>Once you've saved persons, you can add them in the persons field. To learn more about how to save persons to your website, check out this tutorial: <a href="https://inclassics.com/persons-management">Persons Management</a></p>

  <p class="inc__bold">
      Status
  </p>

  <p>Show or hide your recording on the website. If the status is "YES", the recording will be published, if "NO" - the recording won't be displayed on your website</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/image-performers.jpg']); ?>



  <p class="inc__bold">
      Name
  </p>

  <p>The name of the recording</p>

  <p class="inc__bold">
      Alias
  </p>

  <p>The part of the URL that will be displayed after yourdomain.com/discography/...</p>

  <p>By default it corresponds to the name of the recording</p>


  <p class="inc__bold">
      Label
  </p>

  <p>The label that published a recording</p>
  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/label-name-alias.jpg']); ?>





  <p class="inc__bold">
      Content
  </p>

  <p>Additional information about your recording. You can add text, images, embed YouTube recordings etc.</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/content.jpg']); ?>




  <p class="inc__bold">
      Performers
  </p>

  <p>If you don't have saved Persons in your database, you can enter the names of the performers in this field</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/performers.jpg']); ?>





  <p class="inc__bold">
      Tracks
  </p>

  <p>You recording tracks</p>
  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/tracks.jpg']); ?>


  <p class="inc__bold">
      Quotes
  </p>

  <p>Add citations about the recording. You can add multiple quotes. If you insert a horizontal line between the quotes, you create a slider gallery of quotes</p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/hr-pic.jpg']); ?>


  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/quotes-discography.gif']); ?>



  <h4 class="inc__h-bg">Info Tab</h4>

  <p class="inc__bold">Publish Date</p>
  <p>In the INFO tab you can edit the publication date of your record. This date is displayed in the <strong>Release Year</strong> <i>(only the year, the date and time aren't displayed)</i></p>

  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/cd-tabs-year.gif']); ?>


  <p class="inc__bold">Title (H1)</p>
  <p>The main Title of the page <i>(if you want it to be different from the name you entered in the Content tab)</i></p>


  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/discography%20title.png']); ?>



  <p class="inc__bold">
      In the INFO tab you can also edit Meta (SEO) tags.
  </p>

  <ul>
      <li>SEO Title</li>
      <li>SEO Keywords </li>
      <li>SEO Description</li>
  </ul>
  <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/discography-management/new/discography-seo.jpg']); ?>



  <p>
      Meta (SEO) tags are elements that provide important info about your page to search engines. They inform search engines how to display your page to users and how it will appear in search results.
  </p>

  <p>
      To learn more about SEO best practices, read the article <a href="https://www.yellowhead.com/blog/seo-meta-tags/" target="_blank">SEO Meta Tags Matter</a>
  </p>

  <h5>Learn More</h5>
  <div class="inc__learn-more-btns">
      <a href="https://inclassics.com/discography-page-management" class="btn btn-simple-2" target="_blank">See Full Discography Page Tutorial</a>
      <a href="/qm/albums_services" class="btn btn-simple-2" target="_blank">Add Album Streaming Services Info</a>
      <a href="https://inclassics.com/persons-management" class="btn btn-simple-2" target="_blank">Add Persons to Database</a>
  </div>