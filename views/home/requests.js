let input = "";
let timeout = false;

let searching_for = false;

function add_result(id, name, username, avatar) {
    if (searching_for) {
        reset();
        searching_for = false;
    };

    if (document.getElementById(`user-id-${id}`)) return;

    let html = `<a href="${avatar}">
                    <div class="search-result">
                        <div class="profile-image">
                            <img src="${avatar}" alt="Profile picture">
                        </div>
                        <div class="profile-content" id="user-id-${id}">
                            <div class="profile-name">${name}</div>
                            <div class="profile-username">@${username}</div>
                        </div>
                    </div>
                </a>
`
    $("#results").append(html);
};

function search_for(str) {
    reset();
    $('#results').css("display", "block");

    searching_for = true;

    let link = 'https://pbs.twimg.com/profile_images/1622085161687949312/1n3T-Jqu_400x400.jpg';

    let html = `<a href="${link}">
                    <div class="search-result">
                        <div class="profile-content" id="user-id-0000">
                            <div class="profile-name">NO RESULTS FOUND</div>
                            <div class="profile-username">Search for "${str}"</div>
                        </div>
                    </div>
                </a>
`
    $("#results").append(html);
};


function reset() {
    searching_for = false;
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
    }, 1000 * 3); // 3s


    if ($("#results").is(":hidden")) $('#results').css("display", "block");

    try {
        $.ajax({
            url: "/controllers/search.controllers.php",
            type: "post",
            data: str,
            success: async function (response) {
                let res = JSON.parse(response);
                searching_for = true;

                for (let i = 0; i < response.length; i++) {

                    if (!res[i]) break;

                    if (!res[i].avatar) {
                        res[i].avatar = 'https://pbs.twimg.com/profile_images/1622085161687949312/1n3T-Jqu_400x400.jpg';
                    };

                    add_result(res[i].id, res[i].name, res[i].username, res[i].avatar);
                };

            },
            error: function (xhr, status, error) {

                if (xhr.status === 404 && $("#search").val() !== "") {
                    $('#results').css("display", "block");
                    return search_for($("#search").val());
                } else {
                    return reset();
                };
            },
        });

    } catch (e) {
        console.log(e);
    };
});