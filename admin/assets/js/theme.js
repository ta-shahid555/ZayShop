
document.addEventListener("DOMContentLoaded", () => {
  const lightTheme = document.getElementById("lightTheme");
  const darkTheme = document.getElementById("darkTheme");

  // Restore previously selected theme (for all pages)
  const savedTheme = localStorage.getItem("theme");
  if (savedTheme === "dark") {
    document.body.classList.add("dark-mode");
    if (darkTheme) darkTheme.checked = true;
  }

  if (lightTheme && darkTheme) {
    lightTheme.addEventListener("change", () => {
      document.body.classList.remove("dark-mode");
      localStorage.setItem("theme", "light");
    });
    darkTheme.addEventListener("change", () => {
      document.body.classList.add("dark-mode");
      localStorage.setItem("theme", "dark");
    });
  }
});




