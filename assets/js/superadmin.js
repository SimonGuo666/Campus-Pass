document.addEventListener('DOMContentLoaded', () => {
    const superadminForm = document.getElementById('superadminForm');
    const superadminPasswordInput = document.getElementById('superadminPassword');
    const roleSelect = document.getElementById('role');
    const messageDisplay = document.getElementById('message');
    const verificationCodeDisplay = document.getElementById('verificationCodeDisplay');

    superadminForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        messageDisplay.textContent = '';
        verificationCodeDisplay.textContent = '';

        const password = superadminPasswordInput.value;
        const role = roleSelect.value;

        try {
            const response = await fetch('api/generate_code.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ superadminPassword: password, role: role })
            });

            const data = await response.json();

            if (data.success) {
                verificationCodeDisplay.textContent = `生成的验证码: ${data.code}`;
                messageDisplay.textContent = '验证码生成成功！';
                messageDisplay.style.color = 'green';
            } else {
                messageDisplay.textContent = data.message || '生成验证码失败。';
                messageDisplay.style.color = 'red';
            }
        } catch (error) {
            console.error('Error:', error);
            messageDisplay.textContent = '请求失败，请稍后再试。';
            messageDisplay.style.color = 'red';
        }
    });
});
