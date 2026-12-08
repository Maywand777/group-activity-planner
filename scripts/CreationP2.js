currentPlaces = [];
images = [];

// it checks if the place is already selected and if it is it removes it from the list
// if it is not selected it adds it to the list and changes the background color
function clickedPlace(element, id, img) {
  var index = currentPlaces.indexOf(id);
  var index2 = images.indexOf(img);

  var elements = document.querySelectorAll('[id^="Block:"]');
  var block = elements[elements.length - 1];

  if (index !== -1) {
    currentPlaces.splice(index, 1);
    images.splice(index2, 1);
    element.style.backgroundColor = "#1482b0";
  } else {
    if (currentPlaces.length <= 4) {
      currentPlaces.push(id);
      element.style.backgroundColor = "#4bc9ff";
      images.push(img);
      block.style.backgroundColor = "#4bc9ff";
    }
  }

  // add the images to the block on the top of the page
  htmlElments = "";
  for (var i = 0; i < images.length; i++) {
    htmlElments += `<img src=${images[i]} alt='empty' width='100%' height='100%'>`;
  }

  block.innerHTML = htmlElments;
}

// sends the current places and the images to the same page
// to create a new block with the selected places
function addBlock() {
  if (currentPlaces.length >= 1) {
    var combinedObjects = { currentPlaces, images };
    var combinedJson = JSON.stringify(combinedObjects);

    var url = "../pages/CreationP2.php";

    var request = new XMLHttpRequest();
    request.open("POST", url, true);
    request.setRequestHeader("Content-type", "application/json");

    request.addEventListener("load", function (event) {
      if (request.status >= 200 && request.status < 300) {
        document.getElementById("info").submit();
      } else {
        console.warn(request.statusText, request.responseText);
      }
    });

    request.addEventListener("error", function (event) {
      console.error("Oops! Something went wrong.");
    });

    request.send(combinedJson);
  }
}
