<?php
include("../includes/header.php");
include("../includes/sidebar_admin.php");
?>

<div class="content">

<div class="card">
<h2>Full System Backup</h2>

<button onclick="startBackup()" class="btn">Start Backup</button>

<br><br>

<div class="progress-bar">
    <div class="progress-fill" id="progressFill">0%</div>
</div>

<p id="statusText">Click Start Backup to begin</p>

</div>

</div>

<style>
.progress-bar{
    width:100%;
    background:#eee;
    border-radius:20px;
    overflow:hidden;
}

.progress-fill{
    width:0%;
    height:25px;
    background:#28a745;
    color:white;
    text-align:center;
    line-height:25px;
    font-weight:bold;
}
</style>

<script>

function startBackup()
{
    let progress = 0;

    let bar = document.getElementById("progressFill");
    let status = document.getElementById("statusText");

    status.innerHTML = "Initializing backup...";

    let fakeProgress = setInterval(() =>
    {
        if(progress < 90)
        {
            progress += 10;
            bar.style.width = progress+"%";
            bar.innerHTML = progress+"%";
        }
    }, 400);

    fetch("backup_run.php")
    .then(response => response.blob())
    .then(blob =>
    {
        clearInterval(fakeProgress);

        bar.style.width = "100%";
        bar.innerHTML = "100%";

        status.innerHTML = "Backup completed. Download starting...";

        let url = window.URL.createObjectURL(blob);

        let a = document.createElement("a");
        a.href = url;
        a.download = "TMS_Backup.zip";
        document.body.appendChild(a);
        a.click();
        a.remove();
    });
}

</script>

<?php include("../includes/footer.php"); ?>