// ================= LOGOUT PAGE =================

// Countdown Timer

let seconds = 3;

const message = document.querySelector(".logout-card p:last-of-type");

const timer = setInterval(function(){

    message.innerHTML = "Redirecting to Home Page in <b>" + seconds + "</b> seconds...";

    seconds--;

    if(seconds < 0){

        clearInterval(timer);

        window.location.href = "index.php";

    }

},1000);

// ================= LOGIN BUTTON =================

const loginBtn = document.querySelector(".login-btn");

loginBtn.addEventListener("click",function(){

    window.location.href = "index.php";

});

// ================= PAGE LOADED =================

window.onload = function(){

    console.log("LegalEase Logout Page Loaded");

};