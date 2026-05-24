document.querySelectorAll('.role-buttons button').forEach(button => {
    button.addEventListener('click', function() {
        document.querySelectorAll('.role-buttons button').forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
    });
});

function toggleSearch() {
    document.querySelector('.search-bar').classList.toggle('active');
}
