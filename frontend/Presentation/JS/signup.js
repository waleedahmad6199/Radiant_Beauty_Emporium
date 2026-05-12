// --- signup.js ---
// Handles form validation, password comparison, and async signup request.

// Utility: show success/error message in #messageBox
export function initSignup() {
  function showMessage(text, isError = false) {
    const box = document.getElementById("messageBox");
    const messageText = document.getElementById("messageText");

    if (!box || !messageText) return;
    messageText.textContent = text;
    box.classList.remove("hidden");

    // Ensure the message box style is reset for signup messages
    box.classList.remove("bg-red-600", "bg-accent");

    box.classList.toggle("bg-accent", !isError); // success state
    box.classList.toggle("bg-red-600", isError); // error state
  }

  const form = document.getElementById("signupForm");
  if (!form) return;

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const fullName = document.getElementById("full_name").value.trim();
    // UPDATED ID: now using signup_email
    const email = document.getElementById("signup_email").value.trim();
    const phone = document.getElementById("phone")
      ? document.getElementById("phone").value.trim()
      : "";
    // UPDATED ID: now using signup_password
    const password = document.getElementById("signup_password").value;
    const confirmPassword = document.getElementById("confirm_password").value;

    // ... [Validation logic remains identical] ...

    if (!fullName || !email || !phone || !password || !confirmPassword) {
      showMessage("All fields are required.", true);
      return;
    }

    if (fullName.length < 3) {
      showMessage("Name must be at least 3 characters long.", true);
      return;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      showMessage("Invalid email address.", true);
      return;
    }

    const phonePattern = /^\d{11}$/;
    if (!phonePattern.test(phone)) {
      showMessage("Invalid phone number (11 digits).", true);
      return;
    }

    if (password.length < 8) {
      showMessage("Password must be at least 8 characters long.", true);
      return;
    }

    if (password !== confirmPassword) {
      showMessage("Passwords do not match.", true);
      return;
    }

    // ... [End Validation logic] ...

    const formData = new FormData();
    formData.append("username", fullName);
    formData.append("email", email);
    formData.append("phone", phone);
    formData.append("password", password);

    try {
      // NOTE: I am adding loading state here to provide feedback during fetch
      const submitButton = form.querySelector('button[type="submit"]');
      if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML =
          '<i class="fa-solid fa-spinner fa-spin"></i> Registering...';
      }

      const response = await fetch(
        "../../Logic/Controller/signup_process.php",
        {
          method: "POST",
          body: formData,
        }
      );

      const result = await response.json();

      if (result.status === "success") {
        showMessage(result.message);
        form.reset();
        // Since both forms are on the same page, we need a slight adjustment.
        // Instead of redirecting to Login.php, we will just switch the view
        // back to the Sign In tab after a successful registration.
        // NOTE: If you MUST redirect, keep the original line: setTimeout(() => (window.location.href = "Login.php"), 1500);
        // I will implement the switch to Sign In logic here, assuming a modern UX preference:
        setTimeout(() => {
          showMessage("Please sign in now.");
          // We need access to the switch function, so we'll wrap this logic
          // The simple logic is to click the sign in tab button
          document.getElementById("signInTab")?.click();
        }, 1500);
      } else {
        showMessage(result.message || "Signup failed.", true);
      }
    } catch (error) {
      console.error("Signup Error:", error);
      showMessage("Something went wrong. Please try again later.", true);
    } finally {
      // Re-enable button after process completes
      const submitButton = form.querySelector('button[type="submit"]');
      if (submitButton) {
        submitButton.disabled = false;
        submitButton.innerHTML =
          '<i class="fa-solid fa-arrow-right-to-bracket"></i> Register Account';
      }
    }
  });
}
