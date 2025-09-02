<?php
session_start();
error_reporting(0);
require_once('include/config.php');

if(strlen($_SESSION['userid'])==0) {   
    header('location:../index.php');
} else {
    $userid = $_SESSION['userid'];
    
    // Fetch all vehicles for this user
    $sql = "SELECT v.*, b.BrandName 
            FROM tblvehicle v 
            JOIN tblbrand b ON v.BrandID = b.id 
            WHERE v.user_id = :userid
            ORDER BY v.VehicleName";
    $query = $dbh->prepare($sql);
    $query->bindParam(':userid', $userid, PDO::PARAM_INT);
    $query->execute();
    $vehicles = $query->fetchAll(PDO::FETCH_OBJ);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Vehicles | AutoCare</title>
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Popper.js CDN (required for Bootstrap) -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    
    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">                   
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
        }
        
        .card-vehicle {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 25px;
            background: white;
        }
        
        .card-vehicle:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .vehicle-img {
            height: 180px;
            background-size: cover;
            background-position: center;
            position: relative;
            background-color: #f0f2f5; /* Fallback color */
        }
        
        .vehicle-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .vehicle-details {
            padding: 20px;
        }
        
        .vehicle-title {
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        
        .vehicle-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #6c757d;
            font-size: 14px;
        }
        
        .vehicle-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .feature-badge {
            background: #e9ecef;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            color: #495057;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .btn-view {
            background: var(--primary-color);
            color: white;
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
        }
        
        .btn-view:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .empty-state i {
            font-size: 60px;
            color: #adb5bd;
            margin-bottom: 20px;
        }
        
        .add-vehicle-btn {
            background: var(--accent-color);
            color: white;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(76, 201, 240, 0.3);
            transition: all 0.3s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .add-vehicle-btn:hover {
            background: #3aa8d6;
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 8px 20px rgba(76, 201, 240, 0.4);
        }
          .add-vehicle-btn2:hover {
            background: #f53253ff;
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 8px 20px rgba(76, 201, 240, 0.4);
        }
          .add-vehicle-btn2 {
            background:  #f04c4c;
            color: white;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(247, 74, 117, 0.3);
            transition: all 0.3s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .add-vehicle-btn:hover2 {
            background: #eb2323ff;
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 8px 20px rgba(243, 102, 92, 0.4);
        }
        
        .default-vehicle-icon {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #e9ecef;
            color: #adb5bd;
            font-size: 48px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-0"><i class="fas fa-car me-2"></i> My Vehicles</h1>
                    <p class="mb-0">Manage all your registered vehicles in one place</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="add-vehicle.php" class="btn add-vehicle-btn">
                        <i class="fas fa-plus"></i> Add New Vehicle
                    </a>
                      <a href="../admin/logout.php" class="btn add-vehicle-btn2">
                        <i class="fas fa-cross"></i> Log Out
                    </a>
                </div>
                   
                  
             
            </div>
        </div>
    </header>
    
    <main class="container">
        <?php if(count($vehicles) > 0): ?>
            <div class="row">
                <?php foreach($vehicles as $vehicle): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card-vehicle">
                            <div class="vehicle-img" style="<?php echo !empty($vehicle->vehicle_image) ? "background-image: url('".htmlentities($vehicle->vehicle_image)."')" : ''; ?>">
                                <?php if(empty($vehicle->vehicle_image)): ?>
                                    <div class="default-vehicle-icon">
                                        <i class="fas fa-car"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="vehicle-badge"><?php echo htmlentities($vehicle->VehicleType); ?></span>
                            </div>
                            <div class="vehicle-details">
                                <h5 class="vehicle-title"><?php echo htmlentities($vehicle->BrandName . ' ' . $vehicle->VehicleName); ?></h5>
                                <div class="vehicle-meta">
                                    <span><i class="fas fa-tag me-1"></i> <?php echo htmlentities($vehicle->ModelNum); ?></span>
                                    <span><i class="fas fa-id-card me-1"></i> <?php echo htmlentities($vehicle->RegNum); ?></span>
                                </div>
                                <div class="vehicle-features">
                                    <span class="feature-badge"><i class="fas fa-gas-pump me-1"></i> <?php echo htmlentities($vehicle->Varient); ?></span>
                                    <span class="feature-badge"><i class="fas fa-calendar me-1"></i> <?php echo !empty($vehicle->manufacture_date) ? date('Y', strtotime($vehicle->manufacture_date)) : 'N/A'; ?></span>
                                    <span class="feature-badge"><i class="fas fa-tachometer-alt me-1"></i> <?php echo !empty($vehicle->current_mileage) ? number_format($vehicle->current_mileage) . ' km' : 'N/A'; ?></span>
                                </div>
                                <div class="text-end">
                                    <a href="vehicle.php?id=<?php echo $vehicle->id; ?>" class="btn btn-view">
                                        <i class="fas fa-eye me-1"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-car-alt"></i>
                <h3>No Vehicles Found</h3>
                <p class="text-muted">You haven't added any vehicles yet. Add your first vehicle to get started.</p>
                <a href="add-vehicle.php" class="btn add-vehicle-btn mt-3">
                    <i class="fas fa-plus me-1"></i> Add Vehicle
            
            </div>
        <?php endif; ?>

        <div id="chatbot-container" style="position: fixed; bottom: 20px; right: 20px; width: 350px; max-height: 500px; background: white; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.2); display: none; z-index: 1000; flex-direction: column;">
    <div style="background: #fe5b29; color: white; padding: 15px; border-top-left-radius: 10px; border-top-right-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
        <h4 style="margin: 0; font-size: 16px;">Vehicle Assistant</h4>
        <div>
            <button id="minimize-chatbot" style="background: none; border: none; color: white; font-size: 16px; margin-right: 10px;">−</button>
            <button id="close-chatbot" style="background: none; border: none; color: white; font-size: 20px;">×</button>
        </div>
    </div>
    <div id="chatbot-messages" style="flex-grow: 1; overflow-y: auto; padding: 15px; display: flex; flex-direction: column; gap: 10px;"></div>
    <div style="padding: 15px; border-top: 1px solid #eee; display: flex; gap: 8px;">
        <input type="text" id="chatbot-input" placeholder="Ask about your vehicle..." style="flex-grow: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        <button id="send-chatbot" style="padding: 10px 15px; background: #fe5b29; color: white; border: none; border-radius: 5px; cursor: pointer;">
            <i class="fa fa-paper-plane"></i>
        </button>
    </div>
</div>


    </main>
    
    <!-- Footer -->

    
    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <!-- JavaScript -->

    
<script>
// Chatbot functionality
document.addEventListener('DOMContentLoaded', function() {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotContainer = document.getElementById('chatbot-container');
    const closeChatbot = document.getElementById('close-chatbot');
    const minimizeChatbot = document.getElementById('minimize-chatbot');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotInput = document.getElementById('chatbot-input');
    const sendChatbot = document.getElementById('send-chatbot');
    const unreadCount = document.getElementById('unread-count');
    
    let unreadMessages = 0;
    let isMinimized = false;
    let conversationId = generateConversationId();
    
    // Toggle chatbot visibility
    chatbotToggle.addEventListener('click', function() {
        if (chatbotContainer.style.display === 'none' || chatbotContainer.style.display === '') {
            chatbotContainer.style.display = 'flex';
            unreadMessages = 0;
            updateUnreadCount();
            if (isMinimized) {
                maximizeChatbot();
            }
        } else {
            chatbotContainer.style.display = 'none';
        }
    });
   closeChatbot.addEventListener('click', function() {
        chatbotContainer.style.display = 'none';
    });
    
        minimizeChatbot.addEventListener('click', function() {
        minimizeChatbotFn();
    });
    // Send message function
      function minimizeChatbotFn() {
        chatbotContainer.style.height = '60px';
        chatbotContainer.style.overflow = 'hidden';
        chatbotMessages.style.display = 'none';
        document.querySelector('#chatbot-container > div:last-child').style.display = 'none';
        isMinimized = true;
    }
    
    function maximizeChatbot() {
        chatbotContainer.style.height = '500px';
        chatbotContainer.style.overflow = 'auto';
        chatbotMessages.style.display = 'flex';
        document.querySelector('#chatbot-container > div:last-child').style.display = 'flex';
        isMinimized = false;
    }
    
    function updateUnreadCount() {
        if (unreadMessages > 0) {
            unreadCount.style.display = 'flex';
            unreadCount.textContent = unreadMessages > 9 ? '9+' : unreadMessages;
        } else {
            unreadCount.style.display = 'none';
        }
    }
    
    function generateConversationId() {
        return 'conv-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
    }
    
    // Send message function
    async function sendMessage() {
        const message = chatbotInput.value.trim();
        if (message) {
            // Add user message to chat
            addMessage('user', message);
            chatbotInput.value = '';
            
            // Show typing indicator
            const typingId = showTypingIndicator();
            
            try {
                // Send to backend
                const response = await fetch('chatbot-process.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `query=${encodeURIComponent(message)}&conversation_id=${conversationId}`
                });
                
                removeTypingIndicator(typingId);
                
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                
                const data = await response.json();
                
                if (data.error) {
                    addMessage('bot', "I'm sorry, I encountered an error processing your request.");
                    console.error('Chatbot error:', data.error);
                } else {
                    addMessage('bot', data.response);
                    
                    // If chat is minimized or closed, increment unread count
                    if (chatbotContainer.style.display === 'none' || isMinimized) {
                        unreadMessages++;
                        updateUnreadCount();
                    }
                }
            } catch (error) {
                removeTypingIndicator(typingId);
                addMessage('bot', "I'm having trouble connecting right now. Please try again later.");
                console.error('Error:', error);
            }
        }
    }
    
    function showTypingIndicator() {
        const id = 'typing-' + Date.now();
        const typingDiv = document.createElement('div');
        typingDiv.id = id;
        typingDiv.style.display = 'flex';
        typingDiv.style.gap = '5px';
        typingDiv.style.marginBottom = '10px';
        typingDiv.style.marginRight = 'auto';
        
        for (let i = 0; i < 3; i++) {
            const dot = document.createElement('div');
            dot.style.width = '8px';
            dot.style.height = '8px';
            dot.style.backgroundColor = '#999';
            dot.style.borderRadius = '50%';
            dot.style.animation = `typingAnimation 1.4s infinite ${i * 0.2}s`;
            typingDiv.appendChild(dot);
        }
        
        chatbotMessages.appendChild(typingDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        
        // Add animation style if not already present
        if (!document.getElementById('typing-animation-style')) {
            const style = document.createElement('style');
            style.id = 'typing-animation-style';
            style.textContent = `
                @keyframes typingAnimation {
                    0% { transform: translateY(0); }
                    25% { transform: translateY(-5px); }
                    50% { transform: translateY(0); }
                    100% { transform: translateY(0); }
                }
            `;
            document.head.appendChild(style);
        }
        
        return id;
    }
    
    function removeTypingIndicator(id) {
        const typingElement = document.getElementById(id);
        if (typingElement) {
            typingElement.remove();
        }
    }
    
    // Add message to chat UI
    function addMessage(sender, text) {
        const messageDiv = document.createElement('div');
        messageDiv.style.marginBottom = '10px';
        messageDiv.style.padding = '10px 15px';
        messageDiv.style.borderRadius = '18px';
        messageDiv.style.maxWidth = '80%';
        messageDiv.style.wordWrap = 'break-word';
        messageDiv.style.fontSize = '14px';
        messageDiv.style.lineHeight = '1.4';
        
        if (sender === 'user') {
            messageDiv.style.backgroundColor = '#e3f2fd';
            messageDiv.style.marginLeft = 'auto';
            messageDiv.style.borderBottomRightRadius = '0';
            messageDiv.style.color = '#000';
        } else {
            messageDiv.style.backgroundColor = '#f5f5f5';
            messageDiv.style.marginRight = 'auto';
            messageDiv.style.borderBottomLeftRadius = '0';
            messageDiv.style.color = '#333';
        }
        
        // Process newlines and basic formatting
        const processedText = text.replace(/\n/g, '<br>')
                                 .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                                 .replace(/\*(.*?)\*/g, '<em>$1</em>');
        
        messageDiv.innerHTML = processedText;
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }
    
    // Send message on button click or Enter key
    sendChatbot.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    
    // Initial greeting
    setTimeout(() => {
        addMessage('bot', "Hello! I'm your Vehicle Assistant. I can help you with:");
        addMessage('bot', "• Maintenance schedules\n• Document expiry dates\n• Vehicle specifications\n• Service history\n• And more!");
        addMessage('bot', "How can I assist you today?");
    }, 1000);
    
    // Example quick questions
    setTimeout(() => {
        const quickQuestions = document.createElement('div');
        quickQuestions.style.display = 'flex';
        quickQuestions.style.flexDirection = 'column';
        quickQuestions.style.gap = '8px';
        quickQuestions.style.marginTop = '10px';
        
        const questions = [
            "When is my next service due?",
            "Show my vehicle details",
            "Check document expiry dates"
        ];
        
        questions.forEach(q => {
            const btn = document.createElement('button');
            btn.textContent = q;
            btn.style.padding = '8px 12px';
            btn.style.background = 'transparent';
            btn.style.border = '1px solid #ddd';
            btn.style.borderRadius = '15px';
            btn.style.cursor = 'pointer';
            btn.style.textAlign = 'left';
            btn.style.fontSize = '12px';
            btn.style.color = '#333';
            btn.style.transition = 'all 0.2s';
            
            btn.addEventListener('mouseover', () => {
                btn.style.background = '#f0f0f0';
            });
            
            btn.addEventListener('mouseout', () => {
                btn.style.background = 'transparent';
            });
            
            btn.addEventListener('click', () => {
                chatbotInput.value = q;
                sendMessage();
            });
            
            quickQuestions.appendChild(btn);
        });
        
        chatbotMessages.appendChild(quickQuestions);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }, 1500);
});
</script>