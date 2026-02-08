<?php
// Simple rule-based chatbot
header('Content-Type: application/json');

$user_message = strtolower(trim($_POST['message'] ?? ''));

// Load responses
$responses = [
    'greeting' => [
        'patterns' => ['hello', 'hi', 'hey', 'good morning', 'good afternoon'],
        'responses' => ['Hello! How can I help you today?', 'Hi there! Need help with booking?', 'Hey! Welcome to CargoConnect.']
    ],
    'booking' => [
        'patterns' => ['book', 'booking', 'how to book', 'want to book', 'book lorry'],
        'responses' => [
            'To book a lorry: 1) Search vehicles 2) Select vehicle 3) Enter details 4) Make payment 5) Track shipment.',
            'You can book from the "Find Lorry" page. Need help with specific step?'
        ]
    ],
    'tracking' => [
        'patterns' => ['track', 'tracking', 'where is my order', 'location', 'status'],
        'responses' => [
            'You can track your shipment from the Dashboard or Tracking page.',
            'Enter your booking ID on the tracking page to see real-time location.'
        ]
    ],
    'payment' => [
        'patterns' => ['payment', 'pay', 'money', 'refund', 'cost', 'price'],
        'responses' => [
            'We accept Credit/Debit cards, UPI, Net Banking, and Cash on Delivery.',
            'Payment is secure and processed through encrypted channels.'
        ]
    ],
    'document' => [
        'patterns' => ['document', 'bill', 'receipt', 'invoice', 'upload'],
        'responses' => [
            'You can upload bills/receipts from your Dashboard under "Documents" section.',
            'Go to Profile → Documents to upload and manage your documents.'
        ]
    ],
    'farewell' => [
        'patterns' => ['bye', 'goodbye', 'see you', 'thank you', 'thanks'],
        'responses' => ['You\'re welcome!', 'Happy to help!', 'Have a great day!']
    ]
];

// Find matching intent
$intent = 'default';
foreach ($responses as $key => $data) {
    foreach ($data['patterns'] as $pattern) {
        if (strpos($user_message, $pattern) !== false) {
            $intent = $key;
            break 2;
        }
    }
}

// Get random response
$response_text = 'I can help with booking, tracking, payments, and documents. What do you need?';
if ($intent != 'default') {
    $response_list = $responses[$intent]['responses'];
    $response_text = $response_list[array_rand($response_list)];
}

// Return response
echo json_encode([
    'response' => $response_text,
    'intent' => $intent,
    'timestamp' => date('H:i:s')
]);
?>