<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Singles extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        require('common/construct.php');
        $this->sort_info             = array('field' => 'date', 'type' => 'DESC');
        $this->controller_name        = 'Singles';
        $this->front_link            = '{item_page_alias}/{alias}';
        $this->front_controllers_id    = 12;
        $this->depends_array_lang     = array('albums' => true);
        $this->depends_array         = array('albums' => array());
        require('common/construct_2.php');
        $this->fields        = array(
            'albums_id'        => array('type' => 'select',     'label' => 'Album of a single', 'options' => @$this->fields_depends['albums'], 'nullified' => true, 'filter' => true),
            'date'                    => array('type' => 'datetime',        'label' => 'Publish Date', 'date' => true, 'table_show' => true),
            'services'                => array('type' => 'textarea',        'label' => 'Services'),
            'spotify'                => array('type' => 'text',            'label' => 'Spotify'),
            'shop_link'                => array('type' => 'text',            'label' => 'Shop Link (buy CD)'),

            'image'                    => array('type' => 'image',    'label' => 'Single Cover Art'),
            'youtube_1_embed'                => array(
                'type' => 'textarea',
                'label' => 'Youtube Embed - Piece performance',
            ),
            'youtube_2_embed'                => array(
                'type' => 'textarea',
                'label' => 'Youtube Embed - Behind the scenes',

            ),
            'images_score'                    => array('type' => 'images',     'label' => 'Score Images', 'table' => 'singles_images', 'path' => '/uploads/singles/', 'max_width' => 5000, 'max_height' => 5000, 'max_size' => 5000, 'width' => 640, 'height' => 640, 'thumb' => true, 'allowed_types' => 'jpg|png|jpeg'),
            'file'  => array('type' => 'file',     'label' => 'Score download file'),
            'performers_ids'        => array('type' => 'select_multiple',    'label' => 'Performers', 'table' => 'persons', 'lang' => true, 'empty' => true),
            'status'                => array('type' => 'select',            'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
        );

        $this->fields_lang    = array(
            'name'                    => array('type' => 'text',     'label' => 'Name', 'required' => true, 'table_show' => true),
            'alias'                    => array('type' => 'text',     'label' => 'Alias', 'required' => true),
            'h1'                    => array('type' => 'text',     'label' => 'Title (h1)', 'tab' => 'info'),
            'label'                    => array('type' => 'text',    'label' => 'Label'),
            'content'                => array('type' => 'textarea', 'label' => 'About the piece', 'ckeditor' => true),
            'tracks'                => array('type' => 'textarea', 'label' => 'Tracks', 'ckeditor' => true),
            'quotes'                => array('type' => 'textarea', 'label' => 'Quotes (within ' . htmlspecialchars('<hr>') . ')', 'ckeditor' => true),
            'seo_title'                => array('type' => 'text',     'label' => 'SEO Title', 'tab' => 'info'),
            'seo_keywords'            => array('type' => 'text',     'label' => 'SEO Keywords', 'tab' => 'info'),
            'seo_description'        => array('type' => 'text',     'label' => 'SEO Description', 'tab' => 'info')
        );

        $this->fields_tabs[] = array('name' => 'Info', 'alias' => 'info');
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
