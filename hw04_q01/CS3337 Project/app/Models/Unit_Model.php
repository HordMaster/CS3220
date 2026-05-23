<?php 

namespace App\Models;
use CodeIgniter\Model;

class Unit_Model extends Model {

    protected $table = 'unit';

    function getAll() {
        return $this->findAll();
    }

}
?>