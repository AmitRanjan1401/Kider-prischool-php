<?php
require_once 'includes/config.php';



// Get all applications from kider_preschool database
$sql = "SELECT * FROM students ORDER BY admission_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kider Preschool - Applications</title>
    <style>
        body {
            font-family: 'Comic Sans MS', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #FF6B6B 0%, #4ECDC4 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 20px;
        }
        
        .back-link {
            display: inline-block;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            background: #FFD93D;
            border-radius: 50px;
            margin-top: 10px;
        }
        
        .applications-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }
        
        .application-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .status-Pending {
            background: #FFE66D;
            color: #333;
        }
        
        .student-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px;
            display: block;
            border: 4px solid #4ECDC4;
        }
        
        .info-row {
            margin-bottom: 8px;
            padding: 5px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .info-row strong {
            color: #FF6B6B;
            width: 100px;
            display: inline-block;
        }
        
        .view-documents {
            margin-top: 15px;
            padding: 10px;
            background: #4ECDC4;
            border-radius: 10px;
            text-align: center;
        }
        
        .view-documents a {
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌟 Kider Preschool Applications 🌟</h1>
            <p>Total Applications: <?php echo mysqli_num_rows($result); ?></p>
            <a href="index.php" class="back-link">← Back to Admission Form</a>
        </div>
        
        <div class="applications-grid">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="application-card">
                        <div class="status-badge status-<?php echo $row['status']; ?>">
                            Status: <?php echo $row['status']; ?>
                        </div>
                        
                        <?php if($row['image_path']): ?>
                            <img src="uploads/images/<?php echo $row['image_path']; ?>" 
                                 alt="Student" class="student-image">
                        <?php endif; ?>
                        
                        <h3 style="color: #FF6B6B; text-align: center;"><?php echo htmlspecialchars($row['name']); ?></h3>
                        
                        <div class="info-row">
                            <strong>Program:</strong> <?php echo htmlspecialchars($row['course']); ?>
                        </div>
                        <div class="info-row">
                            <strong>Father:</strong> <?php echo htmlspecialchars($row['father_name']); ?>
                        </div>
                        <div class="info-row">
                            <strong>Mother:</strong> <?php echo htmlspecialchars($row['mother_name']); ?>
                        </div>
                        <div class="info-row">
                            <strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?>
                        </div>
                        <div class="info-row">
                            <strong>Applied:</strong> <?php echo date('d-m-Y', strtotime($row['admission_date'])); ?>
                        </div>
                        
                        <?php
                        // Get documents
                        $student_id = $row['id'];
                        $doc_sql = "SELECT * FROM student_documents WHERE student_id = $student_id";
                        $doc_result = mysqli_query($conn, $doc_sql);
                        
                        if(mysqli_num_rows($doc_result) > 0):
                        ?>
                            <div class="view-documents">
                                <a href="#" onclick="alert('Documents: <?php echo mysqli_num_rows($doc_result); ?> files uploaded')">
                                    📁 View <?php echo mysqli_num_rows($doc_result); ?> Documents
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 50px; background: white; border-radius: 20px;">
                    <p style="font-size: 24px;">No applications yet 😊</p>
                    <a href="index.php" style="color: #FF6B6B;">Be the first to apply!</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>