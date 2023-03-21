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
    };

    $("#image-input").val();
});


$("#tweet-input").keyup(function (e) {
    if ($("#tweet-btn").hasClass("disabled")) {
        $("#tweet-btn").removeClass("disabled");
    };

    if ($("#tweet-input").val().length > 0) $("#tweet-input").css("opacity", 0);

    if ($("#tweet-input").val().length < 1) $("#tweet-input").css("opacity", 1);

    let newStr = addElementToString($(this).val())

    $("#tweet-preview").html(newStr);



    if ($(this).val() < 1) return $("#tweet-btn").addClass("disabled");
    if ($(this).val().length > 140) return $("#tweet-btn").addClass("disabled");
});



// $("#tweet-btn").click(function (event) {
//     if ($(this).hasClass("disabled")) return;

//     if ($(this))

// });