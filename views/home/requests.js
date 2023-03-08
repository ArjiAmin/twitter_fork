let input = "";
let timeout = false;

$("#search").on("keyup", function () {

    // Anti query spam
    if (timeout) return;

    let str = $(this).val();
    if (str.length < 3) return;

    // Anti copy paste
    if (input === str) return;
    input = str;

    timeout = true;
    setTimeout(() => {
        timeout = false;
        $(this).trigger("keyup");
    }, 1000 * 3); // 3s


    
    try {
        $.ajax({
            url: "/controllers/search.controllers.php",
            type: "post",
            data: str,
            success: function (response) {

                console.log(response);
            },
            error: function (xhr, status, error) {
                console.log(status);
            },
        });

    } catch (e) {
        console.log(e);
    };
});