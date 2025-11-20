<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Upload_files extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$GLOBALS['admin_ajax'] = true;
		$this->load->model('admin_model');
		/*/
		$this->load->library('s3');
		$this->load->library('s3_upload');
		$this->load->library('image_library');
		
		$this->bucket_name 	= '';
		/*/
	}

	public function index() {}

	public function upload_images()
	{
		$return['status']			= 0;
		$return['image_input_id']	= @$_POST['image_input_id'];
		$return['name']				= @$_POST['name'];
		$return['html']				= '';
		$return['images']			= array();
		$return['error']			= 'Unknown error';
		$return['errors']			= '';

		if (@$_POST['table']) {
			if (isset($_FILES['images'])) {
				$count = count($_FILES['images']['name']);

				$temp_files = $_FILES;
				$count = count($_FILES['images']['name']);
				$counter = 10;

				for ($i = 0; $i <= $count - 1; $i++) {
					if ($counter-- > 0) {
						$_FILES['image_input'] = array(
							'name'		=> @$_FILES['images']['name'][$i],
							'type'		=> @$_FILES['images']['type'][$i],
							'tmp_name'	=> @$_FILES['images']['tmp_name'][$i],
							'error'		=> @$_FILES['images']['error'][$i],
							'size'		=> @$_FILES['images']['size'][$i]
						);
						$field = json_decode(@$_POST['field_info'], true);
						$image_load = $this->autoload_model->upload_image('image_', 'input', @$field);

						if ($image_load['status'] == 1) {
							$insert_array = array(
								'image'			=>	$image_load['image_path'],
								'creation_date'	=>	time(),
								'sort_order'	=>	0,
								'status'		=>	1,
							);
							$insert = $this->db->insert(@$_POST['table'], $insert_array);
							if ($insert) {
								$id = $this->db->insert_id();
								$return['images'][]	= array('src' => $image_load['image_path'], 'id' => $id);
								$return['status']	= 1;
							}
						} else {
							$return['errors']		   .= @$image_load['error'];
						}
					}
				}
			} else {
				$return['error'] = 'No images';
			}
		} else {
			$return['error'] = 'No table in DB';
		}

		echo json_encode($return);
	}
}
