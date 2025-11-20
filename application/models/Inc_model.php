<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inc_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function save_email_subscription_backup($data)
    {
        return $this->db->insert('newsletter', $data);
    }

    public function get_email_subscription_backup()
    {

        $query = $this->db->get('newsletter');
        return $query->result_array();
    }

    // public function log_visit($visited_page)
    // {
    //     $session_id = session_id(); // Get the PHP session ID
    //     $ip_address = $this->input->ip_address();
    //     $user_agent = $this->input->user_agent();
    //     $referrer = $this->input->server('HTTP_REFERER') ?? 'Direct';
    //     $visit_timestamp = date('Y-m-d H:i:s');

    //     // Get session start time
    //     if (!$this->session->userdata('visit_start_time')) {
    //         $this->session->set_userdata('visit_start_time', time());
    //     }
    //     $session_start_time = $this->session->userdata('visit_start_time');

    //     // Check if this session has already been logged
    //     $existing_visit = $this->db->where('session_id', $session_id)->get('visit_logs')->row_array();

    //     if (!$existing_visit) {
    //         // First page visit in session → Insert new visit record
    //         $data = [
    //             'session_id' => $session_id,
    //             'ip_address' => $ip_address,
    //             'user_agent' => $user_agent,
    //             'referrer_url' => $referrer,
    //             'visited_page' => $visited_page, // Store first page
    //             'visit_timestamp' => $visit_timestamp,
    //             'is_single_page_visit' => 1, // Assume single page visit initially
    //             'session_duration' => 0
    //         ];
    //         $this->db->insert('visit_logs', $data);
    //     } else {
    //         // If visiting another page, update session duration and set multi-page visit
    //         $session_duration = time() - $session_start_time;

    //         $this->db->where('session_id', $session_id)
    //             ->update('visit_logs', [
    //                 'is_single_page_visit' => 0, // More than one page visited
    //                 'session_duration' => $session_duration
    //             ]);
    //     }

    //     // Update session variable for pages visited
    //     $pages_visited = $this->session->userdata('pages_visited') ?? 0;
    //     $this->session->set_userdata('pages_visited', $pages_visited + 1);
    // }
    /**
     * Get visit statistics
     */
    public function get_visit_statistics()
    {

        $query = $this->db->query("
            SELECT 
                COUNT(*) AS total_visits, 
                SUM(is_single_page_visit) AS bounce_count,
                AVG(session_duration) AS avg_duration
            FROM visit_logs
        ");
        return $query->row_array();
    }

    /**
     * Get recent visits
     */
    public function get_recent_visits($limit = 10)
    {
        return $this->db->order_by('visit_timestamp', 'DESC')
            ->limit($limit)
            ->get('visit_logs')
            ->result_array();
    }

    public function newsletter_save_subscriber($data)
    {
        return $this->db->insert('newsletter', $data);
    }

    public function newsletter_get_subscriber()
    {

        $query = $this->db->get('newsletter');
        return $query->result_array();
    }
}
