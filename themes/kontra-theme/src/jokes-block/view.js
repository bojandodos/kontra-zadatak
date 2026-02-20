// view.js

// Fetch jokes from AJAX endpoint when DOM is ready
document.addEventListener("DOMContentLoaded", function () {
  if (typeof jokesBlock === "undefined") return;

  fetch(jokesBlock.ajaxurl, {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `action=fetch_jokes&nonce=${jokesBlock.nonce}`,
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success) {
        // console.log("Jokes fetched:", data.data);
      } else {
        console.error("Error fetching jokes:", data.data);
      }
    })
    .catch((err) => console.error("AJAX request failed:", err));
});
