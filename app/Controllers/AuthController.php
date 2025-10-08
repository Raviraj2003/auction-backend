<?php
namespace App\Controllers;

use App\Models\OwnerModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    /** Generate Unique Owner ID */
    private function generateOwnerId()
    {
        $model = new OwnerModel();
        $last = $model->orderBy('owner_id', 'DESC')->first();

        if ($last) {
            $lastId = $last['owner_id']; // e.g. OWN005
            $num = intval(substr($lastId, 3)) + 1;
            return "OWN" . str_pad($num, 3, "0", STR_PAD_LEFT);
        }
        return "OWN001";
    }

    /** Register Owner */
    public function register()
    {
        $rules = [
            'owner_name'  => 'required|min_length[3]',
            'owner_email' => 'required|valid_email|is_unique[owners.owner_email]',
            'owner_password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $model = new OwnerModel();
        $newId = $this->generateOwnerId();

        $data = [
            'owner_id' => $newId,
            'owner_name' => $this->request->getVar('owner_name'),
            'owner_email' => $this->request->getVar('owner_email'),
            'owner_password' => password_hash($this->request->getVar('owner_password'), PASSWORD_BCRYPT),
            'created_by' => 'self'
        ];

        $model->insert($data);

        return $this->respondCreated([
            'status' => true,
            'message' => 'Owner registered successfully',
            'data' => [
                'owner_id' => $newId,
                'email' => $data['owner_email']
            ]
        ]);
    }

    /** Login Owner */
    public function login()
    {
        $rules = [
            'owner_email' => 'required|valid_email',
            'owner_password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $model = new OwnerModel();
        $owner = $model->where('owner_email', $this->request->getVar('owner_email'))->first();

        if (!$owner || !password_verify($this->request->getVar('owner_password'), $owner['owner_password'])) {
            return $this->failUnauthorized('Invalid email or password');
        }

        if ($owner['is_active'] != 1) {
            return $this->failForbidden('Account is inactive');
        }

        return $this->respond([
            'status' => true,
            'message' => 'Login successful',
            'owner' => [
                'owner_id' => $owner['owner_id'],
                'owner_name' => $owner['owner_name'],
                'owner_email' => $owner['owner_email']
            ]
        ]);
    }
}
