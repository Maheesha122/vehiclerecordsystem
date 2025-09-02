<?php
session_start();
require_once('admin/include/config.php');

header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $query = $_POST['query'] ?? '';
    $conversationId = $_POST['conversation_id'] ?? '';

    if (empty($query)) {
        throw new Exception('No query provided');
    }

    // Process the query and generate response
    $response = processChatbotQuery($query, $conversationId);

    echo json_encode([
        'response' => $response,
        'conversation_id' => $conversationId
    ]);
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage(),
        'response' => "I'm sorry, I encountered an error processing your request."
    ]);
}

function processChatbotQuery($query, $conversationId) {
    global $dbh;
    
    // Normalize query
    $normalizedQuery = strtolower(trim($query));
    
    // Check for greetings
    if (preg_match('/hello|hi|hey|greetings/', $normalizedQuery)) {
        return "Hello! How can I assist you with your vehicle today?";
    }
    
    // Check for thank you
    if (preg_match('/thank|thanks|appreciate/', $normalizedQuery)) {
        return "You're welcome! Is there anything else I can help you with?";
    }
    
    // Check for maintenance-related questions
    if (preg_match('/maintenance|service|oil change|tire rotation|checkup/', $normalizedQuery)) {
        return processMaintenanceQuery($query);
    }
    
    // Check for document-related questions
    if (preg_match('/document|paper|insurance|registration|expir|expiry|expiration/', $normalizedQuery)) {
        return processDocumentQuery($query);
    }
    
    // Check for vehicle details
    if (preg_match('/detail|spec|specification|info|information|about my car|about my vehicle/', $normalizedQuery)) {
        return processVehicleDetailsQuery($query);
    }
    
    // Default response for unknown queries
    return "I'm your vehicle assistant. I can help with maintenance schedules, document expiry dates, and general vehicle information. Could you please rephrase your question or ask about one of these topics?";
}

function processMaintenanceQuery($query) {
    global $dbh;
    
    // In a real implementation, you would query the database for the user's vehicle
    // and return personalized maintenance information
    
    // Example response
    return "Based on your vehicle's records:\n\n" .
           "• Next oil change due in 1,200 km or by September 15, 2025\n" .
           "• Tire rotation recommended every 8,000 km\n" .
           "• Last service was on June 10, 2025 at 45,000 km\n\n" .
           "Would you like me to schedule your next service appointment?";
}

function processDocumentQuery($query) {
    global $dbh;
    
    // In a real implementation, you would query the database for the user's documents
    
    // Example response
    return "Here are your important document dates:\n\n" .
           "**Insurance:** Expires October 31, 2025 (in 3 months)\n" .
           "**Registration:** Expires March 15, 2026 (in 8 months)\n" .
           "**Inspection:** Due January 10, 2026 (in 6 months)\n\n" .
           "Would you like reminders for any of these?";
}

function processVehicleDetailsQuery($query) {
    global $dbh;
    
    // In a real implementation, you would query the database for the user's vehicle details
    
    // Example response
    return "Here are your vehicle details:\n\n" .
           "**Make:** Toyota\n" .
           "**Model:** Camry XSE\n" .
           "**Year:** 2022\n" .
           "**VIN:** JT2BF22K123456789\n" .
           "**Current Mileage:** 47,320 km\n" .
           "**Last Service:** June 10, 2025 at 45,000 km\n\n" .
           "Would you like more specific information about any of these?";
}
?>