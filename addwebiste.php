<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Only one Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
    <style>
        body {
            background: linear-gradient(120deg, #e0e7ff 0%, #f0f4f8 100%);
            min-height: 100vh;
        }
        .add-website-container {
            width: 40vw;
            margin: 56px auto;
            background: rgba(255,255,255,0.92);
            box-shadow: 0 8px 32px rgba(31,38,135,0.10);
            border-radius: 24px;
            padding: 38px 35px 28px 35px;
            animation: fadein 1s;
        }
        @keyframes fadein {
            from { opacity: 0; transform: translateY(30px);}
            to   { opacity: 1; transform: translateY(0);}
        }
        h2 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 32px;
            color: #2d3436;
            letter-spacing: 0.7px;
        }
        .form-label {
            font-weight: 600;
            color: #5A4FCF;
            letter-spacing: 0.5px;
        }
        .btn-success {
            background: linear-gradient(90deg, #667eea 0%, #32c48d 100%);
            border: none;
            transition: background 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 16px 0 rgba(102, 126, 234, 0.10);
            font-weight: 600;
            letter-spacing: 0.8px;
        }
        .btn-success:hover, .btn-success:focus {
            background: linear-gradient(90deg, #6dd5ed 0%, #764ba2 100%);
            box-shadow: 0 6px 24px 0 rgba(118, 75, 162, 0.18);
        }
        textarea.form-control, input.form-control, select.form-control {
            border-radius: 8px;
            border: 1.5px solid #eee;
            font-weight: 500;
            font-size: 1.08rem;
        }
        .input-group-text {
            background: #f8f9fa;
            border-radius: 8px 0 0 8px;
        }
        .favicon-preview {
            width: 24px; height: 24px; margin-left: 8px; display: none; vertical-align: middle;
        }
        @media (max-width: 600px) {
            .add-website-container { padding: 18px 7px; margin: 18px 0; width: 98vw;}
        }
    </style>
</head>
<body>
<?php include('header.php'); ?>

<div class="add-website-container">
    <h2><i class="fa-solid fa-plus"></i> Add Your Website</h2>
    <form id="addSiteForm" method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label">Website Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter website name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Website URL</label>
            <div class="input-group">
                <input type="url" name="url" class="form-control" placeholder="https://example.com" required>
                <span class="input-group-text">
                    <img class="favicon-preview" id="faviconPreview" src="" alt="Favicon"/>
                </span>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Target Country</label>
            <select name="target_country" class="form-control" required>
    <option value="">Select Country</option>
   
    <option value="USA">🇺🇸 USA</option>
    <option value="UK">🇬🇧 UK</option>
    <option value="Germany">🇩🇪 Germany</option>
    <option value="France">🇫🇷 France</option>
    <option value="Italy">🇮🇹 Italy</option>
    <option value="Spain">🇪🇸 Spain</option>
    <option value="Netherlands">🇳🇱 Netherlands</option>
    <option value="Sweden">🇸🇪 Sweden</option>
    <option value="Norway">🇳🇴 Norway</option>
    <option value="Denmark">🇩🇰 Denmark</option>
    <option value="Finland">🇫🇮 Finland</option>
    <option value="Switzerland">🇨🇭 Switzerland</option>
    <option value="Austria">🇦🇹 Austria</option>
     <option value="Australia">🇦🇹 Australia</option>
    <option value="Belgium">🇧🇪 Belgium</option>
    <option value="Poland">🇵🇱 Poland</option>
    <option value="Europe">🇪🇺 Europe (General)</option>
    <!-- Add more as desired -->
</select>
        </div>
        <div class="mb-3">
            <label class="form-label">Primary Device Type</label>
            <select name="device_type" class="form-control">
                <option value="">All Devices</option>
                <option value="phone">Phone</option>
                <option value="laptop">Laptop</option>
                <option value="tablet">Tablet</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Target Industry</label>
            <select name="target_industry" class="form-control" required>
                <option value="">Select Industry</option>
                <option value="Technology">Technology</option>
                <option value="Education">Education</option>
                <option value="Health">Health</option>
                <option value="Fashion">Fashion</option>
                <option value="Finance">Finance</option>
                <option value="E-commerce">E-commerce</option>
                <option value="Entertainment">Entertainment</option>
                <option value="Travel">Travel</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Enter website description"></textarea>
        </div>
        <button type="submit" class="btn btn-success w-100">
            <i class="fa-solid fa-check-circle"></i> Add Website
            <span id="loader" style="display:none;" class="spinner-border spinner-border-sm ms-2"></span>
        </button>
    </form>
</div>

<?php include('footer.php'); ?>

<!-- jQuery first, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 (from CDN) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#addSiteForm').on('submit', function(e) {
    e.preventDefault();
    $('.btn-success').attr('disabled', true);
    $('#loader').show();

    const form = $(this);
    let url = form.find('input[name="url"]').val().trim();
    url = url.startsWith('http://') || url.startsWith('https://') ? url : 'https://' + url;

    // 1. Simple regex validation
    let urlPattern = /^(https?:\/\/)?([a-zA-Z0-9\-]+\.)+[a-zA-Z]{2,}(\/.*)?$/;
    if (!urlPattern.test(url)) {
        $('.btn-success').attr('disabled', false);
        $('#loader').hide();
        Swal.fire({icon: 'error', title: 'Invalid URL', text: 'Please enter a valid website URL.'});
        return;
    }

    form.find('input[name="url"]').val(url);

    // 2. Submit the form via AJAX to PHP backend
    $.ajax({
        url: 'add_website_action.php',
        type: 'POST',
        data: form.serialize(),
        success: function(response) {
            $('.btn-success').attr('disabled', false);
            $('#loader').hide();
            try {
                const data = typeof response === 'object' ? response : JSON.parse(response);
                Swal.fire({
                    icon: data.status === 'success' ? 'success' : 'error',
                    title: data.message,
                    showConfirmButton: true
                }).then(() => {
                    if (data.status === 'success') {
                        window.location.reload();
                    }
                });
            } catch (e) {
                Swal.fire({icon: 'error', title: 'Error', text: 'Invalid response from server.'});
            }
        },
        error: function() {
            $('.btn-success').attr('disabled', false);
            $('#loader').hide();
            Swal.fire({icon: 'error', title: 'Error', text: 'Error while adding website. Please try again.'});
        }
    });
});
</script>
</body>
</html>