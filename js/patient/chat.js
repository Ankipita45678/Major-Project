window.onload = function () {
    // Doctors Data
    const doctors = [
        { name: "Dr. William Smith", img: "https://static.vecteezy.com/system/resources/thumbnails/026/375/249/small/ai-generative-portrait-of-confident-male-doctor-in-white-coat-and-stethoscope-standing-with-arms-crossed-and-looking-at-camera-photo.jpg", status: "online" },
        { name: "Dr. Martha Williams", img: "https://static.vecteezy.com/system/resources/thumbnails/028/287/555/small/an-indian-young-female-doctor-isolated-on-green-ai-generated-photo.jpg", status: "offline" },
        { name: "Dr. Joseph Clark", img: "https://t4.ftcdn.net/jpg/02/20/30/45/360_F_220304581_3BRbk3UhoYrcVlt72fdBcVRHBtHAKuvD.jpg", status: "online" },
        { name: "Dr. Nancy Taylor", img: "https://t3.ftcdn.net/jpg/02/95/51/80/360_F_295518052_aO5d9CqRhPnjlNDTRDjKLZHNftqfsxzI.jpg", status: "online" },
        { name: "Dr. Margaret Wilson", img: "https://thumbs.dreamstime.com/b/indian-doctor-woman-23073235.jpg", status: "offline" }
    ];

    let currentDoctor = null;

    // Get the doctors list container
    const doctorList = document.getElementById("doctor-list");

    if (!doctorList) {
        console.error("Doctor list element not found!");
        return;
    }

    // Load Doctors List
    function loadDoctors() {
        doctorList.innerHTML = ""; // Clear existing list
        doctors.forEach((doctor, index) => {
            const li = document.createElement("li");
            li.classList.add("doctor");
            li.innerHTML = `
                <img src="${doctor.img}" onerror="this.src='default.jpg';" alt="Doctor">
                <div>
                    <p>${doctor.name}</p>
                    <span class="status ${doctor.status}">${doctor.status}</span>
                </div>
            `;
            li.onclick = () => selectDoctor(index);
            doctorList.appendChild(li);
        });
    }

    // Select Doctor
    function selectDoctor(index) {
        currentDoctor = doctors[index];
        document.getElementById("doctor-img").src = currentDoctor.img;
        document.getElementById("doctor-name").textContent = currentDoctor.name;
        document.getElementById("doctor-status").textContent = currentDoctor.status;
        document.getElementById("doctor-status").className = `status ${currentDoctor.status}`;
        document.getElementById("chat-messages").innerHTML = ""; // Clear chat on selection
    }

    // Send Message
    document.getElementById("send-btn").addEventListener("click", sendMessage);
    document.getElementById("message-input").addEventListener("keypress", (event) => {
        if (event.key === "Enter") sendMessage();
    });

    function sendMessage() {
        if (!currentDoctor) {
            alert("Please select a doctor first!");
            return;
        }
        const message = document.getElementById("message-input").value.trim();
        if (message === "") return;

        const chatBox = document.getElementById("chat-messages");
        const div = document.createElement("div");
        div.classList.add("message", "sent");
        div.textContent = message;
        chatBox.appendChild(div);

        document.getElementById("message-input").value = "";
    }

    // Initialize
    loadDoctors();
};
