let input = "";
let timeout = false;
let search_for_bool = false;

function add_result(id, name, username, avatar, is_user = true) {
    if (document.getElementById(`user-id-${id}`)) return;

    let html = `<a href="${avatar}">
                    <div class="search-result">
                        <div class="profile-image">
                            <img src="${avatar}" alt="Profile picture">
                        </div>
                        <div class="profile-content" id="user-id-${id}">
                            <div class="profile-name">${name}</div>
                            <div class="profile-username">${is_user ? "@" : ""}${username}</div>
                        </div>
                    </div>
                </a>`;
    $("#results").append(html);
};

function search_for(str) {
    reset();
    search_for_bool = true;
    $('#results').css("display", "block");

    let link = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

    let html = `<a href="${link}">
                    <div class="search-result">
                        <div class="profile-content" id="user-id-0000">
                            <div class="profile-name">NO RESULTS FOUND</div>
                            <div class="profile-username">Search for "${str}"</div>
                        </div>
                    </div>
                </a>`;
    $("#results").append(html);
};

function reset() {
    $("#results").empty();
    $("#results").hide();
};

$("#search").on("keyup", function () {

    // Anti query spam
    if (timeout) return;

    let str = $(this).val();
    if (str.length < 3) return reset();

    // Anti copy paste
    if (input === str) return;
    input = str;

    timeout = true;
    setTimeout(() => {
        timeout = false;
        $(this).trigger("keyup");
    }, 1000 * 1); // 1s

    $('#results').css("display", "block");

    if (search_for_bool) {
        $("#results").empty();
        search_for_bool = false;
    };


    if (str.startsWith("#")) {

        if (str.startsWith("#")) {
            try {
                $.ajax({
                    url: "/controllers/hashtag_search.controllers.php",
                    type: "post",
                    data: { hashtag: str },
                    success: async function (response) {
                        let res = JSON.parse(response);

                        for (let i = 0; i < response.length; i++) {
                            if (!res[i]) break;

                            let avatar = `${window.location.protocol}//${window.location.host}/assets/avatars/Hashtags_pfp.png`;

                            // [{"hashtag":"yo","created_at":"2023-03-19 19:29:37","occurences":4,"weekly_occurences":4}]

                            add_result(res[i].hashtag, "#" + res[i].hashtag, res[i].occurences, avatar, false);
                        };
                    },
                    error: function (xhr, status, error) {
                        if (xhr.status === 404 && $("#search").val() !== "") {
                            $('#results').css("display", "block");
                            return search_for($("#search").val());
                        };
                    },
                });
            } catch (e) {
                console.log(e);
            };
        };

    } else {
        try {

            $.ajax({
                url: "/controllers/search.controllers.php",
                type: "post",
                data: str,
                success: async function (response) {
                    let res = JSON.parse(response);

                    for (let i = 0; i < response.length; i++) {
                        if (!res[i]) break;

                        res[i].avatar = res[i].avatar ? res[i].avatar = `${window.location.protocol}//${window.location.host}/assets/avatars/${res[i].avatar}.png` : res[i].avatar = `${window.location.protocol}//${window.location.host}/assets/avatars/default.png`;

                        add_result(res[i].id, res[i].name, res[i].username, res[i].avatar);
                    };
                },
                error: function (xhr, status, error) {
                    if (xhr.status === 404 && $("#search").val() !== "") {
                        $('#results').css("display", "block");
                        return search_for($("#search").val());
                    };
                },
            });
        } catch (e) {
            console.log(e);
        };
    }
});