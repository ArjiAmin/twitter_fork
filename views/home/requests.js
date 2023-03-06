$("#search").on("keydown", function () {
    let str = $(this).val();

    if (str.length < 3) return;

    try {
        $.ajax({
            url: "/controllers/search.controllers.php",
            type: "post",
            data, success: function (response) {
                if (response === "ok") {


                    return;
                };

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


// $("#").click(function (e) {
//     e.preventDefault();
//     try {
//         $.ajax({
//             url: "/controllers/register.controllers.php",
//             type: "post",
//             data, success: function (response) {

//                 console.log(response);


//                 if (response === "username exists") {
//                     return login_text("Your username is already taken, kindly choose a different username.", "orange");
//                 };

//                 if (response === "mail email") {
//                     return login_text("Your email is already taken, kindly choose a different email.", "orange");
//                 };

//                 if (response === "invalid email") {
//                     return login_text("Your email is invalid!", "red");
//                 };

//                 if (response === "invalid username") {
//                     return login_text("Your username does not exist!", "red");
//                 };

//                 if (response === "invalid password") {
//                     return login_text("Your password is invalid!", "red");
//                 };

//                 if (response === "ok") {

//                     login_text("You have been registered, you will be redirected to the login page soon.", "green");
//                     setTimeout(() => {
//                         window.location.href = "/";
//                     }, 1000 * 5);
//                     return;
//                 };

//                 return login_text("Something went wrong, please retry later.", "yellow");
//             },
//             error: function (xhr, status, error) {
//                 return login_text("Something went wrong, please retry later.", "yellow");
//             },
//         });

//     } catch (e) {
//         console.log(e);
//         return login_text("Something went wrong, please retry later.", "yellow");
//     };
// });