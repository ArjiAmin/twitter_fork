$(".tweet").addClass("none");

$(".fav").click(function () {
    $(this).css("color", "rgb(238, 24, 95)")
    $(this).removeClass("far");
    $(this).addClass("fas");
});
$(".rt").click(function () {
    $(this).css("color", "rgb(48, 185, 48)");
});

$("#inp").click(function () {
    $(".mid-tweet").css("cursor", "pointer");
    $(".mid-tweet").css("opacity", "1");
});

$(".mid-tweet").click(function () {
    var inpVal = $(".inp").val();

    $(".tweet").removeClass("none");
    $(".tweet").addClass("flx");
    $(".content-2").html(inpVal);
    $(".content-2").html(inpVal);

    first = inpVal.slice(0, inpVal.indexOf(" "));
    $(".gc-1").html(first);
    $(".s-1").html("1 Tweet");

    $(".inp").val("");

});

$('.inp').keypress(function (e) {
    if (e.which == 13) {
        $('.mid-tweet').click();
        return false;
    }
});

$(".follow").click(function () {
    $(this).css("background", "#00acee");
    $(this).css("color", "white");
    $(this).html("Following");
});

let trends_tweets = document.querySelectorAll(".sayi");

for (let i = 0; i < trends_tweets.length; i++) {
    let random = Math.floor(Math.random() * (1000 - 200) + 200);
    trends_tweets[i].innerHTML = `${random} Tweets`;
};

$('#logout').click(function (e) {
    window.location.href = "/controllers/logout.controllers.php";
});