<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscription</title>
</head>
<body style="font-family: 'Arial', sans-serif; background-color: #f7f9fc; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px;">
    <div class="container" style="width: 100%; max-width: 500px; padding: 40px; background: #ffffff; border-radius: 8px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
        <h1 style="color: #5f6368; text-align: center; margin-top: 0; margin-bottom: 20px; font-size: 2em; font-weight: 600; letter-spacing: 1px;">Subscribe to Our Newsletter</h1>
        
        <div id="success-message" class="success" style="background-color: #eaf7e5; color: #4caf50; padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-weight: 600; border: 1px solid #4caf50; display: none;">
            Yay! You're subscribed. We’re excited to have you!
        </div>
        
        <form id="subscription-form" style="display: flex; flex-direction: column;">
            <div class="form-group" style="margin-bottom: 18px;">
                <label for="name" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Your Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" style="width: 100%; padding: 14px; background-color: #f0f4f8; border: 1px solid #ddd; border-radius: 4px; font-size: 16px; color: #333; transition: border-color 0.3s; margin-bottom: 8px;">
                <div id="name-error" class="error" style="color: #f44336; font-size: 13px; display: block;"></div>
            </div>
            
            <div class="form-group" style="margin-bottom: 18px;">
                <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Your Email:</label>
                <input type="email" id="email" name="email" placeholder="example@example.com" style="width: 100%; padding: 14px; background-color: #f0f4f8; border: 1px solid #ddd; border-radius: 4px; font-size: 16px; color: #333; transition: border-color 0.3s; margin-bottom: 8px;">
                <div id="email-error" class="error" style="color: #f44336; font-size: 13px; display: block;"></div>
            </div>
            
            <button type="submit" style="background-color: #007bff; color: white; padding: 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; width: 100%; transition: background-color 0.3s, transform 0.1s; margin-top: 12px; text-transform: uppercase;">
                Subscribe Now
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('subscription-form');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const nameError = document.getElementById('name-error');
            const emailError = document.getElementById('email-error');
            const successMessage = document.getElementById('success-message');

            // Real-time validation
            nameInput.addEventListener('input', validateName);
            emailInput.addEventListener('input', validateEmail);

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const isNameValid = validateName();
                const isEmailValid = validateEmail();

                if (isNameValid && isEmailValid) {
                    successMessage.style.display = 'block';
                    
                    // Clear fields
                    nameInput.value = '';
                    emailInput.value = '';
                    nameError.textContent = '';
                    emailError.textContent = '';

                    setTimeout(function() {
                        successMessage.style.display = 'none';
                    }, 5000);
                }
            });

            function validateName() {
                const name = nameInput.value.trim();

                if (name === '') {
                    nameError.textContent = 'Please enter your name.';
                    return false;
                } else if (name.length < 3) {
                    nameError.textContent = 'Name must be at least 3 characters.';
                    return false;
                } else {
                    nameError.textContent = '';
                    return true;
                }
            }

            function validateEmail() {
                const email = emailInput.value.trim();
                const emailPattern = /^[^\s@]+@(gmail\.com|yahoo\.com)$/i;

                if (email === '') {
                    emailError.textContent = 'Please enter your email address.';
                    return false;
                } else if (!emailPattern.test(email)) {
                    emailError.textContent = 'Please enter a valid email address.';
                    return false;
                } else {
                    emailError.textContent = '';
                    return true;
                }
            }
        });
    </script>
</body>
</html>
