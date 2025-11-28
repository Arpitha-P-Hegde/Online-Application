$(document).ready(function () {
$("#appForm").submit(function (e) {
let valid = true;


$("input, textarea").each(function () {
if ($(this).val().trim() === "") {
alert("Please fill all fields.");
valid = false;
return false;
}
});


if (!valid) e.preventDefault();
});
});