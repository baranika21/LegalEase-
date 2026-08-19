// Animated Counter

const counters=document.querySelectorAll(".counter");

counters.forEach(counter=>{

const target=+counter.getAttribute("data-target");

let count=0;

const speed=target/100;

function updateCounter(){

count+=speed;

if(count<target){

counter.innerText=Math.floor(count);

requestAnimationFrame(updateCounter);

}
else{

counter.innerText=target;

}

}

updateCounter();

});
// Show selected file name

const fileInput=document.getElementById("document");

if(fileInput){

fileInput.addEventListener("change",function(){

if(this.files.length>0){

document.querySelector(".formats").innerHTML=

"<b>Selected :</b> "+this.files[0].name;

}

});

}
// Hover animation

const cards=document.querySelectorAll(".stat-card,.action-card,.insight-card");

cards.forEach(card=>{

card.addEventListener("mouseenter",()=>{

card.style.transform="translateY(-8px)";

});

card.addEventListener("mouseleave",()=>{

card.style.transform="translateY(0px)";

});

});