function tweets_fetch(bool = false) {
    try {
        $.ajax({
            url: "/controllers/tweets.controllers.php",
            type: "GET",
            data: { user: "true" },
            success: function (response) {
                let res = JSON.parse(response);

                if(!res.length) return $("#tweets").append("<h2>This user hasn't yet tweeted!</h2>");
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

                    let is_owner = false;

                    if (tweet.is_owner === true) {
                        is_owner = true;
                    };

                    tweet_add(tweet.id, tweet.id_user, tweet.avatar, tweet.name, tweet.username, tweet.date, tweet.message, img, bool, is_owner);
                };
            },
            error: function (xhr, status, error) {
                console.log(error);
            },
        });

    } catch (e) {
        console.log(e);
    };
};

function tweet_add(tweet_id, id_user, avatar, name, username, created_at, tweet_message, tweet_imgs, bool, is_owner) {
    if (document.getElementById(`tweet-id-${tweet_id}`)) return;

    let delete_button = "";

    if (is_owner === true) delete_button = `<i class="fas fa-trash" id="delete-id-${tweet_id}"></i>`;

    let imgs = "";

    if (tweet_imgs && tweet_imgs.length > 0) {
        for (let i = 0; i < tweet_imgs.length; i++) {
            if (tweet_imgs[i].endsWith(".mp4")) {
                imgs = imgs + `<video controls class="tweet-video">
                <source src="${tweet_imgs[i]}" type="video/webm">            
                <source src="${tweet_imgs[i]}" type="video/mp4">
            </video>`;
            } else {
                imgs = imgs + ` <a href="${tweet_imgs[i]}" target="_blank"><img class="tweet-img" src="${tweet_imgs[i]}"></a>`;
            };
        };
    };

    tweet_message = addElementToString(tweet_message);


    let html = `<div class="tweet tb" id="tweet-id-${tweet_id}">
    <div class="tweet-1">
        <img class="img" id="tweet-user-id-${id_user}" src="${avatar}" alt="Profile picture">
    </div>
    <div class="tweet-2">
        <div class="t-1">
            <span class="name">${name}</span>
            <span class="uname">@${username}</span>
            <span class="uname"> · ${fromNow(created_at)}</span>
        </div>
        <div class="t-2">
            <span class="content">${tweet_message}</span>
            </div>

            <div class="tweet-img-container">
            ${imgs ? imgs : ""}
            </div>

            <div class="t-3">
            <i class="far fa-comment"></i>
            <i class="fas fa-retweet rt"></i>
            <i class="far fa-heart fav"></i>
            ${delete_button}
        </div>
    </div>
</div>`

    if (bool) {
        $("#tweets").prepend(html);
    } else {
        $("#tweets").append(html);
    };

    if (is_owner) {
        $(`#delete-id-${tweet_id}`).click(function () {
            delete_tweet(`delete-id-${tweet_id}`);
        });
    };
};


tweets_fetch();


setInterval(function () {
    tweets_fetch(true);
}, 1000 * 30); // 30s auto refresh