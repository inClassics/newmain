// function removeTimeIf0001() {
//   if ($('[class^="events_item"]')[0] !== undefined) {
//     const eventTime = $(".events_item_time");

//     for (let i = 0; i < eventTime.length; i++) {
//       if (eventTime[i].innerHTML == "00:01") {
//         $(eventTime[i]).closest(".events_item_info").addClass("inc__no-time");
//         eventTime[i].remove();
//         // $(eventTime[i]).closest(".events_item_info").addClass("inc__no-time");
//       }
//     }

//     if ($(".event_info_item_title")[0] !== undefined) {
//       const timeSpan = $(".event_info_item_title span");

//       for (let i = 0; i < timeSpan.length; i++) {
//         if (timeSpan[i].innerHTML == "00:01") {
//           $(timeSpan[i]).closest(".event_info_item_content_block").addClass("inc__no-time");

//           timeSpan[i].remove();
//         }
//       }
//     }
//   }
// }

// function addTutorialsToAdminSidebar() {
//   // add tutorial links to admin panel sidebar

//   function addLink(link, text) {
//     const tutorialLink = `<a class="inc__adm-tutorial-link" target="_blank" href="${link}"><i class="material-icons">help</i>
//     ${text} Tutorial</a>`;
//     return tutorialLink;
//   }

//   const igContactsTutorial = addLink("https://inclassics.com/contact-page-manual", "Contact Page");
//   const igDiscographyTutorial = addLink("https://inclassics.com/discography-page-management", "Discography Page");
//   const igGalleriesTutorial = addLink("https://inclassics.com/gallery-collection-management", "Galleries Page");
//   const igMediaTutorial = addLink("https://inclassics.com/media-management", "Media Page");
//   const igEventsTutorial = addLink("https://inclassics.com/events-management", "Events Page");
//   const igNewsTutorial = addLink("https://inclassics.com/news-blog-management", "News/Blog Page");
//   const igQuotesTutorial = addLink("https://inclassics.com/quotes-page-management", "Quotes Page");
//   const igForPressTutorial = addLink("https://inclassics.com/for-press-page-management", "For Press Page");
//   const simplePageTutorial = addLink("https://inclassics.com/custom-page-builder-tutorial", "Simple Page");
//   const homepageTutorial = addLink("https://inclassics.com/homepage-management", "Homepage");

//   // if ($("#content .contacts_page")[0] !== undefined) {
//   //   $("#adm_panel").append(igContactsTutorial);
//   // } else if ($(`#quotes_page`)[0] !== undefined) {
//   //   $("#adm_panel").append(igQuotesTutorial);
//   // } else if ($(`body[class^='simple_page']`)[0] !== undefined) {
//   //   $("#adm_panel").append(simplePageTutorial);
//   // }

//   // if ($(`body[class^='albums']`)[0] !== undefined) {
//   //   $("#adm_panel").append(igDiscographyTutorial);
//   // }

//   // if ($(`body[class^='galleries']`)[0] !== undefined) {
//   //   $("#adm_panel").append(igGalleriesTutorial);
//   // }

//   // if ($(`body[class^='medias']`)[0] !== undefined) {
//   //   $("#adm_panel").append(igMediaTutorial);
//   // }

//   // if ($(`body[class^='events']`)[0] !== undefined) {
//   //   $("#adm_panel").append(igEventsTutorial);
//   // }

//   // if ($(`body[class^='news']`)[0] !== undefined) {
//   //   $("#adm_panel").append(igNewsTutorial);
//   // }

//   // if ($(`body[class^='press_files']`)[0] !== undefined) {
//   //   $("#adm_panel").append(igForPressTutorial);
//   // }
// }

console.log("here in common");

function removeClickOnEventWithoutInfo() {
  if ($(".events_item_link")[0] !== undefined) {
    $(".events_item_link").each(function () {
      if ($(this).attr("href") === "#") {
        $(this).addClass("ig__no-click");
      }
    });
  }

  if ($(".events_itm_link")[0] !== undefined) {
    $(".events_itm_link").each(function () {
      if ($(this).attr("href") === "#") {
        $(this).addClass("ig__no-click");
      }
    });
  }
}
// function sortRepertoireByTextInput() {
//   console.log("Filtering repertoire...");
//   const input = document.getElementById("inc__repertoire-input--js");
//   const filter = input.value.toUpperCase();

