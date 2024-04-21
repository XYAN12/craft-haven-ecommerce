

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            margin-bottom: 10px;
        }

        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }

        .link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Forgot Password</h1>
    <?= $this->Form->create(null, ['url' => ['action' => 'resetPassword']]) ?>
    <div class="form-group">
        <label for="email">Enter your email</label>
        <?= $this->Form->email('email', ['id' => 'email']) ?>
    </div>
    <div class="form-group">
        <label for="new_password">New Password</label>
        <?= $this->Form->password('new_password', ['id' => 'new_password']) ?>
        <div id="password-message" style="color: red; margin-top: 5px;"></div>
    </div>
    <div class="form-group">
        <label for="confirm_password">Confirm Password</label>
        <?= $this->Form->password('confirm_password', ['id' => 'confirm_password']) ?>
    </div>
    <?= $this->Form->button('Reset Password', ['id' => 'reset-btn']) ?>
    <?= $this->Form->end() ?>
    <a href="login" class="link">Back to Login</a>
</div>

<script>
    const newPasswordInput = document.getElementById('new_password');
    const passwordMessage = document.getElementById('password-message');
    const resetButton = document.getElementById('reset-btn');

    newPasswordInput.addEventListener('input', () => {
        const newPassword = newPasswordInput.value;
        if (newPassword.length < 6) {
            passwordMessage.textContent = 'Password must be at least 6 characters long.';
            resetButton.disabled = true;
        } else if (!/[A-Z]/.test(newPassword)) {
            passwordMessage.textContent = 'Password must contain at least one uppercase letter.';
            resetButton.disabled = true;
        } else {
            passwordMessage.textContent = '';
            resetButton.disabled = false;
        }
    });
</script>
</body>
</html>
