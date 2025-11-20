
<?php
/**
 * Render a “tabs” content block
 *
 * @param array  $block     The $block array from your loop
 * @param int    $block_id  The numeric ID of this block
 * @param array  $f_opts    Your field‐options array (for IDs)
 * @param string $name      The base name for your inputs (“item_langs[1][content]” etc)
 * @return string           The HTML for this tabs block
 */
function render_tabs_block(array $block, $block_id, array $f_opts, $name)
{
    $CI = &get_instance();
    $return = '';


    // Fetch saved tabs or initialize empty
    $tabs       = correct_array(@$block['tabs']) ? $block['tabs'] : [];
    $firstTabId = correct_array($tabs) ? array_key_first($tabs) : 1;
    $tabCount   = count($tabs) ?: 1;
    $baseId     = $f_opts['id'] . '-tabs-' . $block_id;
    $baseName   = $name . '[' . $block_id . ']';

    // Outer wrapper (matches JS initial create)
    $return .= '<div class=" content-tabs-items-wrapper-js">';

    // Block Title (optional)
    $return .= '<div class="input-field form_input_item_js">';
    $return .=   '<input type="text" id="' . $baseId . '-title" class="autocomplete" '
        .         'name="' . $baseName . '[title]" '
        .         (!empty($block['title']) ? 'value="' . htmlspecialchars($block['title']) . '"' : '')
        . '/>';
    $return .=   '<label for="' . $baseId . '-title">Block Title (optional)</label>';
    $return .= '</div>';


    // --- HERE: display mode radios ---

    // choose a key you’ll pick up in $_POST, e.g. ‘display’
    $radioName = $baseName . '[display]';
    $idTabs    = $baseId . '-display-tabs';
    $idAccord  = $baseId . '-display-accordion';

    $return .= '<div class="inc__input-radio">';
    $return .=   '<div class="inc__input-radio__input-group"><input type="radio"'
        .     ' id="' . $idTabs   . '"'
        .     ' name="' . $radioName . '"'
        .     ' value="tabs"'
        .     (isset($block['display']) && $block['display'] === 'tabs' ? ' checked' : '')
        . '/>';
    $return .=   '<label for="' . $idTabs . '">Tabs</label></div>';

    $return .=   '<div class="inc__input-radio__input-group"><input type="radio"'
        .     ' id="' . $idAccord . '"'
        .     ' name="' . $radioName . '"'
        .     ' value="accordion"'
        .     (isset($block['display']) && $block['display'] === 'accordion' ? ' checked' : '')
        . '/>';
    $return .=   '<label for="' . $idAccord . '">Accordion</label></div>';
    $return .= '</div>';
    // --- end radios ---

    // Tabs navigation
    $return .= '<ul class="content-tabs-nav content-tabs-nav-js" data-counter="' . $tabCount . '">';
    if ($tabs) {
        foreach ($tabs as $tid => $tdata) {
            $active = ($tid == $firstTabId) ? ' is-active' : '';
            $label  = !empty($tdata['name'])
                ? htmlspecialchars($tdata['name'])
                : 'Tab ' . $tid;
            $return .= '<li class="content-tab-nav-item' . $active . '"'
                .   ' data-tab-id="' . $tid . '"'
                .   ' data-unique="' . htmlspecialchars($tdata['unique'] ?? '') . '">'
                .     $label
                // hidden so PHP will receive it on submit
                .     '<input type="hidden" '
                .         'name="' . $baseName . '[tabs][' . $tid . '][unique]" '
                .         'value="' . htmlspecialchars($tdata['unique'] ?? '') . '">'
                .   '<a href="#" class="inner-tab-delete inner-tab-delete-js">'
                .     '<i class="material-icons">clear</i>'
                .   '</a>'
                . '</li>';
        }
    } else {
        $return .= '<li class="content-tab-nav-item is-active" data-tab-id="1">Tab 1<a href="#" class="inner-tab-delete inner-tab-delete-js"><i class="material-icons">clear</i></a></li>';
    }
    $return .= '<li class="content-tab-nav-item content-tab-add-js">+</li>';
    $return .= '</ul>';

    // Tab content wrapper
    $return .= '<div class="content-tabs-content-wrapper content-tabs-content-wrapper-js">';

    // Render each saved tab (or one empty if none)
    if ($tabs) {
        foreach ($tabs as $tid => $tdata) {

            $active    = ($tid == $firstTabId) ? ' is-active' : '';
            $blocks    = correct_array(@$tdata['blocks']) ? $tdata['blocks'] : [];
            $blockCnt  = count($blocks);
            $paneId    = $baseId . '-pane-' . $tid;
            $fieldName = $baseName . '[tabs][' . $tid . ']';

            // Pane wrapper
            $return .= '<div id="' . $paneId . '"'
                .     ' class="content-tab-content-item content-tab-content-item-js' . $active . '"'
                .     ' data-tab-id="' . $tid . '"'
                // output the UID here too
                .     ' data-unique="' . htmlspecialchars($tdata['unique'] ?? '') . '"'
                .     ' data-tab-field-name="' . $fieldName . '[blocks]"'
                .     ' data-tab-field-counter="' . $blockCnt . '">'
                // hidden so PHP can save/preserve it
                .     '<input type="hidden" '
                .         'name="' . $baseName . '[tabs][' . $tid . '][unique]" '
                .         'value="' . htmlspecialchars($tdata['unique'] ?? '') . '">';

            // Inner tabs-list (for sub-blocks)
            $return .= '<ul class="input-content-tabs input-content-tabs-js">';
            foreach ($blocks as $bid => $inner) {


                $iactive = ($bid == array_key_first($blocks)) ? ' active' : '';
                $icon    = @$GLOBALS['input_content_types'][$inner['type']]['icon'] ?: 'short_text';
                $return .= '<li class="input-content-tab item_sort_js' . $iactive . '" data-block-id="tabs-' . $bid . '">';
                $return .=   '<div class="item_sort_inner item_sort_inner_js">';
                $return .=     '<i class="material-icons item_sort_handle item_sort_handle_js">drag_indicator</i>';
                $return .=     '<i class="material-icons">' . $icon . '</i>';
                // name input
                $return .=     '<input type="text" '
                    .       'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][name]" '
                    .       'value="' . htmlspecialchars($inner['name'] ?? '') . '">';
                // type hidden
                $return .=     '<input type="hidden" '
                    .       'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][type]" '
                    .       'value="' . htmlspecialchars($inner['type']) . '">';
                // sort_order hidden
                $return .=     '<input type="hidden" class="item_sort_field_js" '
                    .       'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][sort_order]" '
                    .       'value="' . htmlspecialchars($inner['sort_order']) . '">';
                $return .=   '</div>';
                $return .=   '<a href="#" class="input-content-tabs-delete input-content-tabs-delete-js">'
                    .   '<i class="material-icons">clear</i></a>';
                $return .= '</li>';
            }
            $return .= '</ul>';

            // Tab Name field
            $return .= '<div class="input-field form_input_item_js">';
            $return .=   '<input type="text" id="' . $paneId . '-name" class="autocomplete" '
                .         'name="' . $fieldName . '[name]" '
                .         'value="' . htmlspecialchars(@$tdata['name']) . '"/>';
            $return .=   '<label for="' . $paneId . '-name">Tab Name</label>';
            $return .= '</div>';

            // Local toolbar
            $return .= '<div class="input-content-add-links input-content-add-links-js">';
            foreach (['text' => 'short_text', 'images' => 'collections', 'chess' => 'view_module', 'event' => 'event', 'newests' => 'category', 'cards' => 'rectangle'] as $type => $icon) {
                $return .= '<a href="#" class="input-content-add input-content-add-js" data-type="' . $type . '" data-icon="' . $icon . '">'
                    . '<i class="material-icons">' . $icon . '</i>'
                    . '</a>';
            }
            $return .= '</div>';

            // Content blocks inside this tab
            $return .= '<div class="input-content-items input-content-items-js-2">';
            foreach ($blocks as $bid => $inner) {
                $iactive = ($bid == array_key_first($blocks)) ? ' is-active' : '';
                $return .= '<div class="input-content-item input-content-item-js content-tabs-items-wrapper-js' . $iactive . '" data-block-id="tabs-' . $bid . '" style="display:block">';

                // TEXT
                if ($inner['type'] == 'text') {
                    $return .= '<div class="input-field-editor">';
                    $return .=   '<textarea class="input-content-textarea-js" '
                        .         'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][text]">'
                        .         htmlspecialchars($inner['text'])
                        .       '</textarea>';
                    $return .= '</div>';
                }

                // IMAGES
                if ($inner['type'] === 'images') {
                    // wrapper matching your JS initial create
                    $return .= '<div class="upload_images_wrapper">';
                    $return .=   '<div '
                        .     'class="upload_images_items upload_images_items_js images_choice_block_js ui-sortable"'
                        .     ' id="input-content-photos-' . $bid . '"'
                        .     ' data-name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . ']"'
                        .     ' data-checkbox="3D"'
                        .     ' data-name-video-link="1"'
                        .     ' data-name-video="1"'
                        .   '>';

                    // 1) The “empty” no-sort template
                    $return .=     '<div class="upload_images_item upload_images_item_no_sort_js">';
                    $return .=       '<a href="#" data-target="input_choice_modal" '
                        .         'class="upload_images_block modal-trigger images_choice_link_js" '
                        .         'data-images="1">';
                    $return .=         '<div class="upload_image_info">'
                        .           '<i class="material-icons">collections</i>'
                        .         '</div>';
                    $return .=         '<i class="upload_loading"></i>';
                    $return .=       '</a>';
                    $return .=       '<div class="upload_images_item_bottom">';
                    $return .=         '<div class="upload_images_item_align">';
                    $return .=           '<label>'
                        .             '<input type="radio" name="'
                        .               $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][scheme]" '
                        .               'value="" '
                        .               ($inner['scheme'] == "" ? 'checked' : '')
                        .             ' />'
                        .             '<i class="material-icons">photo_library</i>'
                        .           '</label>';
                    $return .=           '<label>'
                        .             '<input type="radio" name="'
                        .               $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][scheme]" '
                        .               'value="gallery" '
                        .               ($inner['scheme'] == "gallery" ? 'checked' : '')
                        .             ' />'
                        .             '<i class="material-icons">dashboard</i>'
                        .           '</label>';
                    $return .=         '</div>';
                    $return .=         '<a href="#" class="btn btn-simple btn-block images_choice_link_video_add_js">'
                        .           'Add Source'
                        .         '</a>';
                    $return .=       '</div>';
                    $return .=     '</div>';

                    // 2) One item per saved image
                    if (!empty($inner['images']) && correct_array($inner['images'])) {
                        foreach ($inner['images'] as $idx => $imgPath) {
                            $counter = $idx; // assuming your JSON keys are 1-based; adjust if needed

                            $return .=   '<div class="upload_images_item upload_images_item_js" data-counter="' . $counter . '">';
                            // 3D checkbox
                            $return .=     '<label class="upload_image_checkbox">'
                                . '<input type="checkbox" '
                                .     'class="filled-in upload_images_item_checkbox_js" '
                                .     'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][tridi][' . $counter . ']" '
                                .     'value="1" />'
                                . '<span></span>3D'
                                . '</label>';

                            // image preview + delete + hidden input
                            $return .=     '<label class="upload_images_block upload_images_item_handle_js upload_image_show_control">'
                                .   '<div class="upload_image_info">'
                                .     '<i class="material-icons">collections</i>'
                                .   '</div>'
                                .   '<i class="upload_loading"></i>'
                                .   '<div class="upload_image_narrow">'
                                .     '<img src="' . htmlspecialchars($imgPath) . '" />'
                                .   '</div>'
                                .   '<a href="#" class="upload_image_delete upload_images_item_delete_js">'
                                .     '<i class="material-icons">delete</i>'
                                .   '</a>'
                                .   '<input type="hidden" '
                                .         'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][images][' . $counter . ']" '
                                .         'value="' . htmlspecialchars($imgPath) . '" />'
                                . '</label>';

                            // Source link field
                            $return .=     '<div class="input-field">';
                            $return .=       '<input type="text" '
                                .         'id="input-content-photos-' . $bid . '-' . $counter . '" '
                                .         'class="autocomplete" '
                                .         'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][images_videos][' . $counter . ']" '
                                .         'value="' . htmlspecialchars($inner['images_videos'][$counter] ?? '') . '" />';
                            $return .=       '<label for="input-content-photos-' . $bid . '-' . $counter . '">Source link</label>';
                            $return .=     '</div>';

                            // Alt-text field
                            $return .=     '<div class="input-field">';
                            $return .=       '<input type="text" '
                                .         'id="input-content-photos-alt-' . $bid . '-' . $counter . '" '
                                .         'class="" '
                                .         'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][images_alt_text][' . $counter . ']" '
                                .         'value="' . htmlspecialchars($inner['images_alt_text'][$counter] ?? '') . '" />';
                            $return .=       '<label for="input-content-photos-alt-' . $bid . '-' . $counter . '">Alt text</label>';
                            $return .=     '</div>';

                            $return .=   '</div>'; // .upload_images_item_js
                        }
                    }

                    // Close containers
                    $return .=   '</div>'; // .upload_images_items_js
                    $return .= '</div>';   // .upload_images_wrapper
                    // then your Class css field follows…
                }

                // CHESS (text + images)
                if ($inner['type'] == 'chess') {

                    $backtrace = debug_backtrace();
                    $file = $backtrace[0]['file'];
                    $line = $backtrace[0]['line'];
                    echo '<pre>';
                    echo 'File: ' . $file . "\n";
                    echo 'Line: ' . $line . "\n";
                    print_r($inner);
                    echo '</pre>';
                    // text
                    $return .= '<div class="input-field-editor">';
                    $return .=   '<textarea class="input-content-textarea-js" '
                        .         'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][text]">'
                        .         htmlspecialchars($inner['text'])
                        .       '</textarea>';
                    $return .= '</div>';

                    // wrapper
                    $return .= '<div class="upload_images_wrapper">';
                    $return .=   '<div '
                        .     'class="upload_images_items upload_images_items_js images_choice_block_js ui-sortable"'
                        .     ' id="input-content-photos-' . $bid . '"'
                        .     ' data-name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . ']"'
                        .     ' data-checkbox="3D"'
                        .     ' data-name-video-link="1"'
                        .     ' data-name-video="1"'
                        .   '>';

                    // 1) Empty template (no-sort)
                    $return .=     '<div class="upload_images_item upload_images_item_no_sort_js">';
                    $return .=       '<a href="#" data-target="input_choice_modal" '
                        .         'class="upload_images_block modal-trigger images_choice_link_js" '
                        .         'data-images="1">';
                    $return .=         '<div class="upload_image_info">'
                        .           '<i class="material-icons">collections</i>'
                        .         '</div>';
                    $return .=         '<i class="upload_loading"></i>';
                    $return .=       '</a>';
                    $return .=       '<div class="upload_images_item_bottom">';
                    $return .=         '<div class="upload_images_item_align">';
                    foreach (
                        [
                            ''      => 'format_align_center',
                            'left'  => 'format_align_left',
                            'right' => 'format_align_right',
                        ] as $val => $icon
                    ) {
                        $checked = ($inner['align'] === $val) ? ' checked' : '';
                        $return .=     '<label>'
                            . '<input type="radio" name="'
                            .   $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][align]" '
                            .   'value="' . $val . '"' . $checked . '>'
                            . '<i class="material-icons">' . $icon . '</i>'
                            . '</label>';
                    }
                    $return .=         '</div>';
                    $return .=         '<a href="#" class="btn btn-simple btn-block images_choice_link_video_add_js">'
                        .           'Add Source'
                        .         '</a>';
                    $return .=       '</div>';
                    $return .=     '</div>';

                    // 2) One item per saved image
                    if (!empty($inner['images']) && correct_array($inner['images'])) {
                        foreach ($inner['images'] as $idx => $imgPath) {
                            // data-counter uses the same index you saved (1-based)
                            $return .=   '<div class="upload_images_item upload_images_item_js" data-counter="' . $idx . '">';
                            // 3D checkbox
                            $return .=     '<label class="upload_image_checkbox">'
                                . '<input type="checkbox" '
                                .     'class="filled-in upload_images_item_checkbox_js" '
                                .     'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][tridi][' . $idx . ']" '
                                .     'value="1" />'
                                . '<span></span>3D'
                                . '</label>';
                            // preview + delete + hidden
                            $return .=     '<label class="upload_images_block upload_images_item_handle_js upload_image_show_control">'
                                .   '<div class="upload_image_info">'
                                .     '<i class="material-icons">collections</i>'
                                .   '</div>'
                                .   '<i class="upload_loading"></i>'
                                .   '<div class="upload_image_narrow">'
                                .     '<img src="' . htmlspecialchars($imgPath) . '">'
                                .   '</div>'
                                .   '<a href="#" class="upload_image_delete upload_images_item_delete_js">'
                                .     '<i class="material-icons">delete</i>'
                                .   '</a>'
                                .   '<input type="hidden" '
                                .         'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][images][' . $idx . ']" '
                                .         'value="' . htmlspecialchars($imgPath) . '">'
                                . '</label>';
                            // Source link
                            $return .=     '<div class="input-field">';
                            $return .=       '<input type="text" '
                                .         'id="input-content-photos-' . $bid . '-' . $idx . '" '
                                .         'class="autocomplete" '
                                .         'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][images_videos][' . $idx . ']" '
                                .         'value="' . htmlspecialchars($inner['images_videos'][$idx] ?? '') . '">'
                                .       '<label for="input-content-photos-' . $bid . '-' . $idx . '">Source link</label>';
                            $return .=     '</div>';
                            // Alt text
                            $return .=     '<div class="input-field">';
                            $return .=       '<input type="text" '
                                .         'id="input-content-photos-alt-' . $bid . '-' . $idx . '" '
                                .         'class="" '
                                .         'name="' . $baseName . '[tabs][' . $tid . '][blocks][' . $bid . '][images_alt_text][' . $idx . ']" '
                                .         'value="' . htmlspecialchars($inner['images_alt_text'][$idx] ?? '') . '">'
                                .       '<label for="input-content-photos-alt-' . $bid . '-' . $idx . '">Alt text</label>';
                            $return .=     '</div>';

                            $return .=   '</div>'; // .upload_images_item_js
                        }
                    }

                    // close
                    $return .=   '</div>'; // .upload_images_items_js
                    $return .= '</div>';   // .upload_images_wrapper
                }
                if ($inner['type'] === 'event') {
                    // build the correct “base” for all inner‐fields
                    $blockBase = $baseName . '[tabs][' . $tid . '][blocks][' . $bid . ']';
                    $fBaseId   = $f_opts['id'] . "-tabs-{$tid}-blocks-{$bid}";
                    $personsId    = $f_opts['id'] . "-persons-{$tid}-{$bid}";
                    $eventsId     = $f_opts['id'] . "-events-{$tid}-{$bid}";
                    // 1) intermission
                    $return .= '<div class="input-field-checkbox">'
                        .   '<label>'
                        .     '<input type="checkbox" '
                        .       'name="' . $blockBase . '[intermission]" '
                        .       'class="filled-in"'
                        .       (!empty($inner['intermission']) ? ' checked' : '')
                        .     '>'
                        .     '<span></span>After intermission'
                        .   '</label>'
                        . '</div>';

                    // 2) composition
                    $optC = '';
                    if (($cid = intval($inner['compositions_id'] ?? 0)) > 0) {
                        $tbl = 'compositions';
                        if ($CI->db->table_exists("{$tbl}_texts")) {
                            $rows = $CI->autoload_model->get_items_lang((int)$GLOBALS['default_lang']['id'], $tbl, ['id' => $cid]);
                        } else {
                            $rows = $CI->autoload_model->get_items($tbl, ['id' => $cid]);
                        }
                        if ($rows) {
                            $c = $rows[0];
                            // fetch composer
                            $composer = '';
                            if (!empty($c['composers_id'])) {
                                $tbl2 = 'compositions_composers';
                                $xid  = (int)$c['composers_id'];
                                if ($CI->db->table_exists("{$tbl2}_texts")) {
                                    $c2 = $CI->autoload_model->get_items_lang((int)$GLOBALS['default_lang']['id'], $tbl2, ['id' => $xid]);
                                } else {
                                    $c2 = $CI->autoload_model->get_items($tbl2, ['id' => $xid]);
                                }
                                $composer = $c2[0]['name'] ?? '';
                            }
                            $label = htmlspecialchars($c['name'] ?? '');
                            if ($composer) {
                                $label .= ' (' . htmlspecialchars($composer) . ')';
                            }
                            $optC = '<option value="' . $cid . '" selected>' . $label . '</option>';
                        }
                    }
                    $return .= '<div class="input-field">'
                        .   '<select '
                        .       'class="js-data-example-ajax select_2_js" '
                        .       'id="'   . $fBaseId . '-compositions" '
                        .       'name="' . $blockBase . '[compositions_id]" '
                        .       'data-table="compositions" data-empty="1">'
                        .      $optC
                        .   '</select>'
                        .   '<label for="' . $fBaseId . '-compositions">Composition</label>'
                        . '</div>';

                    // 3) title
                    $return .= '<div class="input-field form_input_item_js">'
                        .   '<input type="text" '
                        .       'id="'   . $fBaseId . '-title" '
                        .       'class="autocomplete" '
                        .       'name="' . $blockBase . '[title]" '
                        .       'value="' . htmlspecialchars($inner['title'] ?? '') . '">'
                        .   '<label for="' . $fBaseId . '-title">Title</label>'
                        . '</div>';

                    // 4) subtitle
                    $return .= '<div class="input-field form_input_item_js">'
                        .   '<input type="text" '
                        .       'id="'   . $fBaseId . '-subtitle" '
                        .       'class="autocomplete" '
                        .       'name="' . $blockBase . '[subtitle]" '
                        .       'value="' . htmlspecialchars($inner['subtitle'] ?? '') . '">'
                        .   '<label for="' . $fBaseId . '-subtitle">SubTitle</label>'
                        . '</div>';

                    // 4) persons[]
                    $optP = '';
                    $pids = (array)($inner['persons'] ?? []);
                    if ($pids) {
                        $tbl = 'persons';
                        if ($CI->db->table_exists("{$tbl}_texts")) {
                            $plist = $CI->autoload_model->get_items_lang((int)$GLOBALS['default_lang']['id'], $tbl, ['id' => $pids]);
                        } else {
                            $plist = $CI->autoload_model->get_items($tbl, ['id' => $pids]);
                        }
                        if ($plist) {
                            $plist = $CI->autoload_model->reverse_array($plist);
                            foreach ($pids as $pid) {
                                if (isset($plist[$pid])) {
                                    $optP .= '<option value="' . $pid . '" selected>'
                                        .   htmlspecialchars($plist[$pid]['name'])
                                        . '</option>';
                                }
                            }
                        }
                    }
                    // … build $opt_persons …
                    $return .= '<div class="input-field">'
                        .   '<select '
                        .       'class="js-data-example-ajax select_2_js select_2_multiple_js" '
                        .       'id="'   . $fBaseId . '-persons" '
                        .       'name="' . $blockBase . '[persons][]" '
                        .       'data-table="persons" data-empty="1" multiple>'
                        .      $optP
                        .   '</select>'
                        .   '<label for="' . $fBaseId . '-persons">Persons</label>'
                        . '</div>';

                    // 5) events[]
                    $optE = '';
                    $eids = (array)($inner['events'] ?? []);
                    if ($eids) {
                        $tbl = 'events';
                        if ($CI->db->table_exists("{$tbl}_texts")) {
                            $elist = $CI->autoload_model->get_items_lang((int)$GLOBALS['default_lang']['id'], $tbl, ['id' => $eids]);
                        } else {
                            $elist = $CI->autoload_model->get_items($tbl, ['id' => $eids]);
                        }
                        if ($elist) {
                            $elist = $CI->autoload_model->reverse_array($elist);
                            foreach ($eids as $eid) {
                                if (isset($elist[$eid])) {
                                    $ev = $elist[$eid];
                                    $parts = [htmlspecialchars($ev['name'] ?? '')];
                                    if (!empty($ev['date']) && is_numeric($ev['date'])) {
                                        $parts[] = date('d.m.Y', (int)$ev['date']);
                                    }
                                    $loc = $ev['city'] ?? $ev['location'] ?? '';
                                    if ($loc) $parts[] = htmlspecialchars($loc);
                                    $optE .= '<option value="' . $eid . '" selected>' . implode(' | ', $parts) . '</option>';
                                }
                            }
                        }
                    }
                    // 6) events[]
                    // … build $opt_events …
                    $return .= '<div class="input-field">'
                        .   '<select '
                        .       'class="js-data-example-ajax select_2_js select_2_multiple_js" '
                        .       'id="'   . $fBaseId . '-events" '
                        .       'name="' . $blockBase . '[events][]" '
                        .       'data-table="events" data-empty="1" multiple>'
                        .       $optE
                        .   '</select>'
                        .   '<label for="' . $fBaseId . '-events">Related events</label>'
                        . '</div>';

                    // 7) text
                    $return .= '<div class="input-field-editor">'
                        .   '<textarea '
                        .       'id="'   . $fBaseId . '-text" '
                        .       'class="input-content-textarea-js" '
                        .       'name="' . $blockBase . '[text]">'
                        .       htmlspecialchars($inner['text'] ?? '')
                        .   '</textarea>'
                        . '</div>';

                    // 8) class
                    $return .= '<div class="input-field form_input_item_js">'
                        .   '<input type="text" '
                        .       'id="'   . $fBaseId . '-class" '
                        .       'class="autocomplete" '
                        .       'name="' . $blockBase . '[class]" '
                        .       'value="' . htmlspecialchars($inner['class'] ?? '') . '">'
                        .   '<label for="' . $fBaseId . '-class">Class css</label>'
                        . '</div>';
                }
                if ($inner['type'] === 'newests') {
                    // prepare bases
                    $blockBase = $baseName . "[tabs][$tid][blocks][$bid]";
                    $fBaseId   = "{$f_opts['id']}-tabs-{$tid}-blocks-{$bid}";

                    $return .= '<div class="input-content-item input-content-item-js content-tabs-items-wrapper-js' . $iactive . '" data-block-id="tabs-' . $bid . '" style="display:block">';

                    // Title
                    $return .= '<div class="input-field form_input_item_js">';
                    $return .= '  <input type="text"'
                        . ' id="' . $fBaseId . '-newests-title"'
                        . ' class="autocomplete"'
                        . ' name="' . $blockBase . '[title]"'
                        . ' value="' . htmlspecialchars($inner['title'] ?? '') . '">';
                    $return .= '  <label for="' . $fBaseId . '-newests-title">Title</label>';
                    $return .= '</div>';

                    // Enable Materialize select
                    $GLOBALS['materialize_select'] = true;

                    // Area select
                    $return .= '<div class="input-field form_input_item_js">';
                    $return .= '  <select'
                        . ' class="autocomplete materialize_select_js newests_area_js"'
                        . ' id="' . $fBaseId . '-newests-area"'
                        . ' name="' . $blockBase . '[area]">';
                    $return .= '    <option></option>';
                    foreach ($GLOBALS['newests_areas'] ?? [] as $opt) {
                        $sel = (@$inner['area'] == $opt['id']) ? ' selected' : '';
                        $return .= '  <option value="' . $opt['id'] . '"' . $sel . '>'
                            . htmlspecialchars($opt['name'])
                            . '</option>';
                    }
                    $return .= '  </select>';
                    $return .= '  <label for="' . $fBaseId . '-newests-area">Area</label>';
                    $return .= '</div>';

                    // News‐type (shown only if area == 'news')
                    $return .= '<div class="input-field form_input_item_js newests_type_js newests_news_type_js"'
                        . ((@$inner['area'] !== 'news') ? ' style="display:none;"' : '')
                        . '>';
                    $return .= '  <select'
                        . ' class="autocomplete materialize_select_js"'
                        . ' id="' . $fBaseId . '-newests-news-type"'
                        . ' name="' . $blockBase . '[news_type]">';
                    $return .= '    <option></option>';
                    foreach ($GLOBALS['news_types'] ?? [] as $opt) {
                        $sel = (@$inner['news_type'] == $opt['id']) ? ' selected' : '';
                        $return .= '  <option value="' . $opt['id'] . '"' . $sel . '>'
                            . htmlspecialchars($opt['name'])
                            . '</option>';
                    }
                    $return .= '  </select>';
                    $return .= '  <label for="' . $fBaseId . '-newests-news-type">News (type)</label>';
                    $return .= '</div>';

                    // Events‐type (shown only if area == 'events')
                    $return .= '<div class="input-field form_input_item_js newests_type_js newests_events_type_js"'
                        . ((@$inner['area'] !== 'events') ? ' style="display:none;"' : '')
                        . '>';
                    $return .= '  <select'
                        . ' class="autocomplete materialize_select_js"'
                        . ' id="' . $fBaseId . '-newests-events-type"'
                        . ' name="' . $blockBase . '[events_type]">';
                    $return .= '    <option></option>';
                    foreach ($GLOBALS['events_types'] ?? [] as $opt) {
                        $sel = (@$inner['events_type'] == $opt['id']) ? ' selected' : '';
                        $return .= '  <option value="' . $opt['id'] . '"' . $sel . '>'
                            . htmlspecialchars($opt['name'])
                            . '</option>';
                    }
                    $return .= '  </select>';
                    $return .= '  <label for="' . $fBaseId . '-newests-events-type">Events (type)</label>';
                    $return .= '</div>';

                    // Number
                    $return .= '<div class="input-field form_input_item_js">';
                    $return .= '  <input type="text"'
                        . ' id="' . $fBaseId . '-newests-number"'
                        . ' class="autocomplete"'
                        . ' name="' . $blockBase . '[number]"'
                        . ' value="' . htmlspecialchars($inner['number'] ?? '') . '">';
                    $return .= '  <label for="' . $fBaseId . '-newests-number">Number (1-12, default: 6)</label>';
                    $return .= '</div>';
                    $return .= '</div>';
                }

                if ($inner['type'] === 'cards') {
                    $blockBase = $baseName . "[tabs][$tid][blocks][$bid]";
                    $fBaseId   = $f_opts['id'] . "-tabs-{$tid}-blocks-{$bid}";

                    // title
                    $return .= '<div class="content-cards-items-wrapper-js">';
                    $return .=   '<div class="input-field form_input_item_js">
                    <input type="text" 
                           id="' . $fBaseId . '-cards-title" 
                           class="autocomplete" 
                           name="' . $blockBase . '[title]" 
                           value="' . htmlspecialchars($inner['title'] ?? '') . '">
                    <label for="' . $fBaseId . '-cards-title">Title</label>
                  </div>';

                    // container
                    $items = correct_array($inner['items'] ?? []) ? $inner['items'] : [];
                    $return .= '<div class="input-content-cards-items content-cards-items-js" data-counter="' . count($items) . '">';

                    $i = 0;
                    foreach ($items as $card) {
                        $i++;
                        $img  = (!empty($card['image']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $card['image']))
                            ? htmlspecialchars($card['image']) : '';
                        $file = (!empty($card['file'])  && file_exists($_SERVER['DOCUMENT_ROOT'] . $card['file']))
                            ? htmlspecialchars($card['file'])  : '';
                        // card wrapper
                        $return .= '<div class="content-cards-item content-cards-item-js">';
                        // delete button
                        $return .=   '<a href="#" class="content-cards-item-delete content-cards-item-delete-js">
                      <i class="material-icons">clear</i><span>Delete</span>
                    </a>';
                        // name
                        $return .=   '<div class="input-field form_input_item_js">
                      <input type="text"
                             id="' . $fBaseId . '-cards-item-name-' . $i . '"
                             class="autocomplete"
                             name="' . $blockBase . '[items][' . $i . '][name]"
                             value="' . htmlspecialchars($card['name'] ?? '') . '">
                      <label for="' . $fBaseId . '-cards-item-name-' . $i . '">Name</label>
                    </div>';
                        // image picker
                        $return .=   '<div class="input_choice_wrapper form_input_item_js input_choice_block_js" data-type="image">
                      <div class="input_choice">
                        <div class="input_choice_buttons">
                          <a href="#' . $fBaseId . '-cards-item-image-' . $i . '" 
                             data-target="input_choice_modal" 
                             class="btn btn-simple modal-trigger input_choice_link_js">
                            <i class="material-icons">folder</i>
                          </a>
                        </div>
                        <div class="input_choice_input">
                          <div class="input-field input-field-narrow">
                            <input type="text"
                                   id="' . $fBaseId . '-cards-item-image-' . $i . '"
                                   class="autocomplete input_choice_input_js"
                                   name="' . $blockBase . '[items][' . $i . '][image]"
                                   value="' . $img . '">
                            <label for="' . $fBaseId . '-cards-item-image-' . $i . '">Image</label>
                          </div>
                        </div>
                        <div class="input_choice_buttons">
                          <a href="#" class="btn btn-danger input_choice_clear input_choice_clear_js">
                            <i class="material-icons">delete</i>
                          </a>
                        </div>
                      </div>
                      <div class="input_choice_images input_choice_image_js">'
                            . ($img ? '<img src="' . $img . '">' : '') .
                            '</div>
                    </div>';
                        // info, link, file, button
                        $return .=   '<div class="input-field form_input_item_js">
                      <input type="text" 
                             id="' . $fBaseId . '-cards-item-info-' . $i . '"
                             class="autocomplete"
                             name="' . $blockBase . '[items][' . $i . '][info]"
                             value="' . htmlspecialchars($card['info'] ?? '') . '">
                      <label for="' . $fBaseId . '-cards-item-info-' . $i . '">Info</label>
                    </div>';
                        $return .=   '<div class="input-field form_input_item_js">
                      <input type="text" 
                             id="' . $fBaseId . '-cards-item-link-' . $i . '"
                             class="autocomplete"
                             name="' . $blockBase . '[items][' . $i . '][link]"
                             value="' . htmlspecialchars($card['link'] ?? '') . '">
                      <label for="' . $fBaseId . '-cards-item-link-' . $i . '">Link</label>
                    </div>';
                        $return .=   '<div class="input_choice_wrapper form_input_item_js input_choice_block_js" data-type="file">
                      <div class="input_choice">
                        <div class="input_choice_buttons">
                          <a href="#' . $fBaseId . '-cards-item-file-' . $i . '" 
                             data-target="input_choice_modal" 
                             class="btn btn-simple modal-trigger input_choice_link_js">
                            <i class="material-icons">folder</i>
                          </a>
                        </div>
                        <div class="input_choice_input">
                          <div class="input-field input-field-narrow">
                            <input type="text"
                                   id="' . $fBaseId . '-cards-item-file-' . $i . '"
                                   class="autocomplete input_choice_input_js"
                                   name="' . $blockBase . '[items][' . $i . '][file]"
                                   value="' . $file . '">
                            <label for="' . $fBaseId . '-cards-item-file-' . $i . '">File</label>
                          </div>
                        </div>
                        <div class="input_choice_buttons">
                          <a href="#" class="btn btn-danger input_choice_clear input_choice_clear_js">
                            <i class="material-icons">delete</i>
                          </a>
                        </div>
                      </div>
                      <div class="input_choice_files input_choice_file_js">'
                            . ($file ? '<a href="' . $file . '" target="_blank" class="btn btn-simple"><i class="material-icons">link</i></a>' : '') .
                            '</div>
                    </div>';
                        $return .=   '<div class="input-field form_input_item_js">
                      <input type="text"
                             id="' . $fBaseId . '-cards-item-button-' . $i . '"
                             class="autocomplete"
                             name="' . $blockBase . '[items][' . $i . '][button]"
                             value="' . htmlspecialchars($card['button'] ?? '') . '">
                      <label for="' . $fBaseId . '-cards-item-button-' . $i . '">Button</label>
                    </div>';
                        $return .= '</div>'; // .content-cards-item
                    }

                    // add-card button
                    $return .= '</div>'; // .content-cards-items-js
                    $return .= '<a href="#" class="btn btn-simple btn-small content-cards-items-add-js"
                    data-name="' . $blockBase . '"
                    data-field-counter="' . $bid . '">
                  <i class="material-icons">add</i>
                  <span>Add Card</span>
                  <i class="material-icons">rectangle</i>
                </a>';
                    $return .= '</div>'; // .content-cards-items-wrapper-js
                }


                $return .= '</div>'; // .input-content-item
            }
            $return .= '</div>'; // .input-content-items-js-2

            $return .= '</div>'; // .content-tab-content-item
        }
    } else {
        // One empty tab pane if none saved
        $return .= '<div class="content-tab-content-item content-tab-content-item-js is-active"'
            .     ' data-tab-id="1"'
            .     ' data-tab-field-name="' . $baseName . '[tabs][1][blocks]"'
            .     ' data-tab-field-counter="0">'
            .   '<ul class="input-content-tabs input-content-tabs-js"></ul>'
            .   '<div class="input-field form_input_item_js">'
            .     '<input type="text" id="' . $baseId . '-tab-1-name" class="autocomplete" '
            .           'name="' . $baseName . '[tabs][1][name]"/>'
            .     '<label for="' . $baseId . '-tab-1-name">Tab Name</label>'
            .   '</div>'
            .   '<div class="input-content-add-links input-content-add-links-js">';
        foreach (['text' => 'short_text', 'images' => 'collections', 'chess' => 'view_module', 'event' => 'event', 'newests' => 'category', 'cards' => 'rectangle'] as $type => $icon) {
            $return .= '<a href="#" class="input-content-add input-content-add-js" data-type="' . $type . '" data-icon="' . $icon . '">'
                . '<i class="material-icons">' . $icon . '</i></a>';
        }
        $return .=   '</div>'
            .   '<div class="input-content-items input-content-items-js-2"></div>'
            . '</div>';
    }

    $return .= '</div>'; // .content-tabs-content-wrapper

    // Final Class CSS for block
    // $return .= '<div class="input-field form_input_item_js">';
    // $return .=   '<input type="text" id="' . $baseId . '-class" class="autocomplete" '
    //     .         'name="' . $baseName . '[class]" '
    //     .         (!empty($block['class']) ? 'value="' . htmlspecialchars($block['class']) . '"' : '')
    //     . '/>';
    // $return .=   '<label for="' . $baseId . '-class">Class css</label>';
    // $return .= '</div>';

    $return .= '</div>'; // .input-content-item

    return $return;
}
