const btn_login = document.getElementById("login-btn");

function login_text(text, color) {
    $("#login-text").text(text);
    $("#login-text").css("color", `${color ?? "#ced2d6"}`);
    if ($("#login-text").hasClass("focus")) {
        $("#login-text").removeClass("focus");
        $("#login-text").css("transform", `translate(-5px)`);
        $("#login-text").css("transition", `transform 0.2s ease-in-out`);
    } else {
        $("#login-text").addClass("focus");
    };
};

function email_is_valid(email) {
    return /\S+@\S+\.\S+/.test(email);
};

$("#login-btn").click(function (e) {
    e.preventDefault();

    let username = $("#username").val();
    let password = $("#password").val();

    if (!username || !password) {
        return login_text("Please fill all of the input fields.", "Crimson");
    };


    if (username.length > 15) return login_text("Your username is too long!", "red");

    $.ajax({
        url: "/controllers/login.controllers.php",
        type: "post",
        data: {
            username,
            password
        }, success: function (response) {

            console.log(response);
            
            if (response === "invalid username") {
                return login_text("Your username does not exist!", "red");
            };

            if (response === "invalid password") {
                return login_text("Your password is invalid!", "red");
            };

            if (response === "ok") {
                window.location.href = "/";
                return location.reload();
            };

            return login_text("Something went wrong, please retry later.", "yellow");
        },
    });
});