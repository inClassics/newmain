<?php
function simple_page_method($controller, $id = false)
{
    $data['item_page']     = $controller->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
    if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
        show_404();
    }
    $data['admin_area']             = 'menus_items';
    $data['admin_area_item']        = $data['item_page'];

    $data['seo'] = $controller->autoload_model->seo($data['item_page']);
    $data['item_page']['images'] = $controller->autoload_model->get_items('menus_items_images', array('status' => 1, 'item_id' => $data['item_page']['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));

    if (count($GLOBALS['langs']) > 1) {
        $data['langs_menu'] = array();
        foreach ($GLOBALS['langs'] as $l) {
            //	$item_page = $controller->autoload_model->get_item__lang('menus_items', @$id, @$l['id'], intval(@$GLOBALS['settings']['default_langs_id']));
            $item_page = $controller->autoload_model->get_item_lang('menus_items', @$data['item_page']['id'], @$l['id']);
            if ($item_page) {
                $data['langs_menu'][@$l['id']] = $item_page['alias'];
            }
        }
    }

    $data['item_page']['content']     = json_decode($data['item_page']['content'], true);
    $data['article']                 = $data['item_page'];




    // $data['article']['image'] 		= @$data['item_page']['images'][0]['image'];
    // $data['article']['image_mobile'] = @$data['item_page']['images'][1]['image'];
    $data['header_images_desktop'] = $controller->autoload_model->get_items(
        'menu_items_ckfinder_images',
        array('status' => 1, 'item_id' => $data['item_page']['id']),
        false,
        array(array('field' => 'sort_order', 'type' => 'ASC'))
    );

    $data['header_images_mobile'] = $controller->autoload_model->get_items(
        'menu_items_ckfinder_images_mobile',
        array('status' => 1, 'item_id' => $data['item_page']['id']),
        false,
        array(array('field' => 'sort_order', 'type' => 'ASC'))
    );


    if (!empty($data['item_page']['page_view_id'])) {
        $additional_controller_name = strtolower($GLOBALS['page_view_id'][$data['item_page']['page_view_id']]['name']);
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/' . $additional_controller_name . '_view.php')) {
            if ($controller->db->table_exists('info_' . $additional_controller_name)) {
                $data['admin_area']     = 'info_' . $additional_controller_name;
                unset($data['admin_area_item']);
            }
            $controller->templates->template_view($data, 'pages/' . $additional_controller_name . '_view');
        }
    } else {
        $controller->templates->template_view($data, 'pages/article_view');
    }
}
