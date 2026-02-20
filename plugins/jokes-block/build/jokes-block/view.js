/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/jokes-block/view.js ***!
  \*********************************/
/**
 * Use this file for JavaScript code that you want to run in the front-end
 * on posts/pages that contain this block.
 *
 * When this file is defined as the value of the `viewScript` property
 * in `block.json` it will be enqueued on the front end of the site.
 *
 * Example:
 *
 * ```js
 * {
 *   "viewScript": "file:./view.js"
 * }
 * ```
 *
 * If you're not making any changes to this file because your project doesn't need any
 * JavaScript running in the front-end, then you should delete this file and remove
 * the `viewScript` property from `block.json`.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/#view-script
 */

document.addEventListener("DOMContentLoaded", () => {
  //----------------------------------
  // ELEMENTS
  //----------------------------------
  const startScreen = document.querySelector(".jokes-start-screen");
  const punchBtn = document.querySelector(".punch-it-btn");
  const block = document.querySelector(".jokes-block");
  const jokesContainer = block.querySelector(".jokes-list");
  const fetchBtn = block.querySelector(".fetch-jokes-btn");
  const moreBtn = block.querySelector(".fetch-more-jokes-btn");
  const resetBtn = block.querySelector(".reset-jokes-btn");
  const filterSelect = block.querySelector(".jokes-filter");

  //----------------------------------
  // DATA
  //----------------------------------
  let allJokes = [];
  let allTypes = new Set();

  //----------------------------------
  // RENDER JOKES
  //----------------------------------
  function renderJokes(filter = "all") {
    jokesContainer.innerHTML = "";
    const jokesToShow = filter === "all" ? allJokes : allJokes.filter(j => j.type === filter);
    jokesToShow.forEach(joke => {
      const div = document.createElement("div");
      div.innerHTML = `<h3>${joke.type}</h3><p>${joke.setup}</p><em>${joke.punchline}</em>`;
      jokesContainer.appendChild(div);
    });
  }

  //----------------------------------
  // UPDATE FILTERS
  //----------------------------------
  function updateFilters() {
    filterSelect.innerHTML = `<option value="all">All types</option>`;
    allTypes.forEach(type => {
      const opt = document.createElement("option");
      opt.value = type;
      opt.textContent = type;
      filterSelect.appendChild(opt);
    });
    filterSelect.value = "all"; // reset filter
  }

  //----------------------------------
  // FETCH JOKES
  //----------------------------------
  async function fetchJokes(reset = false) {
    try {
      const response = await fetch(jokesBlock.ajaxurl, {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: new URLSearchParams({
          action: "fetch_jokes",
          nonce: jokesBlock.nonce
        })
      });
      const result = await response.json();
      if (!result.success) {
        console.error("AJAX error:", result.data);
        return;
      }
      const jokes = result.data;
      if (reset) {
        allJokes = [];
        allTypes.clear();
      }
      allJokes = allJokes.concat(jokes);
      jokes.forEach(j => allTypes.add(j.type));
      updateFilters();
      renderJokes("all");
    } catch (err) {
      console.error("Error fetching jokes:", err);
    }
  }

  //----------------------------------
  // RESET EVERYTHING — as if Punch It was never clicked
  //----------------------------------
  function resetAll() {
    // reset JS data
    allJokes = [];
    allTypes.clear();

    // clear UI
    jokesContainer.innerHTML = "";
    filterSelect.innerHTML = `<option value="all">All types</option>`;
    filterSelect.value = "all";

    // hide jokes block
    block.style.display = "none";

    // show Punch It again
    startScreen.style.display = "flex";
  }

  //----------------------------------
  // PUNCH IT
  //----------------------------------
  punchBtn.addEventListener("click", () => {
    startScreen.style.display = "none";
    block.style.display = "flex";
    fetchJokes(true); // load first 10 jokes
  });

  //----------------------------------
  // BUTTON EVENTS
  //----------------------------------
  fetchBtn.addEventListener("click", () => fetchJokes(true)); // reset load
  moreBtn.addEventListener("click", () => fetchJokes(false)); // append load
  resetBtn.addEventListener("click", resetAll);
  filterSelect.addEventListener("change", () => renderJokes(filterSelect.value));
});
/******/ })()
;
//# sourceMappingURL=view.js.map