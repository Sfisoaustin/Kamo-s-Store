    // Function to get query parameters from URL
    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }

    // Check if status=registered is in the URL
    document.addEventListener("DOMContentLoaded", () => {
        const status = getQueryParam("status");
        if (status === "registered") {
            const modal = document.getElementById("login-modal");
            const signInForm = document.getElementById("sign-in");
            const signUpForm = document.getElementById("sign-up");

            // Show the modal and login form
            modal.style.display = "block";
            signInForm.style.display = "block";
            signUpForm.style.display = "none";
        }
    });

    // Close modal functionality
    document.getElementById("close-modal").addEventListener("click", () => {
        document.getElementById("login-modal").style.display = "none";
    });
	
	
// Function to toggle popups for shopping cart and wishlist
// Function to toggle popups
function togglePopup(popupId) {
   const popup = document.getElementById(popupId);
   popup.classList.toggle('active');
}



// Get modal elements
const loginRegisterLink = document.getElementById('login-register-link');
const loginModal = document.getElementById('login-modal');
const closeModalButton = document.getElementById('close-modal');

// Toggle buttons and forms
const showLoginButton = document.getElementById('show-login');
const showRegisterButton = document.getElementById('show-register');
const signInForm = document.getElementById('sign-in');
const signUpForm = document.getElementById('sign-up');

// Show modal when "Login/Register" link is clicked
loginRegisterLink.addEventListener('click', (event) => {
  event.preventDefault(); // Prevent page reload
  loginModal.style.display = 'flex';
  signInForm.classList.add('active');
  signUpForm.classList.remove('active');
});

// Close modal when "X" button is clicked
closeModalButton.addEventListener('click', () => {
  loginModal.style.display = 'none';
});

// Close modal when clicking outside the modal content
window.addEventListener('click', (event) => {
  if (event.target === loginModal) {
    loginModal.style.display = 'none';
  }
});

// Toggle between login and register forms
showLoginButton.addEventListener('click', () => {
  signInForm.classList.add('active');
  signUpForm.classList.remove('active');
});

showRegisterButton.addEventListener('click', () => {
  signUpForm.classList.add('active');
  signInForm.classList.remove('active');
});

