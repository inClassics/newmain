<div class="contacts_page_content">
    <div class="contacts_page_content_inner">
        <div class="accordion_items accordion_items_js">
            <div class="accordion_item accordion_item_js">
                <a class="accordion_item_title accordion_item_title_js" href="#">
                    Dropdown Menu Details
                </a>
                <div class="accordion_item_content accordion_item_content_js">
                    <div class="content_text">
                        <p>The dropdown menu consists of two elements:</p>

                        <ul>
                            <li>Parent element <i> (the element that, when clicked, displays the links to the pages) </i></li>
                            <li>Dropdown menu <i>(the element that contains the pages you want to display)</i></li>
                        </ul>
                        <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/general/parent-dropdown.jpg']); ?>


                        <h4>Create Dropdown Menu</h4>

                        <p class="inc__bold">To create a dropdown menu, follow the steps below:</p>

                        <ul>
                            <li>Go to your home page (yourdomain.com)</li>
                            <li>Go to your admin sidebar and click on <strong>Create new custom page</strong></li>
                            <li>In the <strong>MAIN</strong> tab, in the <strong>"Menu"</strong> field, select <strong>Main Navigation Menu</strong></li>
                            <li>In the <strong>"Page Type"</strong> select <strong>"Link"</strong></li>
                            <li>In the <strong>CONTENT</strong> tab, enter the name for the dropdown menu</li>
                            <li>Click on <strong>"Create"</strong></li>
                        </ul>

                        <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/create-new-page-type-link.gif']); ?>




                        <p class="inc__bold">You have created a parent page for your dropdown menu pages. Here's how to add pages to this dropdown menu:</p>
                        <h4>Add pages to Dropdown Menu</h4>

                        <ul>
                            <li>Go to the page you want to add to the dropdown menu</li>
                            <li>Go to your admin sidebar and click <strong>"Edit Page"</strong></li>
                            <li>On the <strong>MAIN</strong> tab, in the <strong>"Parent Item"</strong> field, select the name of the parent item you created</li>
                            <li>Click on "Edit"</li>
                        </ul>

                        <?php $this->load->view('admin/tutorials/common/img.php', ['imgUrl' => 'https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/add-page-to-dropdown.gif']); ?>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>