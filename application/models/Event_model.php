<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event_model extends CI_Model {

    public function get_all()
    {
        $this->db->select('events.*, categories.name as category_name');
        $this->db->from('events');
        $this->db->join('categories', 'categories.id = events.category_id', 'left');
        return $this->db->get()->result();
    }
    
    public function get_by_id($id)
    {
        return $this->db->get_where('events', ['id' => $id])->row();
    }

    public function count_all()
{
    return $this->db->count_all('events');
}


    public function insert($data)
    {
        return $this->db->insert('events', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('events', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('events');
    }

     public function get_active_events()
    {
        return $this->db
            ->where('status', 'aktif')
            ->order_by('event_date', 'ASC')
            ->get('events')
            ->result();
    }

    public function get_event_with_tickets($event_id)
{
    $event = $this->db
        ->where('id', $event_id)
        ->where('status', 'aktif')
        ->get('events')
        ->row();

    if (!$event) return null;

    $tickets = $this->db
        ->where('event_id', $event_id)
        ->get('tickets')
        ->result();

    return [
        'event'   => $event,
        'tickets' => $tickets
    ];
}

}
