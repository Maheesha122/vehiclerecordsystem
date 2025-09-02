<?php
session_start();
error_reporting(0);
require_once('admin/include/config.php');
?>
<!DOCTYPE html>
<html>
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>Vehicle Record System|| Home Page</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" type="text/css" href="css1/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" type="text/css" href="css1/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css1/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- font css -->
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="css1/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
   </head>
   <body>
      <!-- header section start -->
      <div class="header_section">
         <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
               <strong style="color: white;font-size: 20px;">Vehicle Record System</strong>
               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
               <span class="navbar-toggler-icon"></span>
               </button>
               <div class="collapse navbar-collapse" id="navbarSupportedContent">
                  <ul class="navbar-nav ml-auto">
                     <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                     </li>
                  
                     
                       <li class="nav-item">
                        <a class="nav-link" href="user/register.php">Sign In</a>
                     </li>
                           <li class="nav-item">
                        <a class="nav-link" href="accuracy-report.php">Accuracy</a>
                     </li>
                  </ul>
              
               </div>
            </nav>
         </div>
      </div>
      <!-- header section end -->
      <div class="call_text_main">
         <div class="container">
             <?php
$pagetype="contactus";            
$sql = "SELECT * from tblpage where PageType=:pagetype";
$query = $dbh -> prepare($sql);
$query->bindParam(':pagetype',$pagetype,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{ 
?>
            <div class="call_taital">
               <div class="call_text"><a href="#"><i class="fa fa-map-marker" aria-hidden="true"></i><span class="padding_left_15"><?php echo htmlentities($row->PageDescription);?></span></a></div>
               <div class="call_text"><a href="#"><i class="fa fa-phone" aria-hidden="true"></i><span class="padding_left_15"><?php echo htmlentities($row->MobileNumber);?></span></a></div>
               <div class="call_text"><a href="#"><i class="fa fa-envelope" aria-hidden="true"></i><span class="padding_left_15"><?php echo htmlentities($row->Email);?></span></a></div>
            </div><?php  $cnt=$cnt+1; } } ?>
         </div>
      </div>
      <!-- banner section start --> 
      <div class="banner_section layout_padding">
         <div class="container">
            <div class="row">
               <div class="col-md-6">
                  <div id="banner_slider" class="carousel slide" data-ride="carousel">
                     <div class="carousel-inner">
                        <div class="carousel-item active">
                           <div class="banner_taital_main">
                              <h1 class="banner_taital">Vehicle Record <br><span style="color: #fe5b29;">For You</span></h1>
                              <p class="banner_text">There are many variations of passages of Lorem Ipsum available, but the majority</p>
                              <div class="btn_main">
                               
                              </div>
                           </div>
                        </div>
                        <div class="carousel-item">
                           <div class="banner_taital_main">
                              <h1 class="banner_taital">Vehicle Record <br><span style="color: #fe5b29;">For You</span></h1>
                              <p class="banner_text">There are many variations of passages of Lorem Ipsum available, but the majority</p>
                              <div class="btn_main">
                                 
                              </div>
                           </div>
                        </div>
                        <div class="carousel-item">
                           <div class="banner_taital_main">
                              <h1 class="banner_taital">Vehicle Record <br><span style="color: #fe5b29;">For You</span></h1>
                              <p class="banner_text">There are many variations of passages of Lorem Ipsum available, but the majority</p>
                              <div class="btn_main">
                                
                              </div>
                           </div>
                        </div>
                     </div>
                     <a class="carousel-control-prev" href="#banner_slider" role="button" data-slide="prev">
                        <i class="fa fa-angle-left"></i>
                     </a>
                     <a class="carousel-control-next" href="#banner_slider" role="button" data-slide="next">
                        <i class="fa fa-angle-right"></i>
                     </a>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="banner_img"><img src="images/banner-img.png"></div>
               </div>
            </div>
         </div>
      </div>
      <!-- banner section end -->
      <!-- about section start -->
      <div class="about_section layout_padding">
         <div class="container">
            <div class="about_section_2">
               <div class="row">
                  <div class="col-md-6"> 
                     <div class="image_iman"><img src="images/about-img.png" class="about_img"></div>
                  </div>
                  <div class="col-md-6"> 
                     <div class="about_taital_box">
                         <?php
$pagetype="aboutus";            
$sql = "SELECT * from tblpage where PageType=:pagetype";
$query = $dbh -> prepare($sql);
$query->bindParam(':pagetype',$pagetype,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{ 
?>
                        <h1 class="about_taital">About <span style="color: #fe5b29;">Us</span></h1>
                        <p class="about_text"><?php echo ($row->PageDescription);?> </p>
                        <?php  $cnt=$cnt+1; } } ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- about section end -->

                  <!-- select box section end -->
               </div>
            </div>
         </div>
      </div>
      <!-- gallery section start -->

           <div class="contact_section layout_padding">
         <div class="container">
            <div class="row">
               <div class="col-sm-12">
                  <h1 class="contact_taital">Get In Touch</h1>
               </div>
            </div>
         </div>
         <div class="container">
            <div class="contact_section_2">
               <div class="row">
                  <div class="col-md-12">
                     <div class="mail_section_1">
                        <input type="text" class="mail_text" placeholder="Name" name="Name">
                        <input type="text" class="mail_text" placeholder="Email" name="Email">
                        <input type="text" class="mail_text" placeholder="Phone Number" name="Phone Number">
                        <textarea class="massage-bt" placeholder="Massage" rows="5" id="comment" name="Massage"></textarea>
                        <div class="send_bt"><a href="#">Send</a></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- contact section end -->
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

<button id="chatbot-toggle" style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; background: #fe5b29; color: white; border: none; border-radius: 50%; font-size: 24px; cursor: pointer; box-shadow: 0 0 10px rgba(0,0,0,0.2); z-index: 999; display: flex; align-items: center; justify-content: center;">
    <i class="fa fa-comments"></i>
    <span id="unread-count" style="position: absolute; top: -5px; right: -5px; background: red; color: white; border-radius: 50%; width: 20px; height: 20px; font-size: 12px; display: none;">0</span>
</button>
    
      <!-- copyright section start -->
      <div class="copyright_section">
         <div class="container">
            <div class="row">
               <div class="col-sm-12">
                  <p class="copyright_text">Vehicle Records System</p>
               </div>
            </div>
         </div>
      </div>
      <!-- copyright section end -->
      <!-- Javascript files-->
      <script src="js1/jquery.min.js"></script>
      <script src="js1/popper.min.js"></script>
      <script src="js1/bootstrap.bundle.min.js"></script>
      <script src="js1/jquery-3.0.0.min.js"></script>
      <script src="js1/plugin.js"></script>
      <!-- sidebar -->
      <script src="js1/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js1/custom.js"></script>
   </body>
</html>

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