const img1 = document.getElementById("img1");
const img2 = document.getElementById("img2");
const img3 = document.getElementById("img3");
const img4 = document.getElementById("img4");
const img5 = document.getElementById("img5");
const img6 = document.getElementById("img6");
const img7 = document.getElementById("img7");
const img8 = document.getElementById("img8");
const img9 = document.getElementById("img9");
const img10 = document.getElementById("im10");
const img11 = document.getElementById("img11");
const imgForeground = document.getElementById("img-foreground");

img1.addEventListener("mouseenter", alert("okey"));

function onMouseEnter(a) {
    imgForeground.src = a.src;i
    console.log("1111");
}