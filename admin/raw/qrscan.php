<?php
require "admin/db.php";

/* Fetch events */
$events = $conn->query("SELECT * FROM events");

/* Fetch programs */
$programs = [];
$res = $conn->query("SELECT * FROM programs");

while($row = $res->fetch_assoc()){
    $programs[$row['event_id']][] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Event Participation</title>

<script src="https://unpkg.com/@zxing/library@latest"></script>

<style>

body{
font-family:Arial;
margin:40px;
}

.event{
border:1px solid #ccc;
padding:15px;
margin-bottom:20px;
}

/* Scanner container */

#scanner{
width:300px;
margin-top:20px;
position:relative;
}

/* Video camera */

#video{
width:100%;
border:1px solid #ccc;
}

/* Barcode scanning area */

#scan-area{
position:absolute;
top:50%;
left:50%;
transform:translate(-50%,-50%);
width:200px;
height:50px;
border:3px solid red;
}

/* Popup */

#popup{
display:none;
position:fixed;
top:20%;
left:35%;
background:white;
border:1px solid #ccc;
padding:20px;
box-shadow:0 0 10px gray;
}

</style>

</head>

<body>

<h1>Available Events</h1>

<?php while($event = $events->fetch_assoc()){ ?>

<div class="event">

<h2><?= htmlspecialchars($event['title']) ?></h2>

<p><?= htmlspecialchars($event['organizer']) ?></p>

<p><?= htmlspecialchars($event['description']) ?></p>

<button onclick="startScanner(<?= $event['id'] ?>)">Participate</button>

</div>

<?php } ?>

<div id="scanner">

<video id="video"></video>
<div id="scan-area"></div>

</div>

<div id="popup">

<h3>Select Program</h3>

<form action="submit.php" method="POST">

<input type="hidden" id="event_id" name="event_id">

Name<br>
<input type="text" id="name" name="name"><br>

Enrollment<br>
<input type="text" id="enrollment" name="enrollment"><br>

Course<br>
<input type="text" id="course" name="course"><br>

Mobile<br>
<input type="text" id="mobile" name="mobile"><br><br>

Programs<br>

<div id="program_list"></div>

<br>

<button type="submit">Submit</button>

</form>

</div>


<script>

let programs = <?php echo json_encode($programs); ?>;

const codeReader = new ZXing.BrowserMultiFormatReader();

function startScanner(event_id){

document.getElementById("event_id").value = event_id;

let list = "";

if(programs[event_id]){

programs[event_id].forEach(function(p){

list += `<input type="checkbox" name="programs[]" value="${p.id}"> ${p.program_name}<br>`;

});

}

document.getElementById("program_list").innerHTML = list;

const videoElement = document.getElementById("video");

codeReader.decodeFromVideoDevice(null, videoElement, (result, err) => {

if(result){

processScan(result.text);

}

});

}

function processScan(decodedText){

let data = decodedText.split(",");

document.getElementById("name").value = data[0]?.trim() || "";
document.getElementById("enrollment").value = data[1]?.trim() || "";
document.getElementById("course").value = data[2]?.trim() || "";
document.getElementById("mobile").value = data[3]?.trim() || "";

document.getElementById("popup").style.display="block";

/* Stop scanner after success */

codeReader.reset();

}

</script>

</body>
</html>