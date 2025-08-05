<?php
if (!isset($_GET['event_id'])) {
    echo "Event ID missing.";
    exit;
}
$event_id = (int)$_GET['event_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QR Attendance Scanner</title>
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
  <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .scanner-container {
      max-width: 600px;
      margin: 40px auto;
      padding: 2rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
    }
    #reader {
      width: 100%;
      margin: auto;
    }
    #upload-preview {
      max-width: 100%;
      margin-top: 1rem;
    }
    .result-box {
      margin-top: 1.5rem;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="scanner-container">
    <a href="my_events.php" class="btn btn-secondary">🔙 Back</a>
    <h3>🎯 Scan QR Code to Mark Attendance</h3>
    <p>Event ID: <strong><?php echo $event_id; ?></strong></p>

    <!-- Live QR Scanner -->
    <div id="reader"></div>

    <!-- Upload QR Code Image -->
    <div class="mt-4">
      <h5>📁 Or Upload QR Code Image</h5>
      <input type="file" id="qr-image" accept="image/*" class="form-control">
      <canvas id="canvas" hidden></canvas>
      <img id="upload-preview" hidden>
    </div>

    <div class="result-box text-success" id="scan-result"></div>
  </div>

  <script>
    const eventId = <?php echo $event_id; ?>;
    const resultBox = document.getElementById('scan-result');

    function markAttendance(code) {
      fetch(`mark_attendance.php?code=${encodeURIComponent(code)}&event_id=${eventId}`)
        .then(res => res.text())
        .then(response => {
          resultBox.innerText = response;
          setTimeout(() => {
            resultBox.innerText = "";
          }, 3000);
        });
    }

    // Live camera scan
    const html5QrCode = new Html5Qrcode("reader");
    Html5Qrcode.getCameras().then(devices => {
      if (devices.length) {
        html5QrCode.start(
          { facingMode: "environment" },
          { fps: 10, qrbox: 250 },
          qrCodeMessage => {
            html5QrCode.stop();
            markAttendance(qrCodeMessage);
            setTimeout(() => html5QrCode.start(
              { facingMode: "environment" },
              { fps: 10, qrbox: 250 },
              qrCodeMessage => {
                html5QrCode.stop();
                markAttendance(qrCodeMessage);
              }
            ), 3000);
          }
        );
      }
    }).catch(err => {
      console.error("Camera access error:", err);
    });

    // File upload QR scan
    const imageInput = document.getElementById('qr-image');
    imageInput.addEventListener('change', e => {
      const file = e.target.files[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = function () {
        const img = new Image();
        img.onload = function () {
          const canvas = document.getElementById("canvas");
          canvas.width = img.width;
          canvas.height = img.height;
          const ctx = canvas.getContext("2d");
          ctx.drawImage(img, 0, 0);

          const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
          const code = jsQR(imageData.data, canvas.width, canvas.height);
          if (code) {
            markAttendance(code.data);
          } else {
            resultBox.innerText = "❌ Could not detect QR from uploaded image.";
          }
        };
        img.src = reader.result;
        document.getElementById("upload-preview").src = reader.result;
        document.getElementById("upload-preview").hidden = false;
      };
      reader.readAsDataURL(file);
    });
  </script>
</body>
</html>
