const modal = $("#myModal");
const btn = $(".left-tweet");
const top_tweet = $("#mid-2-upper-mid");
const span = $(".modal-close").eq(0);

btn.click(function () {
    modal.css("display", "block");
});
top_tweet.click(function () {
    btn.click();
    // TODO 
    // RECUP CE QUI A ETE ENTREE DANS l'element top_tweet
    // OUVRIR MODAL AVEC btn.click()
    // TOUT METTRE DANS LE TEXTAREA DU MODAL
});
span.click(function () {
    modal.css("display", "none");
});

$(window).click(function (event) {
    if (event.target == modal[0]) {
        modal.css("display", "none");
    }
});

$("#tweet-input").keyup(function (event) {
    if ($("#tweet-btn").hasClass("disabled")) return;

    if ($(this).val() > 140) $("#tweet-btn").addClass("disabled");

    console.log($(this).val());
});


// $("#tweet-btn").click(function (event) {
//     if ($(this).hasClass("disabled")) return;

//     if ($(this)) 

// });