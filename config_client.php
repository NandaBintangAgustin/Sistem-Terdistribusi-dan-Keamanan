<?php
session_start();

$API_BASE_URL = "http://172.20.10.2/bengkelServisApp/api.php";

function api_request(string $method, string $endpoint, array $data = null, string $token = null)
{
    global $API_BASE_URL;

    $url = rtrim($API_BASE_URL, "/") . "/" . ltrim($endpoint, "/");

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $headers = ["Content-Type: application/json"];

    if ($token) {
        $headers[] = "Authorization: Bearer " . $token;
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $method = strtoupper($method);

    if ($method === "POST") {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    } elseif (in_array($method, ["PUT", "DELETE"])) {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }

    $response = curl_exec($ch);

    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);
        return ["error" => "CURL error: $error"];
    }

    curl_close($ch);

    $decoded = json_decode($response, true);

    if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
        return ["raw" => $response];
    }

    return $decoded;
}
