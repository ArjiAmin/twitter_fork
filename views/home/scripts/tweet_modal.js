const modal = $("#myModal");
const btn = $(".left-tweet");
const top_tweet = $("#mid-2-upper-mid");
const span = $(".modal-close").eq(0);

btn.click(function () {
    modal.css("display", "block");
});

top_tweet.click(function() {
    console.log("ye");
    btn.click();
});


span.click(function () {
    modal.css("display", "none");
});

$(window).click(function (event) {
    if (event.target == modal[0]) {
        modal.css("display", "none");
    }
});