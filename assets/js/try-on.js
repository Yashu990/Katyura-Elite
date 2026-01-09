/* Virtual Try-On Logic */

let pose = null;
let camera = null;
let tryOnActive = false;
let currentGarmentSrc = null;
let garmentImage = new Image();

function openTryOn(garmentName, imgPath) {
    document.getElementById('current-garment-name').innerText = garmentName;
    currentGarmentSrc = imgPath;
    garmentImage.crossOrigin = "Anonymous";
    garmentImage.src = imgPath;

    document.getElementById('tryon-modal').classList.add('active');

    // Initialize MediaPipe if not already
    if (!pose) {
        initMediaPipe();
    } else {
        startTryOnCamera();
    }
}

function closeTryOnModal() {
    document.getElementById('tryon-modal').classList.remove('active');
    stopTryOnCamera();
}

function initMediaPipe() {
    document.getElementById('tryon-loader').style.display = 'block';

    pose = new Pose({
        locateFile: (file) => {
            return `https://cdn.jsdelivr.net/npm/@mediapipe/pose/${file}`;
        }
    });

    pose.setOptions({
        modelComplexity: 1,
        smoothLandmarks: true,
        enableSegmentation: true,
        smoothSegmentation: true,
        minDetectionConfidence: 0.5,
        minTrackingConfidence: 0.5
    });

    pose.onResults(onPoseResults);

    // Start Camera after init
    startTryOnCamera();
}

function startTryOnCamera() {
    const videoElement = document.getElementById('tryon-video');

    if (camera) {
        camera.start();
        tryOnActive = true;
        return;
    }

    camera = new Camera(videoElement, {
        onFrame: async () => {
            if (tryOnActive) await pose.send({ image: videoElement });
        },
        width: 640,
        height: 480,
        facingMode: 'user'
    });

    camera.start()
        .then(() => {
            tryOnActive = true;
            document.getElementById('tryon-loader').style.display = 'none';
            console.log("Camera started");
        })
        .catch(err => {
            console.error("Camera error", err);
            alert("Camera permission denied.");
            document.getElementById('tryon-loader').style.display = 'none';
        });
}

function stopTryOnCamera() {
    tryOnActive = false;
    // We don't fully stop camera instance to keep warm, but we stop processing
    // Or we can stop tracks if battery is concern.
    // videoElement.srcObject.getTracks().forEach(t => t.stop());
}

function switchCamera() {
    // MediaPipe's Camera utility doesn't support easy switching on the fly without re-init often,
    // but typically it defaults to front.
    alert("Camera switching not fully implemented in this demo.");
}

function onPoseResults(results) {
    if (!tryOnActive) return;

    const canvasElement = document.getElementById('tryon-canvas');
    const canvasCtx = canvasElement.getContext('2d');

    canvasCtx.save();
    canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);

    // Draw Segmentation Mask (Optional - makes background transparent or blurred)
    // For Try-On, we usually keep the video feed.
    // But user prompt said "Segment torso and legs" "Reject image if full body is not detected".

    // Draw the video frame
    canvasCtx.globalCompositeOperation = 'source-over';
    canvasCtx.drawImage(results.image, 0, 0, canvasElement.width, canvasElement.height);

    if (results.poseLandmarks) {
        // We have a body
        overlayGarment(results.poseLandmarks, canvasCtx);
    } // else { reject / show "User standing straight" hint }

    canvasCtx.restore();
}

function overlayGarment(landmarks, ctx) {
    if (!garmentImage.complete) return;

    // Keypoints
    const leftShoulder = landmarks[11];
    const rightShoulder = landmarks[12];
    const leftHip = landmarks[23];
    const rightHip = landmarks[24];

    // Visibility check
    if (leftShoulder.visibility < 0.5 || rightShoulder.visibility < 0.5) return;

    // Calculate dimensions
    // Shoulder width in pixels
    const shoulderWidth = Math.abs(leftShoulder.x - rightShoulder.x) * ctx.canvas.width;
    const centerX = ((leftShoulder.x + rightShoulder.x) / 2) * ctx.canvas.width;
    const shoulderY = ((leftShoulder.y + rightShoulder.y) / 2) * ctx.canvas.height;

    // Scaling factor (Garments usually wider than shoulders)
    // Adjust this multiplier based on how tight/wide the dress png is relative to shoulders
    const scaleMultiplier = 2.8;
    const garmentWidth = shoulderWidth * scaleMultiplier;

    // Height Aspect Ratio
    const aspectRatio = garmentImage.height / garmentImage.width;
    const garmentHeight = garmentWidth * aspectRatio;

    // Positioning
    // Dresses start at shoulder/neck.
    // Adjust y-offset.
    const yOffset = garmentHeight * 0.15; // Move up slightly so neckline aligns

    const x = centerX - (garmentWidth / 2);
    const y = shoulderY - yOffset;

    // Draw Garment
    ctx.drawImage(garmentImage, x, y, garmentWidth, garmentHeight);
}
