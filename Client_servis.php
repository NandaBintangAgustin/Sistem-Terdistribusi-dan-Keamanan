<?php
error_reporting(1);

class ClientServis {

    private $baseUrl;

    public function __construct($baseUrl) {
        $this->baseUrl = rtrim($baseUrl, "/");
    }

    public function getAll() {
        return $this->request("GET", "/servis");
    }

    public function getById($id) {
        return $this->request("GET", "/servis/$id");
    }

    public function create($data) {
        return $this->request("POST", "/servis", $data);
    }

    public function update($id, $data) {
        return $this->request("PUT", "/servis/$id", $data);
    }

    public function delete($id) {
        return $this->request("DELETE", "/servis/$id");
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
