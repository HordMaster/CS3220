<?php 

namespace App\Models;
use CodeIgniter\Model;

class Part_Model extends Model {

    protected $table = 'part';

    function getAll() {
        return $this->findAll();
    }

}
?>