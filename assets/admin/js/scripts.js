var page_not_saved = false;
function page_edited() {
  if (!page_not_saved) {
    page_not_saved = true;
    $(".alert_item_change_js").slideUp(200, function () {
      $(this).remove();
    });
  }
}

function initSelect2In($container) {
  $container.find(".select_2_js").each(function () {
    var $sel = $(this);
    $sel.select2({
      ajax: {
        dataType: "json",
        type: "POST",
        quietMillis: 50,
        url: admin_folder + "update_info/search_select2",
        data: function (params) {
          return {
            empty: $sel.attr("data-empty"),
            table: $sel.attr("data-table"),
            name: $sel.attr("name"),
            query: params.term,
          };
        },
        // ← Select2 3.x wants `results:` here
        results: function (data) {
          // we assume your PHP returns { status:1, results: [...] }
          var items = data.results || data;
          return {
            results: $.map(items, function (item) {
              return {
                id: item.id,
                text: item.completeName,
              };
            }),
          };
        },
        // processResults: function (data) {
        //   return {
        //     results: $.map(data, function (item) {
        //       return {
        //         text: item.completeName,
        //         slug: item.slug,
        //         id: item.id,
        //       };
        //     }),
        //   };

        // },
      },
    });

    // If it’s a multi‐select, make its tags sortable
    if ($sel.hasClass("select_2_multiple_js")) {
      $sel
        .parent()
        .find(".select2-selection__rendered")
        .sortable({
          containment: "parent",
          update: function () {
            var newOptions = "";
            $(this)
              .find("li")
              .each(function () {
                var title = $(this).attr("title");
                var $opt = $sel.find(`option:contains("${title}")`).prop("outerHTML");
                newOptions += $opt;
              });
            $sel.html(newOptions).find("option").prop("selected", true);
            $sel.trigger("change.select2");
          },
        });
    }
  });
}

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

/*************** Image upload ***************/

$(".upload_image_input_js").change(function () {
  var input = this;
  var url = input.value;
  if (input.files && input.files[0]) {
    var ext = url.substring(url.lastIndexOf(".") + 1).toLowerCase();
    if (ext == "gif" || ext == "png" || ext == "jpeg" || ext == "jpg") {
      var reader = new FileReader();
      reader.onload = function (e) {
        $(input).closest(".upload_image_js").find(".upload_image_img_js").attr("src", e.target.result);
        $(input).closest(".upload_image_js").find(".upload_image_delete_checkbox_js").prop("checked", false);
        $(input).closest(".upload_image_js").addClass("upload_image_show_control");
      };
      reader.readAsDataURL(input.files[0]);
    } else {
      alert_("Це не картинка!");
    }
  } else {
    $(this).closest(".upload_image_js").find(".upload_image_img_js").attr("src", "");
    $(this).closest(".upload_image_js").removeClass("upload_image_show_control");
  }
});

$(".upload_image_delete_js").click(function (e) {
  e.preventDefault();
  $(this).closest(".upload_image_js").find(".upload_image_img_js").attr("src", "");
  $(this).closest(".upload_image_js").find(".upload_image_input_js").val("");
  $(this).closest(".upload_image_js").removeClass("upload_image_show_control");
  $(this).closest(".upload_image_js").find(".upload_image_delete_checkbox_js").prop("checked", true);
});

/*************** Image upload - END ***************/

/*************** Images multiple upload ***************/

var multiple_images_counter = 1;
$(".upload_images_items_js").each(function () {
  $(this).sortable({
    handle: ".upload_images_item_handle_js",
    cancel: ".upload_images_item_no_sort_js",
    cursor: "move",
    update: function (event, ui) {
      console.log("updating");
      $(this).find(".images_choice_link_video_js").addClass("silent").trigger("change");
    },
  });
});

$("body").on("click", ".upload_images_item_delete_js", function (e) {
  e.preventDefault();
  $(this)
    .closest(".upload_images_item_js")
    .hide(200, function () {
      $(this).remove();
    });
});

$(".upload_images_input_js").change(function (e) {
  e.preventDefault();
  if (!$(this).hasClass("ajax_sending_js")) {
    $(this).closest(".upload_images_js").addClass("upload_image_show_control");
    var formData = new FormData();
    var image_input_id = $(this).attr("id");
    var img_multiple = $("#" + image_input_id);
    var field_info = $("#" + image_input_id)
      .closest(".upload_images_js")
      .find(".upload_images_input_field_js")
      .val();

    var photos_length = document.getElementById(image_input_id).files.length;
    if (photos_length > 0) {
      formData.append("image_input_id", image_input_id);
      formData.append("field_info", field_info);
      formData.append("name", $(this).attr("data-name"));
      formData.append("table", $(this).attr("data-table"));
      for (var x = 0; x < photos_length; x++) {
        formData.append("images[" + x + "]", document.getElementById(image_input_id).files[x]);
      }
    }

    $.ajax({
      url: admin_folder + "upload_files/upload_images",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json",
      type: "POST",
      success: function (data) {
        if (data.status == 1) {
          data.images.forEach(function (image) {
            var image_block = " ";
            image_block += '<div class="upload_images_item upload_images_item_js" style="display:none;">';
            image_block += '<label class="upload_images_block upload_image_show_control">';
            image_block += '<div class="upload_image_info">';
            image_block += '<i class="material-icons">collections</i>';
            image_block += "</div>";
            image_block += '<i class="upload_loading"></i>';
            image_block += '<div class="upload_image_narrow">';
            image_block += '<img src="' + image.src + '">';
            image_block += "</div>";
            image_block += '<a href="#" class="upload_image_delete upload_images_item_delete_js"><i class="material-icons">delete</i></a>';
            image_block += '<input type="hidden" name="' + data.name + "[" + image.id + ']" value="' + image.id + '">';
            image_block += "</label>";
            image_block += "</div>";

            $("#" + data.image_input_id)
              .closest(".upload_images_items_js")
              .find(".upload_images_item_no_sort_js")
              .after(image_block);
            $("#" + data.image_input_id)
              .closest(".upload_images_items_js")
              .find(".upload_images_item")
              .show(200);
            multiple_images_counter++;
          });
          $("#" + data.image_input_id)
            .closest(".upload_images_js")
            .addClass("download_image_show_control");
        } else {
          alert_(data.error);
        }
        $("#" + data.image_input_id)
          .closest(".upload_images_js")
          .removeClass("download_image_show_animation");
      },
      error: function (data) {
        $(this).closest(".upload_images_js").removeClass("download_image_show_animation");
      },
    });
    $("#" + image_input_id).val("");
  }
});

/*************** Images multiple upload - END ***************/

$(".langs_tab_switch_js").change(function () {
  $('.langs_tab_switch_js[data-langs-id="' + $(this).attr("data-langs-id") + '"]').prop("checked", $(this).prop("checked"));
  $('[name="item_langs[' + $(this).attr("data-langs-id") + '][status_lang]"]').val($(this).prop("checked") ? 1 : 0);
  var lang_id = $(this).attr("data-langs-id");
  if ($(this).prop("checked")) {
    $('.langs_tab_js[data-langs-id="' + lang_id + '"]')
      .find(".langs_tab_switch_content_js")
      .slideDown(200);
    $('.langs_tab_js[data-langs-id="' + lang_id + '"]')
      .find('.langs_tab_switch_content_js [data-required="1"]')
      .attr("required", true);
    $('.langs_tab_icon_js[data-langs-id="' + lang_id + '"]').removeClass("langs_tab_icon_off");
  } else {
    $('.langs_tab_js[data-langs-id="' + lang_id + '"]')
      .find(".langs_tab_switch_content_js")
      .slideUp(200);
    $('.langs_tab_js[data-langs-id="' + lang_id + '"]')
      .find('.langs_tab_switch_content_js [data-required="1"]')
      .removeAttr("required");
    $('.langs_tab_icon_js[data-langs-id="' + lang_id + '"]').addClass("langs_tab_icon_off");
  }
});

$(".item_delete_js").click(function (e) {
  if (!window.confirm($(this).attr("data-q"))) {
    e.preventDefault();
    return false;
  }
});
$(".item_copy_js").click(function (e) {
  if (!window.confirm($(this).attr("data-q"))) {
    e.preventDefault();
    return false;
  }
});

$(".item_switch_js").change(function () {
  var id = $(this).attr("data-id");
  var field = $(this).attr("data-field");
  var status = $(this).is(":checked") ? 1 : 0;
  $.ajax({
    url: admin_folder + "update_info/switch_item",
    data: { table: table, id: id, field: field, status: status },
    type: "POST",
    success: function (response) {},
    error: function () {
      alert_("No PHP script 3");
    },
  });
});

$(".item_switch_info_js").change(function () {
  var id = $(this).attr("data-id");
  var field = $(this).attr("data-field");
  var value = $(this).val();
  $.ajax({
    url: admin_folder + "update_info/switch_info",
    data: { table: table, id: id, field: field, value: value },
    type: "POST",
    success: function (response) {},
    error: function () {
      alert_("No PHP script 3");
    },
  });
});

$("#items_table").DataTable({
  scrollY: "400px",
  scrollCollapse: !0,
  paginate: false,
  info: false,
  sort: false,
  sLength: false,
  filter: false,
});
$(".sidenav").sidenav();
$(".collapsible").collapsible();
$('.item_form .input-field input[type="text"].autocompleate, .item_form .input-field textarea.materialize-textarea').characterCounter();

$(document).keyup(function (e) {
  if (e.key === "Escape") {
  }
});

