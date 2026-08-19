const card = document.querySelector(".summary-card");

if(card){

    card.addEventListener("mouseenter",()=>{

        card.style.transform="translateY(-5px)";
        card.style.transition=".3s";

    });

    card.addEventListener("mouseleave",()=>{

        card.style.transform="translateY(0)";

    });

}
const cards=document.querySelectorAll(".detail-card");

cards.forEach(card=>{

card.addEventListener("mouseenter",()=>{

card.style.transform="translateY(-8px)";

});

card.addEventListener("mouseleave",()=>{

card.style.transform="translateY(0)";

});

});
const questions=document.querySelectorAll(".question-list button");

questions.forEach(btn=>{

btn.addEventListener("click",()=>{

alert("This feature will open AI Chat in the next module.");

});

});
// Download Button

document.querySelector(".download-btn").onclick=function(){

window.location="download_report.php";

};

// Print Button

document.querySelector(".print-btn").onclick=function(){

window.print();

};

// Share Button

document.querySelector(".share-btn").onclick=function(){

if(navigator.share){

navigator.share({

title:"LegalEase Summary",

text:"Check out my AI-generated legal summary."

});

}else{

alert("Share feature is not supported in this browser.");

}

};