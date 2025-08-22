<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');

if (!function_exists('get_notifications')) {
	function get_notifications()
	{
		$CI =& get_instance();
		$CI->load->model('Notifikasi_model');

		$notif = [];

		if ($CI->session->userdata('is_logged_in')) {
			$role = $CI->session->userdata('user')['role'];
			$user_id = $CI->session->userdata('user')['id'];

			if ($role == 'Administrator') {
				$notif = $CI->Notifikasi_model->get_unread_by_role('Administrator');
			} else if ($role == 'Wali Santri') {
				// $notif = $CI->Notifikasi_model->get_user_notifications($user_id);
				$notif = $CI->Notifikasi_model->get_unread_by_role('Wali Santri');
			}
		}

		return $notif;
	}
}
