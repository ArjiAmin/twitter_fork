const btn_login = document.getElementById("login-btn");

// Preventing spaces.
$("#username").on("keydown", function (e) {
    if (e.keyCode === 32) {
        e.preventDefault();
    };
});

$("#email").on("keydown", function (e) {
    if (e.keyCode === 32) {
        e.preventDefault();
    };
});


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
    try {

        let inputs = document.getElementsByTagName("input");
        let email = document.getElementById("email");
        let username = document.getElementById("username");
        let DOMbirthdate = document.getElementById("birthday");
        let password = document.getElementById("password").value;


        for (let i = 0; i < (inputs.length - 1); i++) {
            if (!inputs[i].value) {
                inputs[i].classList.add("red");
                return login_text("Please fill all of the input fields.", "Crimson");
            };
            if (inputs[i].classList.contains("red")) {
                inputs[i].classList.remove("red");
                login_text("", "");
            };
        };

        if (!email_is_valid(email.value)) return login_text("Please use a valid email!", "Crimson");

        if (!/\s/.test(username)) {
            return login_text("The @username cannot have spaces in it!", "Crimson");
        };

        if (username.value.length < 3) return login_text("Your username is too short!", "Crimson");

        let unixTime = Date.now() - new Date(DOMbirthdate.value).getTime();
        let age = unixTime / (1000 * 60 * 60 * 24 * 365.25); // ms * s * m * h * y :o

        if (age < 18) {
            DOMbirthdate.classList.add("red");
            return login_text("You must be 18 years or older to use Twitter", "Crimson");
        } else {
            if (DOMbirthdate.classList.contains("red")) {
                DOMbirthdate.classList.remove("red");
                login_text("", "");
            };
        };

        if (password.length < 8) return login_text("Your password is too short!", "Crimson");

        let formData = $('form').serializeArray().reduce(function (obj, item) {
            obj[item.name] = item.value;
            return obj;
        }, {});

        let passwordInput = $('#password').val();
        formData.password = passwordInput;
        let bio = $('#biography').val();
        formData.biography = bio;
        let data = $.param(formData);


        $.ajax({
            url: "/controllers/register.controllers.php",
            type: "post",
            data, success: function (response) {

                console.log(response);


                if (response === "username exists") {
                    return login_text("Your username is already taken, kindly choose a different username.", "orange");
                };

                if (response === "mail email") {
                    return login_text("Your email is already taken, kindly choose a different email.", "orange");
                };

                if (response === "invalid email") {
                    return login_text("Your email is invalid!", "red");
                };

                if (response === "invalid username") {
                    return login_text("Your username does not exist!", "red");
                };

                if (response === "invalid password") {
                    return login_text("Your password is invalid!", "red");
                };

                if (response === "ok") {

                    login_text("You have been registered, you will be redirected to the login page soon.", "green");
                    setTimeout(() => {
                        window.location.href = "/";
                    }, 1000 * 5);
                    return;
                };

                return login_text("Something went wrong, please retry later.", "yellow");
            },
            error: function (xhr, status, error) {
                return login_text("Something went wrong, please retry later.", "yellow");
            },
        });

    } catch (e) {
        console.log(e);
        return login_text("Something went wrong, please retry later.", "yellow");
    };
});