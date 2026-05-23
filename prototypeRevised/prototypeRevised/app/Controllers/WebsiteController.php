<?php

namespace App\Controllers;
use App\Models\UserModel;
use App\Models\ItemModel;
use App\Models\ShoppingCartModel;
use Picqer\Barcode\BarcodeGeneratorJPG;

class WebsiteController extends BaseController {

    public function showHomePG() {
        $userModel = new UserModel();
        $itemsModel = new ItemModel();

        $userIsLoggedIn = session()->get('user_id');

        $user = null;
        $userType = null;
        
        if ($userIsLoggedIn) {
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);
            $userType = session()->get('userType');
        }

        $selectedType = $this->request->getGet('type');
        $searchInput = $this->request->getGet('search');

        if (!empty($selectedType) && $selectedType != 'AllTypes') {
            $items = $itemsModel->where('type', $selectedType)->findAll();
        } elseif (!empty($searchInput)){
            $items = $itemsModel->like('name', $searchInput)->findAll();
        } else {
            $items = $itemsModel->findAll();
        }

        $noItemsMessage = '';

        if ((!empty($searchInput) || !empty($selectedType)) && empty($items)) {
            $noItemsMessage = 'No items found with that name.';
        }

        return view('HomePG', ['user' => $user, 'items' => $items, 'userType' => $userType, 'noItemsMessage' => $noItemsMessage, 'userIsLoggedIn' => $userIsLoggedIn]);
    }

    public function showLoginPG() {
        return view('LoginPG');
    }

    public function showSignUpPG() {
        return view('SignUpPG');
    }

    public function showAccountInfo() {
        $userModel = new UserModel();
        $userIsLoggedIn = session()->get('user_id');

        if (!$userIsLoggedIn) {
            return redirect()->to('HomePG');
        }

        $userId = session()->get('user_id');
        $user = $userModel->getUserById($userId);
        $userType = session()->get('userType');
     
        if (empty($user)) {
            return redirect()->to('HomePG');
        }

        return view('AccountInfo', ['user' => $user, 'userType' => $userType, 'userIsLoggedIn' => $userIsLoggedIn]);
     }

     public function exitAccountInfo() {
        $userModel = new UserModel();
        $itemsModel = new ItemModel();
        $userIsLoggedIn = session()->get('user_id');

        if ($userIsLoggedIn) {
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);
            $userType = session()->get('userType');
            $items = $itemsModel->findAll();
            return view('HomePG', ['user' => $user, 'userType' => $userType, 'items' => $items, 'userIsLoggedIn' => $userIsLoggedIn]);
        } else {
            return view('HomePG');
        }

     }

     public function editAccount() {
        $userModel = new UserModel();
        $userIsLoggedIn = session()->get('user_id');

        if (!$userIsLoggedIn) {
            return redirect()->to('LoginPG');
        }

        $userId = session()->get('user_id');
        $user = $userModel->getUserById($userId);
        $userType = session()->get('userType');

        if (empty($user)) {
            return redirect()->to('LoginPG');
        }

        return view('EditAccount', ['user' => $user, 'userIsLoggedIn' => $userIsLoggedIn, 'userType' => $userType]);
     }

     public function updateAccount() {
        $userModel = new UserModel();
        $validation = \Config\Services::validation();
        $userIsLoggedIn = session()->get('user_id');

        if (!$userIsLoggedIn) {
            return view('LoginPG');
        }

        $rules = [
            'username' => 'required',
            'email' => 'required|valid_email',
            'first_name' => 'required',
            'last_name' => 'required',
            'date_of_birth' => 'required|valid_date',
            'gender' => 'required|in_list[male,female,other]',
        ];

        if (!empty($this->request->getPost('password'))) {
            $rules['password'] = 'required|min_length[8]|regex_match[/[a-zA-Z].*[0-9]|[0-9].*[a-zA-Z]/]';
            $rules['password_confirm'] = 'matches[password]';
        }

        if (!$validation->setRules($rules)->run($this->request->getPost())) {
            return redirect()->to('editAccount')->with('validation', $validation);
        }

        $userId = session()->get('user_id');

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),  
            'date_of_birth' => $this->request->getPost('date_of_birth'),
            'gender' => $this->request->getPost('gender'),
        ];

        $newPassword = $this->request->getPost('password');
        $passwordConfirm = $this->request->getPost('password_confirm');

        if (!empty($newPassword) && $newPassword === $passwordConfirm) {
            $data['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $user = $userModel->getUserById($userId);
        $userType = session()->get('userType');

        if ($userModel->update($userId, $data)) {
            return view('AccountInfo', ['user' => $user, 'userIsLoggedIn' => $userIsLoggedIn, 'userType' => $userType]);
        } else {
            return redirect->to('LoginPG');
        }
     }

    public function processLogin() {
        $userModel = new UserModel();
        $itemsModel = new ItemModel();
    
        $validation = \Config\Services::validation();
    
        $rules = [
            'usernameOrEmail' => 'required',
            'password' => 'required',
        ];
    
        if (!$validation->setRules($rules)->run($this->request->getPost())) {
            return view('LoginPG', ['validation' => $validation]);
        }
    
        $usernameOrEmail = $this->request->getPost('usernameOrEmail');
        $password = $this->request->getPost('password');
    
        $user = $userModel->getUserByUsernameOrEmail($usernameOrEmail);
    
        if ($user && password_verify($password, $user['password'])) {
            session()->set('user_id', $user['id']);

            $userIsLoggedIn = session()->get('user_id');
            $userType = 'Customer';
    
            if (substr($user['email'], -10) === '@ccorp.net' || strpos($user['username'], 'CCORP-') === 0) {
                $userType = 'Employee';
            }

            session()->set('userType', $userType);
            $items = $itemsModel->findAll();
    
            return view('HomePG', ['userType' => $userType, 'user' => $user, 'items' => $items, 'userIsLoggedIn' => $userIsLoggedIn]);
        } else {
            return view('LoginPG', ['error' => 'Invalid username/email or password.']);
        }
    }
    
    public function processSignup() {
        $userModel = new UserModel();
    
        $validation = \Config\Services::validation();
    
        $rules = [
            'username' => 'required',
            'email' => 'required|valid_email',
            'password' => 'required|min_length[8]|regex_match[/[a-zA-Z].*[0-9]|[0-9].*[a-zA-Z]/]',
            'password_confirm' => 'matches[password]',
            'first_name' => 'required',
            'last_name' => 'required',
            'date_of_birth' => 'required|valid_date',
            'gender' => 'required|in_list[male,female,other]',
        ];
    
        if (!$validation->setRules($rules)->run($this->request->getPost())) {
            return redirect()->to('SignUpPG')->with('validation', $validation);
        }
    
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'date_of_birth' => $this->request->getPost('date_of_birth'),
            'gender' => $this->request->getPost('gender'),
        ];
    
        if ($userModel->createUser($data)) {
            return redirect()->to('LoginPG')->with('success', 'Account created successfully. You can now log in.');
        } else {
            return redirect()->to('SignUpPG')->with('error', 'Error creating the account.');
        }
    }

    public function showEditItem($itemId) {
        $itemsModel = new ItemModel();
        $userModel = new UserModel();
        $userIsLoggedIn = session()->get('user_id');

        if ($userIsLoggedIn) {
            $userType = session()->get('userType');
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);
        }

        $items = $itemsModel->find($itemId);
        
        if (empty($items)) {
            return redirect()->to('HomePG');
        }
        
        return view('EditItem', ['userType' => $userType, 'user' => $user, 'items' => $items, 'userIsLoggedIn' => $userIsLoggedIn]);
    }
    
    public function updateItem($itemId) {

        $itemsModel = new ItemModel();
        $userModel = new UserModel();
        $item = $itemsModel->find($itemId);

        if (empty($item)) {
            return redirect()->to('HomePG');
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
            'image_url' => $this->request->getPost('image_url'),
            'description' => $this->request->getPost('description'),
            'quantity' => $this->request->getPost('quantity'),
            'unit' => $this->request->getPost('unit'),
            'price' => $this->request->getPost('price'),
            'updated_at' => $this->request->getPost('update_at'),
        ];

        if ($itemsModel->update($itemId, $data)) {
            $userType = session()->get('userType');
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);
            $items = $itemsModel->findAll();
            $userIsLoggedIn = session()->get('user_id');
            return view('HomePG', ['userType' => $userType, 'user' => $user, 'items' => $items, 'userIsLoggedIn' => $userIsLoggedIn]);
        }
        
        return view('EditItem', ['item' => $item, 'error' => 'Failed to update the item.']);
    }


     public function cCorpRedirect() {
        $userModel = new UserModel();
        $itemsModel = new ItemModel();
        
        $userIsLoggedIn = session()->get('user_id');
    
        if ($userIsLoggedIn) {
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);
            $userType = session()->get('userType');
            $items = $itemsModel->findAll();
            return view('HomePG', ['user' => $user, 'userType' => $userType, 'items' => $items, 'userIsLoggedIn' => $userIsLoggedIn]);
        } else {
            $items = $itemsModel->findAll();
            return view('HomePG', ['userIsLoggedIn' => $userIsLoggedIn, 'items' => $items]);
        }
    }    

    public function logout() {
        session()->remove('user_id');
        session()->remove('userType');

        $itemsModel = new ItemModel();
        $userIsLoggedIn = session()->get('user_id');
        $items = $itemsModel->findAll();
        return view('HomePG', ['userIsLoggedIn' => $userIsLoggedIn, 'items' => $items]);
    }

    public function showAddItem() {
        $userModel = new UserModel();

        $userType = session()->get('userType');
        $userId = session()->get('user_id');
        $user = $userModel->getUserById($userId);
        $userIsLoggedIn = session()->get('user_id');

        return view('addItem', ['userType' => $userType, 'user' => $user, 'userIsLoggedIn' => $userIsLoggedIn]);
    }

    public function addItem() {
        $userModel = new UserModel();
        $itemsModel = new ItemModel();
    
        $userIsLoggedIn = session()->get('user_id');
        $userType = session()->get('userType');
    
        if (!$userIsLoggedIn || $userType !== 'Employee') {
            return redirect()->to('HomePG');
        }
    
        $validation = \Config\Services::validation();
        $rules = [
            'name' => 'required',
            'type' => 'required',
            'image_url' => 'required',
            'description' => 'required',
            'quantity' => 'required|numeric',
            'unit' => 'required',
            'price' => 'required',
        ];
    
        if (!$validation->setRules($rules)->run($this->request->getPost())) {
            return redirect()->to('addItem')->with('validation', $validation);
        }

        $barcode = $this->generateBarcode();

        $data = [
            'name' => $this->request->getPost('name'),
            'bar_code' => $barcode,
            'type' => $this->request->getPost('type'),
            'image_url' => $this->request->getPost('image_url'),
            'description' => $this->request->getPost('description'),
            'quantity' => $this->request->getPost('quantity'),
            'unit' => $this->request->getPost('unit'),
            'price' => $this->request->getPost('price'),
        ];
    
        if ($itemsModel->insert($data)) {
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);
            $items = $itemsModel->findAll();
            return view('HomePG', ['userType' => $userType, 'user' => $user, 'items' => $items, 'userIsLoggedIn' => $userIsLoggedIn]);
        } else {
            return redirect()->to('addItem')->with('error', 'Failed to add the item.');
        }
    }
    
    public function deleteItem($itemId) {
        $userModel = new UserModel();
        $itemsModel = new ItemModel();

        $userIsLoggedIn = session()->get('user_id');
        $userType = session()->get('userType');
        
        if (!$userIsLoggedIn || $userType !== 'Employee') {
            return redirect()->to('HomePG');
        }
        
        $item = $itemsModel->find($itemId);
        
        if (empty($item)) {
            return redirect()->to('HomePG');
        }
        
        $itemsModel->delete($itemId);

        $userId = session()->get('user_id');
        $user = $userModel->getUserById($userId);
        $items = $itemsModel->findAll();

        return view('HomePG', ['userType' => $userType, 'user' => $user, 'items' => $items, 'userIsLoggedIn' => $userIsLoggedIn]);
    }

    public function itemDetails($itemId) {
        $itemsModel = new ItemModel();
        $userModel = new UserModel();

        $userIsLoggedIn = session()->get('user_id');

        $items = $itemsModel->find($itemId);

        if (empty($items)) {
            return redirect()->to('HomePG');
        }

        $userType = session()->get('userType');
        $userId = session()->get('user_id');
        $user = $userModel->getUserById($userId);

        return view('ItemDetails', ['items' => $items, 'userType' => $userType, 'user' => $user, 'userIsLoggedIn' => $userIsLoggedIn]);

    }

    public function exitItemInfo() {
        $userModel = new UserModel();
        $itemsModel = new ItemModel();
        $userIsLoggedIn = session()->get('user_id');

        if ($userIsLoggedIn) {
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);
            $userType = session()->get('userType');
            $items = $itemsModel->findAll();
            return view('HomePG', ['user' => $user, 'userType' => $userType, 'items' => $items, 'userIsLoggedIn' => $userIsLoggedIn]);
        } else {
            $items = $itemsModel->findAll();
            return view('HomePG', ['userIsLoggedIn' => $userIsLoggedIn, 'items' => $items]);
        }

     }

     public function purchaseItem($itemId) {
        $itemsModel = new ItemModel();
        $userModel = new UserModel();
        $shoppingCartModel = new ShoppingCartModel();

        $userIsLoggedIn = session()->get('user_id');

        if (!$userIsLoggedIn) {
            return redirect()->to('LoginPG');
        }

        $item = $itemsModel->find($itemId);

        if (empty($item)) {
            return redirect()->to('HomePG');
        }

        $newQuantity = max(0, $item['quantity'] - 1);
        $itemsModel->update($itemId, ['quantity' => $newQuantity]);

        $shoppingCartModel->insert([
            'itemName' => $item['name'],
            'price' => $item['price'],
            'userID' => session()->get('user_id'),
            'image_url' => $item['image_url'],
            'bar_code' => $item['bar_code']
        ]);

        $userType = session()->get('userType');
        $userId = session()->get('user_id');
        $user = $userModel->getUserById($userId);
        $items = $itemsModel->find($itemId);

        return view('ItemDetails', ['items' => $items, 'userType' => $userType, 'user' => $user, 'userIsLoggedIn' => $userIsLoggedIn]);
     }

     public function shoppingCart() {
        $shoppingCartModel = new ShoppingCartModel();
        $userModel = new UserModel();
        $userIsLoggedIn = session()->get('user_id');

        if (!$userIsLoggedIn) {
            return redirect()->to('HomePG');
        }

        $userType = session()->get('userType');
        $userId = session()->get('user_id');
        $user = $userModel->getUserById($userId);

        $cartItems = $shoppingCartModel->where('userID', $userId)->findAll();

        return view('ShoppingCart', ['cartItems' => $cartItems, 'userType' => $userType, 'user' => $user, 'userIsLoggedIn' => $userIsLoggedIn]);
     }

     public function purchaseItems() {
        $shoppingCartModel = new ShoppingCartModel();
        $itemsModel = new ItemModel();
        $userModel = new UserModel();
        $userIsLoggedIn = session()->get('user_id');

        if ($userIsLoggedIn) {

            $userId = session()->get('user_id');
            $shoppingCartModel->where('userID', $userId)->delete();

            $userType = session()->get('userType');
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);

            $cartItems = $shoppingCartModel->where('userID', $userId)->findAll();

            return view('ShoppingCart', ['cartItems' => $cartItems, 'userType' => $userType, 'user' => $user, 'userIsLoggedIn' => $userIsLoggedIn]);
        } else {
            return redirect->to('HomePG');
        }

     }

     public function updateCart() {
        $shoppingCartModel = new ShoppingCartModel();
        $itemsModel = new ItemModel();
        $userModel = new UserModel();

        $userIsLoggedIn = session()->get('user_id');

        if (!$userIsLoggedIn) {
            return redirect()->to('HomePG');
        }

        $itemName = $this->request->getPost('itemName');
        $userId = session()->get('user_id');

        $itemInCart = $shoppingCartModel->where(['userID' => $userId, 'itemName' => $itemName])->first();

        if ($itemInCart) {
            $shoppingCartModel->delete($itemInCart['id']);
        }

        $item = $itemsModel->where('name', $itemName)->first();

        if ($item) {
            $itemsModel->update($item['id'], ['quantity' => $item['quantity'] + 1]);
        }

        $userType = session()->get('userType');
        $user = $userModel->getUserById($userId);
        $cartItems = $shoppingCartModel->where('userID', $userId)->findAll();

        return view('shoppingCart', ['cartItems' => $cartItems, 'userType' => $userType, 'user' => $user, 'userIsLoggedIn' => $userIsLoggedIn]);
     }

     public function showDeals() {
        $itemsModel = new ItemModel();
        $userModel = new UserModel();

        $userIsLoggedIn = session()->get('user_id');

        $user = null;
        $userType = null;
        
        if ($userIsLoggedIn) {
            $userId = session()->get('user_id');
            $user = $userModel->getUserById($userId);
            $userType = session()->get('userType');
        }

        $selectedType = $this->request->getGet('type');

        if (!empty($selectedType) && $selectedType != 'Phone') {
            $items = $itemsModel->where('type', $selectedType)->findAll();
        } else {
            $items = $itemsModel->where('type', $selectedType)->findAll();
        }

        $noItemsMessage = '';

        if ((!empty($searchInput) || !empty($selectedType)) && empty($items)) {
            $noItemsMessage = 'No items found with that name.';
        }

        return view('Deals', ['user' => $user, 'items' => $items, 'userType' => $userType, 'noItemsMessage' => $noItemsMessage, 'userIsLoggedIn' => $userIsLoggedIn]);
     }

     private function generateBarcode() {
        $barcode = 'B' . mt_rand(100000, 999999);
        
        $directory = FCPATH . 'public/temp/';
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }
        
        $generator = new BarcodeGeneratorJPG();
        $destinationImage = $directory . $barcode . '.jpg';
        file_put_contents($destinationImage, $generator->getBarcode($barcode, $generator::TYPE_CODE_128));
        
        return $barcode;
    }


}