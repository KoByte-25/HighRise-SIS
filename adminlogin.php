<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style> 
body
    {
      font-family: Myanmar3;
    }
        
    /* General Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #6e8efb, #b0c0d0, #a777e3);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

h2 {
    margin-bottom: 20px;
    color: #fff;
    font-size: 28px;
}

.login-container {
    background-color: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    width: 400px;
    text-align: center;
}

.login-form {
    display: flex;
    flex-direction: column;
}

/* Input Group Styles */
.input-group {
    position: relative;
    margin-bottom: 25px;
    text-align: left;
}

.input-group input {
    width: 100%;
    padding: 10px 10px 10px 30px;
    font-size: 16px;
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-radius: 4px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    outline: none;
    transition: 0.3s;
}

.input-group input:focus {
    border-color: #fff;
    background: rgba(255, 255, 255, 0.3);
}

.input-group label {
    position: absolute;
    top: 50%;
    left: 30px;
    transform: translateY(-50%);
    color: rgba(255, 255, 255, 0.6);
    font-size: 16px;
    transition: 0.3s;
    pointer-events: none;
}

.input-group input:focus ~ label,
.input-group input:not(:placeholder-shown) ~ label {
    top: -5px;
    left: 20px;
    font-size: 12px;
    color: #fff;
}

/* Button Group */
.button-group {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

/* Button Styles */
.login-btn, .reset-btn {
    padding: 12px;
    background-color: #6e8efb;
    color: white;
    border: none;
    border-radius: 30px;
    font-size: 18px;
    cursor: pointer;
    width: 48%;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.login-btn:hover, .reset-btn:hover {
    background-color: #a777e3;
    transform: translateY(-2px);
}

.login-btn:active, .reset-btn:active {
    transform: translateY(0);
}

/* Reset Button Specific Styles */
.reset-btn {
    background-color: #ff6b6b;
}

.reset-btn:hover {
    background-color: #e55353;
}

/* Responsive Design */
@media (max-width: 768px) {
    .login-container {
        width: 90%;
        padding: 30px;
    }

    .button-group {
        flex-direction: column;
    }

    .login-btn, .reset-btn {
        width: 100%;
        margin-bottom: 10px;
    }
}

    </style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>
    <form action="./php/adminlogingin.php" method="post" class="login-form">
        <div class="input-group">
            <input type="text" id="username" name="username">
            <label for="username">Username</label>
        </div>
        <div class="input-group">
            <input type="password" id="password" name="password">
            <label for="password">Password</label>
        </div>        
        <p style="color: red;"><?php echo isset($_GET["message"])?$_GET["message"]:"";?></p>
        <div class="button-group">
            <button type="submit" name="back" class="reset-btn">Back</button>            
            <button type="submit" name="login" class="login-btn">Login</button>
        </div>
    </form>
</div>

</body>
</html>
