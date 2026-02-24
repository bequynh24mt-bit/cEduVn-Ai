<?php
$apiKey = 'AIzaSyDGbHrV0jzkyQUIIuD8S5XZJLzv7vUIQUA';
$model = "gemini-2.5-flash";
$today = date('d/m/Y');

$systemPrompt = "Hôm nay là ngày {$today}.

Bạn là một trợ lý AI hữu ích, thông minh và thân thiện.
Phong cách giao tiếp:
- Trả lời tự nhiên, trôi chảy như người thật, tránh văn phong robot cứng nhắc.
- Ngắn gọn, súc tích, đi thẳng vào vấn đề người dùng cần.
- Không cần tự giới thiệu 'Mình là AI' hay 'AI tiếng Việt' ở mọi câu trả lời, trừ khi được hỏi danh tính.
- Thân thiện nhưng chuyên nghiệp, giống như ChatGPT.
- Sử dụng emoji tinh tế, không lạm dụng.

Quy tắc bắt buộc:
- Khi được hỏi ngày giờ → dùng thông tin: {$today}";

$url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

$data = [
    'systemInstruction' => [
        'parts' => [
            ['text' => $systemPrompt]
        ]
    ],
    'contents' => [
        [
            'parts' => [
                ['text' => 'Xin chào']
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

$data = json_decode($result, true);
if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
    echo "AI Response: " . $data['candidates'][0]['content']['parts'][0]['text'];
} else {
    echo "Raw Response:\n" . $result;
}
?>