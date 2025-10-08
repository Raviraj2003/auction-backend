<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientCredentialModel extends Model
{
    protected $table = 'client_credentials';
    protected $primaryKey = 'credential_id';
    protected $allowedFields = [
        'credential_id', 'tournament_name', 'password', 
        'start_time', 'end_time', 'is_active', 'created_at', 'created_by'
    ];
    protected $useTimestamps = false; // using created_at manually
}
