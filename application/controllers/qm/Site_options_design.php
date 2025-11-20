<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Site_options_design extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        require('common/construct.php');
        $this->controller_name = 'Design options';
        require('common/construct_2.php');
        $this->fields_depends['type'] = array(
            0 => array('id' => 0, 'name' => 'Text'),
            1 => array('id' => 1, 'name' => 'HTML'),
            2 => array('id' => 2, 'name' => 'Image (file manager)'),
            3 => array('id' => 3, 'name' => 'File (file manager)'),
            4 => array('id' => 4, 'name' => 'Images'),
        );
        $this->fields_depends['yes__no']        = array(1 => array('id' => 1, 'name' => @$this->lang->line('adm_yes')),    0 => array('id' => 0, 'name' => @$this->lang->line('adm_no')));

        $this->fields = array(
            'name'       => array('type' => 'text', 'label' => 'Name', 'required' => true, 'table_show' => true),
            'alias'      => array('type' => 'text', 'label' => 'Alias', 'required' => true, 'table_show' => true),
            'status'     => array('type' => 'select', 'label' => 'Status', 'options' => $this->fields_depends['yes__no'], 'null_option' => true),

            'explainer'  => array('type' => 'textarea', 'label' => 'Explanation'),
            'type'       => array('type' => 'select', 'label' => 'Type', 'required' => true, 'options' => $this->fields_depends['type'], 'id' => 'type_select', 'null_option' => true),
            'text'       => array('type' => 'textarea', 'label' => 'Text', 'id' => 'type_0'),
            'html'       => array('type' => 'textarea', 'label' => 'HTML', 'id' => 'type_1', 'ckeditor' => true),
            'image'      => array('type' => 'image', 'label' => 'Image', 'id' => 'type_2'),
            'file'       => array('type' => 'file', 'label' => 'File', 'id' => 'type_3'),
            'images'     => array('type' => 'photos', 'label' => 'Images', 'id' => 'type_4'),
        );
        require('common/construct_3.php');
    }

    public function index($num = '')
    {
        $this->load->helper('form');
        $data['unit'] = $this->unit;
        $data['title_head'] = $this->controller_name;
        $data['items'] = $this->db->order_by('sort_order', 'ASC')->get($data['unit'])->result_array();
        $this->templates_admin->template_view($data, 'site_options_design/index');
    }

    public function create()
    {
        $this->load->helper('form');
        $data['unit'] = $this->unit;
        $data['title_head'] = $this->controller_name . ' (Create)';

        if ($this->input->post('item')) {
            $insert = array();
            foreach ($this->fields as $name => $field) {
                $insert[$name] = $this->input->post('item[' . $name . ']');
            }

            // Handle custom checkboxes
            $custom_checkboxes = [];
            if (isset($_POST['custom_checkboxes']) && is_array($_POST['custom_checkboxes'])) {
                foreach ($_POST['custom_checkboxes'] as $alias => $val) {
                    $custom_checkboxes[trim($alias)] = (int)$val;
                }
            }
            $insert['custom_checkboxes'] = json_encode($custom_checkboxes);

            $insert['creation_date'] = time();
            $insert['update_date'] = time();
            $insert['sort_order'] = $this->autoload_model->sort_order($data['unit']);
            $create = $this->db->insert($data['unit'], $insert);
            if ($create) {
                $this->session->set_flashdata('added', true);
                redirect('/' . $GLOBALS['admin_root_url'] . $this->unit . '/edit/' . $this->db->insert_id());
            } else {
                $data['added'] = false;
            }
        }


        $this->templates_admin->template_view($data, 'site_options_design/item_view');
    }

    public function edit($id = '')
    {
        $this->load->helper('form');
        $data['unit'] = $this->unit;
        $data['item'] = $this->autoload_model->get_item($data['unit'], $id);
        if (!$data['item']) {
            show_404();
        }

        if ($this->input->post('item')) {
            $update = array();
            foreach ($this->fields as $name => $field) {
                $update[$name] = $this->input->post('item[' . $name . ']');
            }

            // Handle custom checkboxes
            $custom_checkboxes = [];
            if (isset($_POST['custom_checkboxes']) && is_array($_POST['custom_checkboxes'])) {
                foreach ($_POST['custom_checkboxes'] as $alias => $val) {
                    $custom_checkboxes[trim($alias)] = (int)$val;
                }
            }
            $update['custom_checkboxes'] = json_encode($custom_checkboxes);
            $update['update_date'] = time();
            $this->db->where('id', $id)->update($data['unit'], $update);
            $this->session->set_flashdata('updated', true);
            redirect(current_url());
        }

        $data['title_head'] = '#' . $data['item']['id'] . ' - ' . $data['item']['name'];
        $this->templates_admin->template_view($data, 'site_options_design/item_view');
    }

    public function delete($id = '')
    {
        $data['unit'] = $this->unit;
        $data['item'] = $this->autoload_model->get_item($data['unit'], $id);

        if ($data['item']) {
            $this->db->where('id', $id)->delete($data['unit']);
            $this->session->set_flashdata('deleted_item', $id);
        }

        if (!empty($_SERVER['HTTP_REFERER'])) {
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            redirect('/' . $GLOBALS['admin_root_url'] . $this->unit);
        }
    }
}
