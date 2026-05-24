    // Simulated backend fetch
    async function fetchPrescriptions() {
        const samplePatients = [
            {
                patient: { id: 'P123457', name: 'Anita Sharma' },
                prescriptions: [
                    { id: 'presc003', date: '2025-03-25', doctor: 'Dr. Sameer Desai', fileUrl: 'prescriptions/presc003.pdf' },
                    { id: 'presc004', date: '2025-02-10', doctor: 'Dr. Kavita Rao', fileUrl: 'prescriptions/presc004.pdf' }
                ]
            },
            {
                patient: { id: 'P123458', name: 'Vikram Joshi' },
                prescriptions: [
                    { id: 'presc005', date: '2025-04-02', doctor: 'Dr. Nikhil Jain', fileUrl: 'prescriptions/presc005.pdf' }
                ]
            },
            {
                patient: { id: 'P123459', name: 'Meena Iyer' },
                prescriptions: [
                    { id: 'presc006', date: '2025-03-15', doctor: 'Dr. Sneha Kulkarni', fileUrl: 'prescriptions/presc006.pdf' },
                    { id: 'presc007', date: '2025-01-22', doctor: 'Dr. Ramesh Patel', fileUrl: 'prescriptions/presc007.pdf' }
                ]
            },
            {
                patient: { id: 'P123460', name: 'Aman Khan' },
                prescriptions: [
                    { id: 'presc008', date: '2025-04-03', doctor: 'Dr. Farah Siddiqui', fileUrl: 'prescriptions/presc008.pdf' }
                ]
            },
            {
                patient: { id: 'P123461', name: 'Sonal Gupta' },
                prescriptions: [
                    { id: 'presc009', date: '2025-03-18', doctor: 'Dr. Neeraj Bhatia', fileUrl: 'prescriptions/presc009.pdf' },
                    { id: 'presc010', date: '2025-02-05', doctor: 'Dr. Meera Das', fileUrl: 'prescriptions/presc010.pdf' }
                ]
            },
            {
                patient: { id: 'P123462', name: 'Karan Thakur' },
                prescriptions: [
                    { id: 'presc011', date: '2025-03-30', doctor: 'Dr. Pooja Malhotra', fileUrl: 'prescriptions/presc011.pdf' }
                ]
            }
        ];

        const table = document.getElementById('prescriptionTable');
        table.innerHTML = ''; // Clear previous data

        let counter = 1;

        samplePatients.forEach((patientData) => {
            // Insert patient row as a heading row
            const patientRow = document.createElement('tr');
            patientRow.innerHTML = `
                <td colspan="5" style="background: #f0f0f0; font-weight: bold;">
                    👤 ${patientData.patient.name} (ID: ${patientData.patient.id})
                </td>
            `;
            table.appendChild(patientRow);

            patientData.prescriptions.forEach((prescription) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${counter++}</td>
                    // <td>${prescription.date}</td>
                    <td><a href="${prescription.fileUrl}" target="_blank" class="btn btn-view"><i class="fa fa-eye"></i> View</a></td>
                    <td><a href="${prescription.fileUrl}" download class="btn btn-download"><i class="fa fa-download"></i> Download</a></td>
                `;
                table.appendChild(row);
            });
        });

        // Optional: Show first patient in the patient info box
        document.getElementById('patientName').innerText = samplePatients[0].patient.name;
        document.getElementById('patientId').innerText = samplePatients[0].patient.id;
    }

    // Call on page load
    window.onload = fetchPrescriptions;