function markSystemTabs() {
  if ($(".input-content-item")[0] !== undefined) {
    $(".input-content-item").each(function () {
      const classAddedToTab = $($(this).children(".input-field.form_input_item_js").children("input")[0]).attr("value");
      if (classAddedToTab !== undefined) {
        if (
          classAddedToTab.indexOf("inc__tab-divider") > -1 ||
          classAddedToTab.indexOf("inc__tabs-btns") > -1 ||
          classAddedToTab.indexOf("inc__system-tab") > -1
        ) {
          $(`.input-content-tab[data-block-id='${$(this).attr("data-block-id")}']`).addClass("inc__system-tab");
        }
      }
    });
    let tabIndex = 0;
    $(".input-content-tab").each(function (index) {
      if ($(this).attr("class").indexOf("inc__system-tab") === -1 && index === 0) {
        return false;
      } else if (tabIndex == index && $(this).attr("class").indexOf("inc__system-tab") > -1) {
        tabIndex += 1;
        $(this).removeClass("active");
        $(`.input-content-item[data-block-id='${$(this).attr("data-block-id")}']`).css("display", "none");
      } else if (tabIndex === index) {
        $(this).addClass("active");
        $(`.input-content-item[data-block-id='${$(this).attr("data-block-id")}']`).css("display", "block");
        return false;
      }
    });
  }
}

