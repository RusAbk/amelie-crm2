<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        :root {
            --primary-red: #A40000;
            --text-dark: #2c3e50;
            --text-muted: #6c757d;
            --border-light: #e9ecef;
            --bg-light: #f8f9fa;
        }

        body.bg-light {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            font-size: 14px;
            min-height: 100vh;
        }

        /* Navigation */
        .navbar.navbar-dark.bg-dark {
            background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%) !important;
            padding: 0.6rem 0;
            box-shadow: 0 4px 20px rgba(164, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .nav-link {
            font-weight: 500;
            padding: 0.4rem 1rem !important;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        /* Container */
        .container.mt-5 {
            margin-top: 2rem !important;
            max-width: 650px;
        }

        /* Main Card */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-header {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 249, 250, 0.9) 100%);
            border-bottom: 2px solid var(--primary-red);
            padding: 1.5rem;
            text-align: center;
            border-radius: 16px 16px 0 0;
            backdrop-filter: blur(10px);
        }

        .card-header h4 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-dark);
            text-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .card-body {
            padding: 2rem;
        }

        /* Upload Info */
        .upload-info {
            background: rgba(164, 0, 0, 0.08);
            border: none;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            color: var(--text-dark);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 8px rgba(164, 0, 0, 0.1);
            border: 1px solid rgba(164, 0, 0, 0.1);
        }

        /* Form Elements */
        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .form-control {
            border: 2px solid var(--border-light);
            border-radius: 8px;
            padding: 0.7rem 0.9rem;
            font-size: 0.9rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .form-control:focus {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 3px rgba(164, 0, 0, 0.15);
            background: rgba(255, 255, 255, 0.95);
            transform: scale(1.02);
        }

        /* File Input Custom Style */
        .form-control[type="file"] {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-control[type="file"]:hover {
            border-color: var(--primary-red);
            box-shadow: 0 4px 12px rgba(164, 0, 0, 0.15);
        }

        .form-control[type="file"]::-webkit-file-upload-button {
            background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            margin-right: 0.75rem;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-control[type="file"]::-webkit-file-upload-button:hover {
            background: linear-gradient(135deg, #8b0000 0%, #6d0000 100%);
            transform: translateY(-1px);
        }

        /* Preview Image */
        #preview {
            max-width: 100%;
            max-height: 400px;
            margin-bottom: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        #preview:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        /* Cropper Adjustments */
        .cropper-container {
            margin-bottom: 1.5rem;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .cropper-view-box,
        .cropper-face {
            border-radius: 8px;
        }

        /* Buttons */
        .btn {
            padding: 0.7rem 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            border: none;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            background: linear-gradient(135deg, #8b0000 0%, #6d0000 100%);
            box-shadow: 0 8px 25px rgba(164, 0, 0, 0.4);
        }

        .btn-primary:disabled {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            cursor: not-allowed;
            transform: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:disabled:hover {
            transform: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 249, 250, 0.9) 100%);
            color: var(--text-dark);
            border: 2px solid var(--border-light);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, rgba(248, 249, 250, 0.9) 0%, rgba(233, 236, 239, 0.9) 100%);
            border-color: var(--primary-red);
            color: var(--text-dark);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Upload Status */
        .upload-status {
            display: none;
            text-align: center;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        .upload-status.uploading {
            background: rgba(164, 0, 0, 0.1);
            color: var(--primary-red);
            display: block;
            border: 1px solid rgba(164, 0, 0, 0.2);
            box-shadow: 0 2px 8px rgba(164, 0, 0, 0.1);
        }

        /* Button Grid */
        .d-grid {
            gap: 1rem !important;
        }

        /* Loading Animation */
        .uploading::after {
            content: '';
            display: inline-block;
            width: 12px;
            height: 12px;
            margin-left: 8px;
            border: 2px solid transparent;
            border-top: 2px solid var(--primary-red);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Form Group */
        .mb-3 {
            margin-bottom: 1.5rem !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container.mt-5 {
                margin-top: 1.5rem !important;
                padding: 0 1rem;
            }
            
            .card-body {
                padding: 1.5rem;
            }
            
            .card-header {
                padding: 1.2rem;
            }
            
            .card-header h4 {
                font-size: 1.2rem;
            }
            
            #preview {
                max-height: 300px;
            }

            .btn {
                padding: 0.6rem 1.2rem;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Swiss Coding Academy</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="<?= base_url('dashboard') ?>">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h4>Upload and Crop Photo (3:4)</h4>
                    </div>
                    <div class="card-body">
                        <div class="upload-info">
                            📸 Select an image file to upload. You can crop it to the perfect 3:4 ratio after selection. Maximum file size: 5MB.
                        </div>
                        
                        <form id="photoForm" method="post" enctype="multipart/form-data" action="<?= base_url('dashboard/savePhoto') ?>">
                            <div class="mb-3">
                                <label for="photoInput" class="form-label">Choose Photo</label>
                                <input type="file" id="photoInput" accept="image/*" class="form-control" required>
                            </div>
                            
                            <div class="text-center">
                                <img id="preview" style="display:none;"/>
                            </div>
                            
                            <div class="upload-status" id="uploadStatus">
                                Uploading photo...
                            </div>
                            
                            <input type="hidden" name="photo" id="croppedPhoto">
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary" disabled id="uploadBtn">Upload Photo</button>
                                <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">Back to Dashboard</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
let cropper;
const photoInput = document.getElementById('photoInput');
const preview = document.getElementById('preview');
const croppedPhoto = document.getElementById('croppedPhoto');
const uploadBtn = document.getElementById('uploadBtn');
const uploadStatus = document.getElementById('uploadStatus');

photoInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validate file size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB');
            photoInput.value = '';
            return;
        }
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file');
            photoInput.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(event) {
            preview.src = event.target.result;
            preview.style.display = 'block';
            
            // Destroy existing cropper
            if (cropper) {
                cropper.destroy();
            }
            
            // Initialize new cropper with better settings
            cropper = new Cropper(preview, {
                aspectRatio: 3 / 4,
                viewMode: 2,
                autoCropArea: 0.8,
                movable: true,
                scalable: true,
                rotatable: true,
                cropBoxResizable: true,
                minCropBoxWidth: 75,
                minCropBoxHeight: 100,
                background: false,
                checkOrientation: false,
                responsive: true,
                restore: false,
                guides: true,
                center: true,
                highlight: true,
                cropBoxMovable: true,
                toggleDragModeOnDblclick: false,
                ready: function() {
                    uploadBtn.disabled = false;
                    uploadBtn.textContent = 'Upload Photo';
                }
            });
        };
        reader.readAsDataURL(file);
    }
});

document.getElementById('photoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (cropper) {
        uploadBtn.disabled = true;
        uploadBtn.textContent = 'Processing...';
        uploadStatus.classList.add('uploading');
        
        cropper.getCroppedCanvas({
            width: 300, 
            height: 400,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        }).toBlob(function(blob) {
            const formData = new FormData();
            formData.append('photo', blob, 'photo.png');
            
            fetch('<?= base_url('dashboard/savePhoto') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                } else if (response.ok) {
                    window.location.href = '<?= base_url('dashboard') ?>';
                } else {
                    throw new Error('Upload failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Upload failed. Please try again.');
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Upload Photo';
                uploadStatus.classList.remove('uploading');
            });
        }, 'image/png', 0.9);
    } else {
        alert('Please select and crop an image first.');
    }
});

// Reset form when file input is cleared
photoInput.addEventListener('input', function() {
    if (!this.value) {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        preview.style.display = 'none';
        uploadBtn.disabled = true;
        uploadBtn.textContent = 'Upload Photo';
        uploadStatus.classList.remove('uploading');
    }
});

// Add some visual feedback for drag and drop
photoInput.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.style.borderColor = 'var(--primary-red)';
    this.style.backgroundColor = 'rgba(164, 0, 0, 0.05)';
});

photoInput.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.style.borderColor = 'var(--border-light)';
    this.style.backgroundColor = 'rgba(255, 255, 255, 0.9)';
});

photoInput.addEventListener('drop', function(e) {
    e.preventDefault();
    this.style.borderColor = 'var(--border-light)';
    this.style.backgroundColor = 'rgba(255, 255, 255, 0.9)';
});
</script>
</body>
</html>