//   if ($(".inc__repertoire-links-container")[0] !== undefined) {
//     if (input.value.length > 0) {
//       $(".inc__repertoire-links-container").addClass("inc__hidden");
//     } else {
//       $(".inc__repertoire-links-container").removeClass("inc__hidden");
//     }
//   }

//   $(".article_content_block[data-incblock='repertoire-block']").each(function () {
//     const titleEl = $(this).find(".inc__repertoire__title-js");
//     const textContainer = $(this).find(".inc__repertoire__text-js");
//     const pieces = textContainer.find("p");
//     let visibleCount = 0;

//     pieces.each(function () {
//       const txt = $(this).text();
//       if (txt.toUpperCase().includes(filter)) {
//         $(this).show();
//         visibleCount++;
//       } else {
//         $(this).hide();
//       }
//     });

//     // Show or hide the whole block depending on whether any <p> matches
//     if (visibleCount > 0) {
//       titleEl.show();
//     } else {
//       titleEl.hide();
//     }
//   });
// }

// function repertoirePageFunctions() {
//   //  add links generated from h2 tags
//   if ($(".inc__repertoire .content_text")[0] && $(".inc__repertoire-h2-links")[0]) {
//     const repContainer = $(".inc__repertoire .content_text");
//     const repertoireSubtitle = repContainer[0].getElementsByTagName("h2");
//     const repertoireSubtitleWithID = [];
//     for (i = 0; i < repertoireSubtitle.length; i++) {
//       repertoireSubtitle[i].setAttribute("id", i);
//       const text = repertoireSubtitle[i].innerHTML.trim();
//       // console.log(text.replace(/\&nbsp;/g), ""), "text");
//       if (text.replace(/\&nbsp;/g, "").trim() !== "") {
//         const link = `<a class="inc__repertoire-link-btn btn" href="#${i}">${text}</a>`;
//         repertoireSubtitleWithID.push(link);
//       }
//     }

//     repertoireSubtitleHTML =
//       `<div class="article_content_block inc__repertoire-subheading">
// 			<div class="article_content_text">
// 				<div class="content_text inc__repertoire-links-container">` +
//       repertoireSubtitleWithID.join(" ") +
//       `
// </div>
// 			</div>
// 		</div>`;
//     $(".article_content_block:first").append(repertoireSubtitleHTML);
//   }

//   //   add watch btn instead of iframe
//   if ($(".inc__repertoire .content_text")[0]) {
//     const repertoireItems = $(".inc__repertoire p");
//     const itemsWithIframe = repertoireItems.map(function () {
//       if ($(this).find("br").length > 0) {
//         $(this).closest(".content_text").addClass("accordion_items_js");
//         return $(this)[0];
//       }
//     });

//     $(itemsWithIframe).each(function (index, item) {
//       if ($(item).children("iframe")[0] !== undefined) {
//         $(item).addClass("accordion_item_js");
//         $(item)
//           .children("br")[0]
//           .insertAdjacentHTML("afterend", `<a class="accordion_item_inc_title_js accordion_item_title inc__accordion-watch-btn" href="#">watch</a>`);
//         $($(item).children("iframe")[0]).addClass("accordion_item_content_js accordion_item_content");
//         $(".accordion_item_inc_title_js")
//           .unbind()
//           .click(function (e) {
//             e.preventDefault();
//             if ($(this).hasClass("active")) {
//               console.log($(this));
//               $(this).removeClass("active");
//               $(this).closest(".accordion_item_js").find(".accordion_item_content_js").slideUp(150);
//             } else {
//               $(this).closest(".accordion_item_inc_title_js").addClass("active");
//               $(this).closest(".accordion_item_js").find(".accordion_item_content_js").slideDown(150);
//             }
//           });
//       }
//     });
//   }
// }

