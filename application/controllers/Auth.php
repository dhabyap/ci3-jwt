<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{


	public function __construct()
	{
		parent::__construct();
		$this->load->model('CookieModel');
	}

	public function login()
	{
		$cookie = $this->getCookie();
		if (!empty($cookie)) {
			redirect('home');
		} else {
			$this->load->view('auth/login');
		}
	}

	public function submit()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		if ($username === 'admin' && $password === 'password') {
			// Buat cookie
			$this->CookieModel->createCookie($username);

			$response = [
				'success' => true,
				'message' => 'Login berhasil'
			];
		} else {
			$response = [
				'success' => false,
				'message' => 'Username atau password salah'
			];
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	public function logout()
	{
		$this->CookieModel->deleteCookie();
		redirect('auth/login');
	}

	public function getCookie()
	{
		return $this->CookieModel->getCookie();
	}
}
