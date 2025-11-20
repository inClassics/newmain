var isMobile = false;
if (
  /(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(
    navigator.userAgent
  ) ||
  /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(
    navigator.userAgent.substr(0, 4)
  )
) {
  isMobile = true;
}

var showNavbar = true;
var OFFSET = 54;
var lastScrollPosition = 0;
$(window).scroll(function () {
  if (window.pageYOffset < 0) {
    return true;
  }
  if (Math.abs(window.pageYOffset - this.lastScrollPosition) < OFFSET) {
    return true;
  }
  if (window.pageYOffset < this.lastScrollPosition) {
    $("#main_menu_block").removeClass("main_menu_hidden");
  } else {
    $("#main_menu_block").addClass("main_menu_hidden");
  }
  lastScrollPosition = window.pageYOffset;
});
$(".main_menu_dropdown_trigger_js").dropdown();
$(".langs_menu_dropdown_trigger_js").dropdown();

let window_width = $(window).width();
let isDropdownInitialized = true;
let resizeTimeout;

$(window).on("resize", function () {
  clearTimeout(resizeTimeout);

  resizeTimeout = setTimeout(function () {
    const current_width = $(window).width();

    if (current_width > 1100 && !isDropdownInitialized) {
      $(".main_menu_dropdown_trigger_js").dropdown();
      isDropdownInitialized = true;
    } else if (current_width <= 1100 && isDropdownInitialized) {
      $(".main_menu_dropdown_trigger_js").dropdown("destroy");
      isDropdownInitialized = false;
    }
  }, 200); // Adjust debounce time as needed
});

$(".easy_scroll_js").on("click", function (e) {
  e.preventDefault();
  var scrollTo = $(
    $(e.currentTarget)
      .attr("href")
      .replace(/(.*?)\#/g, "#")
  ).offset().top;
  $("body, html").animate({ scrollTop: scrollTo }, 1000);
  if ($("body").hasClass("mobile_main_menu_show")) {
    $(".menu_mobile_block").removeClass("active");
    $("body").removeClass("mobile_main_menu_show");
  }
});

$("body").on("click", ".compositions_item_title_js", function (e) {
  e.preventDefault();
  $(this).closest(".compositions_item_js").find(".compositions_item_content_js").slideToggle(200);
});

$(function () {
  $(".main_menu_js").modal({
    onOpenStart: function () {
      //	$('.main_menu_js nav').attr('tabindex', -1);
      //	$('.main_menu_js .dropdown-content').attr('tabindex', -1);
      //	$('.main_menu_js .dropdown-content li').attr('tabindex', -1);
    },
  });

  $(".main_menu_js").attr("tabindex", -1);

  $(document).on("keypress", function (e) {
    if (e.which == 13 && $(".main_menu_dropdown-js .main_menu_dropdown_trigger-js").is(":focus-visible")) {
    }
  });
  $(".main_menu_dropdown_js .main_menu_dropdown_trigger_js").click(function () {
    if ($(window).width() <= 1100) {
      $(this).closest(".main_menu_dropdown_js").toggleClass("dropdown__items-active");
    }
  });

  $(".modal_js").modal({ size: "small" });
  if ($("#footer_bottom").length > 0) {
    function footer_opacity() {
      var window_bottom_pos = Math.round($(window).scrollTop() + $(window).height());
      var footer_bg_height = Math.round($("#footer_bottom").outerHeight());
      var footer_bg_bottom_pos = Math.round($("#footer_bottom").offset().top + $("#footer_bottom").outerHeight());

      var footer_position = ((window_bottom_pos - footer_bg_bottom_pos) / footer_bg_height) * -1;
      var footer_position = footer_position.toFixed(2);

      if (footer_position > 1) {
        footer_position = 1;
      } else if (footer_position < 0) {
        footer_position = 0;
      }

      $("#footer_wrapper_bg").css("opacity", footer_position);
    }
    $(window).scroll(function () {
      footer_opacity();
    });
  }
});

$(".ajax_form_js").submit(function (e) {
  e.preventDefault();
  if ($(this).find(".input_error").length == 0) {
    if (!$(this).hasClass("ajax_form_sending_js")) {
      var form_id = $(this).attr("id");
      $("#" + form_id).addClass("ajax_form_sending_js");

      $("#" + form_id)
        .find('button[type="submit"]')
        .attr("disabled", true);

      var formData = new Array();
      formData = $(this).serialize();
      formData = formData + "&page=" + window.location.href;
      formData = formData + "&form_id=" + form_id;
      formData = formData + "&lang_id=" + lang_id;
      formData = formData + "&referer=" + referer;

      $("#" + form_id)
        .find(".ajax_form_result_js")
        .html('<div class="form_success">' + form_sending + "</div>");

      xhr = $.post(
        "/ajax/send_form",
        formData,
        function (data, status) {
          if (status == "success") {
            $("#" + data.form_id)
              .find(".ajax_form_result_js")
              .html(data.html);

            $("#" + form_id)
              .find('button[type="submit"]')
              .removeAttr("disabled");

            if (data.status != "1") {
              $("#" + data.form_id).removeClass("ajax_form_sending_js");
            }
          } else {
            $("#" + form_id).removeClass("ajax_form_sending_js");
          }
        },
        "json"
      );
    }
  } else {
    $(this).find(".input_error").focus();
  }
  return false;
});

$(".events_calendar_load_prev_js, .events_calendar_load_next_js").click(function (e) {
  e.preventDefault();
  if (!$(".events_calendar_js").hasClass("calendar_loading")) {
    $(".events_calendar_js").addClass("calendar_loading");
    xhr = $.post(
      "/ajax/events_calendar",
      { lang_id: lang_id, month: $(this).attr("data-month"), events_alias: $(".events_calendar_js").attr("data-events-alias") },
      function (data, status) {
        $(".events_calendar_js").removeClass("calendar_loading");
        if (status == "success") {
          $(".events_calendar_body_js").html(data.html);
          $(".events_calendar_load_prev_js").attr("data-month", data.month_year_prev);
          $(".events_calendar_load_next_js").attr("data-month", data.month_year_next);
          $(".events_calendar_months_year_head_js").html(data.months_year_head);
        } else {
          $(".events_calendar_js").removeClass("calendar_loading");
        }
        $(".calendar_table_pop_up_js").fadeOut(200);
      },
      "json"
    );
  }
});

$(".calendar_table_close_pop_up_js").click(function (e) {
  e.preventDefault();
  $(".calendar_table_pop_up_js").fadeOut(200);
});
$(".events_calendar_js").on("click", ".calendar_cell_events_link_js", function (e) {
  if ($(window).width() <= 640) {
    $(".calendar_table_content_pop_up_js").html($(this).closest(".calendar_cell_js").find(".calendar_cell_events_js").html());
    $(".calendar_table_pop_up_js").fadeIn(200);
    return false;
  }
});

$(".accordion_item_title_js").click(function (e) {
  e.preventDefault();
  if ($(this).hasClass("active")) {
    $(this).removeClass("active");
    $(this).closest(".accordion_item_js").find(".accordion_item_content_js").slideUp(150);
  } else {
    if (!isMobile) {
      $(this)
        .closest(".accordion_items_js")
        .find(".accordion_item_title_js.active")
        .each(function () {
          $(this).removeClass("active");
          $(this).closest(".accordion_item_js").find(".accordion_item_content_js").slideUp(150);
        });
    }
    $(this).closest(".accordion_item_title_js").addClass("active");
    $(this).closest(".accordion_item_js").find(".accordion_item_content_js").slideDown(150);
  }
});

$(".events_blocks_js a").click(function (e) {
  e.preventDefault();
  if (!$(this).hasClass("active")) {
    $(this).closest(".events_blocks_js").find("a").removeClass("active");
    $(this).addClass("active");
    $(this)
      .closest(".events_blocks_js")
      .find("a")
      .each(function () {
        if ($(this).hasClass("active")) {
          $($(this).attr("href")).slideDown(200);
        } else {
          $($(this).attr("href")).slideUp(200);
        }
      });
  }
});

$("a[data-fancybox]").click(function (e) {
  e.preventDefault();
});
