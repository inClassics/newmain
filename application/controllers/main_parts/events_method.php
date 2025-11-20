<?php






function events_method($controller, $id = false)
{
    $data['item_page'] = $controller->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
    if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
        show_404();
    }
    $data['item_events_page'] = $data['item_page'];
    $data['admin_area']     = 'events';

    $data['item_page']['images'] = $controller->autoload_model->get_items('menus_items_images', ['status' => 1, 'item_id' => $data['item_page']['id']], false, [['field' => 'sort_order', 'type' => 'ASC']]);


    $config['per_page']                    =    ((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
    $limit                                =    (intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];

    if (count($GLOBALS['langs']) > 1) {
        $data['langs_menu'] = [];
        foreach ($GLOBALS['langs'] as $l) {
            $item_page = $controller->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
            if ($item_page) {
                $data['langs_menu'][@$l['id']] = $item_page['alias'];
            }
        }
    }

    // EVENTS LABELS
    $cond_array = ['status' => 1];
    $join_array = [
        ['table' => 'events as n', 'condition' => 't.id = n.events_labels_id AND n.status = 1', 'type' => 'inner']
    ];
    $controller->db->select('t.*, tt.*');
    $controller->db->group_by('t.id');
    $controller->db->order_by('tt.name');
    $data['events_labels'] = $controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events_labels', $cond_array, $join_array);
    $data['events_labels'] = $controller->autoload_model->reverse_array($data['events_labels']);
    $GLOBALS['events_labels'] = $data['events_labels'];

    // COUNTRIES
    $cond_array = ['status' => 1, '(t.id = e.countries_id OR t.id = el.countries_id)'];
    $join_array = [
        ['table' => 'events_locations as el', 'condition' => 't.id = el.countries_id AND el.status = 1', 'type' => 'inner'],
        ['table' => 'events as e', 'condition' => '(t.id = e.countries_id or el.id = e.locations_id) AND e.status = 1', 'type' => 'inner'],
        ['table' => 'events_texts as et', 'condition' => 'e.id = et.id AND et.status_lang = 1', 'type' => 'inner']
    ];
    $controller->db->select('t.*, tt.*');
    $controller->db->group_by('t.id');
    $controller->db->order_by('tt.name');
    $data['countries'] = $controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'countries', $cond_array, $join_array);
    $data['countries'] = $controller->autoload_model->reverse_array($data['countries']);

    // EVENTS PAGE
    $cond_array = ['status' => 1];
    $join_array = [
        ['table' => 'events_locations as el', 'condition' => 't.locations_id = el.id AND el.status = 1', 'type' => 'left'],
        ['table' => 'countries as c', 'condition' => '((c.id = t.countries_id AND t.countries_id > 0) OR (c.id = el.countries_id AND t.countries_id IS NULL)) AND c.status = 1', 'type' => 'left'],
        ['table' => 'countries_texts as ct', 'condition' => 'ct.id = c.id AND ct.langs_id = ' . @$GLOBALS['current_lang']['id'], 'type' => 'left']
    ];

    $controller->db->group_by('t.id');
    $now = strtotime(date('Y-m-d 00:00:00'));
    $controller->db->select("
        t.*, tt.*, el.city as location_city, ct.name as country,
        IF (((t.inc_date_start > {$now})), 1, IF (t.inc_date_start > 0, 0, -1)) as period_type,
        IF ((t.inc_date_start > {$now}), t.inc_date_start, -t.inc_date_start) as period_date
    ");
    $controller->db->order_by('period_type', 'DESC');
    $controller->db->order_by('period_date', 'ASC');
    $all_events_unpaginated  = $controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array);

    // ENRICH MAIN EVENTS
    enrich_events($controller, $all_events_unpaginated, $data['events_labels']);

    // SPLIT FUTURE/PAST EVENTS
    $data['upcoming_events'] = [];
    $data['past_events'] = [];
    foreach ($all_events_unpaginated as $event) {
        $event_date = $event['inc_date_start'];
        $is_future = $event_date && $event_date >= (time() - 86400); // include today
        if ($is_future) {
            $data['upcoming_events'][] = $event;
        } else {
            $data['past_events'][] = $event;
        }
    }

    // EVENTS MONTH SORTER
    if (!empty($GLOBALS['design_options']['events-page'])) {
        $cond_array = [
            'status' => 1,
            'inc_date_start >' => 0 // load all events with valid inc_date_start
        ];
        $join_array_events = $join_array;

        $controller->db->group_by('t.id');
        $controller->db->select('t.*, tt.*, el.city as location_city, ct.name as country');
        $controller->db->order_by('t.inc_date_start', 'ASC');
        $events_for_months_sorter = $controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array_events);

        // Prepare months_by_year, events_by_year_month_full:
        $months_by_year = [];
        $events_by_year_month_full = [];

        foreach ($events_for_months_sorter as $event) {
            $event_ts = (int)$event['inc_date_start'];
            if ($event_ts <= 0) continue;

            $event_year = date('Y', $event_ts);
            $event_month = date('n', $event_ts);

            $months_by_year[$event_year][$event_month] = true;
            $events_by_year_month_full[$event_year][$event_month][] = $event;
        }

        foreach ($months_by_year as $year => &$months) {
            $months = array_keys($months);
        }

        // Enrich EVENTS BY YEAR/MONTH:
        foreach ($events_by_year_month_full as $year => &$months) {
            foreach ($months as $month => &$events) {
                enrich_events($controller, $events, $data['events_labels']);
            }
        }

        // Future years array for display
        $current_year = date('Y');
        $future_years = array_filter(array_keys($months_by_year), function ($year) use ($current_year) {
            return $year > $current_year;
        });

        // Utility function: find first future month in given year
        function find_first_future_month($months_by_year, $events_by_year_month_full, $year, $now_ts)
        {
            if (empty($months_by_year[$year])) return null;

            foreach ($months_by_year[$year] as $month) {
                $events = $events_by_year_month_full[$year][$month] ?? [];
                foreach ($events as $event) {
                    $event_ts = (int) $event['inc_date_start'];
                    if ($event_ts >= $now_ts) {
                        return $month; // first future month found
                    }
                }
            }

            // No future events in this year
            return null;
        }

        // Step 1: find first future event across all years
        $initial_year = null;
        $initial_month = null;
        $now_ts = strtotime(date('Y-m-d 00:00:00'));

        foreach (array_keys($months_by_year) as $year_candidate) {
            $month_candidate = find_first_future_month($months_by_year, $events_by_year_month_full, $year_candidate, $now_ts);
            if ($month_candidate !== null) {
                $initial_year = $year_candidate;
                $initial_month = $month_candidate;
                break; // first future event found
            }
        }

        // Step 2: fallback to latest past event if no future found
        if ($initial_year === null || $initial_month === null) {
            // No future → fallback to latest past event anywhere
            $years_sorted_desc = array_keys($months_by_year);
            rsort($years_sorted_desc);

            foreach ($years_sorted_desc as $year_candidate) {
                $months_in_year = $months_by_year[$year_candidate] ?? [];
                rsort($months_in_year); // latest month first
                foreach ($months_in_year as $month_candidate) {
                    $events = $events_by_year_month_full[$year_candidate][$month_candidate] ?? [];
                    foreach ($events as $event) {
                        $event_ts = (int) $event['inc_date_start'];
                        if ($event_ts > 0 && $event_ts < $now_ts) {
                            $initial_year = $year_candidate;
                            $initial_month = $month_candidate;
                            break 3; // found → stop all loops
                        }
                    }
                }
            }

            // Absolute fallback if nothing found at all
            if ($initial_year === null || $initial_month === null) {
                $all_years = array_keys($months_by_year);
                if (!empty($all_years)) {
                    $initial_year = min($all_years);
                    $initial_month = min($months_by_year[$initial_year]);
                } else {
                    // No events at all → fallback to today
                    $initial_year = date('Y');
                    $initial_month = (int) date('n');
                }
            }
        }

        // Store in $data:
        $data['events_months_sorter'] = [
            'current_year' => $current_year,
            'months_by_year' => $months_by_year,
            'events_by_year_month_full' => $events_by_year_month_full,
            'future_years' => array_values($future_years)
        ];
        $data['initial_events_year'] = $initial_year;
        $data['initial_events_month'] = $initial_month;
        $data['initial_events'] = $events_by_year_month_full[$initial_year][$initial_month] ?? [];
    }

    list($data['events'], $data['pagination_links']) = $controller->autoload_model->get_full_events_query(
        $controller,
        $join_array_events,
        $config['per_page']
    );

    $data['events_month'] = $controller->site_model->events_month();
    // Final bits
    $data['design_options'] = $GLOBALS['design_options']['events-page'] ?? [];
    $data['seo'] = $controller->autoload_model->seo($data['item_page']);

    // Render template
    $controller->templates->template_view($data, 'pages/events_view');
}
