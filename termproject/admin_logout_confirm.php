<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Logged Out</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

body {
    margin: 0;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: url("images/admin_bg.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    justify-content: center;
    align-items: center;
}

.box {
    background: rgba(0,0,0,0.55);
    padding: 28px;
    width: 330px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 0 22px rgba(0,0,0,0.6);
    backdrop-filter: blur(4px);
}

h2 {
    margin-bottom: 12px;
    font-size: 24px;
    color: white;
}

p {
    font-size: 14px;
    opacity: 0.9;
    margin-bottom: 20px;
    color: white;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    color: white;
    background: linear-gradient(90deg, #007bff, #00d4ff);
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.03);
    box-shadow: 0 0 12px rgba(0,200,255,0.8);
}
</style>

</head>
<body>

<div class="box">
    <h2>Admin Logged Out</h2>
    <p>You have successfully logged out of the admin dashboard.</p>
    <form action="admin_login.php">
        <button type="submit">Return to Admin Login</button>
    </form>
</div>

</body>
</html>