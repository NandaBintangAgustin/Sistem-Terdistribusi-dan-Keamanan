<?php
error_reporting(1);

class ClientDetailServis {

    private $baseUrl;

    public function __construct($baseUrl) {
        $this->baseUrl = rtrim($baseUrl, "/");
    }

    public function getByServis($servis_id) {
        return $this->request("GET", "/servis/$servis_id/detail");
    }

    public function getById($detail_id) {
        return $this->request("GET", "/detail/$detail_id");
    }

    public function create($data) {
        return $this->request("POST", "/detail", $data);
    }

    public function update($detail_id, $data) {
        return $this->request("PUT", "/detail/$detail_id", $data);
    }

    public function delete($detail_id) {
        return $this->request("DELETE", "/detail/$detail_id");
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
