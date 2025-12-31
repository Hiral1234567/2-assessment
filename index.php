<!DOCTYPE html>
<html>
<head>
    <title>Offline Time Tracker</title>
    <style>
        body { font-family: Arial; background:#f4f4f4; }
        .box { width:400px; margin:40px auto; background:#fff; padding:20px; }
        button { padding:8px 15px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Project Time Tracker</h2>

    <input type="text" id="task" placeholder="Task Name" required><br><br>

    <h3 id="timer">00:00:00</h3>

    <button onclick="startTimer()">Start</button>
    <button onclick="stopTimer()">Stop</button>

    <hr>
    <button onclick="loadSummary()">View Total Hours</button>
    <div id="summary"></div>
</div>

<script>
let seconds = 0;
let timer = null;

function startTimer() {
    if (timer) return;
    timer = setInterval(() => {
        seconds++;
        document.getElementById("timer").innerText = new Date(seconds * 1000)
            .toISOString().substr(11, 8);
    }, 1000);
}

function stopTimer() {
    clearInterval(timer);
    timer = null;

    let task = document.getElementById("task").value;
    if (!task) {
        alert("Enter task name");
        return;
    }

    // AJAX save
    fetch("save.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ task: task, duration: seconds })
    });

    seconds = 0;
    document.getElementById("timer").innerText = "00:00:00";
}

function loadSummary() {
    fetch("summary.php")
        .then(res => res.text())
        .then(data => document.getElementById("summary").innerHTML = data);
}
</script>

</body>
</html>
