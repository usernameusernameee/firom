const title = document.querySelector("body > h1");

title.style.lineHeight = "30pt";


const adImg1 = document.getElementById("ad-img1");
const adImg2 = document.getElementById("ad-img2");
const adImg3 = document.getElementById("ad-img3");
const adImg4 = document.getElementById("ad-img4");
const adImg5 = document.getElementById("ad-img5");
const adImg6 = document.getElementById("ad-img6");
const adVideo = document.getElementById("ad-video");

const adImgResult = document.getElementById("ad-img-result");
const adVideoResult = document.getElementById("ad-video-result");

/*adImg1.style.width = "12vw";
adImg1.style.top = "50%";

adImg2.style.width = "12vw";
adImg2.style.top = "50%";

adImg3.style.width = "12vw";
adImg3.style.top = "50%";

adImg4.style.width = "12vw";
adImg4.style.top = "50%";

adImg5.style.width = "12vw";
adImg5.style.top = "50%";

adImg6.style.width = "12vw";
adImg6.style.top = "50%";
*/

adVideo.style.height = "15vh";

adVideoResult.style.height = "55vh";
adVideoResult.style.left = "40%";
//adVideoResult.style.top = "40%";


adImg1.addEventListener("mouseenter",writeSRC);
//adImg1.addEventListener("mouseleave",emptySRC);

adImg2.addEventListener("mouseenter",writeSRC);
//adImg2.addEventListener("mouseleave",emptySRC);

adImg3.addEventListener("mouseenter",writeSRC);
//adImg3.addEventListener("mouseleave",emptySRC);

adImg4.addEventListener("mouseenter",writeSRC);
//adImg4.addEventListener("mouseleave",emptySRC);

adImg5.addEventListener("mouseenter",writeSRC);
//adImg5.addEventListener("mouseleave",emptySRC);

adImg6.addEventListener("mouseenter",writeSRC);
//adImg6.addEventListener("mouseleave",emptySRC);

adVideo.addEventListener("mouseenter",writeSRCForVideo);
//adVideo.addEventListener("mouseleave",emptySRCForVideo);

function writeSRC() {
    adVideoResult.children[0].src = "";
    adVideoResult.controls = false;
    adVideoResult.autoplay = false;
    adImgResult.src = this.src;
}
/*function emptySRC() {
    adImgResult.src = "";
}*/

function writeSRCForVideo() {
    adImgResult.src = "";
    adVideoResult.src = this.children[0].src;
    adVideoResult.children[0].type = "video/mp4";
    adVideoResult.controls = true;
    adVideoResult.autoplay = true;
}
/*function emptySRCForVideo() {
    adVideoResult.children[0].src = "";
}*/