<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Logged Out</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

body {
    margin: 0;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top, #18283a, #05060a 55%, #020308);
    color: white;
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
}

p {
    font-size: 14px;
    opacity: 0.9;
    margin-bottom: 20px;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 6px;
    background: linear-gradient(90deg, #007bff, #00d4ff);
    color: white;
    font-size: 16px;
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
    <h2>You Have Been Logged Out</h2>
    <p>Thank you for using our Car Rental System.</p>
    <form action="login.php">
        <button type="submit">Return to Login</button>
    </form>
</div>

</body>
</html>