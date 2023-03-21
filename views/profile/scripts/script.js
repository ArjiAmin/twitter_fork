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

// HASHTAG SPAN ADD
function addElementToString(text) {
    let regexText = /#(\w+)/g;
    let newText = text.replace(regexText, '<span class="tweet-hashtag">#$1</span>');
    return newText;
};

// EXTRACT HASHTAGS
function extractHashtags(text) {
    let regexText = /#(\w+)/g;
    let hashtags = text.match(regexText);
    if (!hashtags) {
        return [];
    } else {
        return hashtags.map(hashtag => hashtag.substring(1));
    }
}
