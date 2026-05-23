<?php

namespace App\Models;
use CodeIgniter\Model;

class ShoppingCartModel extends Model {

    protected $table = 'shoppingcartprototype';
    protected $primaryKey = 'id';
    protected $allowedFields = ['itemName', 'price', 'created_at', 'userID', 'image_url', 'bar_code'];

}