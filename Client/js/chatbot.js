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
        //create user msg
        const userMsg = document.createElement('div');
        userMsg.className = "user-msg";
        userMsg.innerText = input.value;
        chatBox.appendChild(userMsg);
        
        //clear input and scroll to bottom
        input.value = ""; 
        chatBox.scrollTop = chatBox.scrollHeight;

        //Bot reply
        setTimeout(() => {
            const botMsg = document.createElement('div');
            botMsg.className = "bot-msg";
            botMsg.innerText = "This is the Justice Hub automated assistant. I am here to help you navigate our services and guide you through the legal resources available on this page.";
            chatBox.appendChild(botMsg);
            chatBox.scrollTop = chatBox.scrollHeight;
        }, 1000);
    }

}



document.addEventListener("DOMContentLoaded", function() {
    const inputField = document.getElementById('chat-input');

    //only if the inputfield actually exist on the page
    if (inputField) {
        inputField.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    }
});