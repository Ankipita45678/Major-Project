document.addEventListener("DOMContentLoaded", function () {
    let textSlides = document.querySelectorAll(".text-slide");
    let imageSlides = document.querySelectorAll(".image-slider img");
    let index = 0;

    function changeSlide() {
        // Fade out current slides
        textSlides[index].classList.remove("active");
        imageSlides[index].classList.remove("active");

        index = (index + 1) % textSlides.length;

        // Fade in new slides
        textSlides[index].classList.add("active");
        imageSlides[index].classList.add("active");
    }

    setInterval(changeSlide, 4000); // Auto-slide every 4 seconds

    // Scroll to Top Button
    let scrollTopBtn = document.getElementById("scrollTopBtn");

    window.addEventListener("scroll", function () {
        scrollTopBtn.style.display = window.scrollY > 200 ? "block" : "none";
    });

    scrollTopBtn.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
});

// Improved Modal Functionality
function openModal(name, title, bio, imgSrc) {
    const modal = document.querySelector("#profile-modal");
    document.getElementById("modal-name").textContent = name;
    document.getElementById("modal-title").textContent = title;
    document.getElementById("modal-bio").textContent = bio;
    document.getElementById("modal-img").src = imgSrc;

    modal.style.display = "block";
}

function closeModal() {
    document.querySelector("#profile-modal").style.display = "none";
}

// Close modal when clicking outside
window.onclick = function (event) {
    const modal = document.querySelector("#profile-modal");
    if (event.target === modal) {
        closeModal();
    }
};





  const reviews = [
    {
      text: "The staff was incredibly supportive and professional. The doctors explained everything clearly, and I felt well cared for throughout my treatment",
      img: "https://www.shutterstock.com/image-photo/young-doctor-visiting-elderly-woman-600nw-1195014727.jpg",
      name: "Anjali S.",
      place: "Delhi"
    },
    {
      text: "Clean facilities and quick service. I was impressed by the efficiency of the emergency room and the kindness of the nurses",
      img: "https://us.images.westend61.de/0001353657pw/portrait-smiling-girl-patient-in-hospital-bed-CAIF25458.jpg",
      name: "Rohita M.",
      place: "Mumbai"
    },
    {
      text: "From admission to discharge, the entire experience was smooth. The hospital maintained high hygiene standards and the doctors were attentive.",
      img: "https://media.istockphoto.com/id/1739325597/photo/nurse-senior-woman-and-smile-with-comfort-holding-hands-or-support-in-nursing-home-for.jpg?s=612x612&w=0&k=20&c=BMCKzCUYgUGPlSugqpmKVJ3tNzeh0Sv_HjYcKOrKuKI=",
      name: "Priyasha K.",
      place: "Bangalore"
    }
  ];

  let currentIndex = 0;
  const textEl = document.getElementById("reviewText");
  const imgEl = document.getElementById("authorImg");
  const nameEl = document.getElementById("authorName");
  const placeEl = document.getElementById("authorPlace");
  const dots = document.querySelectorAll(".dot");

  function showReview(index) {
    textEl.textContent = reviews[index].text;
    imgEl.src = reviews[index].img;
    nameEl.textContent = reviews[index].name;
    placeEl.textContent = reviews[index].place;

    dots.forEach((dot, i) => {
      dot.classList.toggle("active", i === index);
    });
  }

  setInterval(() => {
    currentIndex = (currentIndex + 1) % reviews.length;
    showReview(currentIndex);
  }, 5000); // 4 seconds


document.addEventListener("DOMContentLoaded", () => {
  const bars = document.querySelectorAll(".fill");
  const values = [90, 70, 65];

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        bars.forEach((bar, i) => {
          setTimeout(() => {
            bar.style.width = values[i] + "%";
          }, 400);
        });
        observer.unobserve(entry.target); // Run only once
      }
    });
  }, {
    threshold: 0.5 // Trigger when 50% of the section is visible
  });

  const statsSection = document.querySelector(".stats-section");
  if (statsSection) {
    observer.observe(statsSection);
  }
});
