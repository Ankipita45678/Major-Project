document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('appointments-report-form');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const startDate = document.getElementById('start-date').value;
        const endDate = document.getElementById('end-date').value;

        const formData = new FormData();
        formData.append('start', startDate);
        formData.append('end', endDate);

        try {
            const response = await fetch('/major-project/backend/Admin/appointments_report_backend.php', {
                    
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }

            const blob = await response.blob();
            const blobUrl = window.URL.createObjectURL(blob);

            const link = document.createElement('a');
            link.href = blobUrl;
            link.download = 'appointments_report.pdf';
            document.body.appendChild(link);
            link.click();

            // Cleanup
            window.URL.revokeObjectURL(blobUrl);
            link.remove();

        } catch (error) {
            console.error('Error downloading report:', error);
            alert('Failed to generate report. Please try again.');
        }
    });
});
