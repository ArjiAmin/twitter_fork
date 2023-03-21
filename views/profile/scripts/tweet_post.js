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
        };


        // ATTENTION
        // MODIFY PHP.INI AND ALlOW UP TO 300MB OF FILE SIZE UPLOAD
        // post_max_size = 20M
        // php_value upload_max_filesize 16M
        // upload_max_filesize = 16M

        $.ajax({
            url: "/controllers/tweets.controllers.php",
            type: "POST",
            data: tweetFormData,

            // Needed when using FormData();
            processData: false,
            contentType: false,
            success: function (response) {

                // Disabled modal
                $("#tweet-input").val("");
                $("#tweet-input").css("opacity", 1);
                $("tweet-preview").empty();
                $("#tweet-preview").text("");
                $("#image-input").val("");
                $("#tweet-btn").addClass("disabled");
                $(".modal-close").click();

                let res = JSON.parse(response);

                for (let i = 0; i < res.length; i++) {
                    if (!res[i]) break;
                    let tweet = res[i];
                    tweet.avatar = tweet.avatar ? tweet.avatar = `${window.location.protocol}//${window.location.host}/assets/avatars/${tweet.avatar}.png` : tweet.avatar = `${window.location.protocol}//${window.location.host}/assets/avatars/default.png`;

                    let img = [];
                    if (tweet.url) {
                        let imgs = tweet.url.split(",");
                        for (let i = 0; i < imgs.length; i++) {
                            img[i] = `${window.location.protocol}//${window.location.host}/assets/tweet_images/${imgs[i]}`;
                        };
                    };

                    tweet_add(tweet.id, tweet.id_user, tweet.avatar, tweet.name, tweet.username, tweet.date, tweet.message, img, true, true);
                };
            },
            error: function (xhr, status, error) {
                console.log(error);
                alert("An error ocurred, the page will now be refreshed!");
                location.reload();
            },
        });
    } catch (e) {
        console.log(e);
    };
};


$("#tweet-btn").click(function () {
    post_tweet();
});