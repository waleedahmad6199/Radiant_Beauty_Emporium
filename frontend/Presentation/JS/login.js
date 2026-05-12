// --- login.js ---
export function initLogin() {
  // console.log("login.js loaded ✅");

  const loginForm = document.getElementById("loginForm");
  // UPDATED ID: now using login_email
  const loginEmailInput = document.getElementById("login_email");
  // UPDATED ID: now using login_password
  const loginPasswordInput = document.getElementById("login_password");
  const loginButton = loginForm?.querySelector('button[type="submit"]');
  const loginMessage = document.getElementById("messageText");
  const messageBox = document.getElementById("messageBox");

  if (
    !loginForm ||
    !loginEmailInput ||
    !loginPasswordInput ||
    !loginMessage ||
    !loginButton
  )
    return;

  const showMessage = (message, type) => {
    loginMessage.textContent = message;
    messageBox.classList.remove("hidden");
    // Ensure the message box style is reset for login messages
    messageBox.classList.remove("bg-red-600", "bg-yellow-500", "bg-green-500");

    // Re-implementing color logic from your original login.js
    if (type === "success") {
      messageBox.classList.add("bg-accent"); // Assuming 'bg-accent' is your success color (from PHP $message logic)
    } else if (type === "error") {
      messageBox.classList.add("bg-red-600"); // Standard error color
    } else {
      messageBox.classList.add("bg-yellow-500"); // Loading/Processing color
    }
  };

  // ✅ Stop the form from submitting normally
  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const email = loginEmailInput.value.trim();
    const password = loginPasswordInput.value;

    if (!email || !password) {
      showMessage("Please enter both email and password.", "error");
      return;
    }

    loginButton.disabled = true;
    loginButton.innerHTML =
      '<i class="fa-solid fa-spinner fa-spin"></i> Signing In...';
    showMessage("Processing login...", "loading");

    try {
      const response = await fetch("../../Logic/Controller/login_process.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password }),
      });

      const data = await response.json();
      console.log("Response from PHP:", data);

      if (data.success) {
        showMessage(
          data.message || "Login successful. Redirecting...",
          "success"
        );
        setTimeout(() => (window.location.href = "index.php"), 1000);
      } else {
        showMessage(data.message || "Invalid email or password.", "error");
      }
    } catch (error) {
      console.error("Login Fetch Error:", error);
      showMessage("A connection error occurred.", "error");
    } finally {
      loginButton.disabled = false;
      loginButton.innerHTML = '<i class="fa-solid fa-sign-in-alt"></i> Sign In';
    }
  });
}
