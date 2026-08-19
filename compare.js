const compareBtn = document.getElementById("compareBtn");

const result = document.getElementById("resultArea");

const oldFile = document.getElementById("oldFile");

const newFile = document.getElementById("newFile");


//=============================
// SHOW FILE NAME
//=============================

oldFile.addEventListener("change",function(){

    if(this.files.length>0){

        this.previousElementSibling.textContent=this.files[0].name;

    }

});

newFile.addEventListener("change",function(){

    if(this.files.length>0){

        this.previousElementSibling.textContent=this.files[0].name;

    }

});


//=============================
// COMPARE
//=============================

compareBtn.onclick=function(){

    if(oldFile.files.length==0 || newFile.files.length==0){

        alert("Please select both documents.");

        return;

    }

    let formData=new FormData();

    formData.append("oldFile",oldFile.files[0]);

    formData.append("newFile",newFile.files[0]);

    compareBtn.disabled=true;

    compareBtn.innerHTML="Comparing...";

    fetch("compare_document.php",{

        method:"POST",

        body:formData

    })

    .then(response=>response.json())

    .then(data=>{

        compareBtn.disabled=false;

        compareBtn.innerHTML='<i class="fa-solid fa-code-compare"></i> Compare Documents';

        if(!data.success){

            alert(data.message);

            return;

        }

        let ai=data.data;

        result.style.display="block";

        document.getElementById("summaryText").innerHTML=ai.summary;

        //=========================
        // Similarity
        //=========================

        let progress=document.getElementById("progressFill");

        progress.style.width=ai.similarity+"%";

        progress.innerHTML=ai.similarity+"%";

        //=========================
        // Statistics
        //=========================

        document.getElementById("changesCount").innerHTML=ai.changes;

        document.getElementById("addedCount").innerHTML=ai.added;

        document.getElementById("removedCount").innerHTML=ai.removed;

        document.getElementById("modifiedCount").innerHTML=ai.modified;

        //=========================
        // Comparison Cards
        //=========================

        let cards="";

        ai.comparison.forEach(function(item){

            cards+=`

            <div class="compare-card">

                <h3>${item.clause}</h3>

                <p><b>Old:</b> ${item.old}</p>

                <p><b>New:</b> ${item.new}</p>

            </div>

            `;

        });

        document.getElementById("comparisonGrid").innerHTML=cards;

        //=========================
        // Table
        //=========================

        let rows="";

        ai.comparison.forEach(function(item){

            rows+=`

            <tr>

                <td>${item.clause}</td>

                <td>${item.old}</td>

                <td>${item.new}</td>

            </tr>

            `;

        });

        document.getElementById("comparisonTable").innerHTML=rows;

        //=========================
        // Recommendations
        //=========================

        let rec="";

        ai.recommendations.forEach(function(item){

            rec+="<li>"+item+"</li>";

        });

        document.getElementById("recommendationList").innerHTML=rec;

        //=========================
        // Risks
        //=========================

        let riskHtml="";

        ai.risks.forEach(function(item){

            let cls="medium";

            if(item.level.toLowerCase()=="low"){

                cls="low";

            }

            if(item.level.toLowerCase()=="high"){

                cls="high";

            }

            riskHtml+=`

            <div class="risk-item ${cls}">

                <h3>${item.level}</h3>

                <p>${item.description}</p>

            </div>

            `;

        });

        document.getElementById("riskGrid").innerHTML=riskHtml;

        alert("AI Comparison Completed!");

    })

    .catch(function(){

        compareBtn.disabled=false;

        compareBtn.innerHTML='<i class="fa-solid fa-code-compare"></i> Compare Documents';

        alert("Server Error");

    });

};


//=============================
// DOWNLOAD
//=============================

document.getElementById("downloadReport").onclick=function(){

    window.location.href="download_compare_report.php";

};


//=============================
// PRINT
//=============================

document.getElementById("printReport").onclick=function(){

    window.print();

};


//=============================
// RESET
//=============================

document.getElementById("resetCompare").onclick=function(){

    location.reload();

};