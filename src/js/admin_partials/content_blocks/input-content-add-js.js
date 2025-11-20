export function addContentBlocks(input_content_textareas) {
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
        var field_content = `
        <div class="input-content-item input-content-item-js content-tabs-items-wrapper-js" data-block-id="${field_counter}">
            
            <div class="input-field form_input_item_js">
                <input type="text" id="${field_id}-tabs-title-${field_counter}" class="autocomplete" name="${field_name}[${field_counter}][title]">
                <label for="${field_id}-tabs-title-${field_counter}">Block Title (optional)</label>
            </div>

            <!-- Tabs navigation -->
            <ul class="content-tabs-nav content-tabs-nav-js" data-counter="1">
                <li class="content-tab-nav-item is-active" data-tab-id="1">Tab 1<a href="#" class="inner-tab-delete inner-tab-delete-js"><i class="material-icons">clear</i></a></li>
                <li class="content-tab-nav-item content-tab-add-js">+</li>
            </ul>

            <!-- Tab content areas -->
            <div class="content-tabs-content-wrapper content-tabs-content-wrapper-js">
                <div class="content-tab-content-item content-tab-content-item-js is-active"
                data-tab-id="1"

                
                data-tab-field-name="${field_name}[${field_counter}][tabs][1][blocks]"
                data-tab-field-counter="0"
                >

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
                        <a href="#" class="input-content-add input-content-add-js" data-type="text" data-icon="short_text">
                            <i class="material-icons">short_text</i>
                        </a>
                        <a href="#" class="input-content-add input-content-add-js" data-type="images" data-icon="collections">
                            <i class="material-icons">collections</i>
                        </a>
                        <a href="#" class="input-content-add input-content-add-js" data-type="chess" data-icon="view_module">
                            <i class="material-icons">view_module</i>
                        </a>
                        <a href="#" class="input-content-add input-content-add-js" data-type="event" data-icon="event">
                            <i class="material-icons">event</i>
                        </a>
                        <!-- Add more block types here if needed -->
                    </div>

                    <!-- Content blocks inside this tab -->
                    <div class="input-content-items input-content-items-js-2"></div>
                </div>
            </div>

            <div class="input-field form_input_item_js">
                <input type="text" id="${field_id}-class-${field_counter}" class="autocomplete" name="${field_name}[${field_counter}][class]">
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
          console.log("field textarea");
          console.log(input_content_textareas, "input_content_textareas");
          console.log(textarea_id, "textarea_id");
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
}
