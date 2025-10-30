document.addEventListener('DOMContentLoaded', function() {
    const activeOutpassTableBody = document.getElementById('activeOutpassTableBody');

    function fetchActiveOutpasses() {
        fetch('api/get_passes.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    activeOutpassTableBody.innerHTML = '';
                    data.outpasses.forEach(pass => {
                        const row = document.createElement('tr');
                        const startTime = pass.start_time.substring(11, 16);
                        row.innerHTML = `
                            <td>${pass.student_name}</td>
                            <td>${pass.student_class}</td>
                            <td>${pass.reason}</td>
                            <td>${startTime} 起 (当天有效)</td>
                            <td>${pass.teacher_name}</td>
                            <td>
                                <button class="btn-release" data-id="${pass.id}">确认放行</button>
                            </td>
                        `;
                        activeOutpassTableBody.appendChild(row);
                    });
                } else {
                    console.error('Failed to fetch active outpasses:', data.message);
                }
            })
            .catch(error => console.error('Error fetching active outpasses:', error));
    }

    activeOutpassTableBody.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('btn-release')) {
            const passId = e.target.getAttribute('data-id');
            if (confirm('确定要放行这位学生吗？')) {
                releaseOutpass(passId);
            }
        }
    });

    function releaseOutpass(passId) {
        const formData = new FormData();
        formData.append('pass_id', passId);

        fetch('api/update_pass_status.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                fetchActiveOutpasses();
            } else {
                alert('操作失败: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error releasing outpass:', error);
            alert('操作时发生网络错误。');
        });
    }

    fetchActiveOutpasses();
    setInterval(fetchActiveOutpasses, 10000);
});
