<?php
require_once '../includes/config.php';

$app_no = $_GET['app_no'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            padding: 50px;
            text-align: center;
            max-width: 600px;
        }
        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }
        .success-icon i {
            font-size: 50px;
            color: white;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .app-number {
            background: #f0f3ff;
            padding: 15px;
            border-radius: 10px;
            margin: 30px 0;
            border: 2px dashed #667eea;
        }
        .app-number h3 {
            color: #667eea;
            margin: 0;
            font-size: 24px;
        }
        .btn-home {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h2>Application Submitted Successfully!</h2>
        <p>Thank you for applying to <?php echo SITE_NAME; ?>. Your application has been received.</p>
        
        <?php if($app_no): ?>
        <div class="app-number">
            <p>Your Application Number is:</p>
            <h3><?php echo htmlspecialchars($app_no); ?></h3>
            <small>Please save this number for future reference</small>
        </div>
        <?php endif; ?>
        
        <p>We will review your application and contact you soon.</p>
        
        <a href="../index.php" class="btn-home">
            <i class="fas fa-home me-2"></i>Back to Home
        </a>
    </div>
</body>
</html>