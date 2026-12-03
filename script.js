$(document).ready(function () {

  // Runs when the Submit button is clicked
  $("#regForm").submit(function (event) {
    var valid = true;
    $(".error").text("");          // clear old error messages

    var name = $("#name").val().trim();
    var email = $("#email").val().trim();
    var phone = $("#phone").val().trim();
    var dob = $("#dob").val();
    var gender = $("input[name='gender']:checked").val();
    var course = $("#course").val();
    var address = $("#address").val().trim();

    // Name: only letters and spaces
    if (name === "" || !/^[A-Za-z ]+$/.test(name)) {
      $("#nameErr").text("Enter a valid name (letters only).");
      valid = false;
    }

    // Email format
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      $("#emailErr").text("Enter a valid email address.");
      valid = false;
    }

    // Phone: exactly 10 digits
    if (!/^[0-9]{10}$/.test(phone)) {
      $("#phoneErr").text("Phone number must be 10 digits.");
      valid = false;
    }

    if (dob === "") {
      $("#dobErr").text("Select your date of birth.");
      valid = false;
    }

    if (gender === undefined) {
      $("#genderErr").text("Select a gender.");
      valid = false;
    }

    if (course === "") {
      $("#courseErr").text("Select a course.");
      valid = false;
    }

    if (address === "") {
      $("#addressErr").text("Address cannot be empty.");
      valid = false;
    }

    // Stop sending the form to PHP if any check failed
    if (!valid) {
      event.preventDefault();
    }
  });

  // jQuery effect: clear the error as soon as the user starts typing
  $("input, select, textarea").on("input change", function () {
    $(this).nextAll(".error").first().text("");
  });

  // jQuery effect: reset button clears all error messages
  $("#resetBtn").click(function () {
    $(".error").text("");
  });
});