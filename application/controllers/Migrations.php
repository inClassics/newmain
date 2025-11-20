<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Migrations extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		exit();
	}

	public function index() {}

	public function b() {}

	public function translations()
	{
		exit();
		$this->db->query('ALTER TABLE `translations_texts` ADD FOREIGN KEY (`id`) REFERENCES `translations`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');
		$this->db->query('ALTER TABLE `translations_texts` ADD FOREIGN KEY (`langs_id`) REFERENCES `langs`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');
		$this->db->query('DELETE FROM `translations` WHERE `id` > 0');
		$this->db->query('ALTER TABLE `translations` AUTO_INCREMENT = 1');
		$this->db->query("
			INSERT INTO `translations` (`id`, `name`, `alias`, `creation_date`, `update_date`, `sort_order`, `status`) VALUES
			(1, NULL, 'copyright', 1651579642, NULL, 0, 1),
			(2, NULL, 'performers_title', 1654773305, NULL, 0, 1),
			(3, NULL, 'tracks_title', 1654773318, 1654773343, 0, 1),
			(4, NULL, 'calendar_days', 1655735179, 1661781335, 0, 1),
			(5, NULL, 'calendar_months', 1655735195, 1661788726, 0, 1),
			(6, NULL, 'events_past', 1655735311, 1666366442, 0, 1),
			(7, NULL, 'also', 1655735323, 1668768654, 0, 1),
			(8, NULL, 'see_all', 1655735354, 1668768750, 0, 1),
			(9, NULL, 'tickets', 1655735379, 1668768936, 0, 1),
			(10, NULL, 'program', 1668769252, NULL, 0, 1),
			(11, NULL, 'intermission', 1668769281, NULL, 0, 1),
			(12, NULL, 'all', 1668769461, NULL, 0, 1),
			(13, NULL, 'country', 1668769498, NULL, 0, 1),
			(14, NULL, 'list', 1668769596, NULL, 0, 1),
			(15, NULL, 'calendar', 1668769616, NULL, 0, 1),
			(16, NULL, 'category', 1668769758, NULL, 0, 1),
			(17, NULL, 'events', 1668769809, NULL, 0, 1),
			(18, NULL, 'read_more', 1668769999, NULL, 0, 1),
			(19, NULL, 'new_item', 1668770064, NULL, 0, 1),
			(20, NULL, 'languages', 1668770287, NULL, 0, 1),
			(21, NULL, 'reviews_and_impressions', 1668770426, NULL, 0, 1),
			(22, NULL, 'listen_online', 1668770484, NULL, 0, 1),
			(23, NULL, 'buy_cd', 1668770549, NULL, 0, 1),
			(24, NULL, 'label', 1668770606, NULL, 0, 1),
			(25, NULL, 'release_year', 1668770646, NULL, 0, 1),
			(26, NULL, 'download', 1668770728, NULL, 0, 1),
			(27, NULL, 'footer_title', 1668770895, NULL, 0, 1),
			(28, NULL, 'footer_email_button', 1668770966, NULL, 0, 1),
			(29, NULL, 'developers', 1668771034, NULL, 0, 1),
			(30, NULL, 'email', 1668771114, NULL, 0, 1),
			(31, NULL, 'popup_email_title', 1668771192, NULL, 0, 1),
			(32, NULL, 'popup_email_button', 1668771220, NULL, 0, 1),
			(33, NULL, 'front_adm_edit_page', 1668771295, NULL, 0, 1),
			(34, NULL, 'front_adm_create_page', 1668771343, NULL, 0, 1),
			(35, NULL, 'front_adm_panel', 1668771371, NULL, 0, 1),
			(36, NULL, 'contacts_form_name', 1668771445, NULL, 0, 1),
			(37, NULL, 'contacts_form_email', 1668771465, NULL, 0, 1),
			(38, NULL, 'contacts_form_message', 1668771490, NULL, 0, 1),
			(39, NULL, 'contacts_form_send', 1668771508, NULL, 0, 1),
			(40, NULL, 'error_404', 1668771548, NULL, 0, 1),
			(41, NULL, 'footer_form_success', 1668771603, NULL, 0, 1),
			(42, NULL, 'footer_form_error', 1668771624, NULL, 0, 1)
		");

		if (!empty($GLOBALS['langs'][1])) {
			$this->db->query("
				INSERT INTO `translations_texts` (`id`, `langs_id`, `value`, `status_lang`) VALUES
				(1, 1, '© Kremerata Baltica', 1),
				(2, 1, 'Performers', 1),
				(3, 1, 'Tracks', 1),
				(4, 1, 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday, Sunday', 1),
				(5, 1, 'January, February, March, April, May, June, July, August, September, October, November, December', 1),
				(6, 1, 'past', 1),
				(7, 1, 'Also', 1),
				(8, 1, 'See all', 1),
				(9, 1, 'Tickets', 1),
				(10, 1, 'Program', 1),
				(11, 1, 'Intermission', 1),
				(12, 1, 'All', 1),
				(13, 1, 'Country', 1),
				(14, 1, 'List', 1),
				(15, 1, 'Calendar', 1),
				(16, 1, 'Category', 1),
				(17, 1, 'Events', 1),
				(18, 1, 'Read more', 1),
				(19, 1, 'New', 1),
				(20, 1, 'Languages', 1),
				(21, 1, 'Reviews and impressions', 1),
				(22, 1, 'Listen Online', 1),
				(23, 1, 'Buy CD', 1),
				(24, 1, 'Label', 1),
				(25, 1, 'Release Year', 1),
				(26, 1, 'Download', 1),
				(27, 1, 'Join Us', 1),
				(28, 1, 'Sign up to our emails', 1),
				(29, 1, 'Websites for musicians', 1),
				(30, 1, 'E-mail', 1),
				(31, 1, 'Sign up to our emails', 1),
				(32, 1, 'Subscribe', 1),
				(33, 1, 'Edit page', 1),
				(34, 1, 'Create new', 1),
				(35, 1, 'Admin Panel', 1),
				(36, 1, 'Your Name', 1),
				(37, 1, 'Your Email', 1),
				(38, 1, 'Your Message', 1),
				(39, 1, 'SEND', 1),
				(40, 1, 'Error 404', 1),
				(41, 1, 'Success', 1),
				(42, 1, 'Error', 1)
			");
		}

		if (!empty($GLOBALS['langs'][2])) {
			$this->db->query("
				INSERT INTO `translations_texts` (`id`, `langs_id`, `value`, `status_lang`) VALUES
				(1, 2, '© Kremerata Baltica', 1),
				(2, 2, 'Performers', 1),
				(3, 2, 'Tracks', 1),
				(4, 2, 'Pirmdiena, Otrdiena, Trešdiena, Ceturtdiena, Piektdiena, Sestdiena, Svētdiena', 1),
				(5, 2, 'Janvāris, Februāris, Marts, Aprīlis, Maijs, Jūnijs, Jūlijs, Augusts, Septembris, Oktobris, Novembris, Decembris', 1),
				(6, 2, 'pagātne', 1),
				(7, 2, 'Arī', 1),
				(8, 2, 'Skatīt visu', 1),
				(9, 2, 'Biļetes', 1),
				(10, 2, 'Programma', 1),
				(11, 2, 'Starpbrīdis', 1),
				(12, 2, 'Visi', 1),
				(13, 2, 'Valsts', 1),
				(14, 2, 'Sarakstu', 1),
				(15, 2, 'Kalendārs', 1),
				(16, 2, 'Kategorija', 1),
				(17, 2, 'Pasākumi', 1),
				(18, 2, 'Lasīt vairāk', 1),
				(19, 2, 'Jaunumi', 1),
				(20, 2, 'Valodas', 1),
				(21, 2, 'Pārskati un iespaidi', 1),
				(22, 2, 'Klausies tiešsaistē', 1),
				(23, 2, 'Pirkt CD', 1),
				(24, 2, 'Izdevniecība', 1),
				(25, 2, 'Izdošanas gads', 1),
				(26, 2, 'Lejupielādējiet', 1),
				(27, 2, 'Pievienojies mums', 1),
				(28, 2, 'Reģistrējieties mūsu e-pastos', 1),
				(29, 2, 'Tīmekļa vietnes mūziķiem', 1),
				(30, 2, 'E-pasts', 1),
				(31, 2, 'Reģistrējieties mūsu e-pastos', 1),
				(32, 2, 'Abonēt', 1),
				(33, 2, 'Rediģēt lapu', 1),
				(34, 2, 'Izveidot jaunu', 1),
				(35, 2, 'Administrēšanas panelis', 1),
				(36, 2, 'Jūsu vārds', 1),
				(37, 2, 'Jūsu e-pasts', 1),
				(38, 2, 'Jūsu Vēstījums', 1),
				(39, 2, 'SŪTĪT', 1),
				(40, 2, 'Kļūda 404', 1),
				(41, 2, 'Panākumi', 1),
				(42, 2, 'Kļūda', 1)
			");
		}
	}
}
