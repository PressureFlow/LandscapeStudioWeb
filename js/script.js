document.getElementById('burger').addEventListener('click', function () {
    document.getElementById('nav').classList.toggle('open');
});

document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(".portfolio-card");

    cards.forEach(function (card) {
        card.addEventListener("click", function () {
            const url = card.dataset.url;

            if (url) {
                window.location.href = url;
            }
        })
    })
})