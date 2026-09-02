document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const emergency_contact = document.getElementById('emergency_contact').value.trim();
    const nid = document.getElementById('nid').value.trim();
    const occupation = document.getElementById('occupation').value.trim();
    const messageDiv = document.getElementById('message');
    
    if (!username || !password || !phone || !emergency_contact || !nid || !occupation) {
        messageDiv.style.color = 'red';
        messageDiv.innerText = 'Please fill all fields';
        return;
    }
    
    if (password.length < 4) {
        messageDiv.style.color = 'red';
        messageDiv.innerText = 'Password must be at least 4 characters';
        return;
    }
    
    // Send registration request to register_action.php
    fetch('../../Controller/register_action.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            username: username,
            password: password,
            phone: phone,
            emergency_contact: emergency_contact,
            nid: nid,
            occupation: occupation
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            messageDiv.style.color = 'green';
            messageDiv.innerText = data.message + ' Redirecting to login...';
            
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 2000);
        } else {
            messageDiv.style.color = 'red';
            messageDiv.innerText = data.message || 'Registration failed';
        }
    })
    .catch(err => {
        console.error('Error:', err);
        messageDiv.style.color = 'red';
        messageDiv.innerText = 'An error occurred. Please try again.';
    });
});
