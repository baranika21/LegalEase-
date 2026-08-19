<?php

function askGroq($prompt)
{
    
    $apiKey = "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";   // Replace with your gsk_ key

    $url = "https://api.groq.com/openai/v1/chat/completions";

    $data = [
        "model" => "llama-3.3-70b-versatile",
        "messages" => [
            [
                "role" => "system",
                "content" => "You are an AI Legal Assistant. Always answer accurately. If the user asks for JSON, return ONLY valid JSON with no markdown or explanation."
            ],
            [
                "role" => "user",
                "content" => $prompt
            ]
        ],
        "temperature" => 0.2,
        "max_tokens" => 2500
    ];

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer ".$apiKey,
        "Content-Type: application/json"
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    if(curl_errno($ch)){
        return "cURL Error: ".curl_error($ch);
    }

    curl_close($ch);

    $result = json_decode($response, true);

    if(isset($result["choices"][0]["message"]["content"])){
        return trim($result["choices"][0]["message"]["content"]);
    }

    if(isset($result["error"]["message"])){
        return "Groq Error: ".$result["error"]["message"];
    }

    return "Unable to generate response.";
}

?>