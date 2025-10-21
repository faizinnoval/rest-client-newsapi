<?php
function fetchNews($url)
{
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPGET => true,
        CURLOPT_HTTPHEADER => [
            "User-Agent: RestClientNewsAPI-Faizin/1.0"
        ]
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);

    curl_close($curl);

    if ($error) {
        return ["status" => "error", "message" => $error];
    }

    return json_decode($response, true);
}
?>
