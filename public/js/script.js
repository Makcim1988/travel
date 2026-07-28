let content = document.querySelector('main');

let counter = 0

setInterval(function () {
        let imgs = ['bg1-min.jpg', 'bg2-min.jpg', 'bg3-min.jpg', 'bg4-min.jpg', 'bg5-min.jpg'];

        content.style.backgroundImage = "url(images/" + imgs[counter] + ")";

        counter++;

        if (counter > imgs.length - 1) {
            counter = 0;
        }
    },
    5000);


let button = document.querySelector('button');

button.addEventListener('click', function () {
    document.getElementById("myDropdown").classList.toggle("show");
});

window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {

        let dropdowns = document.getElementsByClassName("dropdown-content");
        let i;
        for (i = 0; i < dropdowns.length; i++) {
            let openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}

/*let slider = document.querySelector('#slider');
let imageSlider = slider.querySelectorAll('.image-slider');
let left = document.querySelector('#left');
let right = document.querySelector('#right');

let count = 0;

imageSlider[count].classList.add('active');
console.log(count);

function handSlider(count, imageSlider, right, left) {
    right.addEventListener('click', function (event) {
        imageSlider[count].classList.toggle('active');
        count++;
        console.log(count);
        for (let slide of imageSlider) {
            if (count > 0 && count <= imageSlider.length - 1) {
                imageSlider[count].classList.add('active');
                console.log(count);
            } else {
                count = 0;
                imageSlider[count].classList.add('active');
            }
        }
        console.log(count);
        event.preventDefault();
    });

    left.addEventListener('click', function (event) {
        imageSlider[count].classList.toggle('active');
        count--;
        console.log(count);
        for (let slide of imageSlider) {
            if (count >= 0 && count <= imageSlider.length - 1) {
                imageSlider[count].classList.add('active');
                console.log(count);
            } else {
                count = imageSlider.length - 1;
                imageSlider[count].classList.add('active');
            }
        }
        console.log(count);
        event.preventDefault();
    });
}

handSlider(count, imageSlider, right, left);

let slider2 = document.querySelector('#slider2');
let imageSlider2 = slider2.querySelectorAll('.image-slider');
let left2 = document.querySelector('#left2');
let right2 = document.querySelector('#right2');

let count2 = 0;
console.log(imageSlider2.length);
imageSlider2[count2].classList.add('active');

handSlider(count2, imageSlider2, right2, left2);

let slider3 = document.querySelector('#slider3');
let imageSlider3 = slider3.querySelectorAll('.image-slider');
let left3 = document.querySelector('#left3');
let right3 = document.querySelector('#right3');

let count3 = 0;
console.log(imageSlider3.length);
imageSlider3[count3].classList.add('active');

handSlider(count3, imageSlider3, right3, left3);


let slider4 = document.querySelector('#slider4');
let imageSlider4 = slider4.querySelectorAll('.image-slider');
let left4 = document.querySelector('#left4');
let right4 = document.querySelector('#right4');

let count4 = 0;
console.log(imageSlider4.length);
imageSlider4[count4].classList.add('active');

handSlider(count4, imageSlider4, right4, left4);*/

function func(count, slider, imageSlider, right, left) {
    let blockSlider = document.querySelector(slider);
    let images = blockSlider.querySelectorAll(imageSlider);

    images[count].classList.add('active');

    let slideLeft = document.querySelector(left);
    let slideRight = document.querySelector(right);

    (function handSlider() {
        slideRight.addEventListener('click', function (event) {
            images[count].classList.toggle('active');
            count++;
            console.log(count);
            for (let slide of images) {
                if (count > 0 && count <= images.length - 1) {
                    images[count].classList.add('active');
                    console.log(count);
                } else {
                    count = 0;
                    images[count].classList.add('active');
                }
            }
            console.log(count);
            event.preventDefault();
        });

        slideLeft.addEventListener('click', function (event) {
            images[count].classList.toggle('active');
            count--;
            console.log(count);
            for (let slide of images) {
                if (count >= 0 && count <= images.length - 1) {
                    images[count].classList.add('active');
                    console.log(count);
                } else {
                    count = images.length - 1;
                    images[count].classList.add('active');
                }
            }
            console.log(count);
            event.preventDefault();
        });
    })();
}
func(0, '#slider', '.image-slider', '#right', '#left');
func(0, '#slider2', '.image-slider', '#right2', '#left2');
func(0, '#slider3', '.image-slider', '#right3', '#left3');
func(0, '#slider4', '.image-slider', '#right4', '#left4');
func(0, '#slider5', '.image-slider', '#right5', '#left5');
func(0, '#slider6', '.image-slider', '#right6', '#left6');
func(0, '#slider7', '.image-slider', '#right7', '#left7');
func(0, '#slider8', '.image-slider', '#right8', '#left8');
func(0, '#slider9', '.image-slider', '#right9', '#left9');
func(0, '#slider10', '.image-slider', '#right10', '#left10');
func(0, '#slider11', '.image-slider', '#right11', '#left11');
func(0, '#slider12', '.image-slider', '#right12', '#left12');


/*let divs = document.getElementsByClassName('info');

let paths = ['images/railway.jpg', 'images/intourist.jpg', 'images/church1.jpg', 'images/square1.jpg', 'images/fontan.jpg', 'images/kolonka.jpg'];

for (let div of divs) {
    for (let elem of paths) {
        loadImage(elem).then(function (image) {
            div.appendChild(image);
        }).catch(function (error) {
            console.log(error);
        });
    }
}*/

