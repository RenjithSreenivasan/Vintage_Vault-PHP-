<?php include("../Assets/Connection/Connection.php");
include("header.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Feedback</title>
<style>
    /* Modern Dark Theme Styles */
    :root {
        --primary: #bb86fc;
        --primary-variant: #985eff;
        --secondary: #03dac6;
        --background: #121212;
        --surface: #1e1e1e;
        --error: #cf6679;
        --on-primary: #000000;
        --on-secondary: #000000;
        --on-background: #e0e0e0;
        --on-surface: #e0e0e0;
        --surface-hover: #252525;
        --border: #333333;
        --card-header-seller: rgba(187, 134, 252, 0.15);
        --card-header-user: rgba(3, 218, 198, 0.15);
    }
    
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    
    body {
        background-color: var(--background);
        color: var(--on-background);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        padding: 0;
        margin: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    
    .main-content {
        flex: 1;
        padding: 20px;
    }
    
    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .page-header h1 {
        color: var(--primary);
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .feedback-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .feedback-section {
        background-color: var(--surface);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .feedback-section:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    
    .section-header {
        padding: 20px;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 600;
        letter-spacing: 1px;
    }
    
    .seller-header {
        background: linear-gradient(90deg, var(--card-header-seller) 0%, transparent 100%);
        color: var(--primary);
        border-bottom: 2px solid var(--primary);
    }
    
    .user-header {
        background: linear-gradient(90deg, var(--card-header-user) 0%, transparent 100%);
        color: var(--secondary);
        border-bottom: 2px solid var(--secondary);
    }
    
    .feedback-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .feedback-table thead {
        background-color: rgba(255, 255, 255, 0.05);
    }
    
    .feedback-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
        border-bottom: 1px solid var(--border);
    }
    
    .feedback-table td {
        padding: 15px;
        border-bottom: 1px solid var(--border);
        vertical-align: top;
    }
    
    .feedback-table tr:last-child td {
        border-bottom: none;
    }
    
    .feedback-table tbody tr {
        transition: background-color 0.3s ease;
    }
    
    .feedback-table tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.03);
    }
    
    .content-cell {
        max-width: 400px;
        word-wrap: break-word;
    }
    
    .no-feedback {
        padding: 30px;
        text-align: center;
        color: var(--on-surface);
        opacity: 0.7;
        font-style: italic;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .feedback-container {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 0 10px;
        }
        
        .feedback-table {
            display: block;
            overflow-x: auto;
        }
        
        .feedback-table th, 
        .feedback-table td {
            padding: 10px;
        }
        
        .page-header h1 {
            font-size: 2rem;
        }
        
        .section-header {
            font-size: 1.3rem;
        }
    }
</style>
</head>

<body>
<div class="main-content">
    <div class="page-header">
        <h1>Feedback</h1>
    </div>
    
    <div class="feedback-container">
        <!-- Seller Feedback Section -->
        <div class="feedback-section">
            <div class="section-header seller-header">
                <h2>Seller Feedback</h2>
            </div>
            
            <div class="table-container">
                <table class="feedback-table">
                    <thead>
                        <tr>
                            <th>SI No</th>
                            <th>Name</th>
                            <th>Content</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $SelQry = "select * from tbl_feedback c inner join tbl_seller s on s.seller_id = c.seller_id Where user_id = 0";
                        $result = $conn->query($SelQry);
                        $i = 0;
                        
                        if ($result->num_rows > 0) {
                            while($data = $result->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $data['seller_name'] ?></td>
                            <td class="content-cell"><?php echo $data['feedback_condent'] ?></td>
                            <td><?php echo $data['feedback_datetime'] ?></td>
                        </tr>
                        <?php 
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="4" class="no-feedback">No seller feedback available</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- User Feedback Section -->
        <div class="feedback-section">
            <div class="section-header user-header">
                <h2>User Feedback</h2>
            </div>
            
            <div class="table-container">
                <table class="feedback-table">
                    <thead>
                        <tr>
                            <th>SI No</th>
                            <th>Name</th>
                            <th>Content</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $SelQry = "select * from tbl_feedback c inner join tbl_user s on s.user_id = c.user_id Where seller_id = 0";
                        $result = $conn->query($SelQry);
                        $i = 0;
                        
                        if ($result->num_rows > 0) {
                            while($data = $result->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $data['user_name'] ?></td>
                            <td class="content-cell"><?php echo $data['feedback_condent'] ?></td>
                            <td><?php echo $data['feedback_datetime'] ?></td>
                        </tr>
                        <?php 
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="4" class="no-feedback">No user feedback available</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>