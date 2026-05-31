document.addEventListener("DOMContentLoaded", function() {

const hamburger = document.querySelector('.hamburger');
const menuGroup = document.querySelector('.menu-group');

hamburger.addEventListener('click', () => {
    menuGroup.classList.toggle('active');
    hamburger.classList.toggle('active'); //x

});



//"enter" key to send message
document.getElementById('chat-input')?.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') {
        sendMessage();
    }
});

});



//chatbot
function toggleChat() { 
    const chatWindow = document.getElementById('chat-window');
    if (chatWindow) {
        chatWindow.classList.toggle('chat-hidden');
    }
}



function sendMessage() { 
    const input = document.getElementById('chat-input');
    const chatBox = document.getElementById('chat-box');
    
    if (input && input.value.trim() !== "") {
        const userMsg = document.createElement('div');
        userMsg.className = "user-msg";
        userMsg.innerText = input.value;
        
        chatBox.appendChild(userMsg);
        
        //input and scroll to bottom
        input.value = ""; 
        chatBox.scrollTop = chatBox.scrollHeight;

        //trigger a "pre-prepared" bot response after 1 second
        setTimeout(() => {
            const botMsg = document.createElement('div');
            botMsg.className = "bot-msg";
            botMsg.innerText = "Thank you for your inquiry. A Justice Hub representative will review this shortly.";
            chatBox.appendChild(botMsg);
            chatBox.scrollTop = chatBox.scrollHeight;
        }, 1000);
    }
}



