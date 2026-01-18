<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Event_model');
    }

    /**
     * EVENT LIST (HOME / EVENTS)
     */
    public function index()
    {
        $data['title']  = 'Event Aktif';
        $data['events'] = $this->Event_model->get_active_events();

        $this->load->view('user/layout/header', $data);
        $this->load->view('user/layout/navbar');
        $this->load->view('user/event/list', $data);
        $this->load->view('user/layout/footer');
    }

    /**
     * EVENT DETAIL
     */
    public function detail($id)
    {
        $result = $this->Event_model->get_event_with_tickets($id);

        if (!$result) {
            show_404();
        }

        $data['event']   = $result['event'];
        $data['tickets'] = $result['tickets'];
        $data['title']   = $data['event']->title;

        $this->load->view('user/layout/header', $data);
        $this->load->view('user/layout/navbar');
        $this->load->view('user/event/detail', $data);
        $this->load->view('user/layout/footer');
    }
}
