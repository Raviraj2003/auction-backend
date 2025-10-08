<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hacker Welcome</title>
  <style>
    body {
      background: black;
      color: #00ff00;
      font-family: "Courier New", monospace;
      overflow: hidden;
      margin: 0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    #terminal {
      width: 80%;
      max-width: 800px;
      font-size: 18px;
      line-height: 1.5;
      white-space: pre-wrap;
    }
    .cursor {
      display: inline-block;
      width: 10px;
      background: #00ff00;
      animation: blink 0.8s infinite;
    }
    @keyframes blink {
      50% { background: transparent; }
    }
  </style>
</head>
<body>
  <div id="terminal"></div>

  <script>
    const hackerName = "R4V1";
    const lines = [
      "👾 Initializing System...",
      "🔍 Bypassing Firewalls...",
      "⚡ Accessing CodeIgniter Framework...",
      "✅ Access Granted!",
      "",
      "Welcome Commander, " + hackerName,
      "You are now inside the Matrix..."
    ];

    let terminal = document.getElementById("terminal");
    let lineIndex = 0;
    let charIndex = 0;

    function typeLine() {
      if (lineIndex < lines.length) {
        if (charIndex < lines[lineIndex].length) {
          terminal.innerHTML += lines[lineIndex].charAt(charIndex);
          charIndex++;
          setTimeout(typeLine, 50);
        } else {
          terminal.innerHTML += "\n";
          charIndex = 0;
          lineIndex++;
          setTimeout(typeLine, 500);
        }
      } else {
        terminal.innerHTML += "\n> System Ready <span class='cursor'></span>";
      }
    }

    typeLine();
  </script>
</body>
</html>
