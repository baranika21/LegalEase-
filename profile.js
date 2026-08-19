// ================= PROFILE PAGE =================

const saveBtn = document.querySelector(".save-btn");
const securityBtn = document.querySelector(".save-security");


// ================= PROFILE PHOTO PREVIEW =================

const imageInput = document.querySelector("input[name='profile_image']");
const profileImage = document.querySelector(".profile-image img");

if (imageInput) {

    imageInput.addEventListener("change", function () {

        const file = this.files[0];

        if (file) {

            profileImage.src = URL.createObjectURL(file);

        }

    });

}





// ================= INPUT ANIMATION =================

const inputs = document.querySelectorAll("input, textarea");

inputs.forEach(function(input){

    input.addEventListener("focus",function(){

        this.style.borderColor="#5B3DF5";

    });

    input.addEventListener("blur",function(){

        this.style.borderColor="#ddd";

    });

});

// ================= PROFILE CARD HOVER =================

const profileCard = document.querySelector(".profile-card");

profileCard.addEventListener("mouseenter",function(){

    profileCard.style.transform="translateY(-5px)";

    profileCard.style.transition="0.3s";

});

profileCard.addEventListener("mouseleave",function(){

    profileCard.style.transform="translateY(0px)";

});

// ================= STATS HOVER =================

const stats = document.querySelectorAll(".stat-card");

stats.forEach(function(card){

    card.addEventListener("mouseenter",function(){

        card.style.transform="translateY(-6px)";

        card.style.transition="0.3s";

    });

    card.addEventListener("mouseleave",function(){

        card.style.transform="translateY(0px)";

    });

});

// ================= WELCOME MESSAGE =================

window.onload = function(){

    console.log("LegalEase Profile Loaded Successfully");

};