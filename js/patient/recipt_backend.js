document.addEventListener("DOMContentLoaded", () => {
    fetch("../../backend/Patient/recipt_backend.php")
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById("receipt-container");
            if (!data.length) {
                container.innerHTML = "<p>No receipts available.</p>";
                return;
            }
            data.forEach(r => {
                const card = document.createElement("div");
                card.className = "receipt-card";
                card.innerHTML = `
                    <p><strong>Date:</strong> ${r.appointment_date}</p>
                    <p><strong>Amount:</strong> ₹${r.amount_paid}</p>
                    <p><strong>Appointment ID:</strong> ${r.appointment_id}</p>
                    <button class="download-btn" data-id="${r.appointment_id}">Download PDF</button>
                `;
                container.appendChild(card);
            });

            document.querySelectorAll(".download-btn").forEach(btn => {
                btn.addEventListener("click", () => {
                    const id = btn.getAttribute("data-id");
                    const form = new FormData();
                    form.append("appointment_id", id);

                    fetch("../../backend/Patient/recipt_backend.php", {
                        method: "POST",
                        body: form
                    }).then(res => res.blob())
                      .then(blob => {
                          const url = window.URL.createObjectURL(blob);
                          const a = document.createElement("a");
                          a.href = url;
                          a.download = `Receipt_${id}.pdf`;
                          a.click();
                      });
                });
            });
        });
});
