export function autoplayGallery() {
  document.addEventListener("DOMContentLoaded", function () {
    function startGallery(container) {
      const slides = Array.from(container.querySelectorAll("img"));
      if (slides.length === 0) return;
      const parent = container.closest(".inc__autoplay-gallery");
      if (parent) {
        parent.classList.add("gallery_initialized");
      }
      let currentIndex = 0;
      let previousIndex = previousIndex >= 0 ? slides[previousIndex] : null;

      function processItem(current, previous) {
        current.classList.add("is-show");

        if (previous !== -1) {
          // Check if there is a previous item
          setTimeout(function () {
            previous.classList.remove("is-show");
          }, 2000);
        }
      }

      function updateIndexes() {
        previousIndex = currentIndex; // Update previous index
        currentIndex = (currentIndex + 1) % slides.length; // Update current index, loop back to 0 if at the end
      }

      // Run the function immediately for the first time
      setTimeout(function () {
        const currentItem = slides[currentIndex];
        const previousItem = previousIndex >= 0 ? slides[previousIndex] : null;
        processItem(currentItem, previousItem);
        updateIndexes();
      }, 2);

      const intervalId = setInterval(() => {
        const currentItem = slides[currentIndex];
        const previousItem = previousIndex >= 0 ? slides[previousIndex] : null;

        processItem(currentItem, previousItem);
        updateIndexes();
      }, 4000); // Change interval as needed
    }

    // Initialize for all galleries
    const autoplayGalleries = document.querySelectorAll("[data-autoplay-gallery]");
    console.log(autoplayGalleries.length);
    if (autoplayGalleries.length >= 1) {
      autoplayGalleries.forEach((el) => {
        const screenType = el.dataset.autoplayGalleryScreen;
        const headerGallery = el.dataset.headerGallery;
        if (headerGallery) {
          if ($(window).width() <= 768 && screenType === "mobile") {
            console.log($(window).width());
            console.log("started mobile");
            startGallery(el);
          } else if ($(window).width() > 768 && screenType === "desktop") {
            console.log($(window).width());
            console.log("started desktop");
            startGallery(el);
          }
        } else {
          autoplayGalleries.forEach((el) => {
            console.log("started else");

            startGallery(el);
          });
        }
      });
    }
  });
}
