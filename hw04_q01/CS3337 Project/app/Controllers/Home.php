<?php

namespace App\Controllers;
use App\Models\ProductType_Model;
use App\Models\Unit_Model;
use App\Models\Part_Model;
use App\Models\Product_Model;
use App\Models\ProductPart_Model;

class Home extends BaseController
{
    public function index(): string {
        return view('Register.html');
    }

    public function send() {
        $data = [
            'Fname' => $this->request->getPost('Fname'),
            'Lname' => $this->request->getPost('Lname'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'password_confirmation' => $this->request->getPost('password_confirmation'),
        ];

        return view('Process-Register', $data);
    }

    public function retrieve() {
        return view('Login.php');
    }

    public function success() {
        return view('Register-Success.html');
    }

    public function successlogin() {
        return view('HomePage.html');
    }

    public function database() {
        $model = new ProductType_Model();
        $model2 = new Unit_Model();
        $model3 = new Part_Model();
        $model4 = new Product_Model();
        $model5 = new ProductPart_Model();

        $data['producttype'] = $model->getAll();
        $data['unit'] = $model2->getAll();
        $data['part'] = $model3->getAll();
        $data['product'] = $model4->getAll();
        $data['productpart'] = $model5->getAll();

        return view('Product_View', $data);

    }

}
