document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const verificationCode = document.getElementById('verificationCode').value;
            formData.append('verificationCode', verificationCode);
            const message = document.getElementById('message');

            fetch('api/register_user.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                message.textContent = data.message;
                if (data.success) {
                    message.style.color = 'green';
                    registerForm.reset();
                } else {
                    message.style.color = 'red';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                message.textContent = '发生网络错误，请稍后再试。';
                message.style.color = 'red';
            });
        });
    }
});
