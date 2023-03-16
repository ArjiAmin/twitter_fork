function tweets_fetch() {

    try {
        $.ajax({
            url: "/controllers/tweets.controllers.php",
            type: "GET",
            success: function (response) {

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


                    tweet_add(tweet.id, tweet.id_user, tweet.avatar, tweet.name, tweet.username, tweet.date, tweet.message, img, false);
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

function tweet_add(tweet_id, id_user, avatar, name, username, created_at, tweet_message, tweet_imgs, bool) {
    if (document.getElementById(`tweet-id-${tweet_id}`)) return;

    let imgs = "";

    if (tweet_imgs && tweet_imgs.length > 0) {
        for (let i = 0; i < tweet_imgs.length; i++) {
            imgs = imgs + `<img class="tweet-img" src="${tweet_imgs[i]}">`;
        };
    };

    let html = `<div class="tweet tb" id="tweet-id-${tweet_id}">
    <div class="tweet-1">
        <img class="img" id="tweet-user-id-${id_user}" src="${avatar}" alt="Profile picture">
    </div>
    <div class="tweet-2">
        <div class="t-1">
            <span class="name">${name}</span>
            <span class="uname">@${username}</span>
            <span class="uname">${fromNow(created_at)}</span>
        </div>
        <div class="t-2">
            <span class="content">${tweet_message} <span class="tweet-hashtag">#Hashtag</span></span>
            </div>

            <div class="tweet-img-container">
            ${imgs ? imgs : ""}
            </div>

            <div class="t-3">
            <i class="far fa-comment"></i>
            <i class="fas fa-retweet rt"></i>
            <i class="far fa-heart fav"></i>
            <i class="fas fa-external-link-alt"></i>
        </div>
    </div>
</div>
`

    if (bool) {
        $("#tweets").prepend(html);
    } else {
        $("#tweets").append(html);
    };
};


tweets_fetch();