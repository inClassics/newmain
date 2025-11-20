<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Newsletter extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        require('common/construct.php');
        // $this->sort_info             = array('field' => 'sort_order', 'type' => 'ASC');
        $this->sortable             = false;
        $this->controller_name        = 'Newsletter Subscribers';

        require('common/construct_2.php');
        $this->fields        = array(
            'first_name'                    => array('type' => 'text',     'label' => 'Name', 'required' => true, 'table_show' => true),
            'email'                    => array('type' => 'text',     'label' => 'Email', 'required' => true, 'table_show' => true),
            'subscribed_at'                    => array('type' => 'text',     'label' => 'Subscription date', 'required' => true, 'table_show' => true),
        );



        require('common/construct_3.php');
    }



    public function index($num = '')
    {
        require('common/index.php');
    }
    public function create()
    {
        require('common/create.php');
    }
    public function edit($id = '')
    {
        require('common/edit.php');
    }
    public function delete($id = '')
    {
        require('common/delete.php');
    }

    public function export_subscriptions_csv()
    {
        $this->load->model('Inc_model');
        // Fetch subscriptions from the database
        $subscriptions = $this->Inc_model->newsletter_get_subscriber(); // Assuming this returns an array of subscriptions
        $homepageLink = str_replace(['.', '-'], '_', parse_url(base_url(), PHP_URL_HOST)); // Replaces dots and hyphens

        // Set headers to prompt download as CSV file with a compatible name
        $fileName = "Newsletter_Subscribers_" . $homepageLink . ".csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // // Open output stream for writing
        $output = fopen('php://output', 'w');

        // // Add column headings

        fputcsv($output, ['Name', 'Email', 'Subscribed at']);

        // // Add rows to the CSV for each subscription
        foreach ($subscriptions as $subscription) {
            fputcsv($output, [$subscription['first_name'], $subscription['email'], $subscription['subscribed_at']]);
        }

        // // Close output stream
        fclose($output);
    }

    public function submit_email_form_backup()
    {
        $this->load->library('form_validation');
        $this->load->model('Inc_model');

        // Set validation rules for all fields
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[newsletter.email]', [
            'is_unique' => 'The email is already subscribed.'
        ]);
        $this->form_validation->set_rules('first_name', 'First Name', 'trim');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim');
        $this->form_validation->set_rules('phone', 'Phone', 'trim');


        if ($this->form_validation->run() == FALSE) {
            // Return validation error messages
            echo json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]);
        } else {
            $data = [
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),

            ];

            if ($this->Inc_model->newsletter_save_subscriber($data)) {
                // Return success message
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Thank you for subscribing!'
                ]);
            } else {
                // Return general error message
                echo json_encode([
                    'status' => 'error',
                    'message' => 'An error occurred while saving your subscription.'
                ]);
            }
        }
    }
}