function resizeMainNavItemsIfTooBig() {
  // FUNCTION THAT CHECKS IF THE MAIN NAV MENU ITEMS
  // FIT ON A SCREEN AND CHANGE FONT SIZE IF THEY DON'T
  (function ($, sr) {
    // helper fuction to debounce the window resize event listener
    // debouncing function from John Hann
    // http://unscriptable.com/index.php/2009/03/20/debouncing-javascript-methods/
    var debounce = function (func, threshold, execAsap) {
      var timeout;

      return function debounced() {
        var obj = this,
          args = arguments;
        function delayed() {
          if (!execAsap) func.apply(obj, args);
          timeout = null;
        }

        if (timeout) clearTimeout(timeout);
        else if (execAsap) func.apply(obj, args);

        timeout = setTimeout(delayed, threshold || 200);
      };
    };
    // smartresize
    jQuery.fn[sr] = function (fn) {
      return fn ? this.bind("resize", debounce(fn)) : this.trigger(sr);
    };
  })(jQuery, "smartresize");

  var windowWidthofChange = undefined;
  var originalFontSize = undefined;
  var fontMadeSmaller = false;
  var checkedIfElementsOverlapped = false;

  // check if elements in the main nav overlap with the logo and change the css if they do
  function elementsOverlap(el1, el2) {
    const domRect1 = el1.getBoundingClientRect();
    const domRect2 = el2.getBoundingClientRect();

    return !(domRect1.top > domRect2.bottom || domRect1.right < domRect2.left || domRect1.bottom < domRect2.top || domRect1.left > domRect2.right);
  }

  function changeMainNavStyleIfOverlappedWithLogo() {
    const logo = $(".logo_main_menu")[0];
    const menuFirstItem = $("#menu ul li")[0];

    if (elementsOverlap(logo, menuFirstItem)) {
      $("#main_menu_block").addClass("ig__overlap-menu");
      checkedIfElementsOverlapped = true;
    }
  }

  function changeNavMenuToFit() {
    if ($(".main_menu>ul>li").length > 1) {
      // check if the menu doesnt overlap with the logo
      // if it does - change CSS

      if (checkedIfElementsOverlapped === false) {
        changeMainNavStyleIfOverlappedWithLogo();
      }

      const firstLiRightPosition = $(".main_menu>ul>li")[0].getBoundingClientRect().right;
      const secondLiLeftPosition = $(".main_menu>ul>li")[1].getBoundingClientRect().left;
      if (secondLiLeftPosition - firstLiRightPosition < 14 && secondLiLeftPosition - firstLiRightPosition > 0) {
        if (fontMadeSmaller === false) {
          const currentFontSize = parseInt($(".main_menu>ul>li a").css("font-size"));
          originalFontSize = currentFontSize;
          windowWidthofChange = $(window).width();
          const newFontSize = currentFontSize - 5 + "px";
          $(".main_menu>ul>li a").css("font-size", newFontSize);
          fontMadeSmaller = true;
        }
      } else {
        if ($(window).width() > windowWidthofChange && originalFontSize !== parseInt($(".main_menu>ul>li a").css("font-size"))) {
          $(".main_menu>ul>li a").css("font-size", originalFontSize);
          fontMadeSmaller = false;
        }
      }
    }
  }

  changeNavMenuToFit();

  $(window).smartresize(function () {
    changeNavMenuToFit();
  });
}

// remove past events and add button to show all the past events
// currently onute and nordicstringquartet websites
// remove function from them when the settings field with a class for the whole website is added
// function removePastEventsAddSeePastButton() {
//   if ($("body[class^='events_']")[0] !== undefined && window.location.href.indexOf("past-events") === -1) {
//     if ($(".events_item_past")[0] !== undefined) {
//       $(`<div class="btn-container text-center">
// 				<a href="#" id="inc__past-events" class="btn btn-simple-filled inc__past-events-btn">Show past events</a>
// 			</div>`).insertBefore($(".events_item_past")[0].closest(".events_item"));

//       if ($(".pagination")[0] !== undefined) {
//         $($(".pagination")[0]).css("display", "none");
//         console.log($(".pagination a"));
//       }
//       $(".events_item_past").each(function () {
//         $(this).closest(".events_item").css("display", "none");
//       });
//     }
//     $("#events_cards").on("click", "#inc__past-events", function (e) {
//       e.preventDefault();
//       $(".events_item_past").each(function () {
//         $(this).closest(".events_item").css("display", "block");
//         $($(".pagination")[0]).css("display", "block");
//       });