$(function () {
  $(".select_2_js").each(function () {
    $(this)
      .select2({
        placeholder: "",
        allowClear: true,
        ajax: {
          dataType: "json",
          type: "POST",
          quietMillis: 50,
          url: admin_folder + "update_info/search_select2",
          data: function (data) {
            return {
              empty: $(this).attr("data-empty"),
              table: $(this).attr("data-table"),
              name: $(this).attr("name"),
              query: data.term,
            };
          },
          results: function (data) {
            return {
              results: $.map(data, function (item) {
                return {
                  id: item.id,
                  name: item.name,
                  date: item.date,
                  city: item.city,
                  text: item.name, // or fallback
                };
              }),
            };
          },
          templateResult: function (item) {
            if (item.loading) return item.text;
            let parts = [];
            if (item.name) parts.push(item.name);
            if (item.date) parts.push(item.date);
            if (item.city) parts.push(item.city);
            return parts.join(" | ");
          },
          templateSelection: function (item) {
            let parts = [];
            if (item.name) parts.push(item.name);
            if (item.date) parts.push(item.date);
            if (item.city) parts.push(item.city);
            return parts.join(" | ");
          },
          escapeMarkup: function (markup) {
            return markup;
          },
        },
      })
      .on("select2:unselecting", function (e) {
        $(this).data("state", "unselected");
      })
      .on("select2:open", function (e) {
        if ($(this).data("state") === "unselected") {
          $(this).removeData("state");

          var self = $(this);
          self.select2("close");
        }
      });
    if ($(this).hasClass("select_2_multiple_js")) {
      $(this)
        .parent()
        .find(".select2-selection__rendered")
        .sortable({
          containment: "parent",
          update: function () {
            var renderedList = $(this); // This is the <ul> with .select2-selection__rendered
            var wrapper = renderedList.closest(".select2-container");
            var selectElement = wrapper.siblings("select");

            var new_options = "";

            renderedList.find("li").each(function () {
              var title = $(this).attr("title");

              // Find the option in the original <select> by comparing text content
              var option = selectElement.find("option").filter(function () {
                return $(this).text().trim() === title.trim();
              });

              if (option.length) {
                new_options += option.prop("outerHTML");
              }
            });

            selectElement.html(new_options);
            selectElement.find("option").prop("selected", true);
            selectElement.trigger("change.select2");
          },
        });
    }
  });
  $(document).on("select2:open", () => {
    document.querySelector(".select2-container--open .select2-search__field").focus();
  });
  if ($(".datepicker_js").length > 0) {
    function convertToMaterializeDateFormat(format) {
      return format
        .replace(/dd/, "dd")
        .replace(/d(?!d)/, "dd") // ensure single d becomes dd
        .replace(/mm/, "mm")
        .replace(/m(?!m)/, "mm") // ensure single m becomes mm
        .replace(/M/, "mmm") // M → short month name
        .replace(/yyyy/, "yyyy")
        .replace(/yy/, "yy")
        .replace(/Y/, "yyyy")
        .replace(/\./g, "/");
    }

    var datepicker_options = {
      format: convertToMaterializeDateFormat(window.userSettings?.dateFormat || "dd.mm.yyyy"),
      selectMonths: true,
      dismissable: false,
      autoClose: true,
      onClose: function () {
        var elem = $("#" + this.el.id);
        if (elem.hasClass("datepicker_mounted_js")) {
          elem.datepicker("destroy").removeClass("datepicker_mounted_js").removeClass("datepicker_selected_js");
        }
      },
    };

    $(".datepicker_js").on("click focus", function (e) {
      if ($(this).hasClass("datepicker_mounted_js")) {
        $(this).datepicker("close").datepicker("destroy").removeClass("datepicker_mounted_js");
      }
    });

    $(".datepicker_show_js").click(function (e) {
      e.preventDefault();
      var datetime_picker = $(this).closest(".datepicker_block_js").find(".datepicker_js");
      datetime_picker.addClass("datepicker_mounted_js").datepicker(datepicker_options).datepicker("open");
    });
  }
  if ($(".datetime_picker_js").length > 0) {
    var datetime_picker_options = {
      format: "dd.mm.yyyy",
      selectMonths: true,
      dismissable: false,
      autoClose: true,
      onSelect: function () {
        var elem = $("#" + this.el.id);

        elem.addClass("datetime_picker_selected_js");

        elem
          .timepicker({
            defaultTime: "now",
            autoClose: true,
            twelveHour: false,
            dismissable: false,
            onSelect: function (hr, min) {
              var elem = $("#" + this.el.id);
              elem.attr("selectedTime", (hr + ":" + min).toString());
            },
            onCloseEnd: function () {
              var elem = $("#" + this.el.id);
              elem.timepicker("destroy").removeClass("datetime_picker_mounted_js");
              elem.removeAttr("selectedDate");
              elem.removeAttr("selectedTime");
              elem.unbind("change");
              elem.off("change");
            },
          })
          .timepicker("open");

        elem.unbind("change");
        elem.off("change");
        elem.on("change", function () {
          if (elem.val().indexOf(":") > -1) {
            elem.attr("selectedTime", elem.val().toString());
            elem.val(elem.attr("selectedDate") + " " + elem.attr("selectedTime"));
            elem.removeAttr("selectedDate");
            elem.removeAttr("selectedTime");
            elem.unbind("click");
            elem.off("click");
            elem.unbind("change");
            elem.off("change");
          }
        });
        elem.attr("selectedDate", elem.val());
        elem.val(elem.val() + " 00:00");
        elem.attr("selectedTime", "00:00");
      },
      onClose: function () {
        var elem = $("#" + this.el.id);
        if (elem.hasClass("datetime_picker_selected_js")) {
          elem.datepicker("destroy").removeClass("datetime_picker_mounted_js").removeClass("datetime_picker_selected_js");
          elem.attr("selectedDate", elem.val());
          elem.val(elem.val() + " 00:00");
          elem.attr("selectedTime", "00:00");
        }
      },
    };

    $(".datetime_picker_js").on("click focus", function (e) {
      if ($(this).hasClass("datetime_picker_mounted_js")) {
        $(this).datepicker("close").datepicker("destroy").removeClass("datetime_picker_mounted_js");
      }
    });

    $(".datetime_picker_show_js").click(function (e) {
      e.preventDefault();
      var datetime_picker = $(this).closest(".datetime_picker_block_js").find(".datetime_picker_js");
      datetime_picker.addClass("datetime_picker_mounted_js").datepicker(datetime_picker_options).datepicker("open");
    });
  }
  if ($(".time_picker_js").length > 0) {
    const phpTimeFormat = window.userSettings?.timeFormat || "H:i";
    const isTwelveHour = phpTimeFormat.includes("h") || phpTimeFormat.includes("A"); // detects 12h format
    $(".time_picker_js").on("click focus", function (e) {
      if ($(this).hasClass("time_picker_mounted_js")) {
        $(this).timepicker("close").timepicker("destroy").removeClass("time_picker_mounted_js");
      }
    });

    $(".time_picker_show_js").click(function (e) {
      e.preventDefault();
      var time_picker = $(this).closest(".time_picker_block_js").find(".time_picker_js");
      time_picker.addClass("time_picker_mounted_js");

      var el = time_picker[0];

      // ✅ Get time format from global settings

      time_picker
        .timepicker({
          defaultTime: "now",
          autoClose: true,
          twelveHour: isTwelveHour,
          dismissable: false,
          onSelect: function (hr, min) {
            let selected;

            if (isTwelveHour) {
              const period = hr >= 12 ? "PM" : "AM";
              const hour = ((hr + 11) % 12) + 1;
              selected = `${hour}:${min.toString().padStart(2, "0")} ${period}`;
            } else {
              selected = `${hr.toString().padStart(2, "0")}:${min.toString().padStart(2, "0")}`;
            }

            $(el).val(selected);
            $(el).attr("selectedTime", selected);
          },
          onCloseEnd: function () {
            var $el = $(el);
            if ($el.hasClass("time_picker_mounted_js")) {
              try {
                $el.timepicker("destroy");
              } catch (e) {
                console.warn("Timepicker destroy failed:", e.message);
              }
              $el.removeClass("time_picker_mounted_js");
              $el.removeAttr("selectedTime");
              $el.off("change");
            }
          },
        })
        .timepicker("open");

      time_picker.off("change").on("change", function () {
        time_picker.attr("selectedTime", time_picker.val().toString());
      });
    });
  }

  $(".materialize_select_js").formSelect({});
  $(".modal").modal({});
  $(".langs_tabs_js").each(function () {
    $(this).tabs();
  });
  $("#item_form_tabs").tabs({
    onShow: function (e) {
      setTimeout(
        function (e) {
          if (
            $("#" + $(e).attr("id")).find(".langs_tabs_js") &&
            !$("#" + $(e).attr("id"))
              .find(".langs_tabs_js")
              .hasClass("updateTabIndicator_js")
          ) {
            $("#" + $(e).attr("id"))
              .find(".langs_tabs_js")
              .tabs("updateTabIndicator")
              .addClass("updateTabIndicator_js");
          }
        },
        300,
        e
      );
    },
  });

  $("#items_sortable").sortable({
    axis: "y",
    handle: ".item_sort_handle_js",
    items: "tr.item_sort_js",
    update: function () {
      var array = new Array();
      $("#items_sortable .item_sort_js").each(function (i, elem) {
        array[array.length] = $(this).attr("data-id");
      });
      $.ajax({
        url: admin_folder + "update_info/sort_order",
        data: { array: array, table: table, counter: table_counter, sort_type: sort_type },
        type: "POST",
        dataType: "json",
        success: function (data) {
          if (!data.status) {
            alert_("Sorting error");
          }
        },
        error: function () {
          alert_("No PHP script");
        },
      });
    },
  });

  function content_max_height() {
    var min_height = 0;
    var min_height_line = $(window).height() + "<br>";
    $("header, .list_page_filter, .card nav, .card .footer-wrapper, .dataTables_scrollHead").each(function () {
      min_height += $(this).outerHeight();
      min_height += parseInt($(this).css("margin-top"));
      min_height += parseInt($(this).css("margin-bottom"));
    });
    if ($(window).width() > 992) {
      $(".dataTables_scrollBody").css("max-height", $(window).height() - min_height - 40);
    } else {
      $(".dataTables_scrollBody").css("max-height", $(window).height() - min_height);
    }
  }

  $(window).resize(function () {
    content_max_height();
  });
  $(function () {
    content_max_height();
  });

  function items_filter() {
    var search = "";
    $(".items_filter_js").each(function () {
      var val = $(this).val();
      var name = $(this).attr("name");
      if (search == "") {
        search = "?" + name + "=" + val;
      } else {
        search = search + "&" + name + "=" + val;
      }
    });
    location.href = admin_folder + table + search;
  }
  $(".items_filter_js").change(function () {
    items_filter();
  });

  $('.form_create input[name="item[name]"]').keyup(function () {
    var item_name = $(this).val();
    $('.form_create input[name="item[alias]"]').val(translit(item_name));
    $(
      '.form_create input[name="item[h1]"].name_auto_js, .form_create input[name="item[title]"].name_auto_js, .form_create input[name="item[seo_title]"].name_auto_js, .form_create input[name="item[og_title].name_auto_js"]'
    ).each(function () {
      $(this).val(item_name);
    });
    M.updateTextFields();
  });

  $('.form_create input[name^="item_langs"][name$="[name]"]').keyup(function () {
    var field_lang = $(this).attr("name");
    field_lang = field_lang.replace("item_langs", "");
    field_lang = field_lang.replace("[name]", "");
    var item_name = $(this).val();
    $('.form_create input[name="item_langs' + field_lang + '[alias]"]').val(translit(item_name));
    $(
      '.form_create input[name="item_langs' +
        field_lang +
        '[h1]"].name_auto_js, .form_create input[name="item_langs' +
        field_lang +
        '[title]"].name_auto_js, .form_create input[name="item_langs' +
        field_lang +
        '[seo_title]"].name_auto_js, .form_create input[name="item_langs' +
        field_lang +
        '[og_title]"].name_auto_js'
    ).each(function () {
      $(this).val(item_name);
    });
    M.updateTextFields();
  });

  /*************** Required fields ***************/

  function fill_lang_fields_required() {
    var fill_lang_fields_required_search = false;
    if ($(".item_form_js").find("*[required]").length > 0) {
      $(".item_form_js")
        .find("*[required]")
        .each(function () {
          if ($(this).val() == "" && !fill_lang_fields_required_search) {
            fill_lang_fields_required_search = true;
            var content_block = $(this).closest(".content_tabs_item").attr("id");
            var lang_block = $(this).closest(".tabs_item").attr("id");
            var lang_tabs = $(this).closest(".tabs_items").prev(".langs_tabs_js").attr("id");
            $("#item_form_tabs").tabs("select", content_block);
            $(this).closest(".tabs_items").prev(".langs_tabs_js").tabs("select", lang_block);
            $(this).focus();
          }
        });
    }
    if (fill_lang_fields_required_search) {
      alert_("Fill required fields");
    }
  }
  $(".item_form_js .tabs_items input, .item_form_js .tabs_items select").keydown(function (e) {
    if (e.keyCode == 13) {
      fill_lang_fields_required();
    }
  });
  $('.item_form_js [type="submit"]').click(function (e) {
    // console.log("submitting");
    fill_lang_fields_required();
  });
  $(".item_form_js").submit(function (e) {
    // console.log("submitting");

    fill_lang_fields_required();
    page_not_saved = false;
  });
  $(".item_form_submit_js").click(function (e) {
    // console.log("submitting");
    $('.item_form_js [type="submit"]').click();
  });

  $(document).on("submit", ".item_form_js", function (e) {
    // e.preventDefault();
    // console.log("submitting");
  });
  /*************** Required fields - END ***************/
});

