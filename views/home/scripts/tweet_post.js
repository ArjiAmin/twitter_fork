function post_tweet() {
    try {


        if ($("#tweet-btn").hasClass("disabled")) return;


        let message = $("#tweet-input").val();
        let images = $('#image-input').prop('files');
        let tweetFormData = new FormData();



        if (!message) return $("#tweet-btn").addClass("disabled");

        tweetFormData.append("message", message);

        if (images) {
            for (let i = 0; i < images.length; i++) {
                tweetFormData.append("image[]", images[i]);
            };
        }



        $.ajax({
            url: "/controllers/tweets.controllers.php",
            type: "POST",
            data: tweetFormData,

            // Needed when using FormData();
            processData: false,
            contentType: false,
            success: function (response) {

                // Disabled modal
                $(window).click();
                $("#tweet-input").text("");
                $("#tweet-btn").addClass("disabled");

                console.log(response);
                // let res = JSON.parse(response);
                // console.log(res);

                //     for (let i = 0; i < res.length; i++) {
                //         if (!res[i]) break;
                //         if (!res[i].url) res[i].url = "https://pbs.twimg.com/profile_images/1622085161687949312/1n3T-Jqu_400x400.jpg";

                //         tweet_add(res[i].id, res[i].id_user, res[i].message, res[i].date, res[i].url);
                //     };
            },
            error: function (xhr, status, error) {
                console.log(error);
            },
        });
    } catch (e) {
        console.log(e);
    };
};


$("#tweet-btn").click(function () {
    post_tweet();
});