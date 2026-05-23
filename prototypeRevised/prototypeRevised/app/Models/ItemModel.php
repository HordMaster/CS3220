<?php

namespace App\Models;
use CodeIgniter\Model;

class ItemModel extends Model {

    protected $table = 'itemsprototype';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'bar_code', 'type', 'description', 'quantity', 'unit', 'image_url', 'created_at', 'last_updated', 'price'];

}