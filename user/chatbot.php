// chatbot.php - Backend handler for chatbot requests
<?php
require_once('admin/include/config.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $userQuery = $input['query'] ?? '';
    
    // Process the query (could connect to OpenAI API or your own NLP engine)
    $response = processChatbotQuery($userQuery);
    
    echo json_encode(['response' => $response]);
}

function processChatbotQuery($query) {
    // Simple keyword matching for common queries
    $keywords = [
        'maintenance' => 'You can check your maintenance schedule in the Vehicle Records section.',
        'insurance' => 'Your insurance details and expiry dates are available in the Documents section.',
        'registration' => 'Vehicle registration information can be found under Vehicle Details.',
        'help' => 'I can help with maintenance schedules, document expiry alerts, and general vehicle information. What would you like to know?'
    ];
    
    foreach ($keywords as $key => $answer) {
        if (stripos($query, $key) !== false) {
            return $answer;
        }
    }
    
    // Default response
    return "I'm your vehicle assistant. I can help with maintenance schedules, document reminders, and general vehicle information. Please ask me a specific question.";
}
?>