<?php
namespace App\Models;

use CodeIgniter\Model;

class OwnerModel extends Model
{
    protected $table = 'owners';
    protected $primaryKey = 'owner_id';
    protected $allowedFields = [
        'owner_id', 'owner_name', 'owner_email', 'owner_password',
        'created_at', 'created_by', 'is_active'
    ];
    public $timestamps = false;
}
