<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 */
class Dashboard extends CI_Controller
{
    protected function requireLogin()
    {
        if (! $this->session->userdata('is_logged_in')) {
            redirect('login');
        }
    }

    protected function requireRole($role)
    {
        $this->requireLogin();

        if ($this->session->userdata('role') !== $role) {
            redirect($this->session->userdata('role') === 'admin' ? 'dashboard/admin' : 'dashboard/user');
        }
    }

    public function index()
    {
        $this->requireLogin();

        redirect($this->session->userdata('role') === 'admin' ? 'dashboard/admin' : 'dashboard/user');
    }

    public function admin()
    {
        $this->requireRole('admin');

        $this->load->view('dashboard/index', array(
            'page_title' => 'Dashboard Admin',
        ));
    }

    public function user()
    {
        $this->requireLogin();

        $this->load->view('dashboard/index', array(
            'page_title' => 'Dashboard User',
        ));
    }
}
