const signUpBtn = document.getElementById('signUpBtn');
const signInBtn = document.getElementById('signInBtn');
const signInForm = document.getElementById('signIn');
const signupForm = document.getElementById('signup');

signUpBtn.addEventListener('click', function() {
    signInForm.style.display = "none";
    signupForm.style.display = "block";
});

signInBtn.addEventListener('click', function() {
    signupForm.style.display = "none";
    signInForm.style.display = "block";
})