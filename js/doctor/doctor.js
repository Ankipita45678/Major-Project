

    // Patients Survey Chart
    new Chart(document.getElementById('patientsSurveyChart'), {
        type: 'line',
        data: {
            labels: ["00:00", "01:00", "02:00", "03:00", "04:00", "05:00", "06:00"],
            datasets: [
                { label: "New Patients", data: [30, 40, 35, 50, 45, 80, 70], borderColor: "purple", fill: true },
                { label: "Old Patients", data: [10, 30, 40, 35, 50, 60, 55], borderColor: "green", fill: true }
            ]
        }
    });

    // Appointment Review Chart
    new Chart(document.getElementById('appointmentReviewChart'), {
        type: 'doughnut',
        data: { labels: ["Face To Face", "E-Consult", "Available"], datasets: [{ data: [90, 110, 49], backgroundColor: ["orange", "blue", "green"] }] }
    });




document.addEventListener("DOMContentLoaded", function () {
    // Patients Chart
    new Chart(document.getElementById('patientsChart'), {
        type: 'bar',
        data: {
            labels: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            datasets: [
                { label: "Male", data: [30, 35, 40, 45, 50, 55, 60], backgroundColor: "blue" },
                { label: "Female", data: [25, 30, 35, 40, 45, 50, 55], backgroundColor: "pink" }
            ]
        }
    });

    // To-Do List Functionality
    const todoList = document.getElementById('todoList');
    const addTaskBtn = document.getElementById('addTask');

    addTaskBtn.addEventListener('click', function () {
        let task = prompt("Enter new task:");
        if (task) {
            let li = document.createElement('li');
            li.innerHTML = `<input type="checkbox"> ${task}`;
            todoList.appendChild(li);
        }
    });
});


const ctx = document.getElementById('patientsChart').getContext('2d');

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
      datasets: [
        {
          label: 'Male',
          data: [45, 52, 54, 53, 60, 56],
          backgroundColor: '#736aca',
          borderRadius: 5,
          barThickness: 20
        },
        {
          label: 'Female',
          data: [72, 84, 98, 96, 86, 104],
          backgroundColor: '#bfbfbf',
          borderRadius: 5,
          barThickness: 20
        }
      ]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          max: 120,
          ticks: {
            stepSize: 20
          },
          grid: {
            color: '#eee'
          }
        },
        x: {
          grid: {
            display: false
          }
        }
      },
      plugins: {
        legend: {
          display: false
        }
      }
    }
  });