// --- authToggle.js ---
// Handles the switching logic for Sign In and Sign Up tabs.

export function initAuthToggle() {
  const signInTab = document.getElementById("signInTab");
  const signUpTab = document.getElementById("signUpTab");
  const signInContainer = document.getElementById("signInContainer");
  const signUpContainer = document.getElementById("signUpContainer");
  const switchToSignUpLink = document.getElementById("switchToSignUpLink");
  const switchToSignInLink = document.getElementById("switchToSignInLink");
  const messageBox = document.getElementById("messageBox");

  if (
    !signInTab ||
    !signUpTab ||
    !signInContainer ||
    !signUpContainer ||
    !switchToSignUpLink ||
    !switchToSignInLink
  ) {
    console.error("Auth toggling elements not found. Check HTML IDs.");
    return;
  }

  /**
   * Toggles the active view between sign-in and sign-up.
   * @param {string} target 'signIn' or 'signUp'
   */
  function switchAuthView(target) {
    // 1. Update Buttons/Tabs
    signInTab.classList.toggle("active", target === "signIn");
    signUpTab.classList.toggle("active", target === "signUp");

    // 2. Hide Message Box (Cleans up previous form's messages)
    messageBox.classList.add("hidden");

    // 3. Update Containers (with brief transition logic)
    if (target === "signIn") {
      signUpContainer.classList.remove("active");
      // Use setTimeout to allow the CSS opacity transition to work
      setTimeout(() => {
        signInContainer.classList.add("active");
      }, 50);
    } else {
      signInContainer.classList.remove("active");
      setTimeout(() => {
        signUpContainer.classList.add("active");
      }, 50);
    }
  }

  // Event Listeners for Tab Buttons
  signInTab.addEventListener("click", () => switchAuthView("signIn"));
  signUpTab.addEventListener("click", () => switchAuthView("signUp"));

  // Event Listeners for the "Sign Up here" / "Sign In here" links
  switchToSignUpLink.addEventListener("click", (e) => {
    e.preventDefault();
    switchAuthView("signUp");
  });

  switchToSignInLink.addEventListener("click", (e) => {
    e.preventDefault();
    switchAuthView("signIn");
  });

  // Handle initial state based on URL, if needed (optional)
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get("view") === "signup") {
    switchAuthView("signUp");
  } else {
    // Ensure Sign In is the default active view on load
    switchAuthView("signIn");
  }
}
