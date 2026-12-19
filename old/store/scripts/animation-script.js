const images = document.querySelectorAll("img.image");
console.log(images);
const highlightedImg = document.getElementById("highlighted-img");

if (images.length >= 5) {
    for (let i = 5; i < images.length; i++) {
        images[i].parentElement.remove();
    }
    images[4].style.background= "rgba(0, 0, 0, 0.5)";
}

for (var i = 0; i < images.length; i++){
    images[i].addEventListener("mouseover", highlightImage);
    images[i].addEventListener("mouseout", hideImage);
}

function highlightImage(event) {console.log("over");console.log(event);
    const sourceTarget = event.target;
    console.log(sourceTarget);
    if(sourceTarget = images[4]){console.log("it is")};
    highlightedImg.src = "";
    highlightedImg.src = sourceTarget.src;
}

function hideImage(event) {
    console.log("out");
}

const leftContainer = document.getElementById("left-container");
const rightContainer = document.getElementById("right-container");
const topContainer = document.getElementById("top-container");
const bottomContainer = document.getElementById("bottom-container");
leftContainer.remove();
topContainer.remove();
rightContainer.remove();
bottomContainer.remove();