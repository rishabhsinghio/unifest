
<!DOCTYPE html>
<html>
<head>
    <title>cse2026</title>
</head>
<body>
  <h1>cse2026</h1>
<p>adfsaf</p>

<div id='myDiv' style='display:none;'>
    
  <h2>Scan your ID card</h2>

  <video id='video' width='350' height='100' autoplay></video>
 
</div>

<button onclick='scanp()'>Participate</button>
<button onclick='toggleFlash()'>Toggle Flash</button>
    
<div id='result'>
</div>

<form method='POST' action='event-manager/admin/partic.php'>
  
    <label>
        <input type='checkbox' name='programs[]' value='poe1'>
        poe1
    </label><br>
    
    <label>
        <input type='checkbox' name='programs[]' value='psd2'>
        psd2
    </label><br>
    
    <label>
        <input type='checkbox' name='programs[]' value='kds3'>
        kds3
    </label><br>
    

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
  name.innerText = parts[0];
  reg.innerText = parts[1];
  course.innerText = parts[2];
  phone.innerText = parts[3];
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