//       if ($(".pagination")[0] !== undefined) {
//         $(".pagination a").each(function () {
//           if ($(this)[0].href.indexOf("?page=") > -1) {
//             $(this)[0].href = $(this)[0].href + "&past-events";
//           }
//         });
//       }
//     });
//   }

//   if (window.location.href.indexOf("past-events") > -1) {
//     if ($(".pagination")[0] !== undefined) {
//       $(".pagination a").each(function () {
//         if ($(this)[0].href.indexOf("?page=") > -1) {
//           if ($(this)[0].href.indexOf("past-events") === -1) {
//             $(this)[0].href = $(this)[0].href + "&past-events";
//           }
//         }
//       });
//     }
//   }

//   if ($(".items_also.events_items")[0] !== undefined) {
//     if ($(".events_item .events_item_past").length === $(".events_item").length) {
//       $(".items_also.events_items").closest(".article_content_block").css("display", "none");
//     } else {
//       $(".events_item .events_item_past").closest($(".events_item")).css("display", "none");
//     }
//   }
// }

// addTutorialsToAdminSidebar();
// removeTimeIf0001();
removeClickOnEventWithoutInfo();
// repertoirePageFunctions();
resizeMainNavItemsIfTooBig();

// add this to the rest of the websites
// add tutorial links to admin panel sidebar

function addLink(link, text) {
  const tutorialLink = `<a class="ig__adm-tutorial-link" target="_blank" href="${link}"><i class="material-icons">help</i>
    ${text} Tutorial</a>`;
  return tutorialLink;
}

function addLinkToExtraAdminFunctionality(link, text, iconName) {
  const tutorialLink = `<a class="ig__adm-tutorial-link" href="${link}"><i class="material-icons">${iconName}</i>
    ${text}</a>`;
  return tutorialLink;
}

// TUTORIAL LINKS

const simplePageTutorial = addLink("https://inclassics.com/general-page-management", "General Page");

// EXTRA PAGES LINKS

function addInfoBoxToAdminPanel(extraLi, infoBoxContent, infoBoxTriggerAndContainer) {
  $(infoBoxTriggerAndContainer)
    .find("a")
    .on("click", function (e) {
      e.preventDefault();
      $(".inc__info-popup").css("transform", "scale(1)");

      const closePopupEventListener = (e) => {
        const target = e.target.closest("#inc__info-popup-close-trigger-js");
        if (target) {
          $(".inc__info-popup").css("transform", "scale(0)");
          document.removeEventListener("click", closePopupEventListener);
        }
      };

      document.addEventListener("click", closePopupEventListener);
    });

  const linkToEditCurrentPage = $($("#inc__edit-page")[0]).find("a").attr("href");

  infoBoxTriggerAndContainer.append(
    `
        <aside class="inc__info-popup">
  <i id="inc__info-popup-close-trigger-js" class='inc__info-popup-close-trigger'>x</i>
    <p><strong>Only use to:</strong></p>
   <ul>
    <li>Change page title</li>
    <li>Switch page off</li>
    <li>Edit SEO info</li>
    ${extraLi}
    </ul>
    <a href="${linkToEditCurrentPage}">Edit page</a>
    <p>Click on the link to:</p>
${infoBoxContent}
  </aside>
      `
  );
}

function swapEditPagePlace() {
  const editPageLink = $(".adm_panel_menu ul li")[0];
  $(editPageLink).attr("id", "inc__edit-page");
  $(".adm_panel_menu ul li")[0].remove();
  $("#adm_panel ul").append(editPageLink);
}

function addExtraPageAndChangeCreateNewName(pagesToAdd, linkToCreateNew, textOfCreateNew, tutorial) {
  $('li a[href="/qm"]').parent().prepend(pagesToAdd);
  $(`li a[href="${linkToCreateNew}"]`)[0].innerHTML = `<i class='material-icons'>add_box</i> ${textOfCreateNew}`;
  $("#adm_panel").append(tutorial);
}

