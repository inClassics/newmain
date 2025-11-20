export function filesManagement() {
  /*************** Files choise - END ***************/

  function FileExist(urlToFile) {
    var xhr = new XMLHttpRequest();
    xhr.open("HEAD", urlToFile, false);
    xhr.send();
    if (xhr.status == "200") {
      return true;
    } else {
      return false;
    }
  }

  function input_choice_CKFinder(type, field_id) {
    var resourceType = "Images";
    if (type == "files") {
      resourceType = "Files";
    }

    var image_url = $("body")
      .find("#" + field_id)
      .val();
    var start_path = $("body")
      .find("#" + field_id)
      .attr("data-path");
    var image_dir = "";
    var startupPath = false;
    var startupFolderExpanded = false;

    if (FileExist(image_url) && image_url != "") {
      var image_dir = image_url
        .replace("" + image_url.replace(/^.*[\\\/]/, "") + "", "")
        .replace(/\/$/, "")
        .replace(/(.*?)(images|files)/, "");
      var startupPath = resourceType + ":/" + decodeURI(image_dir) + "/";
      var startupFolderExpanded = true;
    } else if (typeof start_path !== "undefined" && start_path !== false) {
      var startupPath = resourceType + ":/" + decodeURI(start_path) + "/";
      var startupFolderExpanded = true;
    }

    CKFinder.widget("input_choice_modal_content", {
      resourceType: resourceType,
      language: "en",
      width: "100%",
      height: "100%",
      chooseFiles: true,
      chooseFilesOnDblClick: true,
      startupFolderExpanded: startupFolderExpanded,
      startupPath: startupPath,
      rememberLastFolder: false,
      onInit: function (finder) {
        finder.on("files:choose", function (evt) {
          var file = evt.data.files.first();
          var output = document.getElementById(field_id);
          output.value = file.getUrl();

          $("body")
            .find("#" + field_id)
            .trigger("change");
          $("#input_choice_modal_content").html("");
          $("#input_choice_modal").modal("close");
        });

        finder.on("file:choose:resizedImage", function (evt) {
          var output = document.getElementById(field_id);
          output.value = evt.data.resizedUrl;

          $("body")
            .find("#" + field_id)
            .trigger("change");
          $("#input_choice_modal_content").html("");
          $("#input_choice_modal").modal("close");
        });
      },
    });
  }

  function input_choice_change(field) {
    var url = field.val();

    if (field.closest(".input_choice_block_js").attr("data-type") == "image") {
      var thumb = false;
      if (FileExist(url.replace("uploads", "uploads/images_thumbs"))) {
        var thumb = url.replace("uploads", "uploads/images_thumbs");
      } else if (FileExist(url)) {
        var thumb = url;
      }
      if (thumb) {
        thumb = $.trim(thumb);
        if (thumb != $(this).closest(".input_choice_block_js").find(".input_choice_image_js img").attr("src")) {
          field
            .closest(".input_choice_block_js")
            .find(".input_choice_image_js")
            .html('<img src="' + thumb + '">');
          field.closest(".input_choice_block_js").find(".input_choice_clear_js").slideDown(200);
        }
      } else {
        field.closest(".input_choice_block_js").find(".input_choice_image_js").html("");
        field.closest(".input_choice_block_js").find(".input_choice_clear_js").slideUp(200);
      }
    } else if (field.closest(".input_choice_block_js").attr("data-type") == "file") {
      if (!FileExist(url)) {
        url = false;
      }
      if (url) {
        if (url != field.closest(".input_choice_block_js").find(".input_choice_file_js a").attr("href")) {
          field
            .closest(".input_choice_block_js")
            .find(".input_choice_file_js")
            .html('<a href="' + url + '" target="_blank" class="btn btn-simple"><i class="material-icons">link</i></a>');
          field.closest(".input_choice_block_js").find(".input_file_clear").slideDown(200);
        }
      } else {
        field.closest(".input_choice_block_js").find(".input_choice_file_js").html("");
      }
    }
    M.updateTextFields();
  }

  $("body").on("click", ".input_choice_link_js", function (e) {
    e.preventDefault();
    input_choice_CKFinder($(this).closest(".input_choice_block_js").attr("data-type") + "s", $(this).attr("href").replace(/\#/, ""));
  });

  $("body").on("click", ".input_choice_clear_js", function (e) {
    e.preventDefault();
    $(this).slideUp(200);
    $(this).closest(".input_choice_block_js").find('input[type="text"]').val("");
    $(this)
      .closest(".input_choice_block_js")
      .find(".input_choice_" + $(this).closest(".input_choice_block_js").attr("data-type") + "_js")
      .html("");
    M.updateTextFields();
  });

  $("body").on("keyup", ".input_choice_input_js", function (e) {
    input_choice_change($(this));
  });
  $("body").on("change", ".input_choice_input_js", function (e) {
    input_choice_change($(this));
  });

  /*************** Multiple files ***************/

  function images_choice_CKFinder(images_choice_block_id, array_images) {
    var resourceType = "Images";
    var startupPath = false;
    var startupFolderExpanded = false;

    CKFinder.widget("input_choice_modal_content", {
      resourceType: resourceType,
      language: "en",
      width: "100%",
      height: "100%",
      selectMultiple: true,
      chooseFiles: true,
      chooseFilesOnDblClick: true,
      startupFolderExpanded: true,
      rememberLastFolder: true,
      onInit: function (finder) {
        finder.on("files:choose", function (evt) {
          images_counter = 0;
          $("#" + images_choice_block_id)
            .find(".upload_images_item_js")
            .each(function () {
              if (parseInt($(this).attr("data-counter")) > images_counter) {
                images_counter = $(this).attr("data-counter");
              }
            });
          evt.data.files.forEach(function (image) {
            images_counter++;
            var image_block = " ";
            image_block += '<div class="upload_images_item upload_images_item_js" style="display:none;" data-counter="' + images_counter + '">';
            if ($("#" + images_choice_block_id).attr("data-checkbox")) {
              image_block +=
                '<label class="upload_image_checkbox"><input type="checkbox" class="filled-in upload_images_item_checkbox_js" name="' +
                $("#" + images_choice_block_id).attr("data-name") +
                "[tridi][" +
                images_counter +
                ']" value="1"><span></span>' +
                $("#" + images_choice_block_id).attr("data-checkbox") +
                "</label>";
            }
            image_block += '<label class="upload_images_block upload_images_item_handle_js upload_image_show_control">';
            image_block += '<div class="upload_image_info">';
            image_block += '<i class="material-icons">collections</i>';
            image_block += "</div>";
            image_block += '<i class="upload_loading"></i>';
            image_block += '<div class="upload_image_narrow">';
            image_block += '<img src="' + image.getUrl() + '">';
            image_block += "</div>";
            image_block += '<a href="#" class="upload_image_delete upload_images_item_delete_js"><i class="material-icons">delete</i></a>';
            image_block +=
              '<input type="hidden" name="' +
              $("#" + images_choice_block_id).attr("data-name") +
              (array_images == 1 ? "[images]" : "") +
              "[" +
              images_counter +
              ']" value="' +
              image.getUrl() +
              '">';
            image_block += "</label>";
            if ($("#" + images_choice_block_id).attr("data-name-video")) {
              image_block += '<div class="input-field input-field-narrow">';
              image_block +=
                '<input type="text" id="' +
                $("#" + images_choice_block_id).attr("id") +
                "-" +
                images_counter +
                '" class="autocomplete" name="' +
                $("#" + images_choice_block_id).attr("data-name") +
                "[images_videos][" +
                images_counter +
                ']">';
              image_block += '<label for="' + $("#" + images_choice_block_id).attr("id") + "-" + images_counter + '">Source link</label>';
              image_block += "</div>";
            }

            // adding alt text
            image_block += '<div class="input-field input-field-narrow">';
            image_block +=
              '<input type="text" id="' +
              $("#" + images_choice_block_id).attr("id") +
              "-" +
              images_counter +
              '" class="autocomplete" name="' +
              $("#" + images_choice_block_id).attr("data-name") +
              "[images_alt_text][" +
              images_counter +
              ']">';
            image_block += '<label for="' + $("#" + images_choice_block_id).attr("id") + "-" + images_counter + '">Alt text</label>';
            image_block += "</div>";

            // adding alt text end

            image_block += "</div>";
            $("#" + images_choice_block_id)
              .closest(".upload_images_items_js")
              .find(".upload_images_item_no_sort_js")
              .after(image_block);
            $("#" + images_choice_block_id)
              .closest(".upload_images_items_js")
              .find(".upload_images_item")
              .show(200);
          });

          $("#input_choice_modal_content").html("");
          $("#input_choice_modal").modal("close");
        });
      },
    });
  }

  $("body").on("click", ".images_choice_link_js", function (e) {
    e.preventDefault();
    images_choice_CKFinder($(this).closest(".images_choice_block_js").attr("id"), parseInt($(this).attr("data-images")));
  });

  $("body").on("change", ".upload_images_item_checkbox_js", function () {
    if ($(this).is(":checked")) {
      $(this).closest(".upload_images_item_js").find(".input-field").slideUp(200);
    } else {
      $(this).closest(".upload_images_item_js").find(".input-field").slideDown(200);
    }
  });

  $("body").on("click", ".images_choice_link_video_add_js", function (e) {
    e.preventDefault();

    var images_choice_block_id = $(this).closest(".images_choice_block_js").attr("id");
    var images_counter = 0;
    $("#" + images_choice_block_id)
      .find(".upload_images_item_js")
      .each(function () {
        if (parseInt($(this).attr("data-counter")) > images_counter) {
          images_counter = $(this).attr("data-counter");
        }
      });
    images_counter++;
    var image_block = " ";
    image_block += '<div class="upload_images_item upload_images_item_js" style="display:none;" data-counter="' + images_counter + '">';
    image_block +=
      '<label for="' +
      $("#" + images_choice_block_id).attr("id") +
      "-" +
      images_counter +
      '" class="upload_images_block upload_images_item_handle_js upload_image_show_control">';
    image_block += '<div class="upload_image_info">';
    image_block += '<i class="material-icons">play_circle</i>';
    image_block += "</div>";
    image_block += '<i class="upload_loading"></i>';
    image_block += '<div class="upload_image_narrow">';
    image_block += '<img src="">';
    image_block += "</div>";
    image_block += '<a href="#" class="upload_image_delete upload_images_item_delete_js"><i class="material-icons">delete</i></a>';
    image_block +=
      '<input type="hidden" class="images_choice_image_link_js" name="' +
      $("#" + images_choice_block_id).attr("data-name") +
      "[images][" +
      images_counter +
      ']" value="">';
    image_block += "</label>";
    image_block += '<div class="input-field input-field-narrow">';
    image_block +=
      '<input type="hidden" class="images_choice_code_video_js" name="' +
      $("#" + images_choice_block_id).attr("data-name") +
      "[images_videos_source][" +
      images_counter +
      ']">';
    image_block +=
      '<input type="text" id="' +
      $("#" + images_choice_block_id).attr("id") +
      "-" +
      images_counter +
      '" class="autocomplete images_choice_link_video_js" name="' +
      $("#" + images_choice_block_id).attr("data-name") +
      "[images_videos][" +
      images_counter +
      ']">';
    image_block += '<label for="' + $("#" + images_choice_block_id).attr("id") + "-" + images_counter + '">Source link</label>';
    image_block += "</div>";
    image_block += "</div>";
    $("#" + images_choice_block_id)
      .closest(".upload_images_items_js")
      .find(".upload_images_item_no_sort_js")
      .after(image_block);
    $("#" + images_choice_block_id)
      .closest(".upload_images_items_js")
      .find(".upload_images_item")
      .show(200);
  });

  function youtube_parser(url) {
    var regExp = /^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#&?]*).*/;
    var match = url.match(regExp);
    return match && match[7].length == 11 ? match[7] : false;
  }

  function lottiefiles_checker(url) {
    var regExp = /^https\:\/\/.*\.lottiefiles\.com\/.*/;
    var match = url.match(regExp);
    return match ? true : false;
  }

  $("body").on("keyup change", ".images_choice_link_video_js", function (e) {
    var youtube_code = youtube_parser($(this).val());
    var lottiefiles = lottiefiles_checker($(this).val());

    var img_src = "";
    var img_image_link = "";
    var img_code_video = "";
    var lottie_src = "";

    if (youtube_code) {
      img_src = "https://img.youtube.com/vi/" + youtube_code + "/sddefault.jpg";
      img_image_link = "https://img.youtube.com/vi/" + youtube_code + "/hqdefault.jpg";
      img_code_video = youtube_code;
    } else if (lottiefiles) {
      lottie_src = $(this).val();
    } else if (!$(this).hasClass("silent")) {
      alert_("Wrong link");
    }

    $(this).removeClass("silent");

    $(this).closest(".upload_images_item_js").find(".upload_image_narrow img").attr("src", img_src);
    $(this).closest(".upload_images_item_js").find(".images_choice_image_link_js").val(img_image_link);
    $(this).closest(".upload_images_item_js").find(".images_choice_code_video_js").val(img_code_video);

    if (lottie_src != "") {
      $(this).closest(".upload_images_item_js").find(".upload_image_narrow lottie-player").remove();
      $(this)
        .closest(".upload_images_item_js")
        .find(".upload_image_narrow")
        .append('<lottie-player src="' + lottie_src + '" background="#FFFFFF" speed="1" loop autoplay></lottie-player>');
    } else {
      $(this)
        .closest(".upload_images_item_js")
        .find(".upload_image_narrow lottie-player")
        .slideUp(200, function () {
          $(this).remove();
        });
    }
  });

  /*************** Files choise - END ***************/
}
