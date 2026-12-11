function validateRegistrationForm() {
  var isValid = true;
  var fullname = document.getElementById("fullname").value.trim();
  var dob = document.getElementById("dob").value;
  var gender = document.querySelector('input[name="gender"]:checked');
  var email = document.getElementById("email").value.trim();
  var mobile = document.getElementById("mobile").value.trim();
  var course = document.getElementById("course").value;
  var year = document.getElementById("year").value;
  var address = document.getElementById("address").value.trim();
  var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  var mobilePattern = /^[0-9]{10}$/;
  var errorFields = document.querySelectorAll(".error-text");
  errorFields.forEach(function (el) {
    el.textContent = "";
  });
  if (fullname.length < 2) {
    document.getElementById("fullname-error").textContent = "Please enter your full name.";
    isValid = false;
  }
  if (!dob) {
    document.getElementById("dob-error").textContent = "Please select your date of birth.";
    isValid = false;
  }
  if (!gender) {
    document.getElementById("gender-error").textContent = "Please select a gender.";
    isValid = false;
  }
  if (!emailPattern.test(email)) {
    document.getElementById("email-error").textContent = "Please enter a valid email address.";
    isValid = false;
  }
  if (!mobilePattern.test(mobile)) {
    document.getElementById("mobile-error").textContent = "Please enter a valid 10-digit mobile number.";
    isValid = false;
  }
  if (!course) {
    document.getElementById("course-error").textContent = "Please select a course.";
    isValid = false;
  }
  if (!year) {
    document.getElementById("year-error").textContent = "Please select your year of study.";
    isValid = false;
  }
  if (address.length < 5) {
    document.getElementById("address-error").textContent = "Please enter your full address.";
    isValid = false;
  }
  return isValid;
}
$(document).ready(function () {
  $("#toggle-hobbies").on("click", function () {
    $("#hobbies-section").toggle();
    var isVisible = $("#hobbies-section").is(":visible");
    $(this).text(isVisible ? "Hide Hobbies Section" : "Show Hobbies Section");
  });
  $("#reset-btn").on("click", function () {
    $(".error-text").text("");
  });
  $("#registration-form").on("submit", function (event) {
    if (!validateRegistrationForm()) {
      event.preventDefault();
      return;
    }
    var confirmed = window.confirm("Are you sure you want to submit the registration form?");
    if (!confirmed) {
      event.preventDefault();
    }
  });
});
