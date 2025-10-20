let imgBg = document.querySelectorAll(".IMG-BG");    //image anaovana blur
let box = document.querySelectorAll(".boxBlur")    //boite asina blur

box.forEach((e, i) => {
    e.style.backgroundImage = `url(${imgBg[i].src})`;
    e.style.backgroundSize = 'cover';
    e.style.backgroundPosition = 'center';
    e.style.filter = 'blur(10px)';
});
