<?php
error_reporting(1);

class ClientKendaraan {

    private $baseUrl;

    public function __construct($baseUrl) {
        $this->baseUrl = rtrim($baseUrl, "/");
    }

    // GET /kendaraan
    public function getAll() {
        return $this->request("GET", "/kendaraan");
    }

    // GET /kendaraan/{id}
    public function getById($id) {
        return $this->request("GET", "/kendaraan/$id");
    }

    // POST /kendaraan
    public function create($data) {
        return $this->request("POST", "/kendaraan", $data);
    }

    // PUT /kendaraan/{id}
    public function update($id, $data) {
        return $this->request("PUT", "/kendaraan/$id", $data);
    }

    // DELETE /kendaraan/{id}
    public function delete($id) {
        return $this->request("DELETE", "/kendaraan/$id");
    }

    private function request($method, $endpoint, $data = null) {
        $c = curl_init($this->baseUrl . $endpoint);

        curl_setopt($c, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($c, CURLOPT_RETURNTRANSFER, true);

        if ($data !== null) {
            $json = json_encode($data);
            curl_setopt($c, CURLOPT_POSTFIELDS, $json);
            curl_setopt($c, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json",
                "Content-Length: " . strlen($json)
            ]);
        }

        $response = curl_exec($c);
        curl_close($c);

        return json_decode($response, true);
    }
}
?>
