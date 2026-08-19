// Wait until page is fully loaded
window.addEventListener("load", function () {

    // Hide Loader
    const loader = document.getElementById("loader");

    if(loader){
        loader.style.display = "none";
    }

});

// Scroll To Top Button
const topBtn = document.getElementById("topBtn");

window.addEventListener("scroll", function(){

    if(window.scrollY > 300){

        topBtn.style.display = "block";

    }else{

        topBtn.style.display = "none";

    }

});

topBtn.addEventListener("click", function(){

    window.scrollTo({

        top:0,

        behavior:"smooth"

    });

});

// Dark Mode
const themeBtn = document.getElementById("themeBtn");

if(themeBtn){

    themeBtn.addEventListener("click", function(){

        document.body.classList.toggle("dark");

    });

}