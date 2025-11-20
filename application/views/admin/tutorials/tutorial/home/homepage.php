<h5>Here you can edit the home page</h5>


<!-- detailed tutorial content to copy -->

<p>There are three tabs you can edit: <strong>Main</strong>, <strong>Content</strong> and <strong>SEO</strong></p>

<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Contact/new/contact-page-tabs.gif']); ?>








<h5 class="inc__h-bg">CONTENT tab</h5>

<h5>In the CONTENT tab you can add and edit:</h5>

<p class="inc__bold">
    Name
</p>
<p>The name of the page</p>
<p class="inc__bold">
    Alias
</p>
<p>The URL (alias) of the page</p>
<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-name-alias.jpg']); ?>


<p class="inc__bold">
    Title (h1)
</p>
<p>The main Title of the page (if you want it to be different from the name)</p>
<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Events/new/events-h1.jpg']); ?>

<!-- detailed tutorial content to copy end -->




<h5 class="inc__h-bg">MAIN tab</h5>

<p class="inc__cb">In the Main Tab you can edit:</p>

<p class="inc__bold">
    Menu
</p>

<p>In the menu field you can select the navigation menu in which your page should appear.</p>

<?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/menu-choice.jpg']); ?>



${accordionContainer(chooseMenuInPageMainTab, "Navigation Menu Details")}

<p class="inc__bold">
    Parent Item
</p>

<p>In the main navigation menu you can create a dropdown menu by selecting a parent element of your page.</p>

${imgWithScale("https://inclassics.com/uploads/images/walk-through/general/dropdown-item.jpg")}

${accordionContainer(dropdownMenuExplainer, "Dropdown Menu Details")}

<p class="inc__bold">
    Status
</p>

<p>When the status is "Yes", your page will be published on your website, when status is "No", your page will be hidden from the website</p>
${imgWithScale("https://inclassics.com/uploads/images/walk-through/general/simple-page-status.jpg")}