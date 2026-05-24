// document.getElementById('toggleMenu').addEventListener('click', function() {
//     var sidebar = document.querySelector('.sidebar');
//     var content = document.querySelector('.content');
//     var header = document.querySelector('header');

//     sidebar.classList.toggle('collapsed'); // Toggle sidebar

//     // Adjust content dynamically based on sidebar state
//     if (sidebar.classList.contains('collapsed')) {
//         content.style.marginLeft = "1%";
//         content.style.width = "calc(100% - 1%)";
//         header.style.marginLeft = "1%";
//     } else {
//         content.style.marginLeft = "7%";
//         content.style.width = "calc(100% - 7%)";
//         header.style.marginLeft = "8%";
//     }
// });

// // Add the 'collapsed' class to the sidebar when the page loads
// window.addEventListener('load', function() {
//     var sidebar = document.querySelector('.sidebar');
//     sidebar.classList.add('collapsed'); // Ensure the sidebar is collapsed by default
// });


document.getElementById("uploadPhoto").addEventListener("change", function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById("profileImage").src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});



const restingHeartRateCtx = document.getElementById('restingHeartRateChart').getContext('2d');
const performanceHeartRateCtx = document.getElementById('performanceHeartRateChart').getContext('2d');

new Chart(restingHeartRateCtx, {
    type: 'line',
    data: {
        labels: ['Tue', 'Wed', 'Thu', 'Fri'],
        datasets: [{
            label: 'Resting Heart Rate',
            data: [72, 69, 75, 80],
            borderColor: 'orange',
            backgroundColor: 'rgba(255, 165, 0, 0.2)',
            fill: false,
            pointRadius: 6,
            pointHoverRadius: 8,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            tooltip: { enabled: true }
        },
        scales: {
            y: {
                min: 65,
                max: 90,
                grid: { display: false }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});

new Chart(performanceHeartRateCtx, {
    type: 'line',
    data: {
        labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
        datasets: [{
            label: 'Performance Heart Rate',
            data: [113, 120, 130, 120, 125, 119, 126],
            borderColor: 'black',
            backgroundColor: 'rgba(27, 3, 3, 0.29)',
            fill: false,
            pointRadius: 6,
            pointHoverRadius: 8,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            tooltip: { enabled: true }
        },
        scales: {
            y: {
                min: 110,
                max: 135,
                grid: { display: false }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});


fetch("../../backend/Patient/get_patient_info.php")
    .then(response => {
        if (!response.ok) {
            throw new Error("Network response was not ok");
        }
        return response.json();
    })
    .then(data => {
        if (data.first_name && data.last_name) {
            const fullName = data.first_name + ' ' + data.last_name;

            const userNameElem = document.getElementById("userName");
            const welcomeNameElem = document.getElementById("welcomeName");
            const profileImageElem = document.getElementById("profileImage");

            if (userNameElem) {
                userNameElem.innerHTML = `${fullName}<br><span>PATIENT</span>`;
            }

            if (welcomeNameElem) {
                welcomeNameElem.innerText = data.first_name + '!';
            }

            if (profileImageElem) {
                profileImageElem.src = data.profile_photo 
                    ? "../../uploads/" + data.profile_photo 
                    : "default-profile.png";
            }
        } else {
            console.error("User data missing in response");
        }
    })
    .catch(error => {
        console.error("Error fetching patient info:", error);
    });

    function confirmLogout() {
        if (confirm("Are you sure you want to log out?")) {
            window.location.href = "../../backend/logout.php";
        }
    }