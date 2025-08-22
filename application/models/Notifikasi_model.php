<?php

class Notifikasi_model extends CI_Model
{
	public function get_unread_by_role($role = 'admin')
	{
		$this->db->select('n.*');
		$this->db->from('notifications n');
		$this->db->where('n.target_role', $role);
		$this->db->join('notification_reads nr', 'nr.notification_id = n.id', 'left');
		$this->db->where('nr.id IS NULL');
		$this->db->order_by('n.created_at', 'DESC');

		return $this->db->get()->result();
	}


	public function get_user_notifications($user_id)
	{
		$this->db->select('n.*, IF(nr.id IS NULL, 0, 1) as is_read');
		$this->db->from('notifications n');
		$this->db->where('n.target_role', 'user');
		$this->db->join('notification_reads nr', 'nr.notification_id = n.id AND nr.user_id = ' . $user_id, 'left');
		$this->db->order_by('n.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function mark_as_read($notification_id, $user_id)
	{
		$exists = $this->db->get_where('notification_reads', [
			'notification_id' => $notification_id,
			'user_id' => $user_id
		])->row();

		if (!$exists) {
			$this->db->insert('notification_reads', [
				'notification_id' => $notification_id,
				'user_id' => $user_id
			]);
		}
	}

	public function create($target_role, $title, $message, $link = null)
	{
		$this->db->insert('notifications', [
			'target_role' => $target_role,
			'title' => $title,
			'message' => $message,
			'link' => $link
		]);
	}
}
