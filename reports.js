const rows=document.querySelectorAll("tbody tr");

const search=document.querySelector(".search-bar input");

search.addEventListener("keyup",function(){

let value=this.value.toLowerCase();

rows.forEach(row=>{

row.style.display=row.innerText.toLowerCase().includes(value)?"":"none";

});

});
/*================ FILTER BUTTONS =================*/

const filterButtons=document.querySelectorAll(".filters button");

filterButtons.forEach(button=>{

button.onclick=function(){

filterButtons.forEach(btn=>btn.classList.remove("active-filter"));

this.classList.add("active-filter");

};

});

/*================ ANIMATED COUNTERS =================*/

const counters=document.querySelectorAll(".stat-card h2");

counters.forEach(counter=>{

const target=parseInt(counter.innerText)||0;

let value=0;

const speed=Math.max(1,target/80);

function update(){

if(value<target){

value+=speed;

counter.innerText=Math.floor(value);

requestAnimationFrame(update);

}else{

counter.innerText=target;

}

}

update();

});