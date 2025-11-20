<?php
// Required vars:
// $page_name
// $learn_more_links (array of HTML strings)
// $main_tab_extra_content (optional)
// $content_tab_extra_content (optional)
// $quick_top_tutorial (optional)
// $alternative_title (optional)

if (!isset($alternative_title) || !$alternative_title): ?>
    <h4 class="inc__main-title-header">Here you can edit the <?= htmlspecialchars($page_name); ?> page</h4>
<?php else: ?>
    <?= $alternative_title ?>
<?php endif; ?>

<?php if (!empty($quick_top_tutorial)):
    $this->load->view($quick_top_tutorial);
endif; ?>

<p>There are three tabs you can edit: <strong>Main</strong>, <strong>Content</strong> and <strong>SEO</strong></p>

<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Contact/new/contact-page-tabs.gif']); ?>



<h5 class="inc__h-bg">CONTENT tab</h5>

<h5>In the CONTENT tab you can add and edit:</h5>

<p class="inc__bold">Name</p>
<p>The name of the page</p>

<p class="inc__bold">Alias</p>
<p>The URL (alias) of the page</p>

<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-name-alias.jpg']); ?>


<p class="inc__bold">Title (h1)</p>
<p>The main Title of the page (if you want it to be different from the name)</p>
<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-h1.jpg']); ?>

<?php if (!empty($content_tab_extra_content)) {

    $this->load->view($content_tab_extra_content);
} ?>



<h5 class="inc__h-bg">MAIN tab</h5>

<p class="inc__cb">In the Main Tab you can edit:</p>

<p class="inc__bold">Menu</p>
<p>In the menu field you can select the navigation menu in which your page should appear.</p>

<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/menu-choice.jpg']); ?>

<?php $this->load->view('admin/tutorials/common/texts/nav_menu_details.php'); ?>

<p class="inc__bold">Parent Item</p>
<p>In the main navigation menu you can create a dropdown menu by selecting a parent element of your page.</p>

<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/general/dropdown-item.jpg']); ?>

<?php $this->load->view('admin/tutorials/common/texts/nav_menu_dropdown_details.php'); ?>

<p class="inc__bold">Status</p>
<p>When the status is "Yes", your page will be published on your website. When status is "No", your page will be hidden.</p>

<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/general/simple-page-status.jpg']); ?>
<?= imgWithScale("") ?>

<h5 class="inc__h-bg">SEO tab</h5>

<?php $this->load->view('admin/tutorials/common/texts/seo_info.php'); ?>


<?php if (!empty($learn_more_links)) { ?>
    <h5>Learn More</h5>
    <div class="inc__learn-more-btns">
        <?php foreach ($learn_more_links as $link): ?>
            <?= $link ?>
        <?php endforeach; ?>
    </div>
<?php } ?>