function pageItemAddContentToAdminPanel(linkToCreateNew, textToCreateNew, textToEditItem, tutorial) {
  $(`li a[href="${linkToCreateNew}"]`)[0].innerHTML = `<i class='material-icons'>add_box</i>${textToCreateNew}`;
  $($(".adm_panel_menu ul li")[0]).find("a")[0].innerHTML = `<i class="material-icons">edit</i>${textToEditItem}`;
  $("#adm_panel").append(tutorial);
}

function extraContentToInfoBox(linkToCreateNew, textToCreateNew, linkToSeeAll, textToSeeAll, extraATag) {
  return ` 
    <a class="inc__info-a-correct" href="${linkToSeeAll}">${textToSeeAll}</a>
    <a class="inc__info-a-correct" href="${linkToCreateNew}">${textToCreateNew}</a>
    ${extraATag}
`;
}

if ($('a[href="#adm_panel_link"]')[0] !== undefined) {
  // ============== CONTACT PAGE =================
  if ($("#content .contacts_page")[0] !== undefined) {
    const linkToAll = "/qm/info_contacts";
    const textToSeeAll = "Edit contact Cards";
    const createNewLink = "/qm/info_contacts/create";
    const textToCreateNew = "Add new contact";
    const seeAllContacts = addLinkToExtraAdminFunctionality(linkToAll, textToSeeAll, "contacts");
    const igContactsTutorial = addLink("https://inclassics.com/contact-page-manual", "Contact Page");
    const changeContactFormReceivingEmail = addLinkToExtraAdminFunctionality("qm/site_settings/edit/2", "Change contact form email", "alternate_email");

    swapEditPagePlace();
    addExtraPageAndChangeCreateNewName([seeAllContacts, changeContactFormReceivingEmail], createNewLink, textToCreateNew, igContactsTutorial);
    addInfoBoxToAdminPanel(
      "",
      extraContentToInfoBox(
        createNewLink,
        textToCreateNew,
        linkToAll,
        textToSeeAll,
        `<a class="inc__info-a-correct" href="/qm/site_settings/edit/2">Change contact form email</a>`
      ),
      $("#inc__edit-page")
    );
  }

  // ============== QUOTES PAGE =================

  if ($(`#quotes_page`)[0] !== undefined) {
    const linkToAll = "/qm/info_quotes";
    const textToSeeAll = "See all Quotes";
    const createNewLink = "/qm/info_quotes/create";
    const textToCreateNew = "Add New Quote";
    const igQuotesTutorial = addLink("https://inclassics.com/quotes-page-management", "Quotes Page");
    const seeAllQuotes = addLinkToExtraAdminFunctionality(linkToAll, textToSeeAll, "format_quote");

    // change href of edit page to fix a bug
    const matchBodyClass = document.body.className.match(/quotes_(\d+)/);
    let pageID;
    if (matchBodyClass && matchBodyClass[1]) {
      pageID = parseInt(matchBodyClass[1], 10);
    }

    if (pageID) {
      $($(".adm_panel_menu ul li")[0]).find("a").attr("href", `/qm/menus_items/edit/${pageID}`);
    }

    // change href of edit page to fix a bug------END

    swapEditPagePlace();
    addExtraPageAndChangeCreateNewName(seeAllQuotes, createNewLink, textToCreateNew, igQuotesTutorial);
    addInfoBoxToAdminPanel(
      "<li>Change backround image gallery</li>",
      extraContentToInfoBox(createNewLink, textToCreateNew, linkToAll, textToSeeAll, ""),
      $("#inc__edit-page")
    );
  }

  // ============== SIMPLE PAGE =================

  if ($(`body[class^='simple_page']`)[0] !== undefined) {
    if ($("#content .contacts_page")[0] !== undefined || $(`#quotes_page`)[0] !== undefined) {
    } else {
      $("#adm_panel").append(simplePageTutorial);
    }
  }

  // ============== DISCOGRAPHY PAGE =================

  if ($(`body[class^='albums']`)[0] !== undefined && $(`body[class^='albums_item']`)[0] === undefined) {
    const linkToAll = "/qm/albums";
    const textToSeeAll = "See all CDs";
    const createNewLink = "/qm/albums/create";
    const textToCreateNew = "Add New CD";
    const igDiscographyTutorial = addLink("https://inclassics.com/discography-page-management-2", "Discography Page");
    const seeAllDiscographyItems = addLinkToExtraAdminFunctionality(linkToAll, textToSeeAll, "album");
    swapEditPagePlace();
    addExtraPageAndChangeCreateNewName(seeAllDiscographyItems, createNewLink, textToCreateNew, igDiscographyTutorial);
    addInfoBoxToAdminPanel("", extraContentToInfoBox(createNewLink, textToCreateNew, linkToAll, textToSeeAll, ""), $("#inc__edit-page"));
  }

  // ============== DISCOGRAPHY PAGE ITEM =================

  if ($(`body[class^='albums_item']`)[0] !== undefined) {
    const igDiscographyTutorial = addLink("https://inclassics.com/cd-info-management", "CD Info Management");
    pageItemAddContentToAdminPanel("/qm/albums/create", "Add New CD", "Edit this CD", igDiscographyTutorial);
  }

  // ============== GALLERY PAGE =================

  if ($(`body[class^='galleries']`)[0] !== undefined && $(`body[class^='galleries_item']`)[0] === undefined) {
    const linkToAll = "/qm/galleries";
    const textToSeeAll = "See all Galleries";
    const createNewLink = "/qm/galleries/create";
    const textToCreateNew = "Add a new Gallery";
    const igGalleriesTutorial = addLink("https://inclassics.com/gallery-collection-management", "Galleries Page");
    const seeAllGalleries = addLinkToExtraAdminFunctionality(linkToAll, textToSeeAll, "collections");

    swapEditPagePlace();
    addExtraPageAndChangeCreateNewName(seeAllGalleries, createNewLink, textToCreateNew, igGalleriesTutorial);
    addInfoBoxToAdminPanel("", extraContentToInfoBox(createNewLink, textToCreateNew, linkToAll, textToSeeAll, ""), $("#inc__edit-page"));
  }

  // ============== GALLERY PAGE ITEM =================

  if ($(`body[class^='galleries_item']`)[0] !== undefined) {
    const igGalleriesTutorial = addLink("https://inclassics.com/gallery-collection-management", "Galleries Page");
    pageItemAddContentToAdminPanel("/qm/galleries/create", "Add New Gallery", "Edit this Gallery", igGalleriesTutorial);
  }

  // ============== MEDIA PAGE =================

  if ($(`body[class^='medias']`)[0] !== undefined && $(`body[class^='medias_item']`)[0] === undefined) {
    const linkToAll = "/qm/medias";
    const textToSeeAll = "See all Recordings";
    const createNewLink = "/qm/medias/create";
    const textToCreateNew = "Add a new Recording";
    const igMediaTutorial = addLink("https://inclassics.com/media-management", "Media Page");
    const seeAllRecordings = addLinkToExtraAdminFunctionality("/qm/medias", "See all Recordings", "collections");

    addExtraPageAndChangeCreateNewName(seeAllRecordings, createNewLink, textToCreateNew, igMediaTutorial);
    swapEditPagePlace();
    addInfoBoxToAdminPanel("", extraContentToInfoBox(createNewLink, textToCreateNew, linkToAll, textToSeeAll, ""), $("#inc__edit-page"));
  }

  // ============== MEDIA PAGE ITEM =================

  if ($(`body[class^='medias_item']`)[0] !== undefined) {
    const igMediaTutorial = addLink("https://inclassics.com/media-management", "Media Page");
    pageItemAddContentToAdminPanel("/qm/medias/create", "Add New Recording", "Edit this Recording", igMediaTutorial);
  }

  // ============== EVENTS PAGE =================

  if ($(`body[class^='events']`)[0] !== undefined && $(`body[class^='events_item']`)[0] === undefined) {
    const linkToAll = "/qm/events";
    const textToSeeAll = "See all Events";
    const createNewLink = "/qm/events/create";
    const textToCreateNew = "Add New Event";
    const igEventsTutorial = addLink("https://inclassics.com/events-management-2", "Events Page");
    const seeAllEvents = addLinkToExtraAdminFunctionality("/qm/events", "See all Events", "event");

    swapEditPagePlace();
    addExtraPageAndChangeCreateNewName(seeAllEvents, createNewLink, textToCreateNew, igEventsTutorial);
    addInfoBoxToAdminPanel(
      "<li>Change Background Image</li>",
      extraContentToInfoBox(createNewLink, textToCreateNew, linkToAll, textToSeeAll, ""),
      $("#inc__edit-page")
    );
  }

  // ============== EVENTS PAGE ITEM =================

  if ($(`body[class^='events_item']`)[0] !== undefined) {
    const igEventsTutorial = addLink("https://inclassics.com/event-detail-management", "Event Info");
    pageItemAddContentToAdminPanel("/qm/events/create", "Add New Event", "Edit this Event", igEventsTutorial);
  }

  // ============== NEWS PAGE =================

  if ($(`body[class^='news']`)[0] !== undefined && $(`body[class^='news_item']`)[0] === undefined) {
    const linkToAll = "/qm/news";
    const textToSeeAll = "See all Article";
    const createNewLink = "/qm/news/create";
    const textToCreateNew = "Add New Article";
    const igNewsTutorial = addLink("https://inclassics.com/news-blog-management", "News/Blog Page");
    const seeAllNewsArticles = addLinkToExtraAdminFunctionality("/qm/news", "See all News Articles", "newspaper");

    swapEditPagePlace();
    addExtraPageAndChangeCreateNewName(seeAllNewsArticles, createNewLink, textToCreateNew, igNewsTutorial);
    addInfoBoxToAdminPanel("", extraContentToInfoBox(createNewLink, textToCreateNew, linkToAll, textToSeeAll, ""), $("#inc__edit-page"));
  }

  // ============== NEWS PAGE ITEM =================

  if ($(`body[class^='news_item']`)[0] !== undefined) {
    const igNewsTutorial = addLink("https://inclassics.com/news-blog-management", "News/Blog Page");
    pageItemAddContentToAdminPanel("/qm/news/create", "Add New Article", "Edit this Article", igNewsTutorial);
  }

  // ============== FOR PRESS PAGE =================

  if ($(`body[class^='press_files']`)[0] !== undefined) {
    const linkToAll = "/qm/press_files";
    const textToSeeAll = "See all Cards";
    const createNewLink = "/qm/press_files/create";
    const textToCreateNew = "Add New Press Card";

    const igForPressTutorial = addLink("https://inclassics.com/for-press-page-management", "For Press Page");
    const seeAllPressCards = addLinkToExtraAdminFunctionality("/qm/press_files", "See all Press Cards", "attach_file");

    swapEditPagePlace();
    addExtraPageAndChangeCreateNewName(seeAllPressCards, createNewLink, textToCreateNew, igForPressTutorial);
    addInfoBoxToAdminPanel(
      "<li>Add contact info and image to the page</li>",
      extraContentToInfoBox(createNewLink, textToCreateNew, linkToAll, textToSeeAll, ""),
      $("#inc__edit-page")
    );
  }

  // ============== HOME PAGE =================

  if ($(`body[class^='index']`)[0] !== undefined) {
    const homepageTutorial = addLink("https://inclassics.com/homepage-management", "Homepage");

    $("#adm_panel").append(homepageTutorial);
    $($(".adm_panel_menu ul li")[0]).find("a")[0].innerHTML = `<i class="material-icons">edit</i>Edit homepage`;

    const extraPages = `<a class="ig__adm-tutorial-link" href="/qm/info_home_slides/create"><i class="material-icons">add_photo_alternate</i>
    Add header image</a> <a class="ig__adm-tutorial-link" href="/qm/info_home_slides"><i class="material-icons">photo_library</i>
    See all header images</a> `;

    const createNewPageLink = $(".adm_panel_menu ul li")[1];
    $(createNewPageLink).attr("id", "inc__create-page");

    $(".adm_panel_menu ul li")[1].remove();
    $("#adm_panel ul").append(createNewPageLink);

    $("#inc__create-page a")[0].innerHTML = `<i class="material-icons">add_box</i> Create new custom page`;

    $('li a[href="/qm"]').parent().prepend(extraPages);
  }

  if ($(`body[class^='person']`)[0] !== undefined) {
    const personsTutorial = addLink("https://inclassics.com/persons-management", "Persons");
    $($(".adm_panel_menu ul li")[0]).find("a")[0].innerHTML = `<i class="material-icons">edit</i>Edit person's page`;
    $($(".adm_panel_menu ul li")[1]).find("a")[0].innerHTML = `<i class="material-icons">add_box</i> Create new person's page`;
    const seeAllPersons = addLinkToExtraAdminFunctionality("/qm/persons", "See All Persons", "people");
    $('li a[href="/qm"]').parent().prepend(seeAllPersons);

    $("#adm_panel").append(personsTutorial);
  }

  // ============== INC GALLERY PAGE =================

  if ($(`body`).hasClass("inc__gallery_page-view")) {
    //  const homepageTutorial = addLink("https://inclassics.com/homepage-management", "Homepage");

    //  $("#adm_panel").append(homepageTutorial);
    $($(".adm_panel_menu ul li")[0]).find("a")[0].innerHTML = `<i class="material-icons">edit</i>Edit gallery`;

    //  const extraPages = `<a class="ig__adm-tutorial-link" href="/qm/info_home_slides/create"><i class="material-icons">add_photo_alternate</i>
    // Add header image</a> <a class="ig__adm-tutorial-link" href="/qm/info_home_slides"><i class="material-icons">photo_library</i>
    // See all header images</a> `;

    // const createNewPageLink = $(".adm_panel_menu ul li")[1];
    // $(createNewPageLink).attr("id", "inc__create-page");

    $(".adm_panel_menu ul li")[1].remove();
    // $("#adm_panel ul").append(createNewPageLink);

    //  $("#inc__create-page a")[0].innerHTML = `<i class="material-icons">add_box</i> Create new custom page`;

    //  $('li a[href="/qm"]').parent().prepend(extraPages);
  }
}

