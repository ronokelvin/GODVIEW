<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🎄 GODVIEW Logout 🎅</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #001f3f, #400000);
      overflow: hidden;
      font-family: 'Segoe UI', sans-serif;
      color: white;
      text-align: center;
    }

    h1 {
      font-size: 2em;
      color: #fff;
      text-shadow: 0 0 20px #ff0000, 0 0 40px #00ffea, 0 0 60px #007BFF;
      animation: glow 2s infinite alternate;
    }

    @keyframes glow {
      from { text-shadow: 0 0 10px #ff0000; }
      to { text-shadow: 0 0 30px #00ffea, 0 0 60px #007BFF; }
    }

    p {
      font-size: 1.2em;
      margin-top: 10px;
      opacity: 0.8;
    }

    a {
      display: inline-block;
      margin-top: 30px;
      padding: 10px 20px;
      color: white;
      background-color: #007BFF;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.3s ease;
      z-index: 1;
    }

    a:hover {
      background-color: #0056b3;
    }

    .snowflake {
      position: fixed;
      top: -10px;
      color: white;
      font-size: 1em;
      user-select: none;
      pointer-events: none;
      animation: fall 10s linear infinite;
      z-index: 0;
    }

    @keyframes fall {
      0% { transform: translateY(0) rotate(0deg); opacity: 1; }
      100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
    }
  </style>
</head>
<body>

  <h1>🎅 You’ve Logged Out Successfully 🎄</h1>
  <p>Thank you for using GODVIEW HR System.<br>Wishing you a Merry Christmas and a Happy New Year! 🎁</p>
  <a href="index.php">Login Again</a>

  <script>
    // Christmas snowflakes
    const snow = () => {
      const snowflake = document.createElement('div');
      snowflake.classList.add('snowflake');
      snowflake.textContent = '❄';
      snowflake.style.left = Math.random() * window.innerWidth + 'px';
      snowflake.style.fontSize = Math.random() * 15 + 10 + 'px';
      snowflake.style.animationDuration = Math.random() * 5 + 5 + 's';
      document.body.appendChild(snowflake);
      setTimeout(() => snowflake.remove(), 10000);
    };
    setInterval(snow, 200);

    // Auto redirect to login after 5 seconds
    setTimeout(() => {
      window.location.href = "index.php";
    }, 5000);
  </script>

</body>
</html>
