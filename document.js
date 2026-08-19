

/*================ PDF ZOOM =================*/

const pdf = document.querySelector("iframe");

if(pdf){

    let scale = 1;

    document.getElementById("zoomIn").onclick = function(){

        scale += 0.1;
        pdf.style.transform = "scale(" + scale + ")";
        pdf.style.transformOrigin = "top left";

    };

    document.getElementById("zoomOut").onclick = function(){

        if(scale > 0.6){

            scale -= 0.1;
            pdf.style.transform = "scale(" + scale + ")";
            pdf.style.transformOrigin = "top left";

        }

    };

    document.getElementById("fullscreen").onclick = function(){

        if(pdf.requestFullscreen){

            pdf.requestFullscreen();

        }

    };

}

