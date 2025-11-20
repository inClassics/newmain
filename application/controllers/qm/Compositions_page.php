<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Compositions_page extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        require('common/construct.php');
        $this->sort_info             = array('field' => 'sort_order', 'type' => 'DESC');
        $this->sortable                = true;
        $this->controller_name        = 'Compositions_page';
        $this->width_item            = 12;
        $this->front_link            = '{item_page_alias}/{alias}';
        $this->front_controllers_id    = 13;
        $this->depends_array_lang     = array();
        $this->depends_array         = array();
        require('common/construct_2.php');

        $this->fields        = array(
            'image'                    => array('type' => 'image',    'label' => 'Image', 'tab' => 'images'),
            'images'                => array('type' => 'images_ckfinder',    'label' => 'Images', 'table' => 'galleries_images', 'tab' => 'images'),
            'images_view' => array(
                'type' => 'select',
                'label' => 'Gallery type',
                'options' => $GLOBALS['gallery_type'],
                'null_option' => false,
                'tab' => 'images'
            ),
            'status'                => array('type' => 'select',    'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
        );

        $this->fields_lang    = array(
            'name'                    => array('type' => 'text',     'label' => 'Name', 'required' => true, 'table_show' => true, 'tab' => ''),
            'alias'                    => array('type' => 'text',     'label' => 'Alias', 'required' => true, 'tab' => ''),
            'h1'                    => array('type' => 'text',     'label' => 'Title (h1)', 'tab' => 'info'),
            'content'                => array('type' => 'textarea', 'label' => 'Content', 'ckeditor' => true, 'tab' => ''),
            'content_additional'                => array('type' => 'content',    'label' => 'Additional Content', 'tab' => 'additional_content',  'content_types' => array('text', 'images', 'chess', 'newests', 'cards')),
            'seo_title'                => array('type' => 'text',     'label' => 'SEO Title', 'tab' => 'info'),
            'seo_keywords'            => array('type' => 'text',     'label' => 'SEO Keywords', 'tab' => 'info'),
            'seo_description'        => array('type' => 'text',     'label' => 'SEO Description', 'tab' => 'info')
        );

        $this->fields_tabs[] = array('name' => 'Content', 'alias' => '');
        $this->fields_tabs[] = array('name' => 'Images', 'alias' => 'images');
        $this->fields_tabs[] = array('name' => 'Info', 'alias' => 'info');
        $this->fields_tabs[] = array('name' => 'Additional Content', 'alias' => 'additional_content');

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
}
