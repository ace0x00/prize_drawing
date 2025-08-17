const win = document.querySelector("#win");
const form = document.querySelector("#myForm");

// creat a count down for prize drawing that close enrollment after end date

var countDownDate = new Date("Aug 18, 2025 13:43:00").getTime();

var x = setInterval(function () {
    var counter = document.querySelector("#count-down");

    var now = new Date().getTime();

    var distance = countDownDate - now;

    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    counter.innerHTML = days + "d " + hours + "h "
        + minutes + "m " + seconds + "s ";

    if (distance < 0) {
        clearInterval(x);
        counter.innerHTML = "You arrived late:( better luck next time!";
        form.style.display = "none";
        win.style.display = "block";
    }
}, 1000);



// create loader before showing the winner

const loader = document.querySelector(".loader-con");

var ctx = document.getElementById('circularLoader').getContext('2d');
var al = 0;
var start = 4.72;
var cw = ctx.canvas.width;
var ch = ctx.canvas.height;
var diff;
var sim;
function progressSim() {
    diff = ((al / 100) * Math.PI * 2 * 10).toFixed(2);
    ctx.clearRect(0, 0, cw, ch);
    ctx.lineWidth = 17;
    ctx.fillStyle = '#4285f4';
    ctx.strokeStyle = "#4285f4";
    ctx.textAlign = "center";
    ctx.font = "28px monospace";
    ctx.fillText(al + '%', cw * .52, ch * .5 + 5, cw + 12);
    ctx.beginPath();
    ctx.arc(100, 100, 75, start, diff / 10 + start, false);
    ctx.stroke();
    if (al >= 100) {
        clearTimeout(sim);
        myModal.show();
        loader.style.display = "none";

    }
    al++;
}
// choose the winner



var myModal = new bootstrap.Modal(document.getElementById('modal'), {
    "keyboard": false
})
win.addEventListener("click", function () {
    sim = setInterval(progressSim, 80);
    loader.style.display = "block";

});


