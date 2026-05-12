// JS/eyeButton.js - robust password eye toggle with helpful debug logs

// ===== showMessage (unchanged) =====
// eyeButton.js - module version
export function initEyeButtons() {
  function showMessage(text, isError = false) {
    const box = document.getElementById("messageBox");
    const messageText = document.getElementById("messageText");
    if (!box || !messageText) return;

    messageText.textContent = text;
    box.classList.remove("hidden");
    box.style.display = "flex";
    box.classList.remove("bg-accent", "bg-red-600");
    box.classList.add("text-black");

    if (isError) box.classList.add("bg-red-600");
    else box.classList.add("bg-accent");

    if (!isError) setTimeout(() => box.classList.add("hidden"), 5000);
  }

  // 1) try to find explicit buttons by class (the intended selector)
  let toggleButtons = Array.from(
    document.querySelectorAll(".password-toggle-btn")
  );

  // 2) fallback: any element (button or otherwise) that has a data-target attribute
  if (toggleButtons.length === 0) {
    toggleButtons = Array.from(document.querySelectorAll("[data-target]"));
  }

  if (toggleButtons.length === 0) {
    // no toggles — silently return (not an error for pages without password inputs)
    return;
  }

  // Attach listeners
  toggleButtons.forEach((el) => {
    el.addEventListener("click", () => {
      const targetId = el.getAttribute("data-target");
      if (!targetId) return;
      const input = document.getElementById(targetId);
      if (!input) return;

      const currentlyHidden = input.type === "password";
      input.type = currentlyHidden ? "text" : "password";

      const icon = el.querySelector("i");
      if (icon) {
        if (currentlyHidden) {
          icon.classList.remove("fa-eye");
          icon.classList.add("fa-eye-slash");
          icon.setAttribute("data-state", "visible");
        } else {
          icon.classList.remove("fa-eye-slash");
          icon.classList.add("fa-eye");
          icon.setAttribute("data-state", "hidden");
        }
      } else
        el.setAttribute("data-state", currentlyHidden ? "visible" : "hidden");

      try {
        input.focus();
      } catch (e) {}
    });
  });
}
