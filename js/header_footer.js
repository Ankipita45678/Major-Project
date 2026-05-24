document.getElementById('toggleMenu').addEventListener('click', function() {
    var sidebar = document.querySelector('.sidebar');
    var content = document.querySelector('.content');
    var header = document.querySelector('header');

    sidebar.classList.toggle('collapsed'); // Toggle sidebar

    // Adjust content dynamically based on sidebar state
    if (sidebar.classList.contains('collapsed')) {
        content.style.marginLeft = "1%";
        content.style.width = "calc(100% - 1%)";
        header.style.marginLeft = "1%";
    } else {
        content.style.marginLeft = "7%";
        content.style.width = "calc(100% - 7%)";
        header.style.marginLeft = "8%";
    }
});

// Add the 'collapsed' class to the sidebar when the page loads
window.addEventListener('load', function() {
    var sidebar = document.querySelector('.sidebar');
    sidebar.classList.add('collapsed'); // Ensure the sidebar is collapsed by default
});


