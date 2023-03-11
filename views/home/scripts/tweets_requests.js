function tweets_fetch() {

    try {
        $.ajax({
            url: "/controllers/tweets.controllers.php",
            type: "get",
            success: function (response) {

                let res = JSON.parse(response);
                console.log(res);

                for (let i = 0; i < res.length; i++) {

                    if (!res[i]) break;
                    if (!res[i].url) res[i].url = "https://pbs.twimg.com/profile_images/1622085161687949312/1n3T-Jqu_400x400.jpg";

                    tweet_add(res[i].id, res[i].id_user, res[i].message, res[i].date, res[i].url);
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

function tweet_add(tweet_id, id_user, tweet_message, created_at, avatar) {
    if (document.getElementById(`tweet-id-${tweet_id}`)) return;

    let html = `<div class="tweet tb" id="tweet-id-${tweet_id}">
    <div class="tweet-1">
        <img class="img" id="tweet-user-id-${id_user}" src="${avatar}" alt="Profile picture">
    </div>
    <div class="tweet-2">
        <div class="t-1">
            <span class="name">Test</span>
            <span class="uname">@Testing_23123</span>
            <span class="uname">${fromNow(created_at)}</span>
        </div>
        <div class="t-2">
            <span class="content">${tweet_message} <span style="color:#00acee ">#Hashtag</span>
            </span>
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
    $("#tweets").append(html);
};


tweets_fetch();