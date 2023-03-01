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
