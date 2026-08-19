const fileInput=document.getElementById("file");

const filePreview=document.getElementById("filePreview");

const fileName=document.getElementById("fileName");

const fileSize=document.getElementById("fileSize");

const removeBtn=document.getElementById("removeFile");

const progress=document.querySelector(".progress-area");

const progressBar=document.getElementById("progressBar");

fileInput.addEventListener("change",function(){

const file=this.files[0];

if(!file) return;

filePreview.style.display="flex";

progress.style.display="block";

fileName.innerText=file.name;

fileSize.innerText=(file.size/1024/1024).toFixed(2)+" MB";

let value=0;

let upload=setInterval(function(){

value+=5;

progressBar.style.width=value+"%";

if(value>=100){

clearInterval(upload);

}

},40);

});

removeBtn.addEventListener("click",function(){

fileInput.value="";

filePreview.style.display="none";

progress.style.display="none";

progressBar.style.width="0%";

});
// Hover Effect

const cards=document.querySelectorAll(".info-card");

cards.forEach(card=>{

card.addEventListener("mouseenter",()=>{

card.style.transform="translateY(-8px) scale(1.02)";

});

card.addEventListener("mouseleave",()=>{

card.style.transform="translateY(0) scale(1)";

});

});