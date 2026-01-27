// Custom Scripts for FunTech
$(document).ready(function () {
    console.log("FunTech Module 1 Loaded");

    // Add smooth scrolling to all links
    $("a").on('click', function (event) {
        if (this.hash !== "") {
            event.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 100
            }, 800, function () {
                window.location.hash = hash;
            });
        }
    });
});
