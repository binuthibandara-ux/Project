document.addEventListener("DOMContentLoaded", function() {
    const citySelect = document.getElementById('citySelect');
    const courtSelect = document.getElementById('courtSelect');
    const mapFrame = document.querySelector('.western-province-map');

    const courtData = {
        "colombo": {
            "Supreme Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.624460126507!2d79.86090999999999!3d6.9354078!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2591c9cfdc727%3A0x7444c9fc6765187f!2sThe%20Supreme%20Court%20of%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1773048014682!5m2!1sen!2slk",
            "Court of Appeal": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.6282270156844!2d79.8616207!3d6.9349598!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25987e4015c0d%3A0x1c59fedec18c83e7!2sCourt%20of%20Appeal%20of%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1772940045273!5m2!1sen!2slk",
            "District Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.6174798108186!2d79.86139419999998!3d6.936237900000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2591c9f228ff3%3A0x26a79c9b758af9e9!2sColombo%20District%20Courts%20Complex!5e0!3m2!1sen!2slk!4v1772940544963!5m2!1sen!2slk",
            "Magistrate's Court (Fort) ": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.7067862280037!2d79.84791499678953!3d6.925610100000007!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae259161b3b397d%3A0xf49da042c323ea17!2sColombo%20Fort%20Magistrate%20Court!5e0!3m2!1sen!2slk!4v1772940722696!5m2!1sen!2slk",
            "Magistrate's Court (Hulftsdorp) ":"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15842.82198420348!2d79.84019014828846!3d6.925763751472228!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2591c7ca0bfff%3A0x69a820bcada46137!2sChief%20Magistrate%20Court!5e0!3m2!1sen!2slk!4v1772941182179!5m2!1sen!2slk",
        },

        "mount-lavinia": {
            "District Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.428068694888!2d79.86443917448226!3d6.8391724194155605!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25b0074249d2b%3A0xd2591f4343ca21ad!2sDistrict%20Court%2C%20Mount%20Lavinia!5e0!3m2!1sen!2slk!4v1772941336515!5m2!1sen!2slk",
            "Magistrates' Court":"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.4274214703673!2d79.86460732448232!3d6.8392504694146234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25b007e6050f3%3A0xb92f83a065dcca5b!2sMagistrate%20Court%2C%20Mount%20Lavinia!5e0!3m2!1sen!2slk!4v1772941404805!5m2!1sen!2slk",
        },

         "kaduwela": {
            "District Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.632242595416!2d79.97940697392661!3d6.934482191260494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae257000cb01a6d%3A0xcdc4514c72eb5b3b!2sKaduwela%20District%20Court!5e0!3m2!1sen!2slk!4v1772941649579!5m2!1sen!2slk",
            "Magistrates' Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.6324214455826!2d79.97940697448288!3d6.934460918252324!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae256f2407c4a05%3A0x9f5f6a1ccc4857bc!2sMagistrates&#39;%20Court%20Kaduwela!5e0!3m2!1sen!2slk!4v1772941539375!5m2!1sen!2slk",
        },

        "homagama": {
            "District Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.3687223759944!2d80.00303147448234!3d6.84632541932876!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25188fbf94ddf%3A0x4b70db2029c61f4c!2sHomagama%20Court%20Complex!5e0!3m2!1sen!2slk!4v1772941878238!5m2!1sen!2slk",
            "Magistrates' Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.3687223759944!2d80.00303147448234!3d6.84632541932876!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25188fbf94ddf%3A0x4b70db2029c61f4c!2sHomagama%20Court%20Complex!5e0!3m2!1sen!2slk!4v1772941878238!5m2!1sen!2slk",
        },
        "avissawella": {
            "District Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.48344827155!2d80.216363674483!3d6.952157818034672!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3a9a643251921%3A0x8fd0e81546685bc6!2sAdditional%20District%20Court%20of%20Avissawella!5e0!3m2!1sen!2slk!4v1772942018833!5m2!1sen!2slk",
            "Magistrates' Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.4842334009354!2d80.216572874483!3d6.952064668035824!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3a9a64190d13f%3A0x91cc12737dbdc64b!2sMagistrate&#39;s%20Court%20of%20Avissawella!5e0!3m2!1sen!2slk!4v1772942252634!5m2!1sen!2slk",
        },
        "moratuwa": {
            "District Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.84870830967!2d79.88065629678955!3d6.788257799999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae24519fe9923b1%3A0x12b7cfd14ac2426d!2sDistrict%20and%20Magistrate%20Courts%20-%20Moratuwa!5e0!3m2!1sen!2slk!4v1772942549974!5m2!1sen!2slk",
            "Magistrates' Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.84870830967!2d79.88065629678955!3d6.788257799999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae24519fe9923b1%3A0x12b7cfd14ac2426d!2sDistrict%20and%20Magistrate%20Courts%20-%20Moratuwa!5e0!3m2!1sen!2slk!4v1772942549974!5m2!1sen!2slk",
        },

        "kesbewa": {
            "District Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.8079370046853!2d79.941995174482!3d6.793209419971417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae24fbf74d031bd%3A0x42377425060dcbf2!2sKesbewa%20District%20Court!5e0!3m2!1sen!2slk!4v1772942836408!5m2!1sen!2slk",
            "Magistrates' Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.8079370046853!2d79.941995174482!3d6.793209419971417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae24fbf74d031bd%3A0x42377425060dcbf2!2sKesbewa%20District%20Court!5e0!3m2!1sen!2slk!4v1772942836408!5m2!1sen!2slk",
        },

        "horana": {
            "District Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.409037099405!2d80.06638737448158!3d6.719838720851672!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae24b6ee7412a39%3A0x5578ab16b7bea656!2sHorana%20Magistrate%20%26%20District%20Courts!5e0!3m2!1sen!2slk!4v1772942887392!5m2!1sen!2slk",
            "Magistrates' Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.409037099405!2d80.06638737448158!3d6.719838720851672!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae24b6ee7412a39%3A0x5578ab16b7bea656!2sHorana%20Magistrate%20%26%20District%20Courts!5e0!3m2!1sen!2slk!4v1772942887392!5m2!1sen!2slk",
        },

        "maligakanda": {
            "Magistrates' Court": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.6929458601426!2d79.86970017448283!3d6.927258218340771!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25909af20882b%3A0xe1d5f5884a2c703d!2sMaligakanda%20Magistrate%20Court!5e0!3m2!1sen!2slk!4v1772942985661!5m2!1sen!2slk",
        }



    };   



//---map dropdown
    citySelect.addEventListener('change', function() {
        const city = this.value;
        courtSelect.innerHTML = '<option value="">Select Court Type</option>';
        
        if (city && courtData[city]) {
            courtSelect.disabled = false;
            Object.keys(courtData[city]).forEach(courtType => {
                let option = document.createElement('option');
                option.value = courtType;
                option.textContent = courtType;
                courtSelect.appendChild(option);
            });
        } 
        else {
            courtSelect.disabled = true;
        }
    });


    //update map
    courtSelect.addEventListener('change', function() {
        const city = citySelect.value;
        const court = this.value;
        if (city && court) mapFrame.src = courtData[city][court];
    });




//hamburger
const hamburger = document.querySelector('.hamburger');
const menuGroup = document.querySelector('.menu-group');

hamburger.addEventListener('click', () => {
    menuGroup.classList.toggle('active');
    hamburger.classList.toggle('active'); //x

});




//enter key for chatbot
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

        //trigger a pre-prepared bot response after 1 second
        setTimeout(() => {
            const botMsg = document.createElement('div');
            botMsg.className = "bot-msg";
            botMsg.innerText = "Thank you for your inquiry. A Justice Hub representative will review this shortly.";
            chatBox.appendChild(botMsg);
            chatBox.scrollTop = chatBox.scrollHeight;
        }, 1000);
    }
}