// validate date time
document.querySelectorAll(".datepicker_js").forEach((input) => {
  input.addEventListener("blur", function () {
    const value = this.value.trim();
    if (!value) return;

    if (!isValidDate(value)) {
      this.classList.add("is-invalid");

      if (!this.dataset.alertShown) {
        alert(
          `Please enter a valid date in the format: "${window.userSettings.dateFormat}" (you must include 0 infront, so not 1 but 01) or click on the date icon to the left`
        );
        this.dataset.alertShown = "true";
      }
    } else {
      this.classList.remove("is-invalid");
      delete this.dataset.alertShown;
    }
  });
});

function isValidDate(input) {
  const suffixes = ["st", "nd", "rd", "th"];
  const cleanedInput = input.replace(new RegExp(`(\\d{1,2})(${suffixes.join("|")})`, "gi"), "$1").trim();

  const formats = [
    {
      // d-m-Y
      regex: /^\d{2}-\d{2}-\d{4}$/,
      parser: (val) => {
        const [d, m, y] = val.split("-").map(Number);
        return new Date(y, m - 1, d);
      },
    },
    {
      // d m Y (space separated)
      regex: /^\d{2} \d{2} \d{4}$/,
      parser: (val) => {
        const [d, m, y] = val.split(" ").map(Number);
        return new Date(y, m - 1, d);
      },
    },
    {
      // m/d/Y
      regex: /^\d{2}\/\d{2}\/\d{4}$/,
      parser: (val) => {
        const [m, d, y] = val.split("/").map(Number);
        return new Date(y, m - 1, d);
      },
    },
    {
      // m d Y (space separated)
      regex: /^\d{2} \d{2} \d{4}$/,
      parser: (val) => {
        const [m, d, y] = val.split(" ").map(Number);
        return new Date(y, m - 1, d);
      },
    },
    {
      // Y-m-d (ISO)
      regex: /^\d{4}-\d{2}-\d{2}$/,
      parser: (val) => new Date(val),
    },
    // Optional: Add more formats if needed
  ];

  for (const fmt of formats) {
    if (fmt.regex.test(cleanedInput)) {
      const date = fmt.parser(cleanedInput);
      if (!isNaN(date.getTime())) return true;
    }
  }

  return false;
}

document.querySelectorAll(".time_picker_js").forEach((input) => {
  input.addEventListener("blur", function () {
    console.log("validating time");
    const value = this.value.trim();
    if (!value) return;

    if (!isValidTime(value)) {
      this.classList.add("is-invalid");

      if (!this.dataset.alertShown) {
        alert(`Please enter a valid time in the format: "${window.userSettings.timeFormat}"  or click on the time icon to the left`);
        this.dataset.alertShown = "true";
      }
    } else {
      this.classList.remove("is-invalid");
      delete this.dataset.alertShown;
    }
  });
});

