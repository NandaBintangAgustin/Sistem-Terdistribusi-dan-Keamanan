<?php
class ClientUser
{
    private $baseUrl;

    public function __construct($baseUrl)
    {
        // contoh: "http://192.168.0.29/bengkelServisApp/api.php"
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    private function request(string $method, string $endpoint, array $data = null)
    {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $headers = ['Content-Type: application/json'];

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));

        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $res = curl_exec($ch);
        if ($res === false) {
            $err = curl_error($ch);
            curl_close($ch);
            return ['error' => 'CURL error: ' . $err];
        }

        curl_close($ch);

        $decoded = json_decode($res, true);
        if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
            return ['raw' => $res];
        }

        return $decoded;
    }

    // GET /users
    public function getAll()
    {
        return $this->request('GET', 'users');
    }

    // GET /users/{id}
    public function getById($id)
    {
        return $this->request('GET', 'users/' . $id);
    }

    // POST /users
    public function create(array $payload)
    {
        return $this->request('POST', 'users', $payload);
    }

    // PUT /users/{id}
    public function update($id, array $payload)
    {
        return $this->request('PUT', 'users/' . $id, $payload);
    }

    // DELETE /users/{id}
    public function delete($id)
    {
        return $this->request('DELETE', 'users/' . $id);
    }
}
