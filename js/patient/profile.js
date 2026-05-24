document.getElementById('profileForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    const status = document.getElementById("statusMessage");
    status.textContent = "Updating...";

    fetch('../../backend/Patient/update_profile.php', {
        method: 'POST',
        body: formData
    }).then(res => res.json())
      .then(data => {
        status.textContent = data.message;
        status.style.color = data.success ? "green" : "red";
      }).catch(err => {
        status.textContent = "Something went wrong.";
        status.style.color = "red";
    });
});

// Image preview
document.getElementById('profileImageInput').addEventListener('change', function () {
    const reader = new FileReader();
    reader.onload = function (e) {
        document.getElementById('previewImage').src = e.target.result;
    };
    reader.readAsDataURL(this.files[0]);
});



function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Copied: ' + text);
    }).catch(err => {
        alert('Failed to copy');
    });
}

