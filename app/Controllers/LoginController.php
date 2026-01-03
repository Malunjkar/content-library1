<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class LoginController extends BaseController
{
    private $detail=" ";
    public function __construct() {
        helper(['url', 'form']);
        $this->session = \Config\Services::session();
    }

    public function loginpage()
    {
        return view('Login_credentials/login');
    }

    public function registerpage()
    {
        return view('Login_credentials/register');
    }

    public function insert_into_register()
    {
        $data=[
            'email'=>$this->request->getVar('email'),
            'password'=>$this->request->getVar('password'),
            'repassword'=>$this->request->getVar('repassword'),
        ];

       // dd($data);
        $model = new \App\Models\RegisterModel();
        $Model = model('RegisterModel');
        $model->insert($data);
        return $this->response->redirect(site_url('login'));
    }

    public function checklogincredentials()
    {
       
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password'); 
        if ($username === 'Akshay' && $password === 'pass') {
            $this->session->set([
                'username' => $username,
                'isLoggedIn' => true,
                'role' => 'admin'
            ]);
            ?>
            <script>alert("Admin login successful")</script>
            <?php
            return redirect()->to('adminhome');  // or wherever your admin dashboard is
        }
        $model = new \App\Models\CheckLoginModel();
        $username_exists = $model->checkIfExists($username,$password);
        
        if($username_exists)
        {
            ?>
            <script> alert("login successful")</script>
            
            <?php
            $this->session->set([
                'username' => $username,
                'isLoggedIn' => true
            ]);

            $this->session->set([
                'password' => $password,
                'isLoggedIn' => true
            ]);

            $printusername=$this->session->get('username');
            $printpassword=$this->session->get('password');
            
            //echo $printusername;
            //echo $printpassword;
            $data['detail'] = [$printusername, $printpassword];
            return view('User/userhome',$data);
        }
        else
        {
            ?>
            <script> alert("username or password not found plz register properly")</script>
            <?php 
             $this->session->setFlashdata('error', 'Invalid login credentials');
            return view('Login_credentials/register');
        }
    }
    public function adminDashboard()
    {
        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'admin') {
            return redirect()->to('login')->with('error', 'Unauthorized access');
        }

        return view('Admin/admin_dashboard');
    }

    public function logout()
    { 
        echo "logout";
        $this->session->destroy();
        return $this->response->redirect(site_url('home'));

    }

    public function checkkey()
    {
        $key1="Sharad@8989";
        $key2 = $this->request->getVar('key');

        if($key1==$key2)
        {
            return $this->response->redirect(site_url('adminhome'));
        }
        else
        {
            ?>
            <script> alert("access key does not match")</script>
            <?php 
            
            return view('Admin/Adminkey/adminkey');
        }
    }
}
