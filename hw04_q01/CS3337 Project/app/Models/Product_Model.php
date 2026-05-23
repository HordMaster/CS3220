<?php 

namespace App\Models;
use CodeIgniter\Model;

class Product_Model extends Model {

    protected $table = 'product';

    function getAll() {
        return $this->findAll();
    }

}
?>