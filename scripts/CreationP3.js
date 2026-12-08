const invitees = []
function twoFunc(str) {
    addToList(str)
    process()
}

function addToList(str) {
    if (str != '' && !invitees.includes(str)) {
        invitees.push(str) // adds the input if it isn't already in the list or empty
    }
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) { // this checks that the request is ready and that the status is ok
            document.getElementById("invNames").innerHTML = this.responseText; // this makes the element of ID "invNames" contain what it got from invName.php
        }
    }   
    let strInv = invitees.toString()
    xmlhttp.open("GET", "../scripts/invName.php?q=" + strInv, true); //sends the invitees to invName.php as a comma seperated list
    xmlhttp.send();
}

function process() {
    var form = document.getElementById("invitees");
    form.value = ''; // clears the input after submit
}

function resultHint(str) { // this function sets the innerHTML of the element with ID "fontstyle" to a list of all usernames that begin with the already typed text
    if (str.length == 0) {
        document.getElementById("fontstyle").innerHTML = "";
        document.getElementById("fontstyle").style.border = "0px";
        return;
    }
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("fontstyle").innerHTML = this.responseText;
            document.getElementById("fontstyle").style.border = "1px solid #A5ACB2";
        }
    }
    xmlhttp.open("GET", "../scripts/recentPer.php?q=" + str, true);
    xmlhttp.send();
}
function plan_sub() {
    // this function sends the invitees to plan_sub.php and activates it to add the plan to the database
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            window.location.href = "../pages/CreationP4.php";
        }
    }
    let strInv = invitees.toString();
    xmlhttp.open("GET", "../scripts/plan_sub.php?usernames=" + strInv, true);
    xmlhttp.send();
}