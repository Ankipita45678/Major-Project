document.querySelectorAll('.info-box img').forEach(img => {
    img.addEventListener('mouseover', () => {
        img.style.transform = "scale(1.2)";
    });
    img.addEventListener('mouseout', () => {
        img.style.transform = "scale(1)";
    });
});

// Function to Start Counting When Section is in View
function startCounters() {
    const counters = document.querySelectorAll('.counter');
    const speed = 100; // Speed of Counting

    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const increment = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 30);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    });
}

// Detect When Counter Section is in View
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            startCounters();
            observer.disconnect(); // Run only once
        }
    });
}, { threshold: 0.5 });

observer.observe(document.querySelector('.counter-section'));




//Video starting
function playVideo() {
    let videoFrame = document.getElementById("video-frame");
    let videoContainer = document.querySelector(".video-container");
    
    // Show the video and hide the background/play button
    videoFrame.style.display = "block";
    videoFrame.src += "&autoplay=1";  // Add autoplay
    videoContainer.classList.add("playing");
}
