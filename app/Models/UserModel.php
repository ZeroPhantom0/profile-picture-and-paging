<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'email', 'avatar'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function search($keyword = null)
    {
        if ($keyword) {
            $this->groupStart()
                 ->like('username', $keyword)
                 ->orLike('email', $keyword)
                 ->groupEnd();
        }
        return $this;
    }
}