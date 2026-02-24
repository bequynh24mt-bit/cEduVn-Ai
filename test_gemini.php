<?php
$apiKey = 'AIzaSyDIPLWtgd4pKd1PfbZfX20MKlG1hBtgMo4';
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=$apiKey";

$data = [
    'contents' => [
        [
            'parts' => [
                ['text' => 'Hello']
            ]
        ]
    ]
];

$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($data),
        'ignore_errors' => true
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

echo "URL: $url\n";
echo "Response:\n";
echo $result;
?>