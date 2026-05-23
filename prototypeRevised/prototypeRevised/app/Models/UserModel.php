<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model {

    protected $table = 'userPrototype';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'email', 'password', 'first_name', 'last_name', 'date_of_birth', 'gender'];

    public function createUser($data) {
        return $this->insert($data);
    }

    public function getUserByUsernameOrEmail($usernameOrEmail) {
        return $this->where('username', $usernameOrEmail)
            ->orWhere('email', $usernameOrEmail)
            ->first();
    }

    public function getUserById($userId) {
        return $this->find($userId);
    }

}