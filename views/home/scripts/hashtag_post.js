function post_hashtag(hashtags) {
    try {
        $.ajax({
            url: "/controllers/hashtag.controllers.php",
            type: "POST",
            data: { hashtags: hashtags },
            error: function (xhr, status, error) {
                alert("An error ocurred, the page will now be refreshed!");
                location.reload();
                console.log(error);
            },
        });
    } catch (e) {
        console.log(e);
    };
};