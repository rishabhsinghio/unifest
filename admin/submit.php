<?php
    
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$uids = $_POST["uids"];
$thumbnail = $_FILES['image']['name'];
$title = $_POST["title"];
$description = $_POST["description"];
$dep = $_POST["dep"];
$hod = $_POST["hod"];
$venue = $_POST["venue"];
$lastdate = $_POST["lastdate"];
$programs = $_POST["programs"];
$agree = isset($_POST['agree']) ? 1 : 0;
$rules = $_POST["rules"];

$tmpname = $_FILES['image']['tmp_name'];
$folder = "uploads/".$thumbnail;

// move files to folder
move_uploaded_file($tmpname, $folder);

$eventds = "INSERT into events (uids, thumbnail, title, descript, depart, hod, venue, lastdate, programs, agree, rules) VALUES ('$uids', '$thumbnail','$title', '$description', '$dep', '$hod', '$venue', '$lastdate', '$programs', '$agree', '$rules')";

mysqli_query($conn,$eventds);

$program_array = array_map('trim', explode(",", $programs));
$checkboxes = "";

foreach($program_array as $prog){
    $checkboxes .= "
    <label>
        <input type='checkbox' name='programs[]' value='$prog'>
        $prog
    </label><br>
    ";
}

/* $title2 = str_replace(" ", "-", $title); */
$basePath = $_SERVER['DOCUMENT_ROOT'];
$folderpath = $basePath . "/" . str_replace(" ", "-", $title);

if (!is_dir($folderpath)) {
    mkdir($folderpath, 0777, true);
}
$file = $folderpath . "/index.php";

$html = "
<!DOCTYPE html>
<html>
<head>
    <title>$title</title>
      <style>
  #video {
    border: 1px solid black;
    object-fit: cover;
  }
</style>
</head>
<body>
  <h1>$title Event Id: $uids</h1>
<p>$description</p>

<div id='myDiv' style='display:none;'>
    
  <h2>Scan your ID card</h2>

  <video id='video' width='350' height='100' autoplay></video>
 
</div>

<button onclick='scanp()'>Participate</button>
<button onclick='toggleFlash()'>Toggle Flash</button>
    
<div id='result'>
</div>

<form method='POST' action='../event-manager/admin/partic.php'>
  $checkboxes

  <input type='hidden' name='uids' value='$uids'>
  <input type='text' id='name' name='names'>
  <input type='text' id='course' name='course'>
  <input type='text' id='reg' name='reg'>
  <input type='text' id='phone' name='mob'>

  <input type='hidden' name='event_id' value='1'>
  
  <button type='submit'>Save Selected Programs</button>
</form>

    <script src='https://unpkg.com/@zxing/library@latest'></script>

<script>
let div = document.getElementById('myDiv');

function scanp() {
  if (div.style.display === 'none') {
    div.style.display = 'block';
  }
}

const codeReader = new ZXing.BrowserMultiFormatReader();

const videoElement = document.getElementById('video');
let resultElement = document.getElementById('result');

let name = document.getElementById('name');
let reg = document.getElementById('reg');
let course = document.getElementById('course');
let phone = document.getElementById('phone');

codeReader.decodeFromConstraints(
  {
    video: {
      facingMode: { exact: 'environment' }
    }
  },
  videoElement,
  (result, err) => {
    if (result) {
      if (result.getBarcodeFormat() === ZXing.BarcodeFormat.PDF_417) {
        resultElement.textContent = result.getText();
        div.style.display = 'none';
        let text = result.getText();
        splitData(text);
      }
    }
    if (err && !(err instanceof ZXing.NotFoundException)) {
      console.error(err);
    }
  }
);

function splitData(data) {
  // Split by comma
  let parts = data.split(',');

  // Assign to elements
  name.value = parts[0];
  reg.value = parts[1];
  course.value = parts[2];
  phone.value = parts[3];
}
</script>

<script>
let track;
let isOn = false;

async function toggleFlash() {
  try {
    if (!track) {
      const stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'environment' }
      });
      track = stream.getVideoTracks()[0];
    }

    const capabilities = track.getCapabilities();

    if (!capabilities.torch) {
      alert('Torch not supported on this device/browser');
      return;
    }

    isOn = !isOn;

    await track.applyConstraints({
      advanced: [{ torch: isOn }]
    });

  } catch (err) {
    console.error(err);
    alert('Error accessing flashlight');
  }
}
</script>

</body>
</html>
";

file_put_contents($file, $html);

$url = str_replace(" ", "-", $title);
echo "HTML file created successfully at: <a href = 'https://participate.page.gd/$url'>https://participate.page.gd/$url</a>";
?>