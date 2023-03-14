// RETWEET + FAV
// $(".fav").click(function () {
//     $(this).css("color", "rgb(238, 24, 95)")
//     $(this).removeClass("far");
//     $(this).addClass("fas");
// });
// $(".rt").click(function () {
//     $(this).css("color", "rgb(48, 185, 48)");
// });

// RANDOM NUMBERS IN TRENDS TAB
let trends_tweets = document.querySelectorAll(".sayi");
for (let i = 0; i < trends_tweets.length; i++) {
    let random = Math.floor(Math.random() * (1000 - 200) + 200);
    trends_tweets[i].innerHTML = `${random} Tweets`;
};

// LOGOUT BTN
$('#logout').click(function (e) {
    window.location.href = "/controllers/logout.controllers.php";
});