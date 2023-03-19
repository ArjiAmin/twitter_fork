function delete_tweet(id) {

    id = id.slice(10);

    let tweet = $(`#tweet-id-${id}`);

    let confirmation = confirm("You're about to delete a tweet, continue?");
    if (!confirmation) return;

    try {
        $.ajax({
            url: "/controllers/tweets.controllers.php",
            type: "DELETE",
            data: { tweet_id: id },
            success: function (response) {
                tweet.remove();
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