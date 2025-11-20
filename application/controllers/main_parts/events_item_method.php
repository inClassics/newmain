<?php function events_item_method($controller, $id = false, $alias_url = false)
{
    $data['item_page'] = $controller->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
    if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
        show_404();
    }
    preg_match_all('/^\d+/', $alias_url, $q_m);
    $events_item_id = intval(@$q_m[0][0]);
    $data['event'] = $controller->autoload_model->get_item_lang('events', $events_item_id, @$GLOBALS['current_lang']['id']);
    if (!$data['event'] or @$data['event']['status'] != 1 or @$data['event']['status_lang'] != 1 or !empty($data['event']['link'])) {
        show_404();
    }

    if ($data['event']['alias'] != preg_replace('/^\d+\-/', '', $alias_url)) {
        show_404();
    }
    $data['admin_area']     = 'events';
    $data['admin_area_item'] = $data['event'];

    $data['event']['content'] = json_decode($data['event']['content'], true);

    // Find all related event IDs
    $related_event_ids = [];


    if (correct_array($data['event']['content'])) {
        foreach ($data['event']['content'] as $block) {


            if (!empty($block['events']) && is_array($block['events'])) {
                foreach ($block['events'] as $rel_id) {
                    $related_event_ids[$rel_id] = $rel_id;
                }
            }
        }
    }


    $data['related_events'] = [];

    if (correct_array($related_event_ids)) {
        $cond_array = array(
            'status' => 1,
            'id' => $related_event_ids,
        );

        $join_array = [
            [
                'table' => 'events_locations as el',
                'condition' => 't.locations_id = el.id AND el.status = 1',
                'type' => 'left'
            ],
            [
                'table' => 'countries as c',
                'condition' => '((c.id = t.countries_id AND t.countries_id > 0) OR (c.id = el.countries_id AND t.countries_id IS NULL)) AND c.status = 1',
                'type' => 'left'
            ],
            [
                'table' => 'countries_texts as ct',
                'condition' => 'ct.id = c.id AND ct.langs_id = ' . (int)@$GLOBALS['current_lang']['id'],
                'type' => 'left'
            ]
        ];

        $controller->db->group_by('t.id');
        $controller->db->select('t.*, tt.*, el.city as location_city, ct.name as country');

        $data['related_events'] = $controller->autoload_model->get_items_lang(
            @$GLOBALS['current_lang']['id'],
            'events',
            $cond_array,
            $join_array,
            [['field' => 'date', 'type' => 'ASC']]
        );
    }

    $GLOBALS['events_labels'] = $controller->autoload_model->reverse_array($controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events_labels', array('status' => 1)));

    if (correct_array($data['event']['content'])) {
        $persons_ids             = array(0 => 0);
        $compositions_ids         = array(0 => 0);
        $composers_ids             = array(0 => 0);
        foreach ($data['event']['content'] as $block) {
            if (correct_array(@$block['persons'])) {
                foreach ($block['persons'] as $person) {
                    $persons_ids[$person] = $person;
                }
            }
            if (intval(@$block['compositions_id']) > 0) {
                $compositions_ids[@$block['compositions_id']] = intval(@$block['compositions_id']);
            }
        }

        $cond_array                = array('status' => 1, 'id' => $compositions_ids);
        $data['compositions']    = $controller->autoload_model->reverse_array($controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'compositions', $cond_array));
        if (correct_array($data['compositions'])) {
            foreach ($data['compositions'] as $composition) {
                $composers_ids[intval($composition['composers_id'])] = intval($composition['composers_id']);
                $composition['persons'] = json_decode($composition['persons'], true);
                if (correct_array(@$composition['persons'])) {
                    foreach ($composition['persons'] as $person) {
                        $persons_ids[$person] = $person;
                    }
                }
            }
        }
        $cond_array                = array('status' => 1, 'id' => $persons_ids);
        $data['persons']        = $controller->autoload_model->reverse_array($controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array));

        $cond_array                = array('status' => 1, 'id' => $composers_ids);
        $data['composers']        = $controller->autoload_model->reverse_array($controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'compositions_composers', $cond_array));

        if (correct_array($data['compositions'])) {
            foreach ($data['compositions'] as $composition) {
                $persons_time = array();
                $composition['persons'] = json_decode($composition['persons'], true);
                if (correct_array(@$composition['persons'])) {
                    foreach ($composition['persons'] as $person) {
                        if (@$data['persons'][$person]) {
                            $persons_time[$person] = $data['persons'][$person];
                        }
                    }
                }

                $data['compositions'][$composition['id']]['persons'] = $persons_time;
            }
        }

        foreach ($data['event']['content'] as $b_i => $block) {
            $persons_time = array();
            if (correct_array(@$block['persons'])) {
                foreach ($block['persons'] as $person) {
                    if (@$data['persons'][$person]) {
                        $persons_time[$person] = $data['persons'][$person];
                    }
                }
            }
            if (correct_array($persons_time)) {
                $data['event']['content'][$b_i]['persons'] = $persons_time;
            } else if (correct_array(@$data['compositions'][@$block['compositions_id']]['persons'])) {
                $data['event']['content'][$b_i]['persons'] = @$data['compositions'][@$block['compositions_id']]['persons'];
            } else {
                $data['event']['content'][$b_i]['persons'] = $persons_time;
            }
        }

        foreach ($data['event']['content'] as $b_i => $block) {
            if (correct_array(@$data['compositions'][@$block['compositions_id']])) {
                $composition     =    @$data['compositions'][@$block['compositions_id']];
                if (empty($block['title'])) {
                    $data['event']['content'][$b_i]['title']     = @$data['composers'][@$composition['composers_id']]['name'];
                }
                if (empty($block['title'])) {
                    $data['event']['content'][$b_i]['subtitle'] = @$composition['name'] . '';
                }
                if (empty($block['text'])) {
                    $data['event']['content'][$b_i]['text']     = @$composition['content'];
                }
            }
        }
    }

    if (!empty(@$data['persons'])) {
        $persons_item_page = $controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'controllers_id' => 11));
        if ($persons_item_page) {
            $data['persons_page_alias'] = @$persons_item_page[0]['alias'];
        }
    }


    $data['event']['location_name'] = $data['event']["custom_location_name"];

    if (!empty($data['event']['locations_id'])) {
        $data['location'] = $controller->autoload_model->get_item('events_locations', @$data['event']['locations_id'], 1);

        if (@$data['location']) {
            $location_fields = array('phone', 'link', 'city', 'location', 'countries_id');
            foreach ($location_fields as $lf) {
                if (empty($data['event'][$lf]) and !empty($data['location'][$lf])) {
                    $data['event'][$lf] = $data['location'][$lf];
                }
            }

            $location_custom_name = 'custom_location_name';


            if (!empty($data['event'][$location_custom_name]) and !empty($data['location']['name'])) {
                // $data['location']['name'] = $data['event'][$location_custom_name];
                $data['event']['location_name'] = $data['event'][$location_custom_name];
            } else {
                $data['event']['location_name'] = $data['location']['name'];
            }
        } else {
            unset($data['location']);
        }
    }

    if (count($GLOBALS['langs']) > 1) {
        $data['langs_menu'] = array();
        foreach ($GLOBALS['langs'] as $l) {
            $item_page    = $controller->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
            if ($item_page) {
                $data['langs_menu'][@$l['id']] = $item_page['alias'];
                $event        = $controller->autoload_model->get_item_lang('events', @$data['event']['id'], @$l['id']);
                if ($event) {
                    $data['langs_menu'][@$l['id']] = $item_page['alias'] . '/' . $event['id'] . '-' . $event['alias'];
                }
            }
        }
    }

    $cond_array        = array('status' => 1, 'id !=' => $data['event']['id'], 'date >=' => mktime(0, 0, 0));
    $join_array        = array();

    $join_array[] = array(
        'table'        =>    'events_locations as el',
        'condition'    =>    't.locations_id = el.id AND el.status = 1',
        'type'        =>    'left'
    );

    $join_array[] = array(
        'table'        =>    'countries as c',
        'condition'    =>    '((c.id = t.countries_id AND t.countries_id > 0) OR (c.id = el.countries_id AND t.countries_id IS NULL)) AND c.status = 1',
        'type'        =>    'left'
    );
    $join_array[] = array(
        'table'        =>    'countries_texts as ct',
        'condition'    =>    'ct.id = c.id AND ct.langs_id = ' . @$GLOBALS['current_lang']['id'],
        'type'        =>    'left'
    );

    $controller->db->group_by('t.id');
    $controller->db->select('t.*, tt.*, el.city as location_city, ct.name as country');

    $data['events']            = $controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array, array(array('field' => 'date', 'type' => 'ASC')), 6);

    if (correct_array($data['events'])) {
        $persons_ids = array(0 => 0);
        foreach ($data['events'] as $event) {
            $event['content'] = json_decode($event['content'], true);
            if (correct_array($event['content'])) {
                foreach ($event['content'] as $block) {
                    if (correct_array(@$block['persons'])) {
                        foreach ($block['persons'] as $person) {
                            $persons_ids[$person] = $person;
                        }
                    }
                }
            }
        }




        $cond_array    = array('status' => 1, 'id' => $persons_ids);
        $persons    = $controller->autoload_model->reverse_array($controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array, false, array(array('field' => 'sort_order', 'type' => 'ASC'))));

        foreach ($data['events'] as $i => $event) {
            $persons_time = array();
            $event['content'] = json_decode($event['content'], true);
            if (correct_array($event['content'])) {
                foreach ($event['content'] as $block) {
                    if (correct_array(@$block['persons'])) {
                        foreach ($block['persons'] as $person) {
                            if (@$persons[$person]) {
                                $persons_time[$person] = $persons[$person]['name'];
                            }
                        }
                    }
                }
            }
            $data['events'][$i]['persons'] = implode(', ', $persons_time);
        }
    }


    $data['event']['location_country'] = '';
    if (!empty($data['event']['countries_id'])) {
        $data['event']['location_country'] =  get_country_name_by_id($data['event']['countries_id']);
    }
    // var_dump($data['event']['additional_content']);
    $data['event']['additional_content'] = json_decode($data['event']['additional_content'], true);
    $data['design_options'] = $GLOBALS['design_options']['events-item'] ?? [];
    $data['seo']        = $controller->autoload_model->seo($data['event']);
    $data['page_item']    = $data['event'];

    $controller->templates->template_view($data, 'pages/event_view');
}
