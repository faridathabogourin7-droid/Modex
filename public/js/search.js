document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("searchForm");
    const results = document.getElementById("results");

    form.addEventListener("input", function () {

        const formData = new FormData(form);

        fetch("index.php?page=annonce&action=ajaxSearch", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(html => {
            results.innerHTML = html;
        });
    });
});
