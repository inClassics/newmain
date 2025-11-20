<!-- <?php $simplePageWithAdditionalFeatures = ["contacts", "inc__gallery", "inc__media-simple", "inc__repertoire", "inc__news-fb"]; ?> -->
<?php


$controller_page_id = isset($item['controllers_id']) ? $item['controllers_id'] : null;
$controller_map = [
    0  => 'link',
    1  => 'home',
    2  => 'simple page',
    3  => 'news',
    4  => 'events',
    5  => 'discography',
    6  => 'museum',
    7  => 'media',
    8  => 'gallery',
    9  => 'quotes',
    10 => 'for press',
    11 => 'persons',
    12 => 'singles',
    13 => 'compositions_page',

];

$page_view_map = [
    0  => 'default',
    1  => 'gallery',
    2  => 'repertoire',
    3  => 'contacts',

];
$page_view_id = isset($item['page_view_id']) ? $item['page_view_id'] : '';

?>



<div class="inc__admin-info-sidebar">
    <div class="inc__admin-info-sidebar-text-container">
        <div class="article_block_text_inner">
            <div class="content_text">


                <?php if ($title_head == "Menus") {
                    $this->load->view('admin/tutorials/tutorial/menus/menus_view.php');
                } else if ($title_head == "Menus (Create)" || strpos(current_url(), '/menus/edit') !== false) {
                    $this->load->view('admin/tutorials/tutorial/menus/menus_create_view.php');
                } else if ($title_head == "Menus items") {
                    $this->load->view('admin/tutorials/tutorial/menus/menus_items_view.php');
                } else if ($title_head == "News") {
                    $this->load->view('admin/tutorials/tutorial/news/news_view.php');
                } else if ($title_head == "News (Create)" || strpos(current_url(), '/news/edit/') !== false) {
                    $this->load->view('admin/tutorials/tutorial/news/news_create_view.php');
                } else if ($title_head == "News labels") {
                    // $(".item_sort_icon").closest(".dataTables-checkbox-column").css("display", "none");
                    // $(".item_sort_handle").closest(".dataTables-checkbox-column").css("display", "none");
                    $this->load->view('admin/tutorials/tutorial/news/news_labels_view.php');
                } else if ($title_head == "News labels (Create)" || strpos(current_url(), 'news_labels/edit') !== false) {
                    $this->load->view('admin/tutorials/tutorial/news/news_labels_create_view.php');
                } else if ($title_head == "News labels (Create)" || strpos(current_url(), 'news_labels/edit') !== false) {
                    $this->load->view('admin/tutorials/tutorial/news/news_labels_create_view.php');
                } else if ($controller_page_id == 3) {
                    $this->load->view('admin/tutorials/tutorial/news/news_page_view.php');
                } else if ($title_head == "Socials") {
                    // $(".item_sort_icon").closest(".dataTables-checkbox-column").css("display", "none");
                    // $(".item_sort_handle").closest(".dataTables-checkbox-column").css("display", "none");


                    $this->load->view('admin/tutorials/tutorial/socials/socials.php');
                } else if ($title_head == "Socials (Create)" || strpos(current_url(), '/info_socials/edit/') !== false) {
                    $this->load->view('admin/tutorials/tutorial/socials/socials_create.php');
                } else if ($controller_page_id == 4) {
                    $this->load->view('admin/tutorials/tutorial/events/events_page.php');
                } else if ($title_head == "Events") {
                    $this->load->view('admin/tutorials/tutorial/events/events.php');
                } else if ($title_head == "Events (Create)" || strpos(current_url(), '/events/edit') !== false) {

                    // $($("#content_tab_info .input-field")[0]) . css("display", "none");

                    $this->load->view('admin/tutorials/tutorial/events/events_create.php');
                } else if ($title_head == "Locations (Create)" || strpos(current_url(), 'events_locations/edit/') !== false) {

                    $this->load->view('admin/tutorials/tutorial/events/events_location_create.php');
                } else if ($title_head == "Locations") {
                    // $(".item_sort_icon").closest(".dataTables-checkbox-column").css("display", "none");
                    // $(".item_sort_handle").closest(".dataTables-checkbox-column").css("display", "none");
                    $this->load->view('admin/tutorials/tutorial/events/events_locations.php');
                } else if ($title_head == "Countries") {

                    $this->load->view('admin/tutorials/tutorial/events/events_countries.php');
                } else if ($title_head == "Countries (Create)" || strpos(current_url(), '/countries/edit/') !== false) {

                    $this->load->view('admin/tutorials/tutorial/events/events_countries_create.php');
                } else if ($controller_page_id == 7) {

                    $data['page_name'] = 'Media';
                    $data['learn_more_links'] = [
                        '<a href="https://inclassics.com/media-management" class="btn btn-simple-2" target="_blank">See Full Media Page Tutorial</a>'
                    ];

                    $this->load->view('admin/tutorials/common/texts/page_with_three_tabs.php', $data);
                } else if ($title_head == "Media") {

                    $this->load->view('admin/tutorials/tutorial/medias/media.php');
                } else if ($title_head == "Media (Create)" || strpos(current_url(), 'medias/edit/') !== false) {

                    $this->load->view('admin/tutorials/tutorial/medias/media_create.php');
                } else if ($title_head == "Settings") {
                    $this->load->view('admin/tutorials/tutorial/settings/settings.php');
                } else if ($title_head == "Home slides") {
                    $this->load->view('admin/tutorials/tutorial/home/homeslides.php');
                } else if ($title_head == "Home slides (Create)" || strpos(current_url(), '/info_home_slides/edit/') !== false) {

                    $this->load->view('admin/tutorials/tutorial/home/homeslides_create.php');
                } else if ($title_head == "Contacts (Create)" || strpos(current_url(), '/info_contacts/edit/') !== false) {

                    $this->load->view('admin/tutorials/tutorial/contacts/contact_create.php');
                } else if ($title_head == "Contacts") {

                    $this->load->view('admin/tutorials/tutorial/contacts/contacts.php');
                } else if ($page_view_id == 3) {
                    // contacts page

                    $data['page_name'] = 'Contact';
                    $data['learn_more_links'] = [
                        '<a href="https://inclassics.com/contact-page-manual" class="btn btn-simple-2" target="_blank">See Full Contact Page Tutorial</a>',
                        '<a href="/qm/site_settings/edit/2" class="btn btn-simple-2" target="_blank">Change Email Address in Contact Form</a>',
                    ];

                    $this->load->view('admin/tutorials/common/texts/page_with_three_tabs.php', $data);
                } else if ($controller_page_id == 1) {
                    // homepage

                    //                  $('input[data-name="images_images"]').closest(".input-field-image").css("display", "none");
                    //                   $('input[name*="[per_page]"]').closest(".input-field").css("display", "none");
                    //                   $("#item_controllers_id").closest(".input-field").css("display", "none");



                    $data['page_name'] = 'Homepage';
                    $data['quick_top_tutorial'] = 'admin/tutorials/tutorial/home/include/overview.php';
                    $data['content_tab_extra_content'] = 'admin/tutorials/tutorial/home/include/content.php';
                    $data['learn_more_links'] = [
                        '<a href="https://inclassics.com/homepage-management" class="btn btn-simple-2" target="_blank">See Full Homepage Tutorial</a>'
                    ];
                    $this->load->view('admin/tutorials/common/texts/page_with_three_tabs.php', $data);
                } else if ($controller_page_id == 5) {
                    // Discography
                    $data['page_name'] = 'Discography';
                    $data['learn_more_links'] = [
                        '<a href="https://inclassics.com/discography-page-management" class="btn btn-simple-2" target="_blank">See Full Discography Page Tutorial</a>'
                    ];
                    $this->load->view('admin/tutorials/common/texts/page_with_three_tabs.php', $data);
                } else if ($title_head == "Albums (Create)" || strpos(current_url(), '/albums/edit/') !== false) {

                    $this->load->view('admin/tutorials/tutorial/discography/album_create.php');
                } else if ($title_head == "Albums" || strpos(current_url(), '/albums/edit/') !== false) {

                    $this->load->view('admin/tutorials/tutorial/discography/albums.php');
                } else if ($title_head == "Albums services") {

                    $this->load->view('admin/tutorials/tutorial/discography/album_services.php');
                } else if ($title_head == "Albums services (Create)" || strpos(current_url(), 'albums_services/edit/') !== false) {

                    $this->load->view('admin/tutorials/tutorial/discography/album_services_create.php');
                } else if ($controller_page_id == 8) {
                    // Discography
                    $data['page_name'] = 'Gallery';
                    $data['learn_more_links'] = [
                        '<a href="https://inclassics.com/gallery-collection-management" class="btn btn-simple-2" target="_blank">See Full Gallery Page Tutorial</a>'
                    ];
                    $this->load->view('admin/tutorials/common/texts/page_with_three_tabs.php', $data);
                } else if ($title_head == "Galleries") {

                    $this->load->view('admin/tutorials/tutorial/qm_gallery/gallery.php');
                }
                ?>




            </div>
        </div>
    </div>

</div>