// $(document).ready(function () {
//   if ($(".inc__news-fb_page-view")[0] !== undefined) {
//     console.log($("iframe").attr("style"));
//   }
// });
if ($(".inc__news-fb_page-view")[0] !== undefined) {
  window.onload = function () {
    // get width set in FB Iframe
    if ($("iframe").attr("style")) {
      let widthMatch = $("iframe")
        .attr("style")
        .match(/width:\s*(\d+)px/);
      let widthValue;
      if (widthMatch) {
        widthValue = parseInt(widthMatch[1], 10) + "px";
      }

      console.log($("iframe").attr("style"));
      console.log(widthValue);

      if ($(".inc__fb-plugin")[0] !== undefined) {
        if (widthValue) {
          $(".inc__fb-plugin").find(".content_text").css({ width: widthValue, margin: "0 auto" });
        }
      }
    }
  };
}

document.addEventListener("DOMContentLoaded", function () {
  // Select the form element
  const form = document.getElementById("subscribe_email_form");

  if (form !== undefined) {
    // Add submit event listener
    form.addEventListener("submit", function (e) {
      e.preventDefault(); // Prevent default form submission
      // Create a new FormData object
      const formData = new FormData(form);

      // Send AJAX request
      fetch("/qm/newsletter/submit_email_form_backup", {
        method: "POST",
        body: new URLSearchParams(formData), // Converts FormData to URL-encoded format
      })
        .then((response) => response.json())
        .then((response) => {
          const resultContainer = document.querySelector("#subscribe_email .form_result");
          if (response.status === "success") {
            // Display success message
            resultContainer.innerHTML = '<div class="newsletter-message newsletter-message--success">' + response.message + "</div>";

            // ✅ Close modal after a short delay
            setTimeout(() => {
              // Close Materialize modal
              const modal = M.Modal.getInstance(document.getElementById("subscribe_email"));
              if (modal) {
                modal.close();
              }

              // Clear form + message after closing
              form.reset();
              resultContainer.innerHTML = "";
            }, 1500);
          } else {
            // Display error message
            resultContainer.innerHTML = '<div class="newsletter-message newsletter-message--danger">' + response.message + "</div>";
          }
        })
        .catch(() => {
          // Handle any errors that occur during the fetch
          document.querySelector("#subscribe_email .form_result").innerHTML =
            '<div class="newsletter-message newsletter-message--danger">An unexpected error occurred. Please try again later.</div>';
        });
    });
  }
});
