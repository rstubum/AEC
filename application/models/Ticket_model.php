<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ticket_model extends CI_Model {

    public function get_all_with_event($event_id = null)
    {
        $this->db
            ->select('tickets.*, events.title as event_title')
            ->from('tickets')
            ->join('events', 'events.id = tickets.event_id', 'left');

        if ($event_id !== null) {
            $this->db->where('tickets.event_id', $event_id);
        }

        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->select('tickets.*, events.title as event_title')
            ->from('tickets')
            ->join('events', 'events.id = tickets.event_id', 'left')
            ->where('tickets.id', $id)
            ->get()
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert('tickets', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('tickets', $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete('tickets');
    }

    public function reduce_stock($ticket_id, $qty)
    {
        return $this->db
            ->set('stock', 'stock - '.$qty, false)
            ->where('id', $ticket_id)
            ->where('stock >=', $qty) // ⬅️ pengaman stok minus
            ->update('tickets');
    }

      public function count_available_tickets($event_id) {
        $this->db->select_sum('stock');
        $this->db->where('event_id', $event_id);
        $result = $this->db->get('tickets')->row();
        return $result->stock ?: 0;
    }

        public function get_tickets_by_event($event_id) {
        return $this->db->get_where('tickets', ['event_id' => $event_id])->result();
    }
}
