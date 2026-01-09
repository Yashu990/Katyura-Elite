/* Size Recommendation Modal Logic */

let stream = null;
let currentGender = 'female';

function openSizeModal() {
    const modal = document.getElementById('size-modal');
    modal.classList.add('active');
    // Reset to step 1
    showStep('step-intro');
}

function closeSizeModal() {
    const modal = document.getElementById('size-modal');
    modal.classList.remove('active');
    stopCamera();
}

function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
}

function showStep(stepId) {
    // Hide all steps
    document.querySelectorAll('.size-step').forEach(step => {
        step.classList.remove('active');
    });
    // Show target step
    document.getElementById(stepId).classList.add('active');
}

async function startCameraStep() {
    showStep('step-camera');
    const video = document.getElementById('camera-stream');

    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        video.srcObject = stream;
    } catch (err) {
        console.error("Camera access denied:", err);
        alert("Camera access is required for size recommendation. Please allow access or enter details manually.");
        // Fallback or error handling
    }
}

function capturePhoto() {
    // In a real app, we would grab the frame from <canvas> 
    // const video = document.getElementById('camera-stream');
    // const canvas = document.getElementById('camera-canvas');
    // canvas.width = video.videoWidth;
    // canvas.height = video.videoHeight;
    // canvas.getContext('2d').drawImage(video, 0, 0);
    // const dataUrl = canvas.toDataURL('image/png');

    // For demo, just stop camera and move to details
    stopCamera();
    showStep('step-details');
}

function selectGender(btn, gender) {
    document.querySelectorAll('.gender-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    currentGender = gender;
}

function analyzeData() {
    // Show Loading
    showStep('step-loading');

    // Simulate AI Processing time
    setTimeout(() => {
        calculateRecommendation();
    }, 2500);
}

function calculateRecommendation() {
    // Mock "AI" Logic
    // In reality, this would use the image + metrics.
    // Here we use simple BMI/Height logic for the demo effect.

    const height = parseInt(document.getElementById('height-input').value) || 170;
    const weight = parseInt(document.getElementById('weight-input').value) || 60;

    let size = 'M';
    let advice = "";

    // Simple heuristic
    if (currentGender === 'female') {
        if (weight < 50) size = 'XS';
        else if (weight < 58) size = 'S';
        else if (weight < 68) size = 'M';
        else if (weight < 78) size = 'L';
        else size = 'XL';
    } else {
        if (weight < 65) size = 'S';
        else if (weight < 75) size = 'M';
        else if (weight < 85) size = 'L';
        else size = 'XL';
    }

    // Dynamic Advice
    if (size === 'S' || size === 'XS') advice = `Based on your scan, a <strong>${size}</strong> will hug your frame perfectly. Our petite collection creates an elongated silhouette.`;
    else if (size === 'M') advice = `Based on your scan, a <strong>Medium</strong> will provide the perfect tailored fit around the waist while allowing comfortable movement.`;
    else advice = `Based on your scan, a <strong>${size}</strong> offers the most flattering drape. Our ${size} cuts are designed with extra allowance for an elegant flow.`;

    // Update DOM
    document.getElementById('recommended-size').innerText = size;
    document.getElementById('fit-advice').innerHTML = advice;

    showStep('step-result');
}

function resetSizeFlow() {
    showStep('step-intro');
}
