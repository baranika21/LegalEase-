// ================= ELEMENTS =================

const input = document.getElementById("userInput");
const send = document.getElementById("sendBtn");
const messages = document.getElementById("chatMessages");
const suggestionButtons = document.querySelectorAll(".suggestions button");
const clearChat = document.getElementById("clearChat");
let questionCounter = 0;
let responseCounter = 0;

// ================= SUGGESTED QUESTIONS =================

suggestionButtons.forEach(button => {

    button.onclick = function () {

        input.value = this.innerText;
        input.focus();

    };

});

// ================= SEND MESSAGE =================

function sendMessage() {

    let text = input.value.trim();

    if (text === "") return;

    // Current Time

    let time = new Date().toLocaleTimeString([], {
        hour: "2-digit",
        minute: "2-digit"
    });

    // ================= USER MESSAGE =================

    messages.innerHTML += `

    <div class="message user">

        <div class="bubble">

            <p>${text}</p>

            <span>${time}</span>

        </div>

    </div>

    `;
    questionCounter++;

let questionElement = document.getElementById("questionCount");

if(questionElement){

    questionElement.innerText = questionCounter;

}

    input.value = "";

    messages.scrollTop = messages.scrollHeight;

    // ================= AI TYPING =================

    messages.innerHTML += `

    <div class="typing" id="typing">

        <div class="avatar">🤖</div>

        <div class="typing-box">

            <span></span>
            <span></span>
            <span></span>

        </div>

    </div>

    `;

    messages.scrollTop = messages.scrollHeight;

    // ================= AI RESPONSE =================

    fetch("ask_chat.php",{

    method:"POST",

    headers:{

        "Content-Type":"application/x-www-form-urlencoded"

    },

    body:

        "question="+encodeURIComponent(text)+
        "&document="+encodeURIComponent(documentText)

})

.then(response=>response.json())

.then(data=>{

    let typing=document.getElementById("typing");

    if(typing){

        typing.remove();

    }

    let aiTime=new Date().toLocaleTimeString([],{

        hour:"2-digit",

        minute:"2-digit"

    });

    messages.innerHTML+=`

    <div class="message bot">

        <div class="avatar">🤖</div>

        <div class="bubble">

            <p>${data.answer}</p>

            <span>${aiTime}</span>

            <div class="message-actions">

                <button class="copyBtn">

                    📋 Copy

                </button>

            </div>

        </div>

    </div>

    `;

    responseCounter++;

    document.getElementById("responseCount").innerText=responseCounter;

    messages.scrollTop=messages.scrollHeight;

});

                   

}

// ================= SEND BUTTON =================

send.onclick = sendMessage;

// ================= ENTER KEY =================

input.addEventListener("keypress", function (e) {

    if (e.key === "Enter") {

        sendMessage();

    }

});

// ================= COPY MESSAGE =================

document.addEventListener("click", function (e) {

    if (e.target.classList.contains("copyBtn")) {

        let text = e.target.parentElement.parentElement.querySelector("p").innerText;

        navigator.clipboard.writeText(text);

        e.target.innerHTML = "✅ Copied";

        setTimeout(function () {

            e.target.innerHTML = "📋 Copy";

        }, 1500);

    }

});

// ================= CLEAR CHAT =================

clearChat.onclick = function () {

    questionCounter = 0;
    responseCounter = 0;

    let q = document.getElementById("questionCount");
    let r = document.getElementById("responseCount");

    if(q) q.innerText = "0";
    if(r) r.innerText = "0";

    let time = new Date().toLocaleTimeString([],{
        hour:"2-digit",
        minute:"2-digit"
    });

    messages.innerHTML = `

    <div class="message bot">

        <div class="avatar">

            🤖

        </div>

        <div class="bubble">

            <p>

                Hello 👋<br><br>

                I'm your AI Legal Assistant.

                Ask me anything about your uploaded legal document.

            </p>

            <span>${time}</span>

        </div>

    </div>

    `;

};
const downloadChat = document.getElementById("downloadChat");

if(downloadChat){

downloadChat.onclick = function(){

    let chat = messages.innerText;

    let blob = new Blob([chat],{

        type:"text/plain"

    });

    let link = document.createElement("a");

    link.href = URL.createObjectURL(blob);

    link.download = "LegalEase_Chat.txt";

    link.click();

};

}

const newChat = document.getElementById("newChat");

if(newChat){

    newChat.onclick = function(){

        clearChat.click();

    };

}