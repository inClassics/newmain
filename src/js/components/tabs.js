export function tabs() {
  console.log("running tabs");
  $(function () {
    // 1) On page load, only keep the first tab+pane active
    $(".block.content_block").each(function () {
      var $block = $(this);
      // tabs
      $block.find(".tabs li").removeClass("active-tab").first().addClass("active-tab");
      // panes
      $block.find(".tabs-content .tab-pane").removeClass("active").first().addClass("active");
    });

    // 2) Delegate clicks on any tab
    $("body").on("click", ".tabs li", function () {
      var $clicked = $(this),
        tabId = $clicked.data("tab-id"),
        $block = $clicked.closest(".block.content_block");

      // deactivate all tabs + panes in this block
      $block.find(".tabs li").removeClass("active-tab");
      $block.find(".tabs-content .tab-pane").removeClass("active");

      // activate clicked tab + matching pane
      $clicked.addClass("active-tab");
      $block.find('.tabs-content .tab-pane[data-tab-id="' + tabId + '"]').addClass("active");
    });
  });
}
