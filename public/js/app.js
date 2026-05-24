document.getElementById("nav-toggle").addEventListener("click", function () {
  document.getElementById("nav-menu").classList.toggle("open");
});

document.querySelectorAll(".nav-link").forEach(function (link) {
  var href = link.href;
  var current = window.location.href;
  if (
    current === href ||
    current.startsWith(href + "/") ||
    current.startsWith(href + "?")
  ) {
    link.classList.add("active");
  }
});

document.querySelectorAll(".nav-link").forEach(function (link) {
  link.addEventListener("click", function () {
    document.getElementById("nav-menu").classList.remove("open");
  });
});
