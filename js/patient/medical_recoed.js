// Example functionality to show an alert when clicking doctor names
document.querySelectorAll('.timeline-content a').forEach(link => {
    link.addEventListener('click', function(event) {
        event.preventDefault();
        alert("Doctor's profile page will open.");
    });
});
