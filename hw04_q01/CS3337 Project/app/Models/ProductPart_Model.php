<?php 

namespace App\Models;
use CodeIgniter\Model;

class ProductPart_Model extends Model {

    protected $table = 'productpart';

    function getAll() {
        return $this->findAll();
    }

}
?>