function autofillContenTabInfoText() {
  if ($(".input-content-tab")[0] !== undefined) {
    $(".input-content-tab").each(function () {
      const blockType = $($(this).children(".item_sort_inner").children("input")[1]).attr("value");
      const contentBlock = $(`.input-content-item[data-block-id='${$(this).attr("data-block-id")}']`);

      if ($($(this).children(".item_sort_inner").children("input")[0]).attr("value").trim() === "") {
        function getTextSnippetFromCKE() {
          function extractTitleAttributes(inputString) {
            // Define a Regular Expression to match the title attribute and its value
            const titleAttrRegex = /title="([^"]*)"/g;

            // Find all matches in the input string
            const matches = inputString.match(titleAttrRegex);

            if (!matches) return []; // Return an empty array if there are no matches

            // Process the matches to extract and return the values inside the quotes
            return matches.map((match) => {
              return match.substring(7, match.length - 1); // Remove 'title="' prefix and '"' suffix
            });
          }

          if (blockType !== "event") {
            if (
              contentBlock
                .find("textarea")
                .val()
                .replace(/(<([^>]+)>)/gi, "")
                .trim() !== ""
            ) {
              const textEditorValue = contentBlock
                .find("textarea")
                .val()
                .replace(/(<([^>]+)>)/gi, "");

              return textEditorValue.substr(0, 77).trim() + "...";
            } else if (contentBlock.find("textarea").val().indexOf("<iframe") > -1 && extractTitleAttributes(contentBlock.find("textarea").val()).length > 0) {
              return "Audio/video embed: " + extractTitleAttributes(contentBlock.find("textarea").val()).join(", ").substr(0, 77).trim() + "...";
            } else if (
              contentBlock.find("textarea").val().indexOf("<iframe") > -1 &&
              extractTitleAttributes(contentBlock.find("textarea").val()).length === 0
            ) {
              return "Audio/video links";
            }
          }

          if (blockType === "event") {
            if (
              $(contentBlock.find("textarea")[1])
                .val()
                .replace(/(<([^>]+)>)/gi, "")
                .trim() !== ""
            ) {
              const textEditorValue = $(contentBlock.find("textarea")[1])
                .val()
                .replace(/(<([^>]+)>)/gi, "");

              return textEditorValue.substr(0, 77).trim() + "...";
            }
          }
        }

        function addTextSnippetToField(target, textSnippet) {
          $($(target).children(".item_sort_inner").children("input")[0]).attr("value", textSnippet);
        }
        if (blockType === "text") {
          const textSnippet = getTextSnippetFromCKE();

          addTextSnippetToField($(this), textSnippet);
        } else if (blockType === "images") {
          if (contentBlock.find(".upload_image_narrow").length === 1) {
            const srcValueArr = contentBlock.find("img").attr("src").split("/");
            //   check if it has a link to a video
            if ($($(contentBlock.find(".input-field")[0]).children("input")[1]).val() !== undefined) {
              addTextSnippetToField($(this), "Link to video/audio recording");
            } else {
              // if its not a link to video/audio, display image name
              const imgName = srcValueArr.slice(-1);
              addTextSnippetToField($(this), `Image ${imgName}`);
            }
          } else if (contentBlock.find(".upload_image_narrow").length === 0) {
            //   addTextSnippetToField($(this), `...`);
          } else {
            addTextSnippetToField($(this), `Images gallery`);
          }
        } else if (blockType === "chess") {
          const textSnippet = getTextSnippetFromCKE();

          addTextSnippetToField($(this), textSnippet);
        } else if (blockType === "event") {
          const selectedComposition = $(contentBlock.find(".input-field")[0]).find("select option:selected").get();

          const compositionTitle = $(contentBlock.find(".input-field")[1]).find("input").val();
          const compositionSubtitle = $(contentBlock.find(".input-field")[2]).find("input").val();
          const textEditorText = getTextSnippetFromCKE();
          const personsArr = $(contentBlock.find(".input-field")[3]).find("select option:selected").get();
          let personsText = "";

          if (personsArr.length > 0) {
            $(personsArr).each(function (index) {
              if (index < personsArr.length - 1) {
                personsText += $(this).text() + ", ";
              } else {
                personsText += $(this).text();
              }
            });
          }

          let selectedCompositionText = "";

          if (selectedComposition.length > 0) {
            $(selectedComposition).each(function (index) {
              if (index < selectedComposition.length - 1) {
                selectedCompositionText += $(this).text() + ", ";
              } else {
                selectedCompositionText += $(this).text();
              }
            });
          }
          if (textEditorText !== undefined) {
            if (selectedCompositionText.trim() !== "") {
              addTextSnippetToField($(this), ("Composition: " + selectedCompositionText).substr(0, 77).trim() + "...");
            } else if (compositionTitle.trim() !== "") {
              addTextSnippetToField($(this), compositionTitle.substr(0, 77).trim() + "...");
            } else if (compositionSubtitle.trim() !== "") {
              addTextSnippetToField($(this), compositionSubtitle.substr(0, 77).trim() + "...");
            } else if (personsText.trim() !== "") {
              addTextSnippetToField($(this), ("Persons added: " + personsText).substr(0, 77).trim() + "...");
            } else if (textEditorText.trim() !== "") {
              addTextSnippetToField($(this), textEditorText);
            }
          }
        } else if (blockType === "newests") {
          const itemsBlockTitle = $($(contentBlock).find(".input-field").children("input")[0]).val();
          const itemsChosenField = $($(contentBlock.find(".input-field")[1]).find("select option:selected").get()[0]).text();

          if (itemsBlockTitle !== undefined && itemsBlockTitle.trim() !== "") {
            addTextSnippetToField($(this), itemsBlockTitle);
          } else if (itemsChosenField !== undefined && itemsChosenField.trim() !== "") {
            addTextSnippetToField($(this), itemsChosenField);
          }
        } else if (blockType === "cards") {
          const cardsBlockTitle = $($(contentBlock).find(".input-field").children("input")[0]).val();
          const firstCardTitle = $(contentBlock).find(".input-content-cards-items .content-cards-item .input-field")[0]
            ? $($($(contentBlock).find(".input-content-cards-items .content-cards-item .input-field")[0]).children("input")[0]).val()
            : undefined;

          if (cardsBlockTitle !== undefined && cardsBlockTitle.trim() !== "") {
            addTextSnippetToField($(this), cardsBlockTitle);
          } else if (firstCardTitle !== undefined && firstCardTitle.trim() !== "") {
            addTextSnippetToField($(this), "Card block: " + firstCardTitle + "...");
          }
        }
      }
    });
  }
}
let pageType = undefined;
if ($($("#content_tab_ .input-field")[2]).find("li.selected")[0] !== undefined) {
  pageType = $($("#content_tab_ .input-field")[2]).find("li.selected")[0].innerText.toLowerCase();
}
let additionalPageType = undefined;
if ($('input[name="item[page_view]"]').attr("value") !== undefined) {
  additionalPageType = $('input[name="item[page_view]"]').attr("value").toLowerCase();
}

function newsPageWithFBEmbedSetup() {
  if (additionalPageType === "inc__news-fb") {
    $("#item_controllers_id").closest(".input-field").css("display", "none");

    $(".input-content-add-links").css("display", "none");
    $('input[value="inc__fb-plugin"]').closest(".input-content-item").find(".input-field-editor").css("display", "none");
    const blockId = $('input[value="inc__fb-plugin"]').closest(".input-content-item").attr("data-block-id");

    $(`.input-content-tab[data-block-id="${blockId}"]`).addClass("inc__tab-disabled");
  }
}

function exportCsvSubscribers() {
  console.log("subs run");

  let subscribers = false;

  $(".nav-wrapper a").each(function () {
    if ($(this).attr("href") && $(this).attr("href").includes("newsletter")) {
      subscribers = true;
    }
  });

  if (subscribers) {
    console.log("subs");
    $(".item_edit_link, .switch").css("display", "none");
    $(".nav-wrapper").eq(1).append(`
          <a href="/qm/newsletter/export_subscriptions_csv" class="btn" style="float: right">Export subscribers to CSV</a>
          `);
  }
}
// CALL ALL FUNCTIONS

$(document).ready(function () {
  autofillContenTabInfoText();
  markSystemTabs();

  newsPageWithFBEmbedSetup();
  exportCsvSubscribers();
});
