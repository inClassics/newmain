<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Site_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$GLOBALS['translations'] 	= $this->autoload_model->get_translations(@$GLOBALS['current_lang']['id']);
		$GLOBALS['options'] 		= $this->autoload_model->get_options(@$GLOBALS['current_lang']['id']);
		$GLOBALS['settings'] 		= $this->autoload_model->get_settings();
		$GLOBALS['design_options'] 		= $this->autoload_model->get_design_options();


		if (@$GLOBALS['current_user']) {
			//	$GLOBALS['current_user']	= $this->site_model->user_info($GLOBALS['current_user']);
		}
		$GLOBALS['per_page'] 	= ((is_numeric(@$GLOBALS['settings']['per_page']) and intval(@$GLOBALS['settings']['per_page']) > 0) ? intval($GLOBALS['settings']['per_page']) : $GLOBALS['per_page']);

		$GLOBALS['restore_link_term']			= 60;
		$GLOBALS['password_min_lenght']			= 8;
		$GLOBALS['email_system_from']			= ((!empty($GLOBALS['settings']['email_system_from'])) ? $GLOBALS['settings']['email_system_from'] : 'noreply@' . $_SERVER['HTTP_HOST']);
		$GLOBALS['email_system_from_sender']	= ((!empty($GLOBALS['settings']['email_system_from_sender'])) ? $GLOBALS['settings']['email_system_from_sender'] : ucfirst(@$_SERVER['HTTP_HOST']));

		$GLOBALS['newests_areas'] = array(
			'news' 		=> array('id' => 'news',		'name' => 'News', 	'table' => 'news', 	'block_class' => 'articles_items'),
			'events' 	=> array('id' => 'events',	'name' => 'Events', 	'table' => 'events', 	'block_class' => 'events_items'),
			'albums' 	=> array('id' => 'albums',	'name' => 'Albums', 	'table' => 'albums', 	'block_class' => 'albums_items'),
		);

		$GLOBALS['news_types'] = array(
			1	=>	array('id' => 1, 'name' => 'Simple'),
			2	=>	array('id' => 2, 'name' => 'Wide'),
			3	=>	array('id' => 3, 'name' => 'Column'),
			4	=>	array('id' => 4, 'name' => 'Chess'),
		);
		$GLOBALS['events_types'] = array(
			1	=>	array('id' => 1, 'name' => 'Classic'),
			2	=>	array('id' => 2, 'name' => 'Simple'),
			3	=>	array('id' => 3, 'name' => 'Chess'),
			4	=>	array('id' => 4, 'name' => 'Cards'),
			5	=>	array('id' => 5, 'name' => 'Cards Info Icons'),
			6	=>	array('id' => 6, 'name' => 'Full info'),


		);
		$GLOBALS['page_view_id'] = array(
			0 => ['id' => 0, 'name' => 'Default'],
			1 => ['id' => 1, 'name' => 'Gallery'],
			2 => ['id' => 2, 'name' => 'Repertoire'],
			3 => ['id' => 3, 'name' => 'Contacts'],
		);

		$GLOBALS['gallery_type'] = array(
			0 => ['id' => 0, 'name' => 'Row Gallery'],
			1 => ['id' => 1, 'name' => 'Tiles Gallery'],
			2 => ['id' => 2, 'name' => 'Slider'],
			3 => ['id' => 3, 'name' => 'Autoplay Cross-Fade Gallery'],
		);

		$GLOBALS['user_registration_fields'] = array(
			'last_name'				=>	array('name' => 'Last name', 			'required' => true),
			'first_name'			=>	array('name' => 'First name', 		'required' => true),
			'email'					=>	array('name' => 'E-mail', 			'required' => true, 'type' => 'email'),
			'phone'					=>	array('name' => 'Phone',				'required' => true),
			'password'				=>	array('name' => 'Password',			'required' => true, 'type' => 'password'),
			'password_confirm'		=>	array('name' => 'Password (confirm)',	'required' => true, 'type' => 'password'),
		);

		$GLOBALS['cabinet_menu'] = array(
			'index'		=> array('name' => 'Virtual Office',	'link' => ''),
			'library'	=> array('name' => 'Library', 		'link' => '/library'),
			'shedule'	=> array('name' => 'Shedule', 		'link' => '/shedule'),
			'options'	=> array('name' => 'Оptions', 		'link' => '/options'),
		);
	}

	function video_link($link = '')
	{
		if (preg_match_all('/^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#&?]*).*/', $link, $q_m)) {
			if (strlen($q_m[7][0]) == 11) {
				$time = false;
				if (preg_match_all('/(\?|\&)(t|start)\=(\d+)/', $link, $q_m_t)) {
					if ($q_m_t[3][0] > 0) {
						$time = $q_m_t[3][0];
					}
				}
				$link = 'https://www.youtube.com/embed/' . $q_m[7][0] . ((@$time > 0) ? '?start=' . $time : '');
			}
		}
		return $link;
	}

	function video_link_youtube($link = '')
	{
		if (preg_match_all('/^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#&?]*).*/', $link, $q_m)) {
			if (strlen($q_m[7][0]) == 11) {
				return true;
			}
		}
		return false;
	}

	function events2persons($events_id = false, $content = false, $langs_id = null)
	{
		$content 		= json_decode($content, true);
		$persons_ids	= array();
		if (correct_array($content)) {
			foreach ($content as $block) {
				if (correct_array(@$block['persons'])) {
					foreach ($block['persons'] as $p_id) {
						$persons_ids[$p_id] = $p_id;
					}
				}
			}
		}

		$table			= 'events2persons';
		$old_array_time = $this->db->where('events_id', $events_id)->where('langs_id', $langs_id)->get($table)->result_array();
		$old_array		= array();

		foreach ($old_array_time as $item) {
			$old_array[$item['persons_id']] = $item['persons_id'];
		}
		if (correct_array($persons_ids)) {
			foreach ($persons_ids as $p_id) {
				if (!isset($old_array[$p_id])) {
					$insert_array 	= array(
						'events_id'	=>	$events_id,
						'persons_id' =>	$p_id,
						'langs_id'	=>	$langs_id
					);
					$insert = $this->db->insert($table, $insert_array);
				} else {
					unset($old_array[$p_id]);
				}
			}
		}
		if (count($old_array) > 0) {
			$this->db->where('events_id', $events_id)->where('langs_id', $langs_id)->where_in('id', $old_array)->delete($table);
		}

		return true;
	}

	function events_month($date = false)
	{
		$return['status'] = 0;
		$return['date'] = $date;

		if (empty($date)) {
			$date = time();
		}

		$month_start = strtotime(date('Y/m/01', $date));
		$month_end = strtotime(date('Y/m/01', $date) . ' +1 month') - 1;

		$calendar_start_day = ((intval(@$GLOBALS['settings']['events_calendar_start_day']) >= 1 and intval(@$GLOBALS['settings']['events_calendar_start_day']) <= 7) ? intval(@$GLOBALS['settings']['events_calendar_start_day']) : 1);
		$calendar_end_day = $calendar_start_day + 6;
		if ($calendar_end_day > 7) {
			$calendar_end_day -= 7;
		}

		if (date('N', $month_start) != $calendar_start_day) {
			$month_start = strtotime(date('Y/m/d', strtotime(date('Y/m/d', $month_start) . ' -' . abs(7 - date('N', $month_start) - $calendar_start_day) . ' day')));
		}
		if (date('N', $month_end) != $calendar_end_day and date('N', $month_end) < $calendar_end_day) {
			$month_end = strtotime(date('Y/m/d', strtotime(date('Y/m/d', $month_end) . ' +' . abs(date('N', $month_end) - $calendar_end_day) . ' days')));
		} elseif (date('N', $month_end) != $calendar_end_day and date('N', $month_end) > $calendar_end_day) {
			$month_end = strtotime(date('Y/m/d', strtotime(date('Y/m/d', $month_end) . ' +' . abs(7 - date('N', $month_end) - $calendar_end_day) . ' days')));
		}

		$months = explode(", ", @$GLOBALS['translations']['calendar_months']);

		$return['month_start'] = $month_start;
		$return['month_end'] = $month_end;
		$return['month'] = date('m', $date);

		$return['month_year_next'] = date('Y/m/01', strtotime(date('Y/m/10', $date) . ' +1 month'));
		$return['month_year_prev'] = date('Y/m/01', strtotime(date('Y/m/10', $date) . ' -1 month'));
		$return['today'] = strtotime('today');

		$return['months_year_head'] = @$months[date('m', $date) - 1] . ' ' . date('Y', $date);

		// 🔁 Use inc_date_start instead of date
		$cond_array = [
			'status' => 1,
			'inc_date_start >=' => $month_start,
			'inc_date_start <=' => ($month_end + 86400)
		];

		$join_array = [];

		$join_array[] = [
			'table' => 'events_locations as el',
			'condition' => 't.locations_id = el.id AND el.status = 1',
			'type' => 'left'
		];
		$join_array[] = [
			'table' => 'countries as c',
			'condition' => '((c.id = t.countries_id AND t.countries_id > 0) OR (c.id = el.countries_id AND t.countries_id IS NULL)) AND c.status = 1',
			'type' => 'left'
		];
		$join_array[] = [
			'table' => 'countries_texts as ct',
			'condition' => 'ct.id = c.id AND ct.langs_id = ' . @$GLOBALS['current_lang']['id'],
			'type' => 'left'
		];

		$this->db->group_by('t.id');
		$this->db->select('t.*, tt.*, el.city as location_city, ct.name as country');
		$this->db->order_by('inc_date_start', 'ASC'); // 🔁 changed here too

		$events = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array);

		if ($events) {
			$return['status'] = 1;
			$return['events'] = [];

			foreach ($events as $event) {
				// 🔁 Use inc_date_start as timestamp source
				$event_day = date('Y/m/d', $event['inc_date_start']);
				$event['date'] = $event['inc_date_start']; // to keep view working (uses $event['date'])
				$return['events'][$event_day][] = $event;
			}
		}

		return $return;
	}

	function content_blocks($blocks = array())
	{


		$return					= array();
		$persons_ids 			= array();
		$compositions_ids 		= array();
		$composers_ids 			= array();


		if (correct_array($blocks)) {
			foreach ($blocks as $block) {
				if ($block['type'] == 'event') {
					if (correct_array(@$block['persons'])) {
						foreach ($block['persons'] as $person) {
							$persons_ids[$person] = $person;
						}
					}
					if (intval(@$block['compositions_id']) > 0) {
						$compositions_ids[@$block['compositions_id']] = intval(@$block['compositions_id']);
					}
				}
			}

			$cond_array		= array('status' => 1, 'id' => $compositions_ids);
			$compositions	= $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'compositions', $cond_array));
			if (correct_array($compositions)) {
				foreach ($compositions as $composition) {
					$composers_ids[intval($composition['composers_id'])] = intval($composition['composers_id']);
					$composition['persons'] = json_decode($composition['persons'], true);
					if (correct_array(@$composition['persons'])) {
						foreach ($composition['persons'] as $person) {
							$persons_ids[$person] = $person;
						}
					}
				}
			}

			$cond_array		= array('status' => 1, 'id' => $persons_ids);
			$persons		= $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array));

			$cond_array		= array('status' => 1, 'id' => $composers_ids);
			$composers		= $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'compositions_composers', $cond_array));

			if (correct_array($compositions)) {
				foreach ($compositions as $composition) {
					$compositions[$composition['id']]['persons'] = json_decode($composition['persons'], true);
				}
			}

			foreach ($blocks as $b_i => $block) {
				if ($block['type'] == 'event') {
					if (correct_array(@$compositions[@$block['compositions_id']])) {
						$composition 	=	@$compositions[@$block['compositions_id']];
						if (!correct_array(@$block['persons'])) {
							if (correct_array(@$compositions[@$block['compositions_id']]['persons'])) {
								$blocks[$b_i]['persons'] = @$compositions[@$block['compositions_id']]['persons'];
							}
						}
						if (empty($block['title'])) {
							if (!empty($composition['title'])) {
								$blocks[$b_i]['title'] 		= @$composition['title'];
							} else {
								$blocks[$b_i]['title'] 		= @$composers[@$composition['composers_id']]['name'];
							}
						}
						if (empty($block['subtitle'])) {
							if (!empty($composition['subtitle'])) {
								$blocks[$b_i]['subtitle'] 		= @$composition['subtitle'];
							} else {
								$blocks[$b_i]['subtitle'] 		= @$composition['name'];
							}
						}
						if (empty($block['text'])) {
							$blocks[$b_i]['text'] 		= @$composition['content'];
						}
					}
				}
			}

			foreach ($blocks as $block) {
				if ($block['type'] == 'images') {
					if (correct_array(@$block['images'])) {
						$return[] = $block;
					}
				} else if ($block['type'] == 'chess') {
					if (correct_array(@$block['images'])) {
						$return[] 		= $block;
					} else if (!empty($block['text'])) {
						$block['type'] 	= 'text';
						$return[] 		= $block;
					}
				} else if ($block['type'] == 'event') {
					if (!empty($block['text']) or !empty($block['persons']) or !empty($block['subtitle']) or !empty($block['subtitle'])) {
						$return[] 		= $block;
						if (correct_array(@$block['persons'])) {
							foreach ($block['persons'] as $person) {
								$persons_ids[$person] = $person;
							}
						}
					}
				} else if ($block['type'] == 'newests') {
					if (!empty($block['area'])) {
						$return[] = $block;
					}
				} else if ($block['type'] == 'cards') {
					if (correct_array(@$block['items'])) {
						foreach ($block['items'] as $b_i => $card) {
							$delete_card = true;
							if (!empty($card['name'])) {
								$delete_card = false;
							}
							if ($delete_card) {
								unset($block['items'][$b_i]);
							}
						}
					}
					if (!empty($block['items']) or !empty($block['title'])) {
						$return[] = $block;
					}
				} else if ($block['type'] == 'text') {
					if (!empty($block['text'])) {
						$block['type'] 	= 'text';
						$return[] 		= $block;
					}
				} else if ($block['type'] == 'repertoire') {
					if (!empty($block['title']) || !empty($block['text'])) {
						$return[] = $block;
					}
				} else if ($block['type'] === 'tabs') {
					// — replace your old tabs‐handling with:
					$enriched = $this->content_blocks_with_tabs($block);
					if (!empty($enriched)) {
						// content_blocks_with_tabs returns an array with one element,
						// so pull out that first element:
						$return[] = $enriched[0];
					}
				}
			}
		}

		if (correct_array($persons_ids)) {
			$cond_array	= array('status' => 1, 'id' => $persons_ids);
			$persons	= $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array, false, array(array('field' => 'sort_order', 'type' => 'ASC'))));
			$persons_item_page = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'controllers_id' => 11));
			if ($persons_item_page) {
				$persons_page_alias = @$persons_item_page[0]['alias'];
			}
		}

		if (correct_array($return)) {
			foreach ($return as $b_i => $block) {
				if ($block['type'] == 'event') {
					if (correct_array(@$block['persons'])) {
						$persons_time = array();
						foreach ($block['persons'] as $person) {
							if (@$persons[$person]) {
								$persons_time[$person] = $persons[$person];
							}
						}
						$return[$b_i]['persons_page_alias'] = @$persons_page_alias;
						$return[$b_i]['persons'] 			= $persons_time;
					}
				}
			}
			foreach ($return as $b_i => $block) {
				if ($block['type'] == 'newests') {
					$delete_block 	= false;
					$controller 	= $this->autoload_model->get_item_alias('controllers', $block['area']);
					if ($controller) {
						$item_page	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'controllers_id' => $controller['id']));
						if ($item_page) {
							$item_page 	= $item_page[0];
							$join_array	= array();
							$sort_array = array();
							if ($block['area'] == 'news') {
								$cond_array = array('status' => 1, 'date < ' => time());
								$sort_array = array(array('field' => 'date', 'type' => 'DESC'));
							} else if ($block['area'] == 'events') {
								$join_array[] = array(
									'table'		=>	'events_locations as el',
									'condition'	=>	't.locations_id = el.id AND el.status = 1',
									'type'		=>	'left'
								);

								$join_array[] = array(
									'table'		=>	'countries as c',
									'condition'	=>	'((c.id = t.countries_id AND t.countries_id > 0) OR (c.id = el.countries_id AND t.countries_id IS NULL)) AND c.status = 1',
									'type'		=>	'left'
								);
								$join_array[] = array(
									'table'		=>	'countries_texts as ct',
									'condition'	=>	'ct.id = c.id AND ct.langs_id = ' . @$GLOBALS['current_lang']['id'],
									'type'		=>	'left'
								);

								$this->db->group_by('t.id');
								$this->db->select('t.*, tt.*, el.city as location_city, ct.name as country, IF (t.date > 0 AND t.date > ' . (time() - 86400) . ', 1, IF (t.date > 0, 0, -1)) as period_type, IF (t.date > ' . (time() - 86400) . ', t.date, ' . time() * 2 . '/t.date) as period_date');
								$this->db->order_by('period_type', 'DESC');
								$this->db->order_by('period_date', 'ASC');
							} else if ($block['area'] == 'albums') {
								$cond_array = array('status' => 1);
								$sort_array = array(array('field' => 'date', 'type' => 'DESC'));
							} else {
								$cond_array = array('status' => 1);
								$sort_array = array(array('field' => 'id', 'type' => 'DESC'));
							}
							$items = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], $GLOBALS['newests_areas'][$block['area']]['table'], array('status' => 1), $join_array, $sort_array, ((intval(@$block['number']) >= 1 and intval(@$block['number']) <= 12) ? intval(@$block['number']) : 6));
							if (correct_array($items)) {
								if ($block['area'] == 'events') {
									$persons_ids = array(0 => 0);
									foreach ($items as $event) {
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

									$cond_array	= array('status' => 1, 'id' => $persons_ids);
									$persons	= $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array, false, array(array('field' => 'sort_order', 'type' => 'ASC'))));

									foreach ($items as $i => $event) {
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
										$items[$i]['persons'] = implode(', ', $persons_time);
									}
								}


								$delete_block = true;
								$return[$b_i]['items'] 		= $items;
								$return[$b_i]['item_page'] 	= $item_page;
							}
						}
					}
					if (!$delete_block) {
						unset($return[$b_i]);
					}
				}
			}
		}

		$return = array_values($return);

		return $return;
	}

	/**
	 * Recursively enrich content blocks, preserving any "tabs" wrappers.
	 *
	 * @param array $blocks  The raw blocks array (decoded from JSON)
	 * @return array         A new array where each tabs‐wrapper has its own
	 *                       ['tabs'][<id>]['blocks'] fully processed
	 */
	public function content_blocks_with_tabs(array $block): array
	{
		// if it's not a tabs wrapper, just hand it back to the normal pipeline
		if (empty($block['type']) || $block['type'] !== 'tabs') {
			return $this->content_blocks([$block]);
		}

		$enrichedTabs = [];
		foreach ($block['tabs'] as $tid => $tab) {
			// let content_blocks() do all the heavy lifting on the sub‐blocks
			$inner = is_array($tab['blocks'])
				? $this->content_blocks($tab['blocks'])
				: [];

			$enrichedTabs[$tid] = [
				'unique'     => $tab['unique'] ?? '',
				'name'       => $tab['name']   ?? '',
				'blocks'     => $inner,
			];
		}

		return [[
			'type'       => 'tabs',
			'sort_order' => $block['sort_order'] ?? 0,
			'title'      => $block['title']      ?? '',
			'display'    => $block['display']    ?? '',
			'tabs'       => $enrichedTabs,
			'class'      => $block['class']      ?? '',
		]];
	}

	function albums_services($links = false)
	{
		$return = array();

		if (!empty($links)) {
			$links = explode("\r\n", $links);
			if (correct_array($links)) {
				foreach ($links as $i => $link) {
					$link = trim($link);
					if (empty($link)) {
						unset($links[$i]);
					}
				}
				if (correct_array($links)) {
					$sources = $this->autoload_model->get_items('albums_services', array('status' => 1));
					if (correct_array($sources)) {
						foreach ($links as $link) {
							$added = false;
							foreach ($sources as $source) {
								if (preg_match_all('|(' . preg_replace('/\s+/', '|', $source['links']) . ')|', $link, $q_m)) {
									$return[] = array(
										'name'	=> @$source['name'],
										'link'	=> $link,
										'image'	=> '/uploads/albums_services/' . @$source['image'],
									);
									break;
								}
							}
						}
					}
				}
			}
		}

		return ((correct_array($return)) ? $return : false);
	}

	function persons_socials($links = false)
	{
		$return = array();

		if (!empty($links)) {
			$services 	= $this->autoload_model->get_items('albums_services', array('status' => 1));
			$links 		= explode("\r\n", $links);
			if (correct_array($links)) {
				foreach ($links as $i => $link) {
					$link = trim($link);
					if (empty($link)) {
						unset($links[$i]);
					}
				}
				if (correct_array($links)) {
					$sources = array(
						array('name' => 'site', 		'links' => '------------',	'icon' => 'site', 		'width' => '50', 	'height' => '50'),
						array('name' => 'Instagram', 	'links' => 'instagram.com', 	'icon' => 'instagram', 	'width' => '50', 	'height' => '50'),
						array('name' => 'Facebook', 	'links' => 'facebook.com', 	'icon' => 'facebook', 	'width' => '50', 	'height' => '50'),
						array('name' => 'TikTok', 	'links' => 'tiktok.com', 		'icon' => 'tiktok', 		'width' => '55', 	'height' => '50'),
						array('name' => 'Spotify', 	'links' => 'spotify.com', 	'icon' => 'spotify', 		'width' => '50', 	'height' => '50'),
						array('name' => 'Youtube', 	'links' => 'youtube.com', 	'icon' => 'youtube', 		'width' => '66', 	'height' => '50'),
						array('name' => 'Twitter', 	'links' => 'twitter.com', 	'icon' => 'twitter', 		'width' => '50', 	'height' => '50'),
						array('name' => 'Soundcloud', 'links' => 'soundcloud.com', 	'icon' => 'soundcloud', 	'width' => '50', 	'height' => '50'),
					);
					if (correct_array($sources)) {
						foreach ($links as $link) {
							$added = false;
							foreach ($sources as $source) {
								if (preg_match_all('|(' . preg_replace('/\s+/', '|', $source['links']) . ')|', $link, $q_m)) {
									$added 		= true;
									$return[] 	= array(
										'name'		=> @$source['name'],
										'link'		=> $link,
										'icon'		=> '/custom/images/icons.svg#' . @$source['icon'],
										'width'		=> @$source['width'],
										'height'	=> @$source['height'],
									);
									break;
								}
							}
							if (!$added) {
								if (correct_array($services)) {
									foreach ($services as $source) {
										if (preg_match_all('|(' . preg_replace('/\s+/', '|', $source['links']) . ')|', $link, $q_m)) {
											$added		= true;
											$return[]	= array(
												'name'	=> @$source['name'],
												'link'	=> $link,
												'image'	=> '/uploads/albums_services/' . @$source['image'],
											);
											break;
										}
									}
								}
							}

							if (!$added) {
								$return[] 	= array(
									'name'		=> @$sources[0]['name'],
									'link'		=> $link,
									'icon'		=> '/custom/images/icons.svg#' . @$sources[0]['icon'],
									'width'		=> @$sources[0]['width'],
									'height'	=> @$sources[0]['height'],
								);
							}
						}
					}
				}
			}
		}

		return ((correct_array($return)) ? $return : false);
	}
}
