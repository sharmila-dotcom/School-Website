document.addEventListener('DOMContentLoaded', function() {
    fetch('backend.php')
        .then(response => response.json())
        .then(data => {
            // ... (error handling) ...

            const dataContainer = document.getElementById('data-container');
            if (data.length === 0) {
                dataContainer.innerHTML = "<p>No data to display.</p>";
                return;
            }

            let html = '<h2>LATEST ANNOUNCEMENTS</h2>'; // Add title outside the loop.
            data.forEach(announcement => {
                html += '<div style="margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px;">'; // Add a div for each announcement.
                html += `<p><strong>Announcement:</strong> ${announcement.Announcement}</p>`;
                html += `<p><strong>Start Date:</strong> ${announcement.StartDate}</p>`;
                html += `<p><strong>End Date:</strong> ${announcement.EndDate}</p>`;
                html += '</div>';
            });
            dataContainer.innerHTML = html;
        })
        // ... (catch error) ...
});