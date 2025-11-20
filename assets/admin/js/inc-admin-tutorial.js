$(document).ready(function () {
  const currentUrl = window.location.href;

  let pageType = undefined;
  if ($($("#content_tab_ .input-field")[2]).find("li.selected")[0] !== undefined) {
    pageType = $($("#content_tab_ .input-field")[2]).find("li.selected")[0].innerText.toLowerCase();
  }
  let additionalPageType = undefined;
  if ($('input[name="item[page_view]"]').attr("value") !== undefined) {
    additionalPageType = $('input[name="item[page_view]"]').attr("value").toLowerCase();
  }

  // if (pageType === "simple page" && additionalPageType === "contacts") {
  //   $(".input-field-editor").css("display", "none");
  //   $(".input-field-image").css("display", "none");
  //   $(".input-field > input[name='item[per_page]']").parent().hide();
  //   $($("#content_tab_ .input-field")[2]).hide();
  //   $($("#content_tab_ .input-field")[3]).hide();
  // }

  // if (pageType === "discography") {
  //   $(".input-field-editor").hide();
  //   $(".input-field-image").hide();
  //   $($("#content_tab_ .input-field")[2]).hide();
  //   $($("#content_tab_ .input-field")[3]).hide();
  //   $($("#content_tab_ .input-field")[6]).hide();
  // }

  // if (pageType === "gallery") {
  //   $(".input-field-editor").hide();
  //   $(".input-field-image").hide();
  //   $($("#content_tab_ .input-field")[2]).hide();
  //   $($("#content_tab_ .input-field")[3]).hide();
  //   $($("#content_tab_ .input-field")[6]).hide();
  // }

  // if (pageType === "media") {
  //   $(".input-field-editor").hide();
  //   $(".input-field-image").hide();
  //   $($("#content_tab_ .input-field")[2]).hide();
  //   $($("#content_tab_ .input-field")[3]).hide();
  //   $($("#content_tab_ .input-field")[6]).hide();
  // }

  // if (pageType === "events") {
  //   $(".input-field-editor").hide();
  //   $($("#content_tab_ .input-field")[2]).hide();
  //   $($("#content_tab_ .input-field")[5]).hide();

  //   $($("#content_tab_ .input-field")[6]).hide();
  // }

  // if (pageType === "news") {
  //   $(".input-field-editor").hide();
  //   $(".input-field-image").hide();
  //   $($("#content_tab_ .input-field")[2]).hide();
  //   $($("#content_tab_ .input-field")[4]).hide();
  //   $($("#content_tab_ .input-field")[5]).hide();
  //   $($("#content_tab_ .input-field")[6]).hide();
  // }

  if (currentUrl.indexOf("qm/news/edit") > -1 || currentUrl.indexOf("qm/news/create") > -1) {
    $($("#content_tab_info .input-field")[0]).css("display", "none");

    // add news label create and manage buttons
    const addNewsLabel = `
    <div class="input-field-add">
    <a href="/qm/news_labels/create" class="btn btn-simple btn-small" target="_blank">+ News Labels</a> 
    <a href="/qm/news_labels" class="btn btn-simple btn-small" target="_blank">Manage Labels</a>
    </div>
    `;

    $("#field_1").closest(".input-field").append(addNewsLabel);

    //=========================== NEWS EXTERNAL LINK FUNCTIONALITY========================
    let changedHeroSelectValue = false;
    let invalidFieldWarningActive = false;

    function externalLinkFieldIsNotEmptyWarnings() {
      function addInvalidLinkWarningAboutHttp() {
        $($("#field_10").closest(".input-field")).append(
          `<div class='inc__link-unvalid-warning'>
                <p>A link to an external website MUST be full and start with http:// or https://</p>
                 </div>`
        );
        invalidFieldWarningActive = true;
      }

      function externalLinkFieldNotEmpty() {
        $($("#field_4").closest(".input_choice_wrapper")).addClass("inc__warning-active");
        $($("#field_4").closest(".input_choice")).addClass("inc__hidden");
        $($("#field_5").closest(".input-field")).addClass("inc__hidden");
        $(".input-field-editor").addClass("inc__hidden");
      }

      function externalLinkFieldNotEmptyAddWarningText() {
        //add warning to the image and hero field
        $($("#field_4").closest(".input_choice_wrapper .input_choice")).append(
          "<p class='inc__feature-unavailable'>Features are unavailable when there is text in the External Link Field</p>"
        );
        //add warning to the content field
        $(".input-field-editor").prepend(
          "<p class='inc__feature-unavailable'>Feature is unavailable when there is text in the External Link Field. <br>If you added content here, it won't be shown.<br> To display the content you added, remove link from the External link field</p>"
        );
      }

      if ($("#field_10").val() !== "") {
        externalLinkFieldNotEmpty();
        externalLinkFieldNotEmptyAddWarningText();

        if (!isValidLink($("#field_10").val())) {
          addInvalidLinkWarningAboutHttp();
        }

        if ($("#field_5 option[value=1]").attr("selected")) {
          changedHeroSelectValue = true;
          $("#field_5 option[value=1]").removeAttr("selected");
          $("#field_5 option[value=0]").attr("selected", "selected");
        }
      }

      //listen to input into the external link field
      $("#field_10").on("input", function () {
        if ($(this).val().length > 0) {
          if (!$("#field_4").closest(".input_choice_wrapper").hasClass("inc__warning-active")) {
            externalLinkFieldNotEmptyAddWarningText();
            externalLinkFieldNotEmpty();

            //change hero field from yes to no
            if ($("#field_5 option[value=1]").attr("selected")) {
              changedHeroSelectValue = true;
              $("#field_5 option[value=1]").removeAttr("selected");
              $("#field_5 option[value=0]").attr("selected", "selected");
            }
          }

          if (!isValidLink($(this).val())) {
            if (!invalidFieldWarningActive) {
              addInvalidLinkWarningAboutHttp();
            }
          } else {
            $(".inc__link-unvalid-warning").remove();
            invalidFieldWarningActive = false;
          }
        } else {
          $(".inc__feature-unavailable").remove();
          $(".inc__link-unvalid-warning").remove();
          invalidFieldWarningActive = false;
          if (changedHeroSelectValue) {
            $("#field_5 option[value=1]").attr("selected", "selected");
            $("#field_5 option[value=0]").removeAttr("selected");
            changedHeroSelectValue = false;
          }
          $($("#field_4").closest(".input_choice_wrapper")).removeClass("inc__warning-active");
          $($("#field_4").closest(".input_choice")).removeClass("inc__hidden");
          $($("#field_5").closest(".input-field")).removeClass("inc__hidden");
          $(".input-field-editor").removeClass("inc__hidden");
        }
      });
    }
    externalLinkFieldIsNotEmptyWarnings();

    //=========================== NEWS EXTERNAL LINK FUNCTIONALITY========================END==================
  }

  if (pageType === "for press") {
    $("#field_5").closest(".input-field").css("display", "none");
    $("#item_controllers_id").closest(".input-field").css("display", "none");
    $('a[data-type="text"]').css("display", "none");
    $('a[data-type="images"]').css("display", "none");
    $('a[data-type="chess"]').css("display", "none");
    $('a[data-type="event"]').css("display", "none");
    $('a[data-type="newests"]').css("display", "none");
    $('a[data-type="cards"]').css("display", "none");
    $(".input-content-tabs-block").css("display", "none");
  }

  console.log(pageType);
  if (pageType === "quotes") {
    $(".input-field-editor").css("display", "none");
    $(".input-field > input[name='item[per_page]']").parent().hide();
    $($("#content_tab_ .input-field")[2]).hide();
    $($("#content_tab_ .input-field")[3]).hide();
  }

  if (pageType === "simple page" && additionalPageType === "inc__gallery") {
    $($("#content_tab_ .input-field")[2]).hide();
    $($("#content_tab_ .input-field")[3]).hide();
    $($("#content_tab_ .input-field")[6]).hide();
    $("[data-type]").css("background", "gray");
    $("[data-type='images']").css("background", "var(--main_color)");
    $(".input_choice_wrapper").css("background", "none");
    $(".input-content-add-links").addClass("inc__none");
    $(".input-content-tab").addClass("inc__no-click");

    $(".input-content-wrapper-js").prepend(
      `<a href="#" class="btn btn-small btn-simple" id="inc__show-add-content-links"><i class="material-icons">apps</i> <span>Add/edit content tabs</span> </a>`
    );

    $(".input-field-editor").on("click", "#inc__show-add-content-links", function (e) {
      e.preventDefault();

      $(".input-content-add-links").removeClass("inc__none");
      $(".input-content-tab").removeClass("inc__no-click");
      $(this).remove();
    });
  }

  if (pageType === "simple page" && additionalPageType === "inc__media-simple") {
    $($("#content_tab_ .input-field")[2]).hide();
    $($("#content_tab_ .input-field")[3]).hide();
    $($("#content_tab_ .input-field")[6]).hide();
    $("[data-type]").css("background", "gray");
    $("[data-type='text']").css("background", "var(--main_color)");
    $(".input_choice_wrapper").css("background", "none");
  }

  if (pageType === "simple page" && additionalPageType === "inc__repertoire") {
    // $($(".input-content-tab")[0]).css("display", "none");
    // $($(".input-content-tab")[1]).css("display", "none");
    // $(".input-content-add-links").css("display", "none");
    // $($(".input-content-item input[value='inc__searchbar']").closest(".input-content-item")[0]).css("display", "none");
    // $($(".input-content-item input[value='ig__repertoire']").closest(".input-content-item")[0]).css("display", "block");
    // $($(".input-content-item input[value='ig__repertoire']").closest(".input-field")[0]).css("display", "none");
  }

  function imgWithScale(imgUrl) {
    return ` <a href="${imgUrl}" class="inc__info-sidenav-img" data-fancybox=""><img src="${imgUrl}" loading="lazy"></a> `;
  }

  // ====================== ADD INFO BUTTON AND CONTENT TO THE ADMIN PANEL ===================

  function addInfoBtnAndSidenav(uniqueContentOfSideNav, placeToAttachBtnAndSidenav) {
    placeToAttachBtnAndSidenav.insertAdjacentHTML("beforebegin", sideNavContent(uniqueContentOfSideNav));
    $("body")[0].insertAdjacentHTML("beforeend", `<div  id="inc__sidenav-overlay--js"class='inc__sidenav-overlay'></div>`);

    placeToAttachBtnAndSidenav.insertAdjacentHTML(
      "beforebegin",
      `   <a href="#" id="inc__info-sidenav-trigger"  class="inc__info-icon waves-effect waves-dark">
      <i class="material-icons">help</i>
    </a>`
    );
  }

  function sideNavContent(sideNavUniquecontent) {
    return `
    <div class='inc__admin-info-sidebar'>
<div class="inc__admin-info-sidebar-text-container">
								<div class="article_block_text_inner">
									<div class="content_text">
${sideNavUniquecontent}

</div>
								</div>
							</div>
    
    </div>
    `;
  }

  // ====================== ADD INFO BUTTON AND CONTENT TO THE ADMIN PANEL ===================   END   ------------------------------------------

  // ====================== COMMON INFO CONTENT ===================

  function editPageWithThreeTabsTutorialCommon(
    pageName,
    learnMoreLinksArr,
    mainTabExtraContent = "",
    contentTabExtraContent = "",
    quickTopTutorial = false,
    alternativeTitle = false
  ) {
    return `
    ${!alternativeTitle ? `<h4 class="inc__main-title-header">Here you can edit the ${pageName} page</h4>` : alternativeTitle}


${quickTopTutorial ? quickTopTutorial : ""}

<p>There are three tabs you can edit: <strong>Main</strong>, <strong>Content</strong> and <strong>SEO</strong></p>
${imgWithScale("https://inclassics.com/uploads/images/walk-through/Contact/new/contact-page-tabs.gif")}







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
${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/events-name-alias.jpg")}
  
   <p class="inc__bold">
 Title (h1)
</p>
	<p>The main Title of the page (if you want it to be different from the name)</p>
${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/events-h1.jpg")}
  



${contentTabExtraContent}

<h5 class="inc__h-bg">MAIN tab</h5>

<p class="inc__cb">In the Main Tab you can edit:</p>

 <p class="inc__bold">
 Menu
</p>

<p>In the menu field you can select the navigation menu in which your page should appear.</p>
  ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/menu-choice.jpg")}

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
  
  

  ${mainTabExtraContent}


<h5 class="inc__h-bg">SEO tab</h5>

${getSEOinfoText()}

${learnMoreInfo(learnMoreLinksArr)}



    
    `;
  }

  const seoInfoText = `
        <p>
        Meta (SEO) tags are elements that provide important info about your page to search engines. They inform search engines how to display your page to users and how it will appear in search results.
        </p>

        <p>
        To learn more about SEO best practices, read the article <a href="https://www.yellowhead.com/blog/seo-meta-tags/" target="_blank">SEO Meta Tags Matter</a>
        </p>
`;
  function getSEOinfoText(displayImg = true) {
    return `
<h5>In the SEO tab you can edit:</h5>

<ul>
	<li>SEO Title</li>
	<li>SEO Keywords </li>
	<li>SEO Description</li>
</ul>


${displayImg ? imgWithScale("https://inclassics.com/uploads/images/walk-through/Contact/new/seo-tab.jpg") : ""}

${seoInfoText}
`;
  }

  const dropdownMenuExplainer = `
    <p>The dropdown menu consists of two elements:</p>

            <ul>
              <li>Parent element <i> (the element that, when clicked, displays the links to the pages) </i></li>
              <li>Dropdown menu <i>(the element that contains the pages you want to display)</i></li>
            </ul>

            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/general/parent-dropdown.jpg")}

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

            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/create-new-page-type-link.gif")}


            <p class="inc__bold">You have created a parent page for your dropdown menu pages. Here's how to add pages to this dropdown menu:</p>
            <h4>Add pages to Dropdown Menu</h4>

            <ul>
              <li>Go to the page you want to add to the dropdown menu</li>
              <li>Go to your admin sidebar and click <strong>"Edit Page"</strong></li>
              <li>On the <strong>MAIN</strong> tab, in the <strong>"Parent Item"</strong> field, select the name of the parent item you created</li>
              <li>Click on "Edit"</li>
            </ul>

            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/add-page-to-dropdown.gif")}
  `;

  const chooseMenuInPageMainTab = `

    <p>By default, there are 3 navigation menus that will be displayed on your website. If you want your page to appear in the menu, select one of these options:</p>

<ul>
  <li>Main navigation menu</li>
  <li>Footer menu 1</li>
  <li>Footer menu 2
  ${imgWithScale("https://inclassics.com/uploads/images/walk-through/general/main-nav.jpg")}
  ${imgWithScale("https://inclassics.com/uploads/images/walk-through/general/footer-menu.jpg")}
  </li>
</ul>
    
    `;

  const addImagesInMainTab = `
        <p class="inc__bold">There are two options when selecting an image:</p>

        <ul>
            <ol><strong>Add a single image in landscape format</strong> that will be displayed on both desktop and mobile devices</ol>
            <ol>Add <strong>two images</strong>: one in <strong>landscape format for desktop</strong> devices and one in<strong> portrait format for mobile</strong> devices</ol>
        </ul>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-for-phone-and-desktop.jpg")}
        <p class="inc__note">Remember that the first image is displayed on desktop devices and the second image is displayed on mobile devices. You can change the order of the images by dragging and dropping them in the right place.</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/change-image-position.gif")}
    `;

  const addContentBlock = `
        <p class="inc__bold">Add Content Block</p>

        <p>To add a content block, click on the button with a content you want to add (text, image etc.)</p>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/general-content-block/add-content-block.gif")}
        `;

  const revealContentOfBlock = `
        <p class="inc__bold">See Content of the Block</p>
        <p>To see and edit the content of the block click on the block you want to see</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/general-content-block/reveal-content-of-block.gif")}
        `;

  const changePlaceOfBlock = `
        <p class="inc__bold">Change Order of the Blocks</p>
        <p>To change the order, grab and hold the <i class="material-icons item_sort_handle item_sort_handle_js">drag_indicator</i> icon on the block you would like to swap, drag it to the desired position and release</p>
        ${imgWithScale(
          "https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/general-content-block/change-content-block-position.gif"
        )}
        `;

  const deleteContentBlock = `
        <p class="inc__bold">Delete Blocks</p>
        <p>To delete a block, click on the X icon (this action can not be undone)</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/general-content-block/delete-content-block.gif")}
        `;

  // ----------TEXT BLOCK---------
  const textBlockVideo = `
        <iframe width="100%" style='aspect-ratio:16/9' src="https://www.youtube.com/embed/AehrUaMPyt0" title="Custom Page Text Block" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        `;
  const textBlockDetails = `
        <p>The text block is taking the full width of your page</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/text-block/text-block-content.jpg")}

        <p>Add the text and edit it as in any other text editor</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/text-block/add-edit-text-block.gif")}
        `;

  // ============== IMAGE BLOCK ============
  const imagesBlockDetails = `
        <h4>In the images block you can add:</h4>

        <p class="inc__bold">A single image</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-single-image.gif")}

        <p class="inc__bold">A slider gallery</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-slider-gallery.gif")}
        <p>After adding the images, make sure that the small images icon <i class="material-icons">photo_library</i> is selected </p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/images-slider-gallery(1).jpg")}

        <p class="inc__bold">A grid gallery</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-grid-gallery.gif")}
        <p>After adding the images, make sure that the small grid icon <i class="material-icons">dashboard</i> is selected </p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/images-grid-gallery(1).jpg")}

        <p class="inc__bold">A single video</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-video.gif")}
        <p>Click "Add source" and add a link into the "source link" field</p>
        <p>An image should be taken from the thumbnail of the video.</p>
        <p>If the video doesn't have an image that our program can get automatically, go to the next step and add a photo with a link to the video</p>

        <p class="inc__bold">A photo with a link to the video</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-video-under-image.gif")}
        <p>Select an image and add a link into the "source link" field</p>

        `;
  const addImagesToImageBlock = `
        <p>To add images click on the large images icon<i class="material-icons">collections</i> and choose image or images from your media library</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-image-block.gif")}
        `;

  const uploadImagesToMediaLibrary = `
        <p>To upload images, click on the large images icon <i class="material-icons">collections</i>, click "upload" and select your images</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/text-block/upload-images-to-media.gif")}
        `;

  const removeImage = `
        <p>Remove images by clicking on the bin icon <i class="material-icons">delete</i> on the image you want to remove</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/remove-images.gif")}
        `;

  const changeOrderOfImage = `
        <p>Change order of the images by clicking and holding on the image you want to change and dragging it to the desired position</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/change-images-order.gif")}
        `;

  const nameImageBlock = `
        <p>You can name your image block. This name will not be displayed on the website. Naming a block can help you manage your content blocks and let you know what content is inside the block</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/name-image-block.jpg")}
        `;
  function getImagesBlockTutorial() {
    return [addImagesToImageBlock, uploadImagesToMediaLibrary, removeImage, changeOrderOfImage, nameImageBlock, imagesBlockDetails].join(" ");
  }

  const textBlockFullInfo = `
        ${textBlockDetails}
        <p>You can name your text block. This name will not be shown on the website, this is just a helper text to help you manage your content blocks and know what is inside.</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/text-block/text-block-name.jpg")}
        <p>To learn more, check out the <a href="https://inclassics.com/custom-page-classic-block-text-block" target="_blank">Full Text Block Tutorial</a> or watch a video</p>
        ${textBlockVideo}
        `;

  const imagesBlockFullInfo = `
        ${getImagesBlockTutorial()}
        <p>To learn more, check out the <a href="https://inclassics.com/custom-page-images-block" target="_blank">Full Images Block Tutorial</a> or watch a video</p>
        <iframe width="100%" style='aspect-ratio:16/9' src="https://www.youtube.com/embed/lrfZjE39tPw" title="Custom Page: Images Block" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        `;

  const chessBlockFullInfo = `
        <p class="inc__bold">A chess block is a row of content with two columns.</p> 
        <p>To one column you can add an image, video or a slider gallery, to the second column you can add a text</p>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/chess-block-overview.gif")}

        <h5>TEXT</h5>

        <p>To the text editor you can add text and format it as in any text editor</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/chess-block-text.gif")}

        <p>To learn more, check out the <a href="https://inclassics.com/custom-page-classic-block-text-block" target="_blank">Full Text Block Tutorial</a> or watch a <a href="https://youtu.be/AehrUaMPyt0" target="_blank">video</a> </p>

        <h5>IMAGES & VIDEO</h5>
        <p>To add images click on the large images icon<i class="material-icons">collections</i> and choose image or images from your media library</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/add-image-chess-block.gif")}

        ${uploadImagesToMediaLibrary}

        ${removeImage}

        ${changeOrderOfImage}

        <h5>Here you can add:</h5>
        <p class="inc__bold">A single image</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-single-image.gif")}

        <p class="inc__bold">A slider gallery</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-slider-gallery.gif")}

        <p class="inc__bold">A video</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-video.gif")}
        <p>Click "Add source" and add a link into the "source link" field</p>
        <p>An image should be taken from the thumbnail of the video.</p>
        <p>If the video doesn't have an image that our program can get automatically, go to the next step and add a photo with a link to the video</p>

        <p class="inc__bold">A photo with a link to the video</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-video-under-image.gif")}
        <p>Select an image and add a link into the "source link" field</p>

        <h5>Change the flow of the chess blocks</h5>

        <p>By default, if the chess blocks follow one after another, the image alternate position to create a chess pattern.</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/chess-block-default.jpg")}

        <p>You can choose the position of the image (left or right) for each block by clicking on the alignment button</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/position-chess-block.jpg")}

        <p class="inc__bold">Default alignment</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/chess-block-default.jpg")}
        <p class="inc__bold">Left alignment</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/chess-block-left.jpg")}
        <p class="inc__bold">Right alignment</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/chess-block-right.jpg")}

        <p>To learn more, check out the <a href="https://inclassics.com/custom-page-chess-block" target="_blank">Full Chess Block Tutorial</a> or watch a video</p>
        <iframe width="100%" style='aspect-ratio:16/9' src="https://www.youtube.com/embed/bwjjEJAOHTw" title="Custom Page: Chess Block" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        `;
  const itemsBlockFullInfo = `
        <p class="inc__bold">With Items Block you can add a list of your latest news, events or discography</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-block-overview.gif")}

        <h5>Add Items block</h5>

        <p class="inc__bold">Title</p>
        <p>Add an optional title</p>

        <p class="inc__bold">Area</p>
        <p>Choose what you would like to add: News, Events or Albums</p>

        <p class="inc__bold">Style</p>
        <p>For News and Events you can choose a style of cards</p>

        <p class="inc__bold">Number</p>
        <p>How many cards you'd like to display on the page</p>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-news.jpg")}


        <h5>Choose Style of News</h5>
        <p class="inc__bold">Simple</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-news-simple.jpg")}
        <p class="inc__bold">Wide</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-news-wide.jpg")}
        <p class="inc__bold">Column</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-news-column.jpg")}
        <p class="inc__bold">Chess</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-news-chess.jpg")}

        <h5>Choose Style of Events</h5>

        <p class="inc__bold">Simple</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-events-simple.jpg")}
        <p class="inc__bold">Classic</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-events-classic.jpg")}
        <p class="inc__bold">Cards</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-events-cards.jpg")}
        <p class="inc__bold">Chess</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/Items%20block/new/items-events-chess.jpg")}
        `;
  const cardsBlockFullInfo = `
        <p>With a cards block you can add custom cards to your page </p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/cards-block-new/custom-cards.jpg")}

        <p>To add a cards block:</p>
        <ul>
            <li>click on the Cards Block button</li>
            <li>add optional title (you can add multiple cards to the cards block, this title is for ALL cards in a block))</li>
            <li>click on the Add Card button to create a card</li>
        </ul>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/cards-block-new/add-card-block.jpg")}

        <p class="inc__bold">When adding a card you can fill in the following information:</p>

        <p class="inc__bold">Name</p>
        <p>Name of the card</p>
        <p class="inc__bold">Image</p>
        <p>Image of the card</p>
        <p class="inc__bold">Info</p>
        <p>Short text</p>
        <p class="inc__bold">Link OR File</p>
        <p>You can add a file OR a link to the file (e.g. link to a google drive folder etc.)</p>
        <p class="inc__bold">Button</p>
        <p>Text of the button ("Donwload", "Learn more" etc.)</p>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/Page%20builder/cards-block-new/add-single-card.jpg")}
        `;

  const eventsBlockFullInfo = `
          <p>Events Block lets you add stylized program notes and saved person cards to your page</p>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/event-block/event-block-composition.jpg")}
          
          <h5>Add saved program notes</h5>

          <p class="inc__bold">Composition</p>
          <p>You can select a composition or program from your list of saved compositions/programs. If you often play the same program, you can add information by saving details about the program with just a few clicks</p>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/event-block/event-composition-2(1).png")}


          <p>To learn how to add compositions to your list of saved compositions, see <a href="https://inclassics.com/composers-and-compositions" target="_blank">Saved Compositions Tutorial</a></p>
          
          <p class="inc__bold">Title & Subtitle</p>
          <p>You can create a program by adding a title (the composer's name) and a subtitle (the composition). The icon is added according to the design of your website</p>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/event-block/event-title.png")}

          <p class="inc__bold">Persons</p>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/event-block/event-persons.png")}

          <p>You can select the people you have saved from the list and add them to your event. This is especially useful if you frequently perform with the same artists, orchestras, etc. If you want to learn more about how to save and manage people on your website, see the <a href="https://inclassics.com/persons-management" target="_blank">Saved Persons Tutorial</a></p>


  
        `;

  function getAllContentBlocksInfo(showEventsBlock = true) {
    return [
      accordionNestednContainer(
        `
            ${addContentBlock}
            ${revealContentOfBlock}
            ${changePlaceOfBlock}
            ${deleteContentBlock}
            `,
        "General Content Blocks Info"
      ),
      accordionNestednContainer(textBlockFullInfo, "Classic (Text) Block Details"),
      accordionNestednContainer(imagesBlockFullInfo, "Images Block Details"),
      accordionNestednContainer(chessBlockFullInfo, "Chess Block Details"),
      showEventsBlock ? accordionNestednContainer(eventsBlockFullInfo, "Event Block Details") : "",
      accordionNestednContainer(itemsBlockFullInfo, "Items Block Details"),
      accordionNestednContainer(cardsBlockFullInfo, "Cards Block Details"),
    ].join(" ");
  }
  // ====================== COMMON INFO CONTENT ===================   END   ------------------------------------------

  // ====================== COMMON FUNCTIONS ===================

  function accordionContainer(accordionContent, dropdownTitle) {
    return `
<div class="contacts_page_content">
  <div class="contacts_page_content_inner">
    <div class="accordion_items accordion_items_js">
      <!-- single item -->
      <div class="accordion_item accordion_item_js">
        <a class="accordion_item_title accordion_item_title_js" href="#"> ${dropdownTitle}</a>
        <div class="accordion_item_content accordion_item_content_js">
          <div class="content_text">
          ${accordionContent}
          </div>
        </div>
      </div>
      <!-- single item end-->
    </div>
  </div>
</div>
`;
  }

  function accordionNestednContainer(accordionContent, dropdownTitle) {
    return `
<div class="contacts_page_content">
  <div class="contacts_page_content_inner">
    <div class="accordion_items accordion_items_inner_js">
      <!-- single item -->
      <div class="accordion_item accordion_item_inner_js">
        <a class="accordion_item_title accordion_item_title_inner_js" href="#"> ${dropdownTitle}</a>
        <div class="accordion_item_content accordion_item_content_inner_js">
          <div class="content_text">
          ${accordionContent}
          </div>
        </div>
      </div>
      <!-- single item end-->
    </div>
  </div>
</div>
`;
  }

  function simpleSpecialPageMainTab(
    pageName,
    tabsGIF,
    contentTabIMGNameAndAlias,
    contentTabIMGMainTitle,
    contentTabIMGContent,
    contentTabContentDetailsForAccordion,
    quickTutorialOnTop = false
  ) {
    return `
  <h4 class="inc__main-title-header">Here you can edit and manage your ${pageName}</h4>

  ${quickTutorialOnTop ? quickTutorialOnTop : ""}

  ${quickTutorialOnTop ? "<h5 class='inc__h-bg'>Detailed Tutorial</h5>" : ""}


<p>There are three tabs where you can manage your page: Main, Content and SEO</p>
  ${imgWithScale(tabsGIF)}



  <h5 class="inc__h-bg">Main Tab</h5>


   <p class="inc__bold">
 Menu
</p>

<p>In the menu field you can select the navigation menu in which your page will appear.</p>
  ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/menu-choice.jpg")}

${accordionContainer(chooseMenuInPageMainTab, "Navigation Menu Details")}

<p class="inc__bold">
Parent Item
</p>

<p>In the main navigation menu you can create a dropdown menu by selecting a parent element of your page.</p>

  ${imgWithScale("https://inclassics.com/uploads/images/walk-through/general/dropdown-item.jpg")}

${accordionContainer(dropdownMenuExplainer, "Dropdown Menu Details")}


 <p class="inc__bold">
 Images
</p>

<p>You can choose a title image for your page that will be displayed when visitors come to this page.</p>
  ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/add-image-to-page.jpg")}


${accordionContainer(addImagesInMainTab, "Add Images Details")}

 <p class="inc__bold">
 Status
</p>

<p>If the status is <strong>"Yes"</strong>, your page will be published on your website, if the status is <strong>"No"</strong>, your page will be hidden on the website</p>
${imgWithScale("https://inclassics.com/uploads/images/walk-through/general/simple-page-status.jpg")}


  <h5 class="inc__h-bg">CONTENT Tab</h5>


  <h5>In the CONTENT tab you can add and edit:</h5>

<ul>
	<li>The name of the page </li>
	<li>The URL (alias) of the page 
${imgWithScale(contentTabIMGNameAndAlias)}
  
  </li>
	<li>The main Title of the page (if you want it to be different from the name)
${imgWithScale(contentTabIMGMainTitle)}
  </li>
	<li>The content of the page
${imgWithScale(contentTabIMGContent)}
  </li>


</ul>

${accordionContainer(contentTabContentDetailsForAccordion, "Content Details")}


  <h5 class="inc__h-bg">SEO Tab</h5>

${getSEOinfoText()}

`;
  }

  function learnMoreInfo(linksArr) {
    return `
    <h5>Learn More</h5>
<div class="inc__learn-more-btns">
${linksArr.join(" ")}
</div>
    `;
  }

  // validate if link is good
  function isValidLink(link) {
    return /^(http:\/\/|https:\/\/|\/)/.test(link);
  }
  // ====================== COMMON FUNCTIONS ===================   END   ------------------------------------------

  // ================== INC GALLERY -- MANAGE SIMPLE INC GALLERY TUTORIAL =====================

  if (pageType === "simple page" && additionalPageType === "inc__gallery") {
    const commonImageBlockContent = `
    <p>By default, your gallery page has <span class="inc__bold">Images block</span>.</p>
    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Gallery%20collection/inc-gallery/incgallery-images-block.jpg")}

    <h5>In the Images Block you can:</h5>
        <ul>
            <li>To add an image click on the large images icon<i class="material-icons">collections</i> and select an image or images from your media library</p>
            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-images.gif")}
            </li>

            <li>Remove images by clicking the bin icon <i class="material-icons">delete</i> on the image you want to remove
            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/remove-images.gif")}
            </li>

            <li>Change the order of the images by clicking on the desired image, holding it down and dragging it to the desired position
            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/change-images-order.gif")}
            </li>

            <li>Change gallery style. Click on this icon <i class="material-icons">photo_library</i> for a slider gallery, or this one <i class="material-icons">dashboard</i> for a masonry gallery
            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/change-gallery-style.gif")}
            </li>

        </ul>
    `;
    const quickINCGalleryPageTutorial = `
        <h5 class="inc__h-bg">Quick Tutorial</h5>
        ${commonImageBlockContent}

        <p>To learn more about Images Block and all its features, please visit our <a target="_blank" href="https://inclassics.com/custom-page-images-block">Full Images Block Tutorial</a></p>

        <h5>Add/manage content blocks</h5>
        <p>To add a content block or manage existing blocks, click on the "Add/Edit Content Tabs" button</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Gallery%20collection/inc-gallery/add-content-blocks-inc-gallery.gif")}

        <p>To learn more about the content blocks check out the full tutorial: <a href="https://inclassics.com/content-blocks" target="blank">Content Blocks Tutorial</a></p>
        `;
    const contentOfTheGalleryPage = `

        ${commonImageBlockContent}

        <h5>Add/manage content blocks</h5>
        <p>To add a content block or manage existing blocks, click on the "Add/Edit Content Tabs" button</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Gallery%20collection/inc-gallery/add-content-blocks-inc-gallery.gif")}

        <h5 class="inc__h-bg" id="content-blocks">Content Blocks</h5>

        <p>Here you can learn about how to create and manage content blocks</p>
        ${getAllContentBlocksInfo()}


`;

    const incGalleryPageTutorial = `
        ${simpleSpecialPageMainTab(
          "gallery page",
          "https://inclassics.com/uploads/images/walk-through/Gallery%20collection/inc-gallery/inc-gallery-tabs.gif",
          "https://inclassics.com/uploads/images/walk-through/general/content-tab-name-alias.jpg",
          "https://inclassics.com/uploads/images/walk-through/general/simple-page-h1.jpg",
          "https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/images-block.jpg",
          contentOfTheGalleryPage,
          quickINCGalleryPageTutorial
        )}
        `;
    addInfoBtnAndSidenav(incGalleryPageTutorial, $(".card")[0]);
  }

  // ================== INC SIMPLE MEDIA PAGE TUTORIAL=====================

  if (pageType === "simple page" && additionalPageType === "inc__media-simple") {
    const quickINCMediaTutorialInfo = `
        <p>In the content area you can add, manage and delete your recordings</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-content-2.jpeg")}
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Media/inc-media/add-embed-code.gif")}



      <h5 class="inc__h-bg">To add a new recording</h5>


          <p>Click the '+CLASSIC BLOCK' button to add a new text block</p>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-add-text-block.jpg")}

          <p>Copy an EMBED code from the platform of your choice</p>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Media/inc-media/copy-embed-code.jpg")}

          <p>Paste the EMBED code into your text box (Ctrl (Command) + V) and click "EDIT" to save the changes</p>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Media/inc-media/paste-embed-code.jpg")}

          <p>You can give a name to your content block <i>otherwise they are automatically named when you save changes to the page</i>. This name is only visible to you in the admin console and won't be published on the website. You can name your content blocks to make them easier to navigate in your admin panel </p>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Media/inc-media/name-content-block.jpg")}

      <h5 class="inc__h-bg">To change the order of your recordings</h5>

          <ul>
            <li>Click and hold the drag (<i class="material-icons item_sort_handle item_sort_handle_js">drag_indicator</i>) icon </li>
            <li>Drag your recording to the desired position</li>
            <li>Release the recording</li>
            <li>Click edit and save the chagnes</li>
          </ul>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-change-order.gif")}

      <h5 class="inc__h-bg">To delete the recording from your page</h5>

          <p>Click the X icon</p>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-delete.jpg")}


          <p class="inc__bold">You can also add other content blocks (image, text+image, cards etc). To learn more about content blocks, read this tutorial or check out the full tutorial: <a href="https://inclassics.com/content-blocks" target="blank">Content Blocks Tutorial</a></p>
          `;

    const incMediaAccordionContent = `
            ${quickINCMediaTutorialInfo}
            ${getAllContentBlocksInfo()}
           `;

    const incSimpleMediaTutorial = `
    ${simpleSpecialPageMainTab(
      "media page",
      "https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-tabs.gif",
      "https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-name-alias.png",
      "https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-h1.jpg",
      "https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-content.jpg",
      incMediaAccordionContent,
      quickINCMediaTutorialInfo
    )}
    `;

    addInfoBtnAndSidenav(incSimpleMediaTutorial, $(".card")[0]);
  }

  /* -------------------------------------------------------------------------- */
  /*                              COMPOSER/COMPOSITION                          */
  /* -------------------------------------------------------------------------- */

  const composersMoreInfoLinks = [
    `<a href="https://inclassics.com/composers-and-compositions" class="btn btn-simple-2" target="_blank">Saved Composers & Compositions Tutorial</a>`,
    `<iframe width="100%" style='aspect-ratio:16/9' class='inc__tutorial-video' src="https://www.youtube.com/embed/ertajQQhbhc" title="Composition and Composer" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>`,
  ];

  const aboutComposer = `
          <p>Composers are needed to create <a href="https://inclassics.com/composers-and-compositions" target="_blank">saved compositions</a></p>

          <p>You can create saved compositions and add information about the piece, such as performers, composers, program notes, etc. This way you can reuse the information when creating your events instead of copying and pasting it</p>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/saved-composition.jpg")}
    `;

  if (
    currentUrl.indexOf("qm/compositions_composers") > -1 &&
    currentUrl.indexOf("qm/compositions_composers/edit") === -1 &&
    currentUrl.indexOf("qm/compositions_composers/create") === -1
  ) {
    // Hide sorting indicator
    $(".item_sort_icon").closest(".dataTables-checkbox-column").css("display", "none");
    $(".item_sort_handle").closest(".dataTables-checkbox-column").css("display", "none");
    // Hide sorting indicator END

    const composersAdmin = `
      <h5 class="inc__main-title-header">Here you can add composers to your database and manage them</h5>
         ${accordionContainer(aboutComposer, "About composers")}

          <h5 class="inc__h-bg">Manage composers</h5>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/composition/composers-admin.jpg")}

          <p class="inc__flex-text"><span class="material-icons">add_circle</span><strong>To add a new composer, click the plus icon</strong></p>

          <p class="inc__flex-text"><span class="material-icons">edit</span><strong>To edit a composer, click the pencil icon</strong></p>

          <p class="inc__flex-text"><span class="material-icons">toggle_on</span><strong>To publish/unpublish a composer, press the toggle button. If it is gray, the composer will not be displayed on the page</strong></p>

          <p class="inc__flex-text"><span class="material-icons">delete</span><strong>To delete a composer, click the bin icon</strong></p>

          ${learnMoreInfo(composersMoreInfoLinks)}
      `;

    addInfoBtnAndSidenav(composersAdmin, $(".card")[0]);
  }

  if (currentUrl.indexOf("qm/compositions_composers/edit") > -1 || currentUrl.indexOf("qm/compositions_composers/create") > -1) {
    const createComposer = `
          <h5 class="inc__main-title-header">Here you can create and edit a composer</h5>

            <p class="inc__bold">Name</p>
            <p>Enter a name</p>

            <p class="inc__bold">Status</p>
            <p>If you select YES, a composer will be available on your website</p>

            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/composition/composer-create.jpg")}

            ${accordionContainer(aboutComposer, "About composers")}
            ${learnMoreInfo(composersMoreInfoLinks)}
      `;

    addInfoBtnAndSidenav(createComposer, $(".card")[0]);
  }

  if (currentUrl.indexOf("/qm/compositions/edit") > -1 || currentUrl.indexOf("/qm/compositions/create") > -1) {
    // add composer create button
    const addComposer = `
    <div class="input-field-add">
    <a href="/qm/compositions_composers/create" class="btn btn-simple btn-small" target="_blank">+ Composer</a> 
    <a href="/qm/compositions_composers" class="btn btn-simple btn-small" target="_blank">Manage Composers</a>
    </div>
    `;

    $("#field_1").closest(".input-field").append(addComposer);
    const aboutCompositionsAdmin = `
    <h5 class="inc__main-title-header">Here you can create and edit compositions and program notes</h5>

    <p>You can add information about the piece, such as performers, composers, program notes, etc, save this information and reuse it in your events and pages.</p>
    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/saved-composition.jpg")}

    <h5>To create/edit a composition</h5>

            <p class="inc__bold">Composer</p>
            <p>Choose a composer</p>
            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/composition/select-composer.gif")}

            <p class="inc__note">If the composer is not in the list you can click the <strong>+ COMPOSER</strong> button and add a composer to your database.</p>

            <p class="inc__bold">Status</p>
            <p>If you select YES, a composition will be available on your website</p>
            
            <p class="inc__bold">Name</p>
            <p>Composer name</p>

            <p class="inc__bold">Persons</p>
            <p>Performers from your database</p>

            <p class="inc__bold">Content</p>
            <p>Program notes or any other information</p>
            ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/composition/composition-name-person-content.gif")}

            ${learnMoreInfo(composersMoreInfoLinks)}


    `;

    addInfoBtnAndSidenav(aboutCompositionsAdmin, $(".card")[0]);
  }

  if (currentUrl.indexOf("qm/compositions") > -1 && currentUrl.indexOf("qm/compositions/edit") === -1 && currentUrl.indexOf("qm/compositions/create") === -1) {
    // Hide sorting indicator
    $(".item_sort_icon").closest(".dataTables-checkbox-column").css("display", "none");
    $(".item_sort_handle").closest(".dataTables-checkbox-column").css("display", "none");
    // Hide sorting indicator END

    const manageCompositionsAdmin = `
    <h5 class="inc__main-title-header">Here you can manage and create compositions and program notes</h5>


${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/composition/manage-compositions-in-admin.jpg")}

     <h5 class="inc__h-bg">Manage compositions</h5>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Events/new/composition/composers-admin.jpg")}

          <p class="inc__flex-text"><span class="material-icons">add_circle</span><strong>To add a new composition, click the plus icon</strong></p>

          <p class="inc__flex-text"><span class="material-icons">edit</span><strong>To edit a composition, click the pencil icon</strong></p>

          <p class="inc__flex-text"><span class="material-icons">toggle_on</span><strong>To publish/unpublish a composition, press the toggle button. If it is gray, the composition will not be displayed on the page</strong></p>

          <p class="inc__flex-text"><span class="material-icons">delete</span><strong>To delete a composition, click the bin icon</strong></p>
          <p class="inc__flex-text"><span class="material-icons">delete</span><strong>To find composition by composer, click the "composers..." filter to open a dropdown menu</strong></p>


          ${learnMoreInfo(composersMoreInfoLinks)}


`;

    addInfoBtnAndSidenav(manageCompositionsAdmin, $(".card")[0]);
  }

  /* -------------------------------------------------------------------------- */
  /*                              FOR PRESS/DOWNLOADS                           */
  /* -------------------------------------------------------------------------- */

  const forPressInfoLinks = [
    `<a href="https://inclassics.com/quotes-page-management" class="btn btn-simple-2" target="_blank">See Full Press/Downloads Page Tutorial</a>`,
  ];
  // ================== FOR PRESS PAGE TUTORIAL=====================

  if (pageType === "for press") {
    const mainTabContent = `
        <p class="inc__bold">Image</p>

        <p>You can add a single image that will be displayed in the info section of the page</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/for-press-page-info-img.jpg")}

        <p class="inc__note">Please note, this image will only be displayd if the <a href="#inc-for-press-content-field">content field</a> has some text</p>
      `;
    const contentTabContent = `
      <p id="inc-for-press-content-field" class="inc__bold">Content</p>

      <p>Here you can add additional information (e.g. contact person for press inquiries etc.)</p>
      ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/for-press-page-info-content.jpg")}
    
    `;
    const quickInfo = `
      <h5 class="inc__h-bg">Quick Info</h5>
      ${contentTabContent}
      <p class="inc__bold">Image</p>
      <p>You can add a single image <i>(in the MAIN tab)</i> that will be displayed in the info section of the page</p>
      ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/for-press-page-info-img.jpg")}
      <p class="inc__note">Please note, this image will only be displayd if the <a href="#inc-for-press-content-field">content field</a> has some text</p>
      <h5 class="inc__h-bg">Details</h5>
    `;

    addInfoBtnAndSidenav(
      editPageWithThreeTabsTutorialCommon("For Press/Downloads", forPressInfoLinks, mainTabContent, contentTabContent, quickInfo),
      $(".card")[0]
    );
  }

  // ================== CREATE/EDIT FOR PRESS CARDS TUTORIAL=====================

  if (currentUrl.indexOf("qm/press_files/edit") > -1 || currentUrl.indexOf("qm/press_files/create") > -1) {
    const forpressCardTutorial = `
        <h5 class="inc__main-title-header">Here you can create and edit your press (download) cards</h5>

        <p class="inc__bold">Image</p>
        <p>Image to be displayed on the card</p>

        <p class="inc__bold">Event Date</p>
        <p>Date of publication</p>
        <p class="inc__note">Your cards are sorted chronologically, with the most recently published cards at the top. You can change the order of the cards by editing the date</p>

        <p class="inc__bold">Status</p>
        <p>Shows or hides your card on the website. If the status is "YES", the card is displayed</p>


        <p class="inc__bold">Name</p>
        <p>The name on the card</p>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/for-press-page-card-1.jpg")}

        <p class="inc__bold">Pinned</p>

        <p>You can display the card on the top of the page, without regard to chronological order, by selecting "YES". This card will always be displayed at the top of the page, without regard to the date of publication</p>

        <p class="inc__note">This is a useful feature if you want to make sure that your resume, pictures, etc. are always displayed at the top and not lost in the press releases.</p>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/for-press-page-card-pinned.jpg")}

        <p class="inc__bold">File</p>

        <p>Add a file to download. You can upload PDF files, zip archives, images, etc.</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/for-press-page-card-file(1).jpg")}

        <p>To add a file, click on the file icon (<a href="#"class="btn btn-simple" style="pointer-events: none"><i class="material-icons">folder</i></a>) and upload your file</p>

        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/add-file-for-press.gif")}


        <p class="inc__bold">Link</p>
        <p>Add a link to your Google Drive folder, Dropbox, etc. or any other link. Clicking on the card will lead users to your link</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/for-press-page-card-link(1).jpg")}
        <p class="inc__important">Make sure you have added a file <strong>OR</strong> link. If you add both, the link will not work and only the donwloads file will be available</p>

        ${learnMoreInfo(forPressInfoLinks)}

       `;
    addInfoBtnAndSidenav(forpressCardTutorial, $(".card")[0]);
  }
  // ================== MANAGE FOR PRESS CARDS IN ADMIN=====================

  if (currentUrl.indexOf("qm/press_files") > -1 && currentUrl.indexOf("qm/press_files/edit") === -1 && currentUrl.indexOf("qm/press_files/create") === -1) {
    $(".item_sort_icon").closest(".dataTables-checkbox-column").css("display", "none");
    $(".item_sort_handle").closest(".dataTables-checkbox-column").css("display", "none");
    const forpressAdminManagement = `

        <h4 class="inc__main-title-header">Here you can create and manage your press (download) cards</h4>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/for%20press%20management/new/for-press-in-admin.jpg")}

        <p class="inc__flex-text"><span class="material-icons">add_circle</span><strong>To create a new card, press the plus icon</strong></p>

        <p class="inc__flex-text"><span class="material-icons">edit</span><strong>To edit a card, press on pencil icon</strong></p>

        <p class="inc__flex-text"><span class="material-icons">toggle_on</span><strong>To publish/unpublish the card, press the toggle button. If it is gray, the card won't be displayed on the page</strong></p>

        <p class="inc__flex-text"><span class="material-icons">toggle_on</span><strong>To pin the card to the top of the page, press the toggle button. When it is in color, the card will always be displayed at the top of the page</strong></p>

        <p class="inc__flex-text"><span class="material-icons">delete</span><strong>To delete a card, click the bin icon</strong></p> 
    
        ${learnMoreInfo(forPressInfoLinks)}
        `;
    addInfoBtnAndSidenav(forpressAdminManagement, $(".card")[0]);
  }

  /* -------------------------------------------------------------------------- */
  /*                                      QUOTES                                */
  /* -------------------------------------------------------------------------- */

  const quotesMoreInfoLinks = [
    `<a href="https://inclassics.com/quotes-page-management" class="btn btn-simple-2" target="_blank">See Full Quotes Page Tutorial</a>`,
  ];
  // ================== QUOTES PAGE TUTORIAL=====================

  if (pageType === "quotes") {
    const mainTabContent = `

          <p class="inc__bold">Images</p>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Quotes%20Management/new/quotes-images-slider.jpg")}
          <p>You can add images to be displayed as background for your quotes. If you add more than one image, the background will be changed automatically every few seconds</p>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Quotes%20Management/new/quotes-slider.gif")}

          `;

    const quickQuotesTips = `
          <h5 class="inc__h-bg">Quick Info</h5>

          <p class="inc__bold">Images</p>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Quotes%20Management/new/quotes-images-slider.jpg")}
          <p>You can add images <i>(in the MAIN tab)</i> to be displayed as background for your quotes. If you add more than one image, the background will be changed automatically every few seconds</p>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Quotes%20Management/new/quotes-slider.gif")}

          <h5 class="inc__h-bg">Full Tutorial</h5>

    `;

    addInfoBtnAndSidenav(editPageWithThreeTabsTutorialCommon("quotes", quotesMoreInfoLinks, mainTabContent, "", quickQuotesTips), $(".card")[0]);
  }
  // ================== MANAGE FOR QUOTES IN ADMIN=====================

  if (currentUrl.indexOf("qm/info_quotes") > -1 && currentUrl.indexOf("qm/info_quotes/edit") === -1 && currentUrl.indexOf("qm/info_quotes/create") === -1) {
    const quotesManagement = `
          <h4 class="inc__main-title-header">Here you can create and manage your quotes</h4>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Quotes%20Management/new/quotes-management-admin.jpg")}

          <p class="inc__flex-text"><span class="material-icons">add_circle</span><strong>To create a new quote, press the plus icon</strong></p>

          <p class="inc__flex-text"><span class="material-icons">edit</span><strong>To edit a quote, press the pencil icon</strong></p>

          <p class="inc__flex-text"><span class="material-icons">toggle_on</span><strong>To publish/unpublish a quote, click the toggle button. If it is gray, the quote will not be displayed on the page</strong></p>

          <p class="inc__flex-text"><span class="material-icons">delete</span><strong>To delete a quote, click the bin icon</strong></p>

          <p class="inc__flex-text"><span class="material-icons">drag_indicator</span><strong>To change the position of the quote, click and hold the drag icon and move the quote to the desired position</strong></p>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Quotes%20Management/new/quotes-drag-n-drop.gif")} 

          ${learnMoreInfo(quotesMoreInfoLinks)}
     `;
    addInfoBtnAndSidenav(quotesManagement, $(".card")[0]);
  }
  // ================== CREATE/EDIT QUOTES CARDS TUTORIAL=====================

  if (currentUrl.indexOf("qm/info_quotes/edit") > -1 || currentUrl.indexOf("qm/info_quotes/create") > -1) {
    const createEditQuote = `
          <h5>Here you can create and edit a quote</h5>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Quotes%20Management/new/create-quote.jpg")}

          <p class="inc__bold">Link</p>
          <p>Link to the source of the quote</p>

          <p class="inc__bold">Status</p>
          <p>If the status is "YES", the quote will be displayed on the website</p>

          <p class="inc__bold">Name</p>
          <p>Text of the quote</p>

          <p class="inc__bold">Info</p>
          <p>Author of the quote</p>

          ${learnMoreInfo(quotesMoreInfoLinks)}
     `;

    addInfoBtnAndSidenav(createEditQuote, $(".card")[0]);
  }

  /* -------------------------------------------------------------------------- */
  /*                                     PERSONS                                */
  /* -------------------------------------------------------------------------- */

  const personsMoreInfoLinks = [
    `<a href="https://inclassics.com/persons-management" class="btn btn-simple-2" target="_blank">Full Person's Management Tutorial</a>`,
    `<iframe width="100%" style='aspect-ratio:16/9' class="inc__mb-20 inc__tutorial-video" src="https://www.youtube.com/embed/IL89Rwa1wdU" title="Persons Management" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>`,
  ];

  const aboutPersonsPages = `
    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/person-page.jpg")}
    <p><strong>You can create a database of people on your website . You can then select people from this database to add performers to your events and discography. </strong></p>
    <h5 class="inc__h-bg">People displayed in the program of the event</h5>
    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/persons-in-events.gif")}
    <h5 class="inc__h-bg">Persons displayed in the discography</h5>
    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/persons-in-discography.jpg")}
    <p><strong>You can also use this database when creating your own pages on the site, for example to display group or orchestra members, composers, etc.</strong></p>
    <p class="inc__note">The added benefit is, when you change any information about the person, it will automatically update on any page of the website where this person is displayed.</p>
  `;

  // ================== MANAGE PERSONS IN ADMIN TUTORIAL=====================

  if (currentUrl.indexOf("qm/persons") > -1 && currentUrl.indexOf("qm/persons/edit") === -1 && currentUrl.indexOf("qm/persons/create") === -1) {
    // Hide sorting indicator
    $(".item_sort_icon").closest(".dataTables-checkbox-column").css("display", "none");
    $(".item_sort_handle").closest(".dataTables-checkbox-column").css("display", "none");
    // Hide sorting indicator END

    const managePersonsInAdmin = `

          <h4 class="inc__main-title-header">Here you can create and manage "person" pages</h4>
          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/persons-management-admin.jpg")}


          <p class="inc__flex-text"><span class="material-icons">add_circle</span><strong>To create a new person, press the plus icon</strong></p>
          <p class="inc__flex-text"><span class="material-icons">edit</span><strong>To edit a person, press the pencil icon</strong></p>
          <p class="inc__flex-text"><span class="material-icons">toggle_on</span><strong>To publish/unpublish a person, press the toggle button. If it is gray, the person will not be displayed on the website</strong></p>
          <p class="inc__flex-text"><span class="material-icons">delete</span><strong>To delete a person, click on the bin icon</strong></p>

          ${accordionNestednContainer(aboutPersonsPages, 'About "person" pages')}


          ${learnMoreInfo(personsMoreInfoLinks)}


     `;
    addInfoBtnAndSidenav(managePersonsInAdmin, $(".card")[0]);
  }
  // ================== CREATE/EDIT PERSONS =====================

  if (currentUrl.indexOf("qm/persons/edit") > -1 || currentUrl.indexOf("qm/persons/create") > -1) {
    let invalidFieldWarningActive = false;

    function externalLinkFieldIsNotEmptyWarnings() {
      function addInvalidLinkWarningAboutHttp() {
        $($("#field_6").closest(".input-field")).append(
          `<div class='inc__link-unvalid-warning'>
                <p>A link to an external website MUST be full and start with http:// or https://</p>
                 </div>`
        );
        invalidFieldWarningActive = true;
      }

      function externalLinkFieldNotEmpty() {
        $($("#field_2").closest(".input-field")).addClass("inc__warning-active");
        $($("#field_2").closest(".input-field")).addClass("inc__hidden");
        $($("#field_5").closest(".input-field")).addClass("inc__hidden");
        $($("#field_7").closest(".input-field")).addClass("inc__hidden");
        $(".input-field-editor").addClass("inc__hidden");
      }

      function externalLinkFieldNotEmptyAddWarningText() {
        //add warning to the image and hero field
        $($("#field_2").closest(".input-field")).append(
          "<p style='top: 0' class='inc__feature-unavailable'>Feature is unavailable when there is text in the External Link Field</p>"
        );
        //add warning to the content field
        $(".input-field-editor").prepend(
          "<p class='inc__feature-unavailable'>Feature is unavailable when there is text in the External Link Field. <br>If you added content here, it won't be shown.<br> To display the content you added, remove link from the External link field</p>"
        );
      }

      if ($("#field_6").val() !== "") {
        externalLinkFieldNotEmpty();
        externalLinkFieldNotEmptyAddWarningText();

        if (!isValidLink($("#field_6").val())) {
          addInvalidLinkWarningAboutHttp();
        }
      }

      //listen to input into the external link field
      $("#field_6").on("input", function () {
        if ($(this).val().length > 0) {
          if (!$("#field_2").closest(".input_choice_wrapper").hasClass("inc__warning-active")) {
            externalLinkFieldNotEmptyAddWarningText();
            externalLinkFieldNotEmpty();
          }

          if (!isValidLink($(this).val())) {
            if (!invalidFieldWarningActive) {
              addInvalidLinkWarningAboutHttp();
            }
          } else {
            $(".inc__link-unvalid-warning").remove();
            invalidFieldWarningActive = false;
          }
        } else {
          $(".inc__feature-unavailable").remove();
          $(".inc__link-unvalid-warning").remove();
          invalidFieldWarningActive = false;

          $($("#field_2").closest(".input-field")).removeClass("inc__warning-active");
          $($("#field_2").closest(".input-field")).removeClass("inc__hidden");
          $($("#field_5").closest(".input-field")).removeClass("inc__hidden");
          $($("#field_7").closest(".input-field")).removeClass("inc__hidden");
          $(".input-field-editor").removeClass("inc__hidden");
        }
      });
    }
    externalLinkFieldIsNotEmptyWarnings();

    const createAndEditPerson = `
<h4 class="inc__main-title-header">Here you can create and edit "person's" page</h4>

${accordionNestednContainer(aboutPersonsPages, 'About "person" pages')}

    <p class="inc__cb">There are two types of persons</p>

    <h5 class="inc__h-bg">Person with a link to an external website</h5>
        <p class="inc__bold">When clicking on the person's link, the visitor is redirected to the external website (artist's website, social media page etc.) you specified</p>
        <p>This type of person's page requires a minimum content - the person's name, an image and a link to the person's website or social media page</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/person-with-link.gif")}

        ${accordionContainer(
          `
              <h5>To create a person's page with an external link, enter information in the fields below:</h5>

              ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/artist-with-link-fields.jpg")}
              
              <p class="inc__bold">Image</p>
              <p>Add the artist's image by clicking on the image's icon<i class="material-icons">insert_photo</i></p>

              <p class="inc__bold">Name</p>
              <p>Enter the name of the artist</p>

              <p class="inc__bold">External link</p>
              <p>Add a link to the artist's website, social media, streaming services, etc</p>
              <p class="inc__note">Please note, that it should be a full link starting with http:// or https://</p>

              <p class="inc__bold">Status</p>
              <p>If you select "Yes", the person will be published on your website. If you select "No", the person will be saved as a draft and won't be displayed on any website</p>
            `,
          "Person's Page with a Link Details"
        )}


      <h5 class="inc__h-bg">Person with a full page on your website</h5>
          <p>You can create a page for an artist on your website and include the name, biography, a picture, links to the website, social media and streaming services.</p>
          <p class="inc__note">Creating pages for other artists on your website adds additional valuable content to your website and makes it easier for others to find you on Google.</p>

          ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/person-with-full-page.gif")}


          ${accordionContainer(
            `

                <p class="inc__bold">There are two tabs where you can add information - Content and Info</p>
                ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/persons-tabs.gif")}

                <h5 class="inc__h-bg">Content Tab</h5>

                ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/person-with-page.jpg")}

                <p class="inc__bold">Image</p>
                <p>Add the image of the artist by clicking on the image's icon<i class="material-icons">insert_photo</i></p>

                <p class="inc__bold">Socials</p>
                <p>Add links to the artist's website, social media pages, etc. Type each new link in a new link (press Enter to start a new line)</p>

                <p class="inc__bold">Status</p>
                <p>If you select "Yes", the person will be published on your website. If you select "No", the person will be saved as a draft and will not be displayed on a website</p>

                <p class="inc__bold">Name</p>
                <p>Enter the name of the artist</p>

                <p class="inc__bold">Alias</p>
                <p>Name of the artist that will be displayed in the URL <i>(you can leave it as it is by default)</i></p>

                ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Persons/new/person-with-page-2.jpg")}

                <p class="inc__bold">External link</p>
                <p>Leave empty</p>

                <p class="inc__bold">Position</p>
                <p>Add instrument, position etc.</p>

                <p class="inc__bold">Content</p>
                <p>Add information about the artist</p>


                <h5 class="inc__h-bg">Info Tab</h5>

                ${getSEOinfoText()}
            

          `,
            "Person with a Full Page Details"
          )}

    ${learnMoreInfo(personsMoreInfoLinks)}
  `;

    addInfoBtnAndSidenav(createAndEditPerson, $(".card")[0]);
  }

  const simplePageWithAdditionalFeatures = ["contacts", "inc__gallery", "inc__media-simple", "inc__repertoire", "inc__news-fb"];

  const simplePageInfo = `
 <h5 class="inc__h-bg">Quick Overview</h5>

    <p>A page on the website consists of the content blocks (text, image, cards, etc.) that flow from top to bottom.</p>

    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/simple-page/simple-page-flow-sm.jpg")}

    <h5>Content</h5>

    <p>In the admin panel these content blocks are represented by tabs.</p>
    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/simple-page/simple-page-flow.jpg")}

    <p>To see the content of the block (content block), click the tab</p>
    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/simple-page/tab-content.jpg")}

    <p>There are 6 types of content blocks, which are marked by a corresponding icon.</p>
    <p class="inc__bold inc__flex-text"><i class="material-icons inc__color-1">text_fields</i>Text block</p>
    <p class="inc__bold inc__flex-text"><i class="material-icons inc__color-1">collections</i>Image block (single image, gallery and video)</p>

    <p class="inc__bold inc__flex-text"><i class="material-icons inc__color-1">dashboard</i>Chess block (2 columns consisting of text and image (or video))</p>

    <p class="inc__bold inc__flex-text"><i class="material-icons inc__color-1">ballot</i>Events block (can display saved program notes, stylized composers/compositions and people)</p>

    <p class="inc__bold inc__flex-text"><i class="material-icons inc__color-1">category</i>Items block (can display list of events, news and discography)</p>
    <p class="inc__bold inc__flex-text"><i class="material-icons inc__color-1">rectangle</i>Cards block (can create custom cards)</p>

    <p>To edit the content of your page, click on the tab of the content you want to edit, edit the content of the content block and save your changes.</p>

    <h5>Header Image</h5>
    <p>If your page has a header image (the full width image on top of the page) you can add, change and remove the images in the Main tab</p>
    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/add-image-to-page.jpg")}
    <p class="inc__note">By adding content blocks and filling them with content, you can create and edit pages on your website. Each content block is designed for your site, so you don't have to worry about its positioning or design. Each content block will be displayed perfectly on your page.</p>

    <h5 class="inc__h-bg">Detailed Tutorial</h5>








    
    `;

  const contentBlocksDetails = `

    <p class="inc__bold">Content</p>
    <p>The content of the page</p>

    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/simple-page/simple-page-content.jpg")}
    <h5>Content Blocks</h5>
    <p>Here you can learn about how to create and manage content blocks</p>

    ${getAllContentBlocksInfo()}

    `;

  const imagesInfoForMainTab = `
     <p class="inc__bold">
 Images
</p>

<p>You can choose a title image for your page that will be displayed when visitors come to this page.</p>
  ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/add-image-to-page.jpg")}


${accordionContainer(addImagesInMainTab, "Add Images Details")}
    `;

  if (pageType === "simple page" && !simplePageWithAdditionalFeatures.includes(additionalPageType)) {
    $('input[name*="[page_view]"]').closest(".input-field").css("display", "none");
    $('input[name*="[per_page]"]').closest(".input-field").css("display", "none");

    addInfoBtnAndSidenav(
      editPageWithThreeTabsTutorialCommon($("#field_7").attr("value"), [], imagesInfoForMainTab, contentBlocksDetails, simplePageInfo),
      $(".card")[0]
    );
  }

  const createNewCustomPageTutorialTitle = `
  <h5>Here you can create a custom page for your website</h5>
  `;

  if ($('select[name*="[controllers_id]"]').find(":selected").val() === "") {
    addInfoBtnAndSidenav(
      editPageWithThreeTabsTutorialCommon("", [], imagesInfoForMainTab, contentBlocksDetails, simplePageInfo, createNewCustomPageTutorialTitle),
      $(".card")[0]
    );
  }

  if (pageType === "simple page" && additionalPageType === "inc__news-fb") {
    const quickFbNewsTutorial = `
    <h5>Quick Tutorial</h5>

    <p>The news feed of your Facebook page is displayed automatically</p>

    <p>You can change the image that is displayed next to your Facebook News Feed</p>

    ${imgWithScale("https://inclassics.com/uploads/images/walk-through/fb-news-page/fb-news-page-image.png")}

  

        <p>To add images click on the large images icon<i class="material-icons">collections</i> and choose image or images from your media library</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/chess-block/add-image-chess-block.gif")}

        <h5>Here you can add:</h5>
        <p class="inc__bold">A single image</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-single-image.gif")}

        <p class="inc__bold">A slider gallery</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-slider-gallery.gif")}

        <p class="inc__bold">A video</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-video.gif")}
        <p>Click "Add source" and add a link into the "source link" field</p>
        <p>An image should be taken from the thumbnail of the video.</p>
        <p>If the video doesn't have an image that our program can get automatically, go to the next step and add a photo with a link to the video</p>

        <p class="inc__bold">A photo with a link to the video</p>
        ${imgWithScale("https://inclassics.com/uploads/images/walk-through/Custom%20Page%20Builder/new/images-block/add-video-under-image.gif")}
        <p>Select an image and add a link into the "source link" field</p>

        <h5>Add, remove and change order of images</h5>
                ${uploadImagesToMediaLibrary}

        ${removeImage}

        ${changeOrderOfImage}

    `;

    const incMediaAccordionContent = `
            ${quickFbNewsTutorial}
           `;

    const incNewsFBFeed = `
    ${simpleSpecialPageMainTab(
      "news page",
      "https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-tabs.gif",
      "https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-name-alias.png",
      "https://inclassics.com/uploads/images/walk-through/Media/inc-media/inc-media-h1.jpg",
      "https://inclassics.com/uploads/images/walk-through/fb-news-page/fb-news-page-image.png",
      incMediaAccordionContent,
      quickFbNewsTutorial
    )}
    `;

    addInfoBtnAndSidenav(incNewsFBFeed, $(".card")[0]);
  }

  if (currentUrl.includes("?tutorial")) {
    $(".inc__admin-info-sidebar").addClass("active");
    $("body").addClass("inc__info-sidenav-active");
    sideNavIsActive = true;
  }

  if (currentUrl.indexOf("qm/info_home_slides/edit") > -1 || currentUrl.indexOf("qm/info_home_slides/create") > -1) {
    let invalidFieldWarningActive1 = false;
    let invalidFieldWarningActive2 = false;

    function externalLinkFieldIsNotEmptyWarnings() {
      function addInvalidLinkWarningAboutHttp(fieldID, btnNum) {
        $($(fieldID).closest(".input-field")).append(
          `<div class='inc__link-unvalid-warning-${btnNum}'>
                <p>A link MUST be full and start with http:// or https://</p>
                 </div>`
        );

        if (btnNum === "1") {
          invalidFieldWarningActive1 = true;
        }
        if (btnNum === "2") {
          invalidFieldWarningActive2 = true;
        }
      }

      function externalLinkFieldNotEmpty() {
        $($("#field_6").closest(".input-field")).addClass("inc__warning-active");
        $($("#field_6").closest(".input-field")).addClass("inc__hidden");
        $($("#field_7").closest(".input-field")).addClass("inc__hidden");
      }

      function externalLinkFieldNotEmptyAddWarningText() {
        //add warning to the image and hero field
        $($("#field_6").closest(".input-field")).append(
          "<p style='top: 0' class='inc__feature-unavailable'>Feature is unavailable when there is text in the External Link Field</p>"
        );
      }

      if ($("#field_11").val() !== "") {
        externalLinkFieldNotEmpty();
        externalLinkFieldNotEmptyAddWarningText();

        if (!isValidLink($("#field_11").val())) {
          addInvalidLinkWarningAboutHttp("#field_11", "1");
        }
      }

      if ($("#field_13").val() !== "") {
        externalLinkFieldNotEmpty();
        externalLinkFieldNotEmptyAddWarningText();

        if (!isValidLink($("#field_13").val())) {
          addInvalidLinkWarningAboutHttp("#field_13", "2");
        }
      }

      //listen to input into the external link field
      $("#field_11").on("input", function () {
        if ($(this).val().length > 0) {
          if (!$("#field_6").closest(".input-field").hasClass("inc__warning-active")) {
            externalLinkFieldNotEmptyAddWarningText();
            externalLinkFieldNotEmpty();
          }
          if (!isValidLink($(this).val())) {
            if (!invalidFieldWarningActive1) {
              addInvalidLinkWarningAboutHttp("#field_11", "1");
            }
          } else {
            $(".inc__link-unvalid-warning-1").remove();
            invalidFieldWarningActive1 = false;
          }
        } else {
          console.log("in else");

          invalidFieldWarningActive1 = false;
          $(".inc__link-unvalid-warning-1").remove();

          if ($("#field_13").val() === "") {
            $(".inc__feature-unavailable").remove();
            $($("#field_6").closest(".input-field")).removeClass("inc__warning-active");
            $($("#field_6").closest(".input-field")).removeClass("inc__hidden");
            $($("#field_7").closest(".input-field")).removeClass("inc__hidden");
          }
        }
      });

      $("#field_13").on("input", function () {
        if ($(this).val().length > 0) {
          if (!$("#field_6").closest(".input-field").hasClass("inc__warning-active")) {
            externalLinkFieldNotEmptyAddWarningText();
            externalLinkFieldNotEmpty();
          }
          if (!isValidLink($(this).val())) {
            if (!invalidFieldWarningActive2) {
              addInvalidLinkWarningAboutHttp("#field_13", "2");
            }
          } else {
            $(".inc__link-unvalid-warning-2").remove();
            invalidFieldWarningActive2 = false;
          }
        } else {
          console.log("in else");

          invalidFieldWarningActive2 = false;
          $(".inc__link-unvalid-warning-2").remove();

          if ($("#field_11").val() === "") {
            $(".inc__feature-unavailable").remove();
            $($("#field_6").closest(".input-field")).removeClass("inc__warning-active");
            $($("#field_6").closest(".input-field")).removeClass("inc__hidden");
            $($("#field_7").closest(".input-field")).removeClass("inc__hidden");
          }
        }
      });
    }
    externalLinkFieldIsNotEmptyWarnings();
  }
});
