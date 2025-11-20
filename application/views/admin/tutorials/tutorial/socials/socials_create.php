<h5 class="inc__main-title-header">Here you can add a link to your social media page</h5>

<p>The only field you need to edit here is the link</p>

<p class="inc__bold">Link</p>
<p>Add a link to your social media platform in the Link field</p>
<p class="inc__note">Be sure to add a link to the platform that matches the name, as each platform will be displayed with its respective logo.</p>

<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/general/social-links/social-link-field.jpg']); ?>


<p class="inc__bold">If you can't find a social platform you want to add, <a href="https://inclassics.com/contact" target="_blank">get in touch</a> us and we'll add it for you.</p>


<div class="contacts_page_content">
    <div class="contacts_page_content_inner">
        <div class="accordion_items accordion_items_js">
            <div class="accordion_item accordion_item_js">
                <a class="accordion_item_title accordion_item_title_js" href="#">
                    Other fields
                </a>
                <div class="accordion_item_content accordion_item_content_js">
                    <div class="content_text">
                        <p class="inc__bold">Image</p>
                        <p>You can leave this field untouched - it displays a logo of the social media platform</p>

                        <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/general/social-links/socials-image.jpg']); ?>


                        <p class="inc__bold">Status</p>
                        <p>If you select YES, the social link will be displayed on your website</p>

                        <p class="inc__bold">Name</p>
                        <p>The name of the platform</p>
                        <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/general/social-links/socials-status-name.jpg']); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>