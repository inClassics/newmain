<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Ajax extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
	}

	public function index() {}

	public function events_calendar()
	{
		$return['status']			= 1;
		$data['events_alias'] 		= @$_POST['events_alias'];
		$data['events_month'] 		= $this->site_model->events_month(strtotime(@$_POST['month']));
		$return['month_year_next'] 	= @$data['events_month']['month_year_next'];
		$return['month_year_prev'] 	= @$data['events_month']['month_year_prev'];
		$return['months_year_head'] = @$data['events_month']['months_year_head'];
		$return['html'] 			= $this->load->view('site/blocks/events_calendar_body', $data, true);
		$return['events_month'] 	= $data['events_month'];
		echo json_encode($return);
	}

	public function send_form()
	{
		$GLOBALS['settings'] = $this->autoload_model->get_settings();
		$return['status']	= 0;
		$return['t']		= 0;
		$return['form_id']	= @$_POST['form_id'];
		if ((isset($_POST['email']) and @$_POST['email'] != '') or (isset($_POST['phone']) and @$_POST['phone'] != '')) {
			$content = '';
			if (!empty($_POST['name'])) {
				$content .= '<div>Name: ' . @$_POST['name'] . '</div>';
			}
			if (!empty($_POST['last_name'])) {
				$content .= '<div>Last name: ' . @$_POST['last_name'] . '</div>';
			}
			if (!empty($_POST['first_name'])) {
				$content .= '<div>First name: ' . @$_POST['first_name'] . '</div>';
			}
			if (!empty($_POST['email'])) {
				$content .= '<div>Email: ' . @$_POST['email'] . '</div>';
			}
			if (!empty($_POST['phone'])) {
				$content .= '<div>Phone: ' . @$_POST['phone'] . '</div>';
			}

			if (!empty($_POST['reason'])) {
				$content .= '<div>Reason: ' . @$_POST['reason'] . '</div>';
			}
			if (!empty($_POST['message'])) {
				$content .= '<div>Message: ' . nl2br(@$_POST['message']) . '</div>';
			}
			if (!empty($_POST['page'])) {
				$content .= '<div><a href="' . @$_POST['page'] . '" target="_blank">Page</a></div>';
			}
			if (!empty($_POST['phone'])) {
				$contact = $_POST['phone'];
			} else {
				$contact = $_POST['email'];
			}

			$to = @$GLOBALS['settings']['email_system_to'];

			$subject_name = 'Request';

			$headers = "Content-type: text/html; charset = utf-8";
			$subject = $subject_name . " ($contact) [" . date('d.m.Y H:i', time()) . "]";
			$message = '
			<html>
			<head>
				<title>' . $subject . '</title>
			</head>
			<body><h3>' . $subject . '</h3> <br>' . $content . '</body>
			</html>
			';

			$text = $content;

			$files = false;
			$do = $this->autoload_model->email_to($to, $subject, $text, $files, @$GLOBALS['settings']['email_system_from'], @$GLOBALS['settings']['email_system_from_sender'], @$_POST['email']);

			if ($do) {
				$return['status'] = 1;
				$return['html'] = '<div class="form__success">' . @$GLOBALS['translations']['footer_form_success'] . '</div>';
			} else {
				$return['err'] = 2;
				$return['html'] = '<div class="form__error">' . @$GLOBALS['translations']['footer_form_error'] . '</div>';
			}
		} else {
			$return['err'] = 1;
			$return['html'] = '<div class="form__error">' . @$GLOBALS['translations']['footer_form_error'] . '.</div>';
		}
		echo json_encode($return);
	}



	function getEventUrls($eventsLabelsId)
	{
		$currentYear = date('Y');
		$startOfYear = strtotime("$currentYear-01-01 00:00:00");

		// First, select the IDs from the events table
		$this->db->select('id');
		$this->db->from('events');
		$this->db->where('status', 1);
		$this->db->where('events_labels_id', $eventsLabelsId);
		$this->db->where('date >=', $startOfYear);
		$this->db->order_by('date', 'ASC');
		$query = $this->db->get();
		$events = $query->result_array();

		if (empty($events)) {
			return json_encode([]); // Return an empty array if no events are found
		}

		// Extract IDs from the result
		$eventIds = array_column($events, 'id');

		// Now fetch the aliases from the events_texts table using the IDs
		$this->db->select('id, alias');
		$this->db->from('events_texts');
		$this->db->where_in('id', $eventIds);
		$aliasQuery = $this->db->get();
		$aliases = $aliasQuery->result_array();

		// Prepare the response
		$response = [];
		foreach ($aliases as $row) {
			$response[] = [
				'id' => $row['id'],
				'alias' => $row['alias']
			];
		}

		return json_encode($response);
	}

	public function get_events_ajax()
	{
		$eventsLabelsId = $this->input->post('events_labels_id');
		if ($eventsLabelsId) {
			$eventUrls = $this->getEventUrls($eventsLabelsId);
			echo $eventUrls;
		} else {
			echo json_encode(['error' => 'Invalid request']);
		}
	}

	public function load_events_month()
	{
		$year = (int) $this->input->get('year');
		$month = (int) $this->input->get('month');
		$events_types_id = (int) $this->input->get('events_types_id');

		if ($year < 2000 || $year > 2100 || $month < 0 || $month > 12) {
			show_404();
		}

		// Load events_labels
		$events_labels = $this->autoload_model->reverse_array(
			$this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events_labels', [
				'status' => 1
			], [
				['table' => 'events as n', 'condition' => 't.id = n.events_labels_id AND n.status = 1', 'type' => 'inner']
			])
		);
		$GLOBALS['events_labels'] = $events_labels;

		// Load ALL events in selected year — to compute months_with_events:
		$cond_array_all = [
			'status' => 1,
			'inc_date_start >=' => strtotime("{$year}-01-01 00:00:00"),
			'inc_date_start <=' => strtotime("{$year}-12-31 23:59:59")
		];

		$join_array = [
			['table' => 'events_locations as el', 'condition' => 't.locations_id = el.id AND el.status = 1', 'type' => 'left'],
			['table' => 'countries as c', 'condition' => '((c.id = t.countries_id AND t.countries_id > 0) OR (c.id = el.countries_id AND t.countries_id IS NULL)) AND c.status = 1', 'type' => 'left'],
			['table' => 'countries_texts as ct', 'condition' => 'ct.id = c.id AND ct.langs_id = ' . @$GLOBALS['current_lang']['id'], 'type' => 'left']
		];

		$this->db->group_by('t.id');
		$this->db->select('t.*, tt.*, el.city as location_city, ct.name as country');
		$this->db->order_by('t.inc_date_start', 'ASC');

		$events_all_in_year = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array_all, $join_array);

		// Compute months_with_events:
		$months_with_events = [];
		foreach ($events_all_in_year as $event) {
			$event_ts = (int) $event['inc_date_start'];
			if ($event_ts > 0) {
				$m = (int) date('n', $event_ts);
				$months_with_events[$m] = true;
			}
		}
		$months_with_events = array_keys($months_with_events);

		if ($month == 0) {
			if (!empty($months_with_events)) {
				$month = $months_with_events[0];
			} else {
				$month = 1;
			}
		}
		// Now load events for selected year+month:
		$cond_array = [
			'status' => 1,
			'inc_date_start >=' => strtotime("{$year}-{$month}-01 00:00:00"),
			'inc_date_start <=' => strtotime("{$year}-{$month}-01 00:00:00 +1 month -1 second")
		];

		$this->db->group_by('t.id');
		$this->db->select('t.*, tt.*, el.city as location_city, ct.name as country');
		$this->db->order_by('t.inc_date_start', 'ASC');

		$events = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array);

		// Enrich events
		enrich_events($this, $events, $events_labels);

		// Render HTML
		$data['events'] = $events;
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$this->uri->segment(2), @$GLOBALS['current_lang']['id']);
		$data['events_types_id'] = $events_types_id;
		$data['lang_alias'] = @$GLOBALS['lang_alias'];
		$data['events_alias'] = @$GLOBALS['lang_alias'] . @$data['item_page']['alias'] . '/';
		$data['settings'] = @$GLOBALS['settings'];
		$data['translations'] = @$GLOBALS['translations'];

		$html = $this->load->view('site/blocks/events_cards_ajax', $data, true);

		// Return as JSON:
		$response = [
			'html' => $html,
			'months_with_events' => $months_with_events,
			'initial_month' => $month
		];

		header('Content-Type: application/json');
		echo json_encode($response);
	}
}