function getTimeRegexFromFormat(format) {
  const formatRegexMap = {
    "h:i A": /^([0][1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)$/i,
    "g:i A": /^([1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)$/i,
    "H:i": /^([01]?[0-9]|2[0-3]):[0-5][0-9]$/,
    "G:i": /^([0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/,
    "h:i:s A": /^([0][1-9]|1[0-2]):[0-5][0-9]:[0-5][0-9]\s?(AM|PM)$/i,
    "g:i:s A": /^([1-9]|1[0-2]):[0-5][0-9]:[0-5][0-9]\s?(AM|PM)$/i,
    "g:i a": /^([1-9]|1[0-2]):[0-5][0-9]\s?(am|pm)$/,
  };

  return formatRegexMap[format] || null;
}

function isValidTime(input) {
  input = input.trim().toLowerCase();

  const formats = [
    /^([0]?[1-9]|1[0-2]):[0-5][0-9]\s?(am|pm)$/, // 12h
    /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/, // 24h
  ];

  return formats.some((regex) => regex.test(input));
}
// validate date time end

/*************** Content field ***************/

function input_tabs_sort(el) {
  var sort_counter = 1;
  el.find(".item_sort_js .item_sort_field_js").each(function (i, elem) {
    $(this).val(sort_counter++);
  });
}
var input_editors = {};
var input_content_textareas = 1;
var input_content_photos = parseInt($(".input-content-item-js .images_choice_block_js").length);
$(".input-content-textarea-js").each(function () {
  input_content_textareas++;
  var textarea_id = "input-content-textarea-" + input_content_textareas;
  $(this).attr("id", textarea_id);
  input_editors[input_content_textareas] = CKEDITOR.replace(textarea_id, {
    toolbar: "General",
    on: {
      change: function (e) {
        page_edited();
      },
    },
  });
  CKFinder.setupCKEditor(input_editors[input_content_textareas]);
});
$(".input-content-tabs-js")
  .not(".content-tabs-content-wrapper .input-content-tabs-js")
  .on("click", ".item_sort_js .item_sort_inner_js", function (e) {
    console.log('$(".input-content-tabs-js").on("click", ".item_sort_js .item_sort_inner_js", function (e) {');
    if (!$(this).closest(".item_sort_js").hasClass("active")) {
      $(this).closest(".input-content-tabs-js").find(".item_sort_js.active").removeClass("active");
      $(this).closest(".input-content-wrapper-js").find(".input-content-item-js").slideUp(200);
      $(this).closest(".item_sort_js").addClass("active");
      $(this)
        .closest(".input-content-wrapper-js")
        .find('.input-content-item-js[data-block-id="' + $(this).closest(".item_sort_js").attr("data-block-id") + '"]')
        .slideDown(200);
    }
  });
$(".content-tabs-content-wrapper .input-content-tabs-js").on("click", ".input-content-tab", function (e) {
  console.log("clicked on the list after render");
  e.preventDefault();
  var parentTabContent = $(this).closest(".content-tab-content-item-js");
  var contentWrapper = parentTabContent.find(".input-content-items-js-2");
  var blockId = $(this).attr("data-block-id");

  // Switch active tab
  $(this).siblings().removeClass("active");
  $(this).addClass("active");

  // Switch content visibility
  contentWrapper.find(".input-content-item-js").removeClass("is-active").hide();
  contentWrapper
    .find('.input-content-item-js[data-block-id="' + blockId + '"]')
    .addClass("is-active")
    .show();
});
// Delegate off the document so dynamically‐added tabs are covered
$('ul.input-content-tabs-js[id^="input_content_"][id$="_tabs"]').on("click", ".input-content-tabs-delete-js", function (e) {
  console.log("deleting top level content");
  e.preventDefault();
  if (window.confirm("Delete?")) {
    var block = $(this).closest(".item_sort_js");
    var active = $(this).closest(".item_sort_js").hasClass("active");
    var block_id = $(this).closest(".item_sort_js").attr("data-block-id");
    var wrapper_name = $(this).closest(".input-content-wrapper-js").attr("data-field-name");
    console.log(block_id, "block id");
    console.log(
      $(this)
        .closest(".input-content-wrapper-js")
        .find('.input-content-item-js[data-block-id="' + block_id + '"]')
    );
    $(this)
      .closest(".input-content-wrapper-js")
      .find('.input-content-item-js[data-block-id="' + block_id + '"]')
      .hide(200, function () {
        $(this).remove();
      });
    block.hide(200, function () {
      $(this).remove();
    });
    input_tabs_sort($(this).closest(".input-content-wrapper-js").find(".input-content-tabs-js"));
    if (active) {
      setTimeout(
        function (wrapper_name) {
          $('.input-content-wrapper-js[data-field-name="' + wrapper_name + '"]')
            .find(".input-content-tabs-js .item_sort_js:first-child .item_sort_inner_js")
            .click();
        },
        100,
        wrapper_name
      );
    }
    page_edited();
  }
});

$(".input-content-tabs-js").each(function () {
  $(this).sortable({
    handle: ".item_sort_handle_js",
    items: "li.item_sort_js",
    update: function () {
      input_tabs_sort($(this));
    },
  });
});

function makeUID() {
  return "uid-" + Math.random().toString(36).substr(2, 9);
}

$(".input-content-add-js")
  .not(".content-tabs-content-wrapper .input-content-add-js")
  .click(function (e) {
    e.preventDefault();
    var type = $(this).attr("data-type");
    console.log("clicked on button with a type: ", type);
    var type_icon = $(this).attr("data-icon");
    var field_name = $(this).closest(".input-content-wrapper-js").attr("data-field-name");
    var field_counter = parseInt($(this).closest(".input-content-wrapper-js").attr("data-field-counter"));
    var field_content = false;
    var field_textarea = false;
    var field_images = false;

    if (type == "text") {
      input_content_textareas++;
      field_counter++;
      field_textarea = true;
      var textarea_id = "input-content-textarea-" + input_content_textareas;
      var field_content =
        `<div class="input-content-item input-content-item-js" data-block-id="` +
        field_counter +
        `">
								<div class="input-field-editor">
									<textarea id="` +
        textarea_id +
        `" class="input-content-textarea-js" name="` +
        field_name +
        `[` +
        field_counter +
        `][text]"></textarea>
								</div>
								
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-class-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][class]">
									<label for="` +
        field_id +
        `-class-` +
        field_counter +
        `">Class css</label>
								</div>
							</div>`;
    } else if (type == "images") {
      input_content_photos++;
      field_counter++;
      field_images = true;
      var photos_id = "input-content-photos-" + input_content_photos;
      var field_content =
        `<div class="input-content-item input-content-item-js" data-block-id="` +
        field_counter +
        `">
								<div class="upload_images_wrapper">
									<div class="upload_images_items upload_images_items_js upload_images_items_not_js images_choice_block_js" id="` +
        photos_id +
        `" data-name="` +
        field_name +
        `[` +
        field_counter +
        `]" data-checkbox="3D" data-name-video-link="1" data-name-video="1">
										<div class="upload_images_item upload_images_item_no_sort_js">
											<a href="#" data-target="input_choice_modal" class="upload_images_block modal-trigger images_choice_link_js" data-images="1">
												<div class="upload_image_info">
													<i class="material-icons">collections</i>
												</div>
												<i class="upload_loading"></i>
											</a>
											<div class="upload_images_item_bottom">
												<div class="upload_images_item_align">
													<label>
														<input type="radio" name="` +
        field_name +
        `[` +
        field_counter +
        `][scheme]" value="" checked>
														<i class="material-icons">photo_library</i>
													</label>
													<label>
														<input type="radio" name="` +
        field_name +
        `[` +
        field_counter +
        `][scheme]" value="gallery">
														<i class="material-icons">dashboard</i>
													</label>
												</div>
												<a href="#" class="btn btn-simple btn-block images_choice_link_video_add_js">Add Source</a>
											</div>
										</div>
									</div>
								</div>
								
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-class-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][class]">
									<label for="` +
        field_id +
        `-class-` +
        field_counter +
        `">Class css</label>
								</div>
							</div>`;
    } else if (type == "chess") {
      input_content_textareas++;
      input_content_photos++;
      field_counter++;
      field_textarea = true;
      field_images = true;
      var textarea_id = "input-content-textarea-" + input_content_textareas;
      var photos_id = "input-content-photos-" + input_content_photos;
      var field_content =
        `<div class="input-content-item input-content-item-js" data-block-id="` +
        field_counter +
        `">
								<div class="input-field-editor">
									<textarea id="` +
        textarea_id +
        `" class="input-content-textarea-js" name="` +
        field_name +
        `[` +
        field_counter +
        `][text]"></textarea>
								</div>
								<div class="upload_images_wrapper">
									<div class="upload_images_items upload_images_items_js upload_images_items_not_js images_choice_block_js" id="` +
        photos_id +
        `" data-name="` +
        field_name +
        `[` +
        field_counter +
        `]" data-checkbox="3D" data-name-video-link="1" data-name-video="1">
										<div class="upload_images_item upload_images_item_no_sort_js">
											<a href="#" data-target="input_choice_modal" class="upload_images_block modal-trigger images_choice_link_js" data-images="1">
												<div class="upload_image_info">
													<i class="material-icons">collections</i>
												</div>
												<i class="upload_loading"></i>
											</a>
											<div class="upload_images_item_bottom">
												<div class="upload_images_item_align">
													<label>
														<input type="radio" name="` +
        field_name +
        `[` +
        field_counter +
        `][align]" value="" checked>
														<i class="material-icons">format_align_center</i>
													</label>
													<label>
														<input type="radio" name="` +
        field_name +
        `[` +
        field_counter +
        `][align]" value="left">
														<i class="material-icons">format_align_left</i>
													</label>
													<label>
														<input type="radio" name="` +
        field_name +
        `[` +
        field_counter +
        `][align]" value="right">
														<i class="material-icons">format_align_right</i>
													</label>
												</div>
												<a href="#" class="btn btn-simple btn-block images_choice_link_video_add_js">Add Source</a>
											</div>
										</div>
									</div>
								</div>
								
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-class-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][class]">
									<label for="` +
        field_id +
        `-class-` +
        field_counter +
        `">Class css</label>
								</div>
							</div>`;
    } else if (type == "event") {
      var field_id = $(this).closest(".input-content-wrapper-js").attr("id");
      input_content_textareas++;
      field_counter++;
      field_textarea = true;
      var textarea_id = "input-content-textarea-" + input_content_textareas;
      var field_content =
        `<div class="input-content-item input-content-item-js" data-block-id="` +
        field_counter +
        `">
								<div class="input-field-checkbox">
									<label>
										<input type="checkbox" name="` +
        field_name +
        `[` +
        field_counter +
        `][intermission]" class="filled-in">
										<span></span>
										After intermission
									</label>
								</div>
								<div class="input-field form_input_item_js">
									<select class="js-data-example-ajax select_2_simple select_2_js" name="` +
        field_name +
        `[` +
        field_counter +
        `][compositions_id]" id="` +
        field_id +
        `-events-compositions-` +
        field_counter +
        `" data-table="compositions" data-empty="1"></select>
									<label for="` +
        field_id +
        `-events-compositions-` +
        field_counter +
        `">Composition</label>
									` +
        compositions_add_line +
        `
								</div>
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-events-title-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][title]">
									<label for="` +
        field_id +
        `-events-title-` +
        field_counter +
        `">Title</label>
								</div>
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-events-subtitle-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][subtitle]">
									<label for="` +
        field_id +
        `-events-subtitle-` +
        field_counter +
        `">SubTitle</label>
								</div>
                
								<div class="input-field form_input_item_js">
									<select class="js-data-example-ajax select_2_simple select_2_js select_2_multiple_js" name="` +
        field_name +
        `[` +
        field_counter +
        `][persons][]" id="` +
        field_id +
        `-events-persons-` +
        field_counter +
        `" data-table="persons" data-empty="1" multiple></select>
									<label for="` +
        field_id +
        `-events-persons-` +
        field_counter +
        `">Persons</label>
								</div>



                <div class="input-field form_input_item_js">
  <select class="js-data-example-ajax select_2_simple select_2_js select_2_multiple_js" 
          name="` +
        field_name +
        `[` +
        field_counter +
        `][events][]" 
          id="` +
        field_id +
        `-events-selector-` +
        field_counter +
        `" 
          data-table="events" data-empty="1" multiple></select>
  <label for="` +
        field_id +
        `-events-selector-` +
        field_counter +
        `">Related events</label>
</div>

								<div class="input-field-editor">
									<textarea id="` +
        textarea_id +
        `" class="input-content-textarea-js" name="` +
        field_name +
        `[` +
        field_counter +
        `][text]"></textarea>
								</div>
								
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-class-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][class]">
									<label for="` +
        field_id +
        `-class-` +
        field_counter +
        `">Class css</label>
								</div>
							</div>`;
    } else if (type == "newests") {
      var field_id = $(this).closest(".input-content-wrapper-js").attr("id");
      field_counter++;
      var field_content =
        `<div class="input-content-item input-content-item-js" data-block-id="` +
        field_counter +
        `">
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-newests-title-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][title]">
									<label for="` +
        field_id +
        `-newests-title-` +
        field_counter +
        `">Title</label>
								</div>
								<div class="input-field form_input_item_js">
									<select class="autocomplete materialize_select_js newests_area_js" name="` +
        field_name +
        `[` +
        field_counter +
        `][area]" id="` +
        field_id +
        `-newests-area-` +
        field_counter +
        `">
										<option></option>
										` +
        newests_areas_line +
        `
									</select>
									<label for="` +
        field_id +
        `-newests-area-` +
        field_counter +
        `">Area</label>
								</div>
								<div class="input-field form_input_item_js newests_type_js newests_news_type_js" style="display:none;">
									<select class="autocomplete materialize_select_js" name="` +
        field_name +
        `[` +
        field_counter +
        `][news_type]" id="` +
        field_id +
        `-newests-news-type-` +
        field_counter +
        `">
										<option></option>
										` +
        news_types_line +
        `
									</select>
									<label for="` +
        field_id +
        `-newests-news-type-` +
        field_counter +
        `">News (type)</label>
								</div>
								<div class="input-field form_input_item_js newests_type_js newests_events_type_js" style="display:none;">
									<select class="autocomplete materialize_select_js" name="` +
        field_name +
        `[` +
        field_counter +
        `][events_type]" id="` +
        field_id +
        `-newests-events-type-` +
        field_counter +
        `">
										<option></option>
										` +
        events_types_line +
        `
									</select>
									<label for="` +
        field_id +
        `-newests-events-type-` +
        field_counter +
        `">Events</label>
								</div>
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-newests-number-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][number]">
									<label for="` +
        field_id +
        `-newests-number-` +
        field_counter +
        `">Number (1-12, default: 6)</label>
								</div>
								
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-class-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][class]">
									<label for="` +
        field_id +
        `-class-` +
        field_counter +
        `">Class css</label>
								</div>
							</div>`;
    } else if (type == "cards") {
      var field_id = $(this).closest(".input-content-wrapper-js").attr("id");
      field_counter++;
      var field_content =
        `<div class="input-content-item input-content-item-js content-cards-items-wrapper-js" data-block-id="` +
        field_counter +
        `">
								<div class="content-cards-items-wrapper-js">
									<div class="input-field form_input_item_js">
										<input type="text" id="` +
        field_id +
        `-cards-title-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][title]">
										<label for="` +
        field_id +
        `-cards-title-` +
        field_counter +
        `">Title</label>
									</div>
									<div class="input-content-cards-items content-cards-items-js" data-counter="0"></div>
									<a href="#" class="btn btn-simple btn-small content-cards-items-add-js" data-name="` +
        field_name +
        `[` +
        field_counter +
        `]" data-field-counter="` +
        field_counter +
        `">
										<i class="material-icons">add</i> <span>Add Card</span> <i class="material-icons">rectangle</i>
									</a>
								</div>
								
								<div class="input-field form_input_item_js">
									<input type="text" id="` +
        field_id +
        `-class-` +
        field_counter +
        `" class="autocomplete" name="` +
        field_name +
        `[` +
        field_counter +
        `][class]">
									<label for="` +
        field_id +
        `-class-` +
        field_counter +
        `">Class css</label>
								</div>
							</div>`;
    } else if (type == "repertoire") {
      var field_id = $(this).closest(".input-content-wrapper-js").attr("id");
      input_content_textareas++;
      field_counter++;
      field_textarea = true;
      var textarea_id = "input-content-textarea-" + input_content_textareas;

      field_content = `
    <div class="input-content-item input-content-item-js" data-block-id="${field_counter}">
      <div class="input-field form_input_item_js">
        <input type="text" id="${field_id}-repertoire-title-${field_counter}" class="autocomplete" name="${field_name}[${field_counter}][title]">
        <label for="${field_id}-repertoire-title-${field_counter}">Title</label>
      </div>
      <div class="input-field-editor">
        <textarea id="${textarea_id}" class="input-content-textarea-js" name="${field_name}[${field_counter}][text]"></textarea>
      </div>
      <div class="input-field form_input_item_js">
        <input type="text" id="${field_id}-class-${field_counter}" class="autocomplete" name="${field_name}[${field_counter}][class]">
        <label for="${field_id}-class-${field_counter}">Class css</label>
      </div>
    </div>
  `;
    } else if (type == "tabs") {
      var field_id = $(this).closest(".input-content-wrapper-js").attr("id");
      field_counter++;
      var firstTabUID = makeUID();

      var groupName = field_name + "[" + field_counter + "][display]";
      var idTabs = field_id + "-display-tabs-" + field_counter;
      var idAccord = field_id + "-display-accordion-" + field_counter;

      var field_content = `
    <div class="input-content-item input-content-item-js content-tabs-items-wrapper-js"
         data-block-id="${field_counter}">

      <div class="input-field form_input_item_js">
        <input type="text"
               id="${field_id}-tabs-title-${field_counter}"
               class="autocomplete"
               name="${field_name}[${field_counter}][title]">
        <label for="${field_id}-tabs-title-${field_counter}">Block Title (optional)</label>
      </div>

      <div class="inc__input-radio">
        <div class="inc__input-radio__input-group">
          <input type="radio" id="${idTabs}" name="${groupName}" value="tabs" checked>
          <label for="${idTabs}">Tabs</label>
        </div>
        <div class="inc__input-radio__input-group">
          <input type="radio" id="${idAccord}" name="${groupName}" value="accordion">
          <label for="${idAccord}">Accordion</label>
        </div>
      </div>

      <!-- Tabs navigation -->
      <ul class="content-tabs-nav content-tabs-nav-js" data-counter="1">
        <li class="content-tab-nav-item is-active"
            data-tab-id="1"
            data-unique="${firstTabUID}">
          Tab 1
          <!-- hidden so PHP gets saved value -->
          <input type="hidden"
                 name="${field_name}[${field_counter}][tabs][1][unique]"
                 value="${firstTabUID}">
          <a href="#" class="inner-tab-delete inner-tab-delete-js">
            <i class="material-icons">clear</i>
          </a>
        </li>
        <li class="content-tab-nav-item content-tab-add-js">+</li>
      </ul>

      <!-- Tab content areas -->
      <div class="content-tabs-content-wrapper content-tabs-content-wrapper-js">
        <div class="content-tab-content-item content-tab-content-item-js is-active"
             data-tab-id="1"
             data-unique="${firstTabUID}"
             data-tab-field-name="${field_name}[${field_counter}][tabs][1][blocks]"
             data-tab-field-counter="0">
          
          <!-- hidden so PHP gets saved value -->
          <input type="hidden"
                 name="${field_name}[${field_counter}][tabs][1][unique]"
                 value="${firstTabUID}">

          <!-- Tab name field -->
          <div class="input-field form_input_item_js">
            <input type="text"
                   id="${field_id}-tabs-tab-name-${field_counter}-1"
                   class="autocomplete"
                   name="${field_name}[${field_counter}][tabs][1][name]">
            <label for="${field_id}-tabs-tab-name-${field_counter}-1">Tab Name</label>
          </div>

          <!-- Local toolbar for adding blocks -->
          <div class="input-content-add-links input-content-add-links-js">
            <a href="#" class="input-content-add input-content-add-js" data-type="text"  data-icon="short_text">
              <i class="material-icons">short_text</i>
            </a>
            <a href="#" class="input-content-add input-content-add-js" data-type="images" data-icon="collections">
              <i class="material-icons">collections</i>
            </a>
            <a href="#" class="input-content-add input-content-add-js" data-type="chess"  data-icon="view_module">
              <i class="material-icons">view_module</i>
            </a>
            <a href="#" class="input-content-add input-content-add-js" data-type="event"  data-icon="event">
              <i class="material-icons">event</i>
            </a>
   <a href="#" class="input-content-add input-content-add-js" data-type="newests"  data-icon="category">
            <i class="material-icons">category</i>
          </a>
   <a href="#" class="input-content-add input-content-add-js" data-type="cards"  data-icon="rectangle">
            <i class="material-icons">rectangle</i>
          </a>
          </div>

          <!-- Content blocks inside this tab -->
          <div class="input-content-items input-content-items-js-2"></div>
        </div>
      </div>

      <div class="input-field form_input_item_js">
        <input type="text"
               id="${field_id}-class-${field_counter}"
               class="autocomplete"
               name="${field_name}[${field_counter}][class]">
        <label for="${field_id}-class-${field_counter}">Class css</label>
      </div>
    </div>`;
    }

    if (field_content) {
      $(this).closest(".input-content-wrapper-js").attr("data-field-counter", field_counter);
      var tab =
        `<li class="input-content-tab item_sort_js" data-block-id="` +
        field_counter +
        `">
						<div class="item_sort_inner item_sort_inner_js">
							<i class="material-icons item_sort_handle item_sort_handle_js">drag_indicator</i>
							<i class="material-icons">` +
        type_icon +
        `</i>
							<input type="text" name="` +
        field_name +
        `[` +
        field_counter +
        `][name]" value="">
							<input type="hidden" name="` +
        field_name +
        `[` +
        field_counter +
        `][type]" value="` +
        type +
        `">
							<input type="hidden" name="` +
        field_name +
        `[` +
        field_counter +
        `][sort_order]" class="item_sort_field_js" value="">
						</div>
						<a href="#" class="input-content-tabs-delete input-content-tabs-delete-js"><i class="material-icons">clear</i></a>
					</li>`;

      $(this).closest(".input-content-wrapper-js").find(".input-content-tabs-js").not(".content-tabs-items-wrapper-js .input-content-tabs-js").append(tab);
      $(this).closest(".input-content-wrapper-js").find(".input-content-items-js").append(field_content);
      $(this).closest(".input-content-wrapper-js").find(".input-content-tabs-js .item_sort_js:last-child .item_sort_inner_js").click();

      if (type == "newests") {
        $(this).closest(".input-content-wrapper-js").find(".input-content-items-js .input-content-item-js .materialize_select_js").formSelect({});
      }

      if (field_textarea) {
        input_editors[input_content_textareas] = CKEDITOR.replace(textarea_id, {
          toolbar: "General",
          on: {
            change: function (e) {
              page_edited();
            },
          },
        });
        CKFinder.setupCKEditor(input_editors[input_content_textareas]);
        console.log("ckeditor is setup");
      }

      if (type == "event") {
        $(function () {
          $(".input-content-items-js")
            .find(".select_2_js")
            .each(function () {
              $(this).select2({
                ajax: {
                  dataType: "json",
                  type: "POST",
                  quietMillis: 50,
                  url: admin_folder + "update_info/search_select2",
                  data: function (data) {
                    return {
                      empty: $(this).attr("data-empty"),
                      table: $(this).attr("data-table"),
                      name: $(this).attr("name"),
                      query: data.term,
                    };
                  },
                  results: function (data) {
                    alert_(error);
                    return {
                      results: $.map(data, function (item) {
                        return {
                          text: item.completeName,
                          slug: item.slug,
                          id: item.id,
                        };
                      }),
                    };
                  },
                },
              });
              if ($(this).hasClass("select_2_multiple_js")) {
                $(this)
                  .parent()
                  .find(".select2-selection__rendered")
                  .sortable({
                    containment: "parent",
                    update: function () {
                      console.log("updated in type events");
                      var new_options = "";
                      $(this)
                        .find("li")
                        .each(function () {
                          new_options += $(this)
                            .closest(".form_input_item_js")
                            .find("select option:contains('" + $(this).attr("title") + "')")
                            .prop("outerHTML");
                        });
                      $(this).closest(".form_input_item_js").find("select").html(new_options);
                      $(this).closest(".form_input_item_js").find("select").find("option").attr("selected", "selected");
                      $(this).closest(".form_input_item_js").find("select").trigger("change.select2");
                    },
                  });
              }
            });
        });
      }
      if (field_images) {
        $(this)
          .closest(".input-content-wrapper-js")
          .find(".upload_images_items_not_js")
          .each(function () {
            $(this).sortable({ handle: ".upload_images_item_handle_js", cancel: ".upload_images_item_no_sort_js", cursor: "move" });
            $(this).removeClass("upload_images_items_not_js");
          });
      }
      input_tabs_sort($(this).closest(".input-content-wrapper-js").find(".input-content-tabs-js"));
      page_edited();
    } else {
      alert_("Type of content is not defined");
    }
  });

function generate_field_content(type, field_name, field_counter, field_id) {
  var field_content = false;
  var textarea_id = "";
  var photos_id = "";

  if (type == "text") {
    input_content_textareas++;
    textarea_id = "input-content-textarea-" + input_content_textareas;
    field_content = `
      <div class="input-content-item input-content-item-js" data-block-id="tabs-${field_counter}">
        <div class="input-field-editor">
          <textarea id="${textarea_id}" class="input-content-textarea-js" name="${field_name}[${field_counter}][text]"></textarea>
        </div>
        <div class="input-field form_input_item_js">
          <input type="text" id="${field_id}-class-${field_counter}" class="autocomplete" name="${field_name}[${field_counter}][class]">
          <label for="${field_id}-class-${field_counter}">Class css</label>
        </div>
      </div>`;
  } else if (type == "images") {
    input_content_photos++;
    photos_id = "input-content-photos-" + input_content_photos;
    field_content = `
      <div class="input-content-item input-content-item-js" data-block-id="tabs-${field_counter}">
        <div class="upload_images_wrapper">
          <div class="upload_images_items upload_images_items_js upload_images_items_not_js images_choice_block_js" id="${photos_id}" data-name="${field_name}[${field_counter}]" data-checkbox="3D" data-name-video-link="1" data-name-video="1">
            <div class="upload_images_item upload_images_item_no_sort_js">
              <a href="#" data-target="input_choice_modal" class="upload_images_block modal-trigger images_choice_link_js" data-images="1">
                <div class="upload_image_info"><i class="material-icons">collections</i></div>
                <i class="upload_loading"></i>
              </a>
              <div class="upload_images_item_bottom">
                <div class="upload_images_item_align">
                  <label><input type="radio" name="${field_name}[${field_counter}][scheme]" value="" checked><i class="material-icons">photo_library</i></label>
                  <label><input type="radio" name="${field_name}[${field_counter}][scheme]" value="gallery"><i class="material-icons">dashboard</i></label>
                </div>
                <a href="#" class="btn btn-simple btn-block images_choice_link_video_add_js">Add Source</a>
              </div>
            </div>
          </div>
        </div>
        <div class="input-field form_input_item_js">
          <input type="text" id="${field_id}-class-${field_counter}" class="autocomplete" name="${field_name}[${field_counter}][class]">
          <label for="${field_id}-class-${field_counter}">Class css</label>
        </div>
      </div>`;
  } else if (type == "chess") {
    input_content_textareas++;
    input_content_photos++;
    textarea_id = "input-content-textarea-" + input_content_textareas;
    photos_id = "input-content-photos-" + input_content_photos;
    field_content = `
      <div class="input-content-item input-content-item-js" data-block-id="tabs-${field_counter}">
        <div class="input-field-editor">
          <textarea id="${textarea_id}" class="input-content-textarea-js" name="${field_name}[${field_counter}][text]"></textarea>
        </div>
        <div class="upload_images_wrapper">
          <div class="upload_images_items upload_images_items_js upload_images_items_not_js images_choice_block_js" id="${photos_id}" data-name="${field_name}[${field_counter}]" data-checkbox="3D" data-name-video-link="1" data-name-video="1">
            <div class="upload_images_item upload_images_item_no_sort_js">
              <a href="#" data-target="input_choice_modal" class="upload_images_block modal-trigger images_choice_link_js" data-images="1">
                <div class="upload_image_info"><i class="material-icons">collections</i></div>
                <i class="upload_loading"></i>
              </a>
              <div class="upload_images_item_bottom">
                <div class="upload_images_item_align">
                  <label><input type="radio" name="${field_name}[${field_counter}][align]" value="" checked><i class="material-icons">format_align_center</i></label>
                  <label><input type="radio" name="${field_name}[${field_counter}][align]" value="left"><i class="material-icons">format_align_left</i></label>
                  <label><input type="radio" name="${field_name}[${field_counter}][align]" value="right"><i class="material-icons">format_align_right</i></label>
                </div>
                <a href="#" class="btn btn-simple btn-block images_choice_link_video_add_js">Add Source</a>
              </div>
            </div>
          </div>
        </div>
        <div class="input-field form_input_item_js">
          <input type="text" id="${field_id}-class-${field_counter}" class="autocomplete" name="${field_name}[${field_counter}][class]">
          <label for="${field_id}-class-${field_counter}">Class css</label>
        </div>
      </div>`;
  } else if (type == "event") {
    textareaId = "input-content-textarea-" + ++input_content_textareas;
    field_content = `
        <div class="input-content-item input-content-item-js" data-block-id="tabs-${field_counter}">
          <div class="input-field-checkbox">
            <label>
              <input type="checkbox"
                     name="${field_name}[${field_counter}][intermission]"
                     class="filled-in">
              <span></span>After intermission
            </label>
          </div>
          <div class="input-field form_input_item_js">
            <select class="js-data-example-ajax select_2_simple select_2_js"
                    name="${field_name}[${field_counter}][compositions_id]"
                    id="${field_id}-events-compositions-${field_counter}"
                    data-table="compositions" data-empty="1"></select>
            <label for="${field_id}-events-compositions-${field_counter}">Composition</label>
            ${compositions_add_line}
          </div>
          <div class="input-field form_input_item_js">
            <input type="text" id="${field_id}-events-title-${field_counter}"
                   class="autocomplete"
                   name="${field_name}[${field_counter}][title]">
            <label for="${field_id}-events-title-${field_counter}">Title</label>
          </div>
          <div class="input-field form_input_item_js">
            <input type="text" id="${field_id}-events-subtitle-${field_counter}"
                   class="autocomplete"
                   name="${field_name}[${field_counter}][subtitle]">
            <label for="${field_id}-events-subtitle-${field_counter}">SubTitle</label>
          </div>
          <div class="input-field form_input_item_js">
            <select class="js-data-example-ajax select_2_simple select_2_js select_2_multiple_js"
                    name="${field_name}[${field_counter}][persons][]"
                    id="${field_id}-events-persons-${field_counter}"
                    data-table="persons" data-empty="1" multiple></select>
            <label for="${field_id}-events-persons-${field_counter}">Persons</label>
          </div>
          <div class="input-field form_input_item_js">
            <select class="js-data-example-ajax select_2_simple select_2_js select_2_multiple_js"
                    name="${field_name}[${field_counter}][events][]"
                    id="${field_id}-events-selector-${field_counter}"
                    data-table="events" data-empty="1" multiple></select>
            <label for="${field_id}-events-selector-${field_counter}">Related events</label>
          </div>
          <div class="input-field-editor">
            <textarea id="${textareaId}" class="input-content-textarea-js"
              name="${field_name}[${field_counter}][text]"></textarea>
          </div>
          <div class="input-field form_input_item_js">
            <input type="text" id="${field_id}-class-${field_counter}"
                   class="autocomplete" name="${field_name}[${field_counter}][class]">
            <label for="${field_id}-class-${field_counter}">Class css</label>
          </div>
        </div>`;
  } else if (type == "newests") {
    // bump your block counter
    // field_counter++;

    // grab our wrapper’s ID so we can prefix all our inputs
    var field_id = $(this).closest(".input-content-wrapper-js").attr("id");

    // and this is the <select> list of areas you built earlier
    // e.g. "<option value='world'>World</option>…"
    // same for news_types_line, events_types_line
    // they must be in scope here
    var field_content = `
    <div class="input-content-item input-content-item-js" data-block-id="tabs-${field_counter}">
      <div class="input-field form_input_item_js">
        <input type="text"
               id="${field_id}-newests-title-${field_counter}"
               class="autocomplete"
               name="${field_name}[${field_counter}][title]">
        <label for="${field_id}-newests-title-${field_counter}">Title</label>
      </div>

      <div class="input-field form_input_item_js">
        <select class="autocomplete materialize_select_js newests_area_js"
                name="${field_name}[${field_counter}][area]"
                id="${field_id}-newests-area-${field_counter}">
          <option></option>
          ${newests_areas_line}
        </select>
        <label for="${field_id}-newests-area-${field_counter}">Area</label>
      </div>

      <div class="input-field form_input_item_js newests_type_js newests_news_type_js" style="display:none;">
        <select class="autocomplete materialize_select_js"
                name="${field_name}[${field_counter}][news_type]"
                id="${field_id}-newests-news-type-${field_counter}">
          <option></option>
          ${news_types_line}
        </select>
        <label for="${field_id}-newests-news-type-${field_counter}">News (type)</label>
      </div>

      <div class="input-field form_input_item_js newests_type_js newests_events_type_js" style="display:none;">
        <select class="autocomplete materialize_select_js"
                name="${field_name}[${field_counter}][events_type]"
                id="${field_id}-newests-events-type-${field_counter}">
          <option></option>
          ${events_types_line}
        </select>
        <label for="${field_id}-newests-events-type-${field_counter}">Events</label>
      </div>

      <div class="input-field form_input_item_js">
        <input type="text"
               id="${field_id}-newests-number-${field_counter}"
               class="autocomplete"
               name="${field_name}[${field_counter}][number]">
        <label for="${field_id}-newests-number-${field_counter}">Number (1-12, default: 6)</label>
      </div>

      <div class="input-field form_input_item_js">
        <input type="text"
               id="${field_id}-class-${field_counter}"
               class="autocomplete"
               name="${field_name}[${field_counter}][class]">
        <label for="${field_id}-class-${field_counter}">Class css</label>
      </div>
    </div>`;

    return field_content;
  } else if (type === "cards") {
    field_content = `
      <div class="input-content-item input-content-item-js content-cards-items-wrapper-js"
           data-block-id="tabs-${field_counter}">
        <div class="content-cards-items-wrapper-js">
          <div class="input-field form_input_item_js">
            <input type="text"
                   id="${field_id}-cards-title-${field_counter}"
                   class="autocomplete"
                   name="${field_name}[${field_counter}][title]">
            <label for="${field_id}-cards-title-${field_counter}">Title</label>
          </div>
          <div class="input-content-cards-items content-cards-items-js"
               data-counter="0"></div>
          <a href="#"
             class="btn btn-simple btn-small content-cards-items-add-js"
             data-name="${field_name}[${field_counter}]"
             data-field-counter="${field_counter}">
            <i class="material-icons">add</i>
            <span>Add Card</span>
            <i class="material-icons">rectangle</i>
          </a>
        </div>
        <div class="input-field form_input_item_js">
          <input type="text"
                 id="${field_id}-class-${field_counter}"
                 class="autocomplete"
                 name="${field_name}[${field_counter}][class]">
          <label for="${field_id}-class-${field_counter}">Class css</label>
        </div>
      </div>`;
  }

  return field_content;
}

$(document).on("click", ".content-tab-content-item-js .input-content-add-js", function (e) {
  e.preventDefault();

  var type = $(this).attr("data-type");
  var type_icon = $(this).attr("data-icon");
  var parentTabContent = $(this).closest(".content-tab-content-item-js");
  var contentWrapper = parentTabContent.find(".input-content-items-js-2");

  var field_id = parentTabContent.attr("id") || "";
  var field_name = parentTabContent.attr("data-tab-field-name");
  var field_counter = parseInt(parentTabContent.attr("data-tab-field-counter")) || 0;

  field_counter++;
  parentTabContent.attr("data-tab-field-counter", field_counter);

  // generate content
  var field_content = generate_field_content(type, field_name, field_counter, field_id);
  var $new_content = $(field_content);
  console.log(field_content, "content");
  if (field_content) {
    // make sure tabs list exists
    var tabs_list = parentTabContent.find(".input-content-tabs-js");
    if (tabs_list.length == 0) {
      console.log(parentTabContent);
      parentTabContent.prepend('<ul class="input-content-tabs input-content-tabs-js"></ul>');
      tabs_list = parentTabContent.find(".input-content-tabs-js");
    }

    // Remove active from all tabs first
    tabs_list.find(".input-content-tab").removeClass("active");

    // Remove is-active from all content items first
    contentWrapper.find(".input-content-item-js").removeClass("is-active").hide();

    // create new tab item
    var tab_item = `
      <li class="input-content-tab item_sort_js active" data-block-id="tabs-${field_counter}">
        <div class="item_sort_inner item_sort_inner_js">
          <i class="material-icons item_sort_handle item_sort_handle_js">drag_indicator</i>
          <i class="material-icons">${type_icon}</i>
          <input type="text" name="${field_name}[${field_counter}][name]" value="">
          <input type="hidden" name="${field_name}[${field_counter}][type]" value="${type}">
          <input type="hidden" name="${field_name}[${field_counter}][sort_order]" class="item_sort_field_js" value="${field_counter}">
        </div>
        <a href="#" class="input-content-tabs-delete input-content-tabs-delete-js"><i class="material-icons">clear</i></a>
      </li>`;

    // Append new tab
    tabs_list.append(tab_item);

    // Append new content
    var $new_content = $(field_content);
    $new_content.addClass("is-active").show();
    contentWrapper.append($new_content);

    $new_content.find(".input-content-textarea-js").each(function () {
      input_content_textareas++;
      var textarea_id = "input-content-textarea-" + input_content_textareas;
      $(this).attr("id", textarea_id);

      // Now it's in DOM → this is safe
      input_editors[input_content_textareas] = CKEDITOR.replace(textarea_id, {
        toolbar: "General",
        on: {
          change: function (e) {
            page_edited();
          },
        },
      });
      CKFinder.setupCKEditor(input_editors[input_content_textareas]);
    });

    // Set new tab as active (remove active first)
    tabs_list.find(".input-content-tab").removeClass("active");
    tabs_list.find(".input-content-tab:last-child").addClass("active");

    // Enable sorting on tabs inside content-tab-content-item-js
    tabs_list.sortable({
      handle: ".item_sort_handle_js",
      items: "> .item_sort_js",
      placeholder: "ui-sortable-placeholder",
      tolerance: "pointer",
      forcePlaceholderSize: true,
      start: function (event, ui) {
        ui.placeholder.height(ui.item.height());
      },
      update: function (event, ui) {
        // Update sort_order inputs
        tabs_list.find(".item_sort_js").each(function (index) {
          $(this)
            .find(".item_sort_field_js")
            .val(index + 1);
        });

        page_edited();
      },
    });

    // Show corresponding content (remove is-active first)
    contentWrapper.find(".input-content-item-js").removeClass("is-active").hide();
    contentWrapper
      .find('.input-content-item-js[data-block-id="tabs-' + field_counter + '"]')
      .addClass("is-active")
      .show();

    // Tab click switching
    tabs_list.off("click", ".input-content-tab").on("click", ".input-content-tab", function (e) {
      console.log("clicked on the list");
      e.preventDefault();

      var blockId = $(this).attr("data-block-id");

      // Switch active tab
      $(this).siblings().removeClass("active");
      $(this).addClass("active");

      // Switch content visibility
      contentWrapper.find(".input-content-item-js").removeClass("is-active").hide();
      contentWrapper
        .find('.input-content-item-js[data-block-id="tabs-' + blockId + '"]')
        .addClass("is-active")
        .show();
    });

    if (type === "event") {
      initSelect2In($new_content);
    }

    if (type === "newests") {
      contentWrapper.find("select.materialize_select_js").formSelect();
      // initSelect2In($new_content);
    }

    page_edited();
  } else {
    console.log("we are in else");
    alert_("Type of content is not defined");
  }
});

$("body").on("click", ".content-cards-item-delete-js", function (e) {
  e.preventDefault();
  $(this)
    .closest(".content-cards-item-js")
    .slideUp(200, function () {
      $(this).remove();
    });
  page_edited();
});

$("body").on("change", ".newests_area_js", function (e) {
  var newerst_area = $(this).val();
  $(this)
    .closest(".input-content-items-js")
    .find(".newests_type_js")
    .each(function () {
      if ($(this).hasClass("newests_" + newerst_area + "_type_js")) {
        $(this).slideDown(200);
      } else {
        $(this).slideUp(200);
      }
    });
});

$("body").on("click", ".content-cards-items-add-js", function (e) {
  e.preventDefault();
  var field_id = $(this).closest(".input-content-wrapper-js").attr("id");
  var card_counter = parseInt($(this).closest(".content-cards-items-wrapper-js").find(".content-cards-items-js").attr("data-counter")) + 1;
  var card_name = $(this).attr("data-name");
  var field_counter = $(this).attr("data-field-counter");
  var card =
    `<div class="content-cards-item content-cards-item-js">
					<a href="#" class="content-cards-item-delete content-cards-item-delete-js"><i class="material-icons">clear</i> <span>Delete</span></a>
					<div class="input-field form_input_item_js">
						<input type="text" id="` +
    field_id +
    `-cards-items-title-` +
    field_counter +
    `-` +
    card_counter +
    `" class="autocomplete" name="` +
    card_name +
    `[items][` +
    card_counter +
    `][name]">
						<label for="` +
    field_id +
    `-cards-items-title-` +
    field_counter +
    `-` +
    card_counter +
    `">Name</label>
					</div>
					<div class="input_choice_wrapper form_input_item_js input_choice_block_js" data-type="image">
						<div class="input_choice">
							<div class="input_choice_buttons">
								<a href="#` +
    field_id +
    `-cards-items-image-` +
    field_counter +
    `-` +
    card_counter +
    `" id="` +
    field_id +
    `-cards-items-image-link-` +
    field_counter +
    `-` +
    card_counter +
    `" data-target="input_choice_modal" class="btn btn-simple modal-trigger input_choice_link_js"><i class="material-icons">folder</i></a>
							</div>
							<div class="input_choice_input">
								<div class="input-field input-field-narrow">
									<input type="text" id="` +
    field_id +
    `-cards-items-image-` +
    field_counter +
    `-` +
    card_counter +
    `" class="autocomplete input_choice_input_js" name="` +
    card_name +
    `[items][` +
    card_counter +
    `][image]" data-path="">
									<label for="` +
    field_id +
    `-cards-items-image-` +
    field_counter +
    `-` +
    card_counter +
    `">Image</label>
								</div>
							</div>
							<div class="input_choice_buttons">
								<a href="#" class="btn btn-danger input_choice_clear input_choice_clear_js"><i class="material-icons">delete</i></a>
							</div>
						</div>
						<div class="input_choice_images input_choice_image_js"></div>
					</div>
					<div class="input-field form_input_item_js">
						<input type="text" id="` +
    field_id +
    `-cards-items-info-` +
    field_counter +
    `-` +
    card_counter +
    `" class="autocomplete" name="` +
    card_name +
    `[items][` +
    card_counter +
    `][info]">
						<label for="` +
    field_id +
    `-cards-items-info-` +
    field_counter +
    `-` +
    card_counter +
    `">Info</label>
					</div>
					<div class="input-field form_input_item_js">
						<input type="text" id="` +
    field_id +
    `-cards-items-link-` +
    field_counter +
    `-` +
    card_counter +
    `" class="autocomplete" name="` +
    card_name +
    `[items][` +
    card_counter +
    `][link]">
						<label for="` +
    field_id +
    `-cards-items-link-` +
    field_counter +
    `-` +
    card_counter +
    `">Link</label>
					</div>
					<div class="input_choice_wrapper form_input_item_js input_choice_block_js" data-type="file">
						<div class="input_choice">
							<div class="input_choice_buttons">
								<a href="#` +
    field_id +
    `-cards-items-file-` +
    field_counter +
    `-` +
    card_counter +
    `" id="` +
    field_id +
    `-cards-items-file-link-` +
    field_counter +
    `-` +
    card_counter +
    `" data-target="input_choice_modal" class="btn btn-simple modal-trigger input_choice_link_js"><i class="material-icons">folder</i></a>
							</div>
							<div class="input_choice_input">
								<div class="input-field input-field-narrow">
									<input type="text" id="` +
    field_id +
    `-cards-items-file-` +
    field_counter +
    `-` +
    card_counter +
    `" class="autocomplete input_choice_input_js" name="` +
    card_name +
    `[items][` +
    card_counter +
    `][file]" data-path="">
									<label for="` +
    field_id +
    `-cards-items-file-` +
    field_counter +
    `-` +
    card_counter +
    `">file</label>
								</div>
							</div>
							<div class="input_choice_buttons">
								<a href="#" class="btn btn-danger input_choice_clear input_choice_clear_js"><i class="material-icons">delete</i></a>
							</div>
						</div>
						<div class="input_choice_files input_choice_file_js"></div>
					</div>
					<div class="input-field form_input_item_js">
						<input type="text" id="` +
    field_id +
    `-cards-items-button-` +
    field_counter +
    `-` +
    card_counter +
    `" class="autocomplete" name="` +
    card_name +
    `[items][` +
    card_counter +
    `][button]">
						<label for="` +
    field_id +
    `-cards-items-button-` +
    field_counter +
    `-` +
    card_counter +
    `">Button</label>
					</div>
				</div>`;
  $(this).closest(".content-cards-items-wrapper-js").find(".content-cards-items-js").append(card);
  $(this).closest(".content-cards-items-wrapper-js").find(".content-cards-items-js").attr("data-counter", card_counter);
  page_edited();
});

/*************** Content field - END ***************/
let sideNavIsActive = false;
$(document).on("click", "#inc__info-sidenav-trigger", function (e) {
  e.preventDefault();
  console.log("click");
  if (!sideNavIsActive) {
    $(".inc__admin-info-sidebar").addClass("active");
    $("body").addClass("inc__info-sidenav-active");
    sideNavIsActive = true;
  } else {
    $(".inc__admin-info-sidebar").removeClass("active");
    sideNavIsActive = false;
    $("body").removeClass("inc__info-sidenav-active");
  }
});

$(document).on("click", "#inc__sidenav-overlay--js", function () {
  $(".inc__admin-info-sidebar").removeClass("active");
  sideNavIsActive = false;
  $("body").removeClass("inc__info-sidenav-active");
});

// ====================== FUNCTION FOR ACCORDION ===================

$("body").on("click", ".accordion_item_title_js", function (e) {
  e.preventDefault();
  console.log("click");
  if ($(this).hasClass("active")) {
    $(this).removeClass("active");
    $(this).closest(".accordion_item_js").find(".accordion_item_content_js").slideUp(150);
  } else {
    $(this).closest(".accordion_item_title_js").addClass("active");
    $(this).closest(".accordion_item_js").find(".accordion_item_content_js").slideDown(150);
  }
});

$("body").on("click", ".accordion_item_title_inner_js", function (e) {
  e.preventDefault();
  if ($(this).hasClass("active")) {
    $(this).removeClass("active");
    $(this).closest(".accordion_item_inner_js").find(".accordion_item_content_inner_js").slideUp(150);
  } else {
    $(this).closest(".accordion_item_title_inner_js").addClass("active");
    $(this).closest(".accordion_item_inner_js").find(".accordion_item_content_inner_js").slideDown(150);
  }
});

if ($(".time_picker_js").length > 0) {
  document.addEventListener("DOMContentLoaded", function () {
    console.log("wrapping");

    const dateStart = document.querySelector('[name="item[inc_date_start]"]')?.closest(".form_input_item_js");
    const timeStart = document.querySelector('[name="item[inc_time_start]"]')?.closest(".form_input_item_js");
    const dateEnd = document.querySelector('[name="item[inc_date_end]"]')?.closest(".form_input_item_js");
    const timeEnd = document.querySelector('[name="item[inc_time_end]"]')?.closest(".form_input_item_js");

    if (dateStart && timeStart && dateEnd && timeEnd) {
      const wrapper = document.createElement("div");
      wrapper.classList.add("inc__datetime-wrapper");

      const startGroup = document.createElement("div");
      startGroup.classList.add("inc__datetime-block");
      startGroup.classList.add("inc__datetime-block--start");

      const endGroup = document.createElement("div");
      endGroup.classList.add("inc__datetime-block");
      endGroup.classList.add("inc__datetime-block--end");

      // Insert the main wrapper before dateStart
      dateStart.parentNode.insertBefore(wrapper, dateStart);

      // Move start fields
      startGroup.appendChild(dateStart);
      startGroup.appendChild(timeStart);

      // Move end fields
      endGroup.appendChild(dateEnd);
      endGroup.appendChild(timeEnd);

      // Append groups to wrapper
      wrapper.appendChild(startGroup);
      wrapper.appendChild(endGroup);
    }
  });
}

// Click on tab navigation item (show tab content)
$(document).on("click", ".content-tab-nav-item:not(.content-tab-add-js)", function (e) {
  e.preventDefault();

  var $li = $(this),
    unique = $li.attr("data-unique"),
    $wrapper = $li.closest(".content-tabs-items-wrapper-js");

  // 1) activate nav
  $li.addClass("is-active").siblings("li.content-tab-nav-item").removeClass("is-active");

  // 2) show the pane with the same data-unique
  $wrapper
    .find(".content-tab-content-item-js")
    .removeClass("is-active")
    .hide()
    .end()
    .find('.content-tab-content-item-js[data-unique="' + unique + '"]')
    .addClass("is-active")
    .show();

  page_edited();
});

// Add new tab
$(document).on("click", ".content-tab-add-js", function (e) {
  e.preventDefault();

  var wrapper = $(this).closest(".input-content-item-js");
  var nav = wrapper.find(".content-tabs-nav-js");
  var content_wrapper = wrapper.find(".content-tabs-content-wrapper-js");

  // bump the counter
  var counter = parseInt(nav.attr("data-counter"), 10) || 1;
  counter++;
  nav.attr("data-counter", counter);

  // generate a fresh UID
  var firstTabUID = makeUID();

  // build your field_name prefix from the outer wrapper
  var field_name = wrapper.closest(".input-content-wrapper-js").attr("data-field-name");
  var field_counter = wrapper.attr("data-block-id");

  // 1) NAV ITEM (with hidden unique input)
  var navInputName = field_name + "[" + field_counter + "][tabs][" + counter + "][unique]";
  var tab_nav_item = `
    <li class="content-tab-nav-item" data-tab-id="${counter}" data-unique="${firstTabUID}">
      Tab ${counter}
      <input type="hidden"
             name="${navInputName}"
             value="${firstTabUID}">
      <a href="#" class="inner-tab-delete inner-tab-delete-js">
        <i class="material-icons">clear</i>
      </a>
    </li>`;
  $(this).before(tab_nav_item);

  // 2) CONTENT PANE (with hidden unique input)
  //   note: blocks container name (for future sub-blocks)
  var tab_field_blocks = field_name + "[" + field_counter + "][tabs][" + counter + "][blocks]";

  var paneInputName = field_name + "[" + field_counter + "][tabs][" + counter + "][unique]";
  var tab_content_item = `
    <div class="content-tab-content-item content-tab-content-item-js"
         data-tab-id="${counter}"
         data-unique="${firstTabUID}"
         data-tab-field-name="${tab_field_blocks}"
         data-tab-field-counter="0">

      <!-- hidden unique so PHP can pick it up -->
      <input type="hidden"
             name="${paneInputName}"
             value="${firstTabUID}">

      <!-- TAB NAME FIELD -->
      <div class="input-field form_input_item_js">
        <input type="text"
               id="${field_name}-${field_counter}-tabs-tab-name-${counter}"
               class="autocomplete"
               name="${field_name}[${field_counter}][tabs][${counter}][name]">
        <label for="${field_name}-${field_counter}-tabs-tab-name-${counter}">Tab Name</label>
      </div>

      <!-- inner blocks wrapper -->
      <div class="input-content-wrapper-js"
           data-field-name="${tab_field_blocks}"
           data-field-counter="0">
        <div class="input-content-add-links input-content-add-links-js">
          <a href="#" class="input-content-add input-content-add-js" data-type="text"  data-icon="short_text">
            <i class="material-icons">short_text</i>
          </a>
          <a href="#" class="input-content-add input-content-add-js" data-type="images" data-icon="collections">
            <i class="material-icons">collections</i>
          </a>
          <a href="#" class="input-content-add input-content-add-js" data-type="chess"  data-icon="view_module">
            <i class="material-icons">view_module</i>
          </a>
          <a href="#" class="input-content-add input-content-add-js" data-type="event"  data-icon="event">
            <i class="material-icons">event</i>
          </a>
             <a href="#" class="input-content-add input-content-add-js" data-type="newests"  data-icon="category">
            <i class="material-icons">category</i>
          </a>

   <a href="#" class="input-content-add input-content-add-js" data-type="cards"  data-icon="rectangle">
            <i class="material-icons">rectangle</i>
          </a>
        
          
        </div>
        <div class="input-content-items input-content-items-js-2"></div>
      </div>
    </div>`;
  content_wrapper.append(tab_content_item);

  // auto-activate your new tab
  wrapper.find(".content-tab-nav-item[data-tab-id='" + counter + "']").click();

  page_edited();
});
// Delegate on document (so it works even if tabs are injected later)
$(document)
  .off("click", ".content-tabs-items-wrapper-js .inner-tab-delete-js")
  .on("click", ".content-tabs-items-wrapper-js .inner-tab-delete-js", function (e) {
    e.preventDefault();
    if (!confirm("Delete this entire tab?")) return;

    var $btn = $(this);
    var $wrapper = $btn.closest(".content-tabs-items-wrapper-js");

    // 1) Figure out which tab ID to remove
    var $navLi = $btn.closest("li.content-tab-nav-item");
    var removedId = $navLi.data("tab-id");

    // 2) Remove the nav <li> (the tab label)
    $navLi.slideUp(150, function () {
      $(this).remove();
    });

    // 3) Remove the content pane
    $wrapper.find('.content-tab-content-item-js[data-tab-id="' + removedId + '"]').slideUp(150, function () {
      $(this).remove();
    });

    // 4) Re-index remaining tabs
    var $nav = $wrapper.find("ul.content-tabs-nav-js");
    var $items = $nav.find("li.content-tab-nav-item").not(".content-tab-add-js");
    $items.each(function (i) {
      var newId = i + 1;
      $(this)
        .attr("data-tab-id", newId)
        // also update the visible label if you want
        .contents()
        .filter(function () {
          return this.nodeType === 3;
        })
        .first();
      // .replaceWith("Tab " + newId);
    });
    // update the counter attribute
    $nav.attr("data-counter", $items.length);

    // 5) Re-index content panes to match
    var $panes = $wrapper.find(".content-tab-content-item-js");
    $panes.each(function (i) {
      var $pane = $(this);
      var newId = i + 1;
      // update data-tab-id
      $pane.attr("data-tab-id", newId);
      // if you had an `id="...-pane-<n>"`, rename it too:
      var oldPaneId = $pane.attr("id");
      if (oldPaneId) {
        var newPaneId = oldPaneId.replace(/-pane-\d+$/, "-pane-" + newId);
        $pane.attr("id", newPaneId);
      }
    });

    // 6) Activate first tab if the removed one was active
    $nav.find("li.content-tab-nav-item").removeClass("is-active");
    var $first = $nav.find("li.content-tab-nav-item").not(".content-tab-add-js").first();
    setTimeout(function () {
      $first.click();
    }, 100);

    // 7) Let the rest of your app know something changed
    page_edited();
  });

// run this once, after your page/partials have loaded
$(document)
  // unbind any old handlers (optional but safe)
  .off("click", ".content-tabs-items-wrapper-js .input-content-tabs-delete-js")
  // delegate clicks on ANY delete‐link inside any .content-tabs-items-wrapper-js
  .on("click", ".content-tabs-items-wrapper-js .input-content-tabs-delete-js", function (e) {
    e.preventDefault();

    if (!confirm("Delete this tab item?")) return;

    var $deleteLink = $(this);
    // Find the specific wrapper we're modifying
    var $wrapper = $deleteLink.closest(".content-tabs-items-wrapper-js");
    // Find the <li> in the nav we need to remove
    var $li = $deleteLink.closest("li.input-content-tab");
    var blockId = $li.data("block-id");
    var wasActive = $li.hasClass("active");

    // 1) Remove the nav item
    $li.slideUp(200, function () {
      $(this).remove();
    });

    // 2) Remove the corresponding “inner block” in *this* wrapper
    //    We search *only* inside this wrapper’s content panes

    $wrapper
      .find('.content-tab-content-item-js[data-tab-id="' + $li.closest(".content-tab-content-item-js").data("tab-id") + '"]')
      .find('.input-content-item-js[data-block-id="tabs-' + blockId + '"]')
      .slideUp(200, function () {
        $(this).remove();
      });

    // 3) Reindex the remaining <li>s (you may already have a helper)
    input_tabs_sort($wrapper.find("ul.input-content-tabs-js").first());

    // 4) If we deleted the active tab, activate the new first one
    if (wasActive) {
      $wrapper.find("ul.input-content-tabs-js li.input-content-tab:first .item_sort_inner_js").click();
    }

    // 5) Let your app know the page changed
    page_edited();
  });

$(function () {
  $(".content-tabs-items-wrapper-js").each(function () {
    var $wrapper = $(this),
      $nav = $wrapper.find("ul.content-tabs-nav-js"),
      $paneContainer = $wrapper.find(".content-tabs-content-wrapper-js");

    $nav.sortable({
      items: "li.content-tab-nav-item:not(.content-tab-add-js)",
      axis: "x",
      containment: "parent",
      placeholder: "ui-state-highlight",
      tolerance: "pointer",

      stop: function () {
        // 1) which tab was active (by unique ID)
        var activeUnique = $nav.children("li.content-tab-nav-item.is-active").attr("data-unique");

        // 2) new order of uniques
        var uniques = $nav
          .children("li.content-tab-nav-item:not(.content-tab-add-js)")
          .map(function () {
            return $(this).attr("data-unique");
          })
          .get();

        // 3) detach panes
        var paneMap = {};
        $paneContainer.children(".content-tab-content-item-js").each(function () {
          var $p = $(this),
            u = $p.attr("data-unique");
          paneMap[u] = $p.detach();
        });

        // 3b) detach nav-items
        var navMap = {};
        $nav.children("li.content-tab-nav-item:not(.content-tab-add-js)").each(function () {
          var $li = $(this),
            u = $li.attr("data-unique");
          navMap[u] = $li.detach();
        });

        // 4) rebuild NAV in visual order
        $nav.attr("data-counter", uniques.length);
        uniques.forEach(function (uid, i) {
          var newIdx = i + 1,
            $li = navMap[uid];

          // rewrite its data-tab-id
          $li.attr("data-tab-id", newIdx);

          // rewrite its hidden [unique] name
          $li.find('input[type=hidden][name*="[unique]"]').each(function () {
            this.name = this.name.replace(/\[tabs\]\[\d+\]\[unique\]/, "[tabs][" + newIdx + "][unique]");
          });

          // append before the “+” button
          $li.insertBefore($nav.find("li.content-tab-add-js"));
        });

        // 5) rebuild PANES in the same order
        $paneContainer.empty();
        uniques.forEach(function (uid, i) {
          var newIdx = i + 1,
            $pane = paneMap[uid];

          if (!$pane) {
            console.warn("Missing pane for unique:", uid);
            return;
          }

          // rewrite pane wrapper attrs
          $pane
            .attr("data-tab-id", newIdx)
            .attr("id", $pane.attr("id").replace(/-pane-\d+$/, "-pane-" + newIdx))
            .attr("data-tab-field-name", $pane.attr("data-tab-field-name").replace(/\[tabs\]\[\d+\]/, "[tabs][" + newIdx + "]"));

          // rewrite its hidden [unique] name
          $pane.find('input[type=hidden][name*="[unique]"]').each(function () {
            this.name = this.name.replace(/\[tabs\]\[\d+\]\[unique\]/, "[tabs][" + newIdx + "][unique]");
          });

          // rewrite all other name/id/for attrs exactly as before…
          $pane.find("[name]").each(function () {
            this.name = this.name.replace(/\[tabs\]\[\d+\]/, "[tabs][" + newIdx + "]");
          });
          $pane.find("[id]").each(function () {
            this.id = this.id.replace(/-pane-\d+-/, "-pane-" + newIdx + "-");
          });
          $pane.find("label[for]").each(function () {
            this.htmlFor = this.htmlFor.replace(/-pane-\d+-/, "-pane-" + newIdx + "-");
          });

          $paneContainer.append($pane);
        });

        // 6) re-activate exactly the tab/pane whose data-unique we remembered
        // clear any left-over “is-active” first:
        $nav
          .children("li.content-tab-nav-item")
          .removeClass("is-active")
          .filter('[data-unique="' + activeUnique + '"]')
          .addClass("is-active");

        $paneContainer
          .children(".content-tab-content-item-js")
          .hide()
          .removeClass("is-active")
          .filter('[data-unique="' + activeUnique + '"]')
          .show()
          .addClass("is-active");

        page_edited();
      },
    });
  });
});

// ====================== FUNCTION FOR ACCORDION ===================   END   ------------------------------------------
// testing CKFinder

// function openCKFinderMultiple(callback) {
//   CKFinder.popup({
//     chooseFiles: true,
//     resourceType: "Images",
//     onInit: function (finder) {
//       finder.on("files:choose", function (evt) {
//         const files = evt.data.files.models;
//         const imageUrls = files.map((file) => file.getUrl());
//         callback(imageUrls);
//       });
//       finder.on("file:choose:resizedImage", function (evt) {
//         callback([evt.data.resizedUrl]);
//       });
//     },
//   });
// }
// $("body").on("click", "#image_button_field_3", function (e) {
//   e.preventDefault();
//   openCKFinderMultiple(handleSelectedImages);
// });

// function handleSelectedImages(imageUrls) {
//   // Send to server
//   fetch("/medias/save_images", {
//     method: "POST",
//     headers: {
//       "Content-Type": "application/json",
//     },
//     body: JSON.stringify({ images: imageUrls }),
//   })
//     .then((response) => response.json())
//     .then((data) => {
//       alert("Images saved!");
//     });
// }

document.addEventListener("DOMContentLoaded", function () {
  var editors = [];

  document.querySelectorAll("textarea.code-editor").forEach(function (ta) {
    // Detect mode
    var mode = "javascript";
    if (ta.classList.contains("code-editor-css")) mode = "css";
    if (ta.dataset && ta.dataset.mode) mode = ta.dataset.mode;

    var editor = CodeMirror.fromTextArea(ta, {
      lineNumbers: true,
      mode: mode,
      theme: "monokai", // must match the theme css you loaded
      indentUnit: 2,
      tabSize: 2,
      indentWithTabs: false,
      lineWrapping: true,
      autoCloseBrackets: true,
      matchBrackets: true,
    });

    editors.push(editor);
  });

  // Ensure CodeMirror content is pushed back into <textarea> before submit
  document.querySelectorAll("form").forEach(function (form) {
    form.addEventListener("submit", function () {
      editors.forEach(function (ed) {
        ed.save(); // writes the editor value back to the original textarea
      });
    });
  });
});
