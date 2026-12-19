const title = document.querySelector("body > h1");

title.style.lineHeight = "30pt";


const adImg1 = document.getElementById("ad-img1");
const adImg2 = document.getElementById("ad-img2");
const adImg3 = document.getElementById("ad-img3");
const adImg4 = document.getElementById("ad-img4");
const adImg5 = document.getElementById("ad-img5");
const adImg6 = document.getElementById("ad-img6");
const adImg7 = document.getElementById("ad-img7");
const adImg8 = document.getElementById("ad-img8");
const adImg9 = document.getElementById("ad-img9");


const adImgResult = document.getElementById("ad-img-result");

adImg1.addEventListener("mouseenter",writeSRC);

adImg2.addEventListener("mouseenter",writeSRC);

adImg3.addEventListener("mouseenter",writeSRC);

adImg4.addEventListener("mouseenter",writeSRC);

adImg5.addEventListener("mouseenter",writeSRC);

adImg6.addEventListener("mouseenter",writeSRC);

adImg7.addEventListener("mouseenter",writeSRC);

adImg8.addEventListener("mouseenter",writeSRC);

adImg9.addEventListener("mouseenter",writeSRC);

function writeSRC() {
    adImgResult.src = this.src;
}