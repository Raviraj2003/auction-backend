<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ClientCredentialModel;

class ClientCredentialController extends ResourceController
{
    protected $modelName = ClientCredentialModel::class;
    protected $format = 'json';

    // Generate alphanumeric ID
    private function generateCredentialId($length = 8) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $id = '';
        for ($i = 0; $i < $length; $i++) {
            $id .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $id;
    }

    // List all credentials
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    // Create new credential
    public function create()
    {
        $data = $this->request->getPost();

        $insertData = [
            'credential_id' => $this->generateCredentialId(8),
            'tournament_name' => $data['tournament_name'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'is_active' => 1,
            'created_by' => session()->get('owner_id') ?? 'admin'
        ];

        $this->model->insert($insertData);

        return $this->respond([
            'status' => 'success',
            'credential_id' => $insertData['credential_id']
        ]);
    }

    // Get single credential
    public function show($id = null)
    {
        $credential = $this->model->find($id);
        if (!$credential) {
            return $this->failNotFound('Credential not found');
        }
        return $this->respond($credential);
    }

    // Update credential
public function update($id = null)
{
    $credential = $this->model->find($id);
    if (!$credential) {
        return $this->failNotFound('Credential not found');
    }

    // Decode JSON if sent
    $data = json_decode($this->request->getBody(), true);

    if (!$data || count($data) === 0) {
        return $this->fail('No data to update', 400);
    }

    if (isset($data['password'])) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    }

    $this->model->update($id, $data);

    return $this->respond(['status' => 'success', 'message' => 'Credential updated']);
}


    // Delete credential
    public function delete($id = null)
    {
        $credential = $this->model->find($id);
        if (!$credential) {
            return $this->failNotFound('Credential not found');
        }

        $this->model->delete($id);
        return $this->respond(['status' => 'success', 'message' => 'Credential deleted']);
    }

    // Client login
    public function login()
{
    $data = $this->request->getPost();
    $credential = $this->model->where('credential_id', $data['credential_id'])->first();

    if (!$credential) {
        return $this->failNotFound('Invalid Credential ID');
    }

    // Convert to timestamps
    $currentTime = time();
    $startTime = strtotime($credential['start_time']);
    $endTime   = strtotime($credential['end_time']);

    if (!password_verify($data['password'], $credential['password'])) {
        return $this->fail('Incorrect password', 401);
    }

    if ($currentTime < $startTime) {
        return $this->fail('Credential not active yet', 403);
    }

    if ($currentTime > $endTime) {
        return $this->fail('Credential has expired', 403);
    }

    if ($credential['is_active'] != 1) {
        return $this->fail('Credential inactive', 403);
    }

    return $this->respond([
        'status' => 'success',
        'message' => 'Login successful'
    ]);
}

}
