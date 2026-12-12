// rewrite above function in vanilla JS
document.addEventListener("DOMContentLoaded", function () {
  document.querySelector(".grid-trigger").addEventListener("click", function () {
    document.querySelector(".grid-overlay").classList.toggle("active");
  });
});