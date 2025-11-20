<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Visit_tracker
{
    public function track_visit()
    {
        $CI = &get_instance();
        $CI->load->database();
        $CI->load->library('session');

        if (!empty($GLOBALS['current_admin']) || strpos($CI->uri->uri_string(), $GLOBALS['admin_root_url']) === 0) {
            return; // 🚫 Do nothing if in admin panel
        }

        // Function to anonymize IP (removes last part)
        function anonymize_ip($ip)
        {
            return preg_replace('/(\d+)\.\d+$/', '$1.xxx', $ip);
        }

        // Check if session is initialized
        if (!$CI->session->userdata('visit_start')) {
            $CI->session->set_userdata('visit_start', time());
            $CI->session->set_userdata('pages_visited', []);
        }

        $session_id = $CI->session->userdata('session_id') ?: bin2hex(random_bytes(16));
        $ip_address = anonymize_ip($CI->input->ip_address());
        $user_agent = $CI->input->user_agent();
        $referrer_url = $CI->input->server('HTTP_REFERER') ?? 'Direct';
        $visited_page = $CI->uri->uri_string();
        $visit_timestamp = date('Y-m-d H:i:s');

        // Get visited pages from session
        $pages_visited = $CI->session->userdata('pages_visited');

        // Check if session was already recorded in database
        $existing_visit = $CI->db->where('session_id', $session_id)->get('visit_logs')->row_array();

        if (!$existing_visit) {
            // First visit of the session → Insert new visit
            $data = [
                'session_id' => $session_id,
                'ip_address' => $ip_address,
                'user_agent' => $user_agent,
                'referrer_url' => $referrer_url,
                'visited_page' => $visited_page,
                'visit_timestamp' => $visit_timestamp,
                'is_single_page_visit' => 1, // Assume single-page visit
                'session_duration' => 0
            ];
            $CI->db->insert('visit_logs', $data);

            // Store session tracking in CI session
            $CI->session->set_userdata('session_id', $session_id);
            $CI->session->set_userdata('pages_visited', [$visited_page]); // Track pages
        } else {
            // Update session duration and mark as multi-page visit if needed
            $session_duration = time() - $CI->session->userdata('visit_start');

            if (!in_array($visited_page, $pages_visited)) {
                $pages_visited[] = $visited_page;
                $CI->session->set_userdata('pages_visited', $pages_visited);
            }

            $CI->db->where('session_id', $session_id)
                ->update('visit_logs', [
                    'is_single_page_visit' => count($pages_visited) > 1 ? 0 : 1,
                    'session_duration' => $session_duration
                ]);
        }
    }
}
