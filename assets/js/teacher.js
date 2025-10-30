document.addEventListener('DOMContentLoaded', function() {
    const createOutpassForm = document.getElementById('createOutpassForm');
    const outpassTableBody = document.getElementById('outpassTableBody');
    const successMessage = document.getElementById('create-success-message');
    const fillNowBtn = document.getElementById('fill-now-btn');
    const startTimeInput = document.getElementById('start_time');

    function fetchOutpasses() {
        fetch('api/get_passes.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    outpassTableBody.innerHTML = '';
                    data.outpasses.forEach(pass => {
                        const row = document.createElement('tr');
                        const startTime = pass.start_time.substring(11, 16);
                        row.innerHTML = `
                            <td>${pass.student_name}</td>
                            <td>${pass.student_class}</td>
                            <td>${pass.reason}</td>
                            <td>${startTime} 起 (当天有效)</td>
                            <td>${translateStatus(pass.status)}</td>
                            <td>
                                ${pass.status === 'approved' ? `<button class="revoke-btn" data-id="${pass.id}">撤回</button>` : ''}
                            </td>
                        `;
                        outpassTableBody.appendChild(row);
                    });
                    document.querySelectorAll('.revoke-btn').forEach(button => {
                        button.addEventListener('click', function() {
                            const passId = this.dataset.id;
                            if (confirm('确定要撤回此出门条吗？')) {
                                revokeOutpass(passId);
                            }
                        });
                    });
                } else {
                    console.error('Failed to fetch outpasses:', data.message);
                }
            })
            .catch(error => console.error('Error fetching outpasses:', error));
    }

    function revokeOutpass(passId) {
        fetch('api/revoke_pass.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ pass_id: passId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                fetchOutpasses();
            } else {
                alert('撤回失败: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error revoking outpass:', error);
            alert('撤回出门条时发生网络错误。');
        });
    }

    function translateStatus(status) {
        switch (status) {
            case 'approved': return '已批准';
            case 'released': return '已放行';
            case 'expired': return '已过期';
            case 'rejected': return '已拒绝';
            case 'revoked': return '已撤回';
            default: return '未知';
        }
    }

    if (createOutpassForm) {
        createOutpassForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('api/create_pass.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    successMessage.textContent = '出门条创建成功！';
                    createOutpassForm.reset();
                    fetchOutpasses();
                    setTimeout(() => successMessage.textContent = '', 3000);
                } else {
                    alert('创建失败: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error creating outpass:', error);
                alert('创建出门条时发生网络错误。');
            });
        });
    }

    if (fillNowBtn) {
        fillNowBtn.addEventListener('click', function() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            startTimeInput.value = `${hours}:${minutes}`;
        });
    }

    fetchOutpasses();
    setInterval(fetchOutpasses, 15000);
});
