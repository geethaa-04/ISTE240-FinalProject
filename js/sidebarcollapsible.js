
function expandAndRetract(){
    if(document.getElementById("sidebar-menu").style.display === "none"){//if displayed, then hide
        document.getElementById("sidebar").style.display = "grid"
        document.getElementById("sidebar").style.gridTemplateColumns = "auto auto";
        document.getElementById("sidebar-menu").style.display = "block";
        document.getElementById("sidebar-toggle").innerHTML = "<";
    }else{ // if hidden, then display
        document.getElementById("sidebar-menu").style.display = "none";
        document.getElementById("sidebar-toggle").innerHTML = ">";
    }

}
