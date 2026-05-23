<?php 

namespace App\Models;
use CodeIgniter\Model;

class ProductType_Model extends Model {

    protected $table = 'producttype';

    function getAll() {
        return $this->findAll();
    }

}
?>