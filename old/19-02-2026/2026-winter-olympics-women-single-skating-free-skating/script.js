const img1 = document.getElementById("img1");
const img2 = document.getElementById("img2");
const img3 = document.getElementById("img3");
const img4 = document.getElementById("img4");
const img5 = document.getElementById("img5");
const img6 = document.getElementById("img6");
const img7 = document.getElementById("img7");
const img8 = document.getElementById("img8");
const img9 = document.getElementById("img9");
const img10 = document.getElementById("img10");
const img11 = document.getElementById("img11");
const img12 = document.getElementById("img12");
const img13 = document.getElementById("img13");
const img14 = document.getElementById("img14");
const img15 = document.getElementById("img15");
const img16 = document.getElementById("img16");
const img17 = document.getElementById("img17");
const adVideo = document.getElementById("ad-video");

const imgForeground = document.getElementById("img-foreground");

const videoForeground = document.getElementById("video-foreground");

var i_t = 12;

img1.addEventListener('mouseover', function () {
    imgForeground.src = img1.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t + "vw";
    imgForeground.style.width = "45vw";
});

img1.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img2.addEventListener('mouseover', function () {
    imgForeground.src = img2.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t + i_t * 0.5 + "vw";
    imgForeground.style.width = "45vw";
});

img2.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img3.addEventListener('mouseover', function () {
    imgForeground.src = img3.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 2 + "vw";
    imgForeground.style.width = "45vw";
});

img3.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img4.addEventListener('mouseover', function () {
    imgForeground.src = img4.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 2 + i_t * 0.5 + "vw";
    imgForeground.style.width = "45vw";
});

img4.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img5.addEventListener('mouseover', function () {
    imgForeground.src = img5.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 3 + "vw";
    imgForeground.style.width = "45vw";
});

img5.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img6.addEventListener('mouseover', function () {
    imgForeground.src = img6.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 3 + i_t * 0.5;
    imgForeground.style.width = "45vw";
});

img6.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img7.addEventListener('mouseover', function () {
    imgForeground.src = img7.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 4 + "vw";
    imgForeground.style.width = "45vw";
});

img7.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img8.addEventListener('mouseover', function () {
    imgForeground.src = img8.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 4 + i_t * 0.5 + "vw";
    imgForeground.style.width = "45vw";
});

img8.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img9.addEventListener('mouseover', function () {
    imgForeground.src = img9.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 5 + "vw";
    imgForeground.style.width = "45vw";
});

img9.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img10.addEventListener('mouseover', function () {
    imgForeground.src = img10.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 5 + i_t * 0.5 + "vw";
    imgForeground.style.width = "45vw";
});

img10.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img11.addEventListener('mouseover', function () {
    imgForeground.src = img11.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 6 + "vw";
    imgForeground.style.width = "45vw";
});

img11.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img12.addEventListener('mouseover', function () {
    imgForeground.src = img12.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 6 + i_t *0.5 + "vw";
    imgForeground.style.width = "45vw";
});

img12.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img13.addEventListener('mouseover', function () {
    imgForeground.src = img13.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 7 + "vw";
    imgForeground.style.width = "45vw";
});

img13.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img14.addEventListener('mouseover', function () {
    imgForeground.src = img14.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 7 + i_t * 0.5 + "vw";
    imgForeground.style.width = "45vw";
});

img14.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img15.addEventListener('mouseover', function () {
    imgForeground.src = img15.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 8 + "vw";
    imgForeground.style.width = "45vw";
});

img15.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

img16.addEventListener('mouseover', function () {
    imgForeground.src = img16.src;
    imgForeground.style.position = "relative";
    imgForeground.style.top = i_t * 8 + i_t * 0.5 + "vw";
    imgForeground.style.width = "45vw";
});

img16.addEventListener('mouseout', function () {
    imgForeground.src = "";
});

adVideo.addEventListener('mouseover', function () {
    videoForeground.children[0].src = "./acer-aspire-16/Enregistrement 2026-02-19 175415.mp4";//adVideo.children[0].src;
    videoForeground.style.position = "relative";
    videoForeground.style.top = i_t * 9 + "vw";
    videoForeground.style.width = "45vw";
});

adVideo.addEventListener('mouseout', function () {
    videoForeground.children[0] = "";
});