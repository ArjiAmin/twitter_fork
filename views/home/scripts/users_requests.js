function users_fetch() {
    try {
        $.ajax({
            url: "/controllers/home.controllers.php",
            type: "get",
            success: function (response) {

                let res = JSON.parse(response);

                for (let i = 0; i < res.length; i++) {
                    if (!res[i]) break;
                    res[i].avatar = res[i].avatar ? res[i].avatar = `${window.location.protocol}//${window.location.host}/assets/avatars/${res[i].avatar}.png` : res[i].avatar = `${window.location.protocol}//${window.location.host}/assets/avatars/default.png`;
                    rand_users_add(res[i].id, res[i].name, res[i].username, res[i].avatar);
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

function rand_users_add(id_user, name, username, avatar) {
    if (document.getElementById(`rand-user-id-${id_user}`)) return;

    let html = `
    <div class="o-div" id="rand-user-id-${id_user}">
    <div class="o-ic">
        <img class="img" src="${avatar}">
        <div>
            <span class="o-name">${name}</span>
            <span class="o-uname">@${username}</span>
        </div>
    </div>
    <a class="follow">Follow</a>
</div>
`
    $("#rand_follow").append(html);
};

users_fetch();



$(".follow").click(function () {

    try {
        $.ajax({
            url: "/controllers/follow.controllers.php",
            type: "post",
            data: { following_id: "" },
            success: function (response) {

                let res = JSON.parse(response);

            },
            error: function (xhr, status, error) {
                console.log(error);
            },
        });
    } catch (e) {
        console.log(e);
    };

    $(this).css("background", "#00acee");
    $(this).css("color", "white");
    $(this).html("Following");
});