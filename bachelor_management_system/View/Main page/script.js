document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const messageDiv = document.getElementById('message');
    
    if (!username || !password) {
        messageDiv.style.color = 'red';
        messageDiv.innerText = 'Please enter username and password';
        return;
    }
    
    // Send login request to login.php
    fetch('login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            username: username,
            password: password
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            messageDiv.style.color = 'green';
            messageDiv.innerText = 'Login successful! Redirecting...';
            
            // Redirect to appropriate dashboard
            setTimeout(() => {
                window.location.href = data.redirectUrl;
            }, 500);
        } else {
            messageDiv.style.color = 'red';
            messageDiv.innerText = data.message || 'Login failed';
        }
    })
    .catch(err => {
        console.error('Error:', err);
        messageDiv.style.color = 'red';
        messageDiv.innerText = 'An error occurred. Please try again.';
    });
});
