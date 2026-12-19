const adImg1 = document.getElementById("ad-img1");
const adImg2 = document.getElementById("ad-img2");
const adImg3 = document.getElementById("ad-img3");
const adImg4 = document.getElementById("ad-img4");
const adImg5 = document.getElementById("ad-img5");
const adImg6 = document.getElementById("ad-img6");
const adImg7 = document.getElementById("ad-img7");
const adVideo = document.getElementById("ad-video");

const adImgResult = document.getElementById("ad-img-result");
const adVideoResult = document.getElementById("ad-video-result");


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

adImg7.addEventListener("mouseenter",writeSRC);
//adImg7.addEventListener("mouseleave",emptySRC);

adVideo.addEventListener("mouseenter",writeSRCForVideo);
//adVideo.addEventListener("mouseleave",emptySRCForVideo);

function writeSRC() {
    adVideoResult.children[0].src = "";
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