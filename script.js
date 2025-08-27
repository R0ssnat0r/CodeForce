const container = document.getElementById('container');
const registerBtn = document.getElementById('register');
const loginBtn = document.getElementById('login');

// Toggle between forms
registerBtn.addEventListener('click', () => {
    container.classList.add("active");
});

loginBtn.addEventListener('click', () => {
    container.classList.remove("active");
});

// Handle login form submission
document.querySelector('.sign-in form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    
    try {
        const response = await fetch('login.php', {
            method: 'POST',
            body: formData
        });
        
        if (response.redirected) {
            window.location.href = response.url;
        } else {
            const result = await response.text();
            alert(result);
        }
    } catch (error) {
        alert('Login failed: ' + error.message);
    }
});

// Handle registration form submission
document.querySelector('.sign-up form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    
    try {
        const response = await fetch('register.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.text();
        alert(result);
        if (response.ok) {
            container.classList.remove("active");
        }
    } catch (error) {
        alert('Registration failed: ' + error.message);
    }
});