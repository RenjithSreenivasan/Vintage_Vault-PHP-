<?php
include("header.php");
include("../Assets/Connection/Connection.php");

$user_id = $_SESSION["uid"];
if (isset($_POST["btn_submit"]))
{      
   
    $content = $_POST["txt_condent"];
  $hid=$_POST["txt_hidden"];
  if($hid =="")
  {
    $insertquery = "INSERT INTO tbl_feedback(feedback_condent,feedback_datetime,user_id)
                    VALUES('" . $content . "',CURRENT_TIMESTAMP, '" . $user_id . "')";
    if($conn -> query($insertquery))
  {
    ?>
    <script>
    alert("Inserted");
    window.location="FeedbackUser.php";
        </script>
    <?php
  }
  }
  else
  {
        $updateQuery = "update tbl_feedback set feedback_datetime =CURRENT_TIMESTAMP,feedback_condent = '".$content."', user_id = '".$user_id."' where feedback_id = '".$hid."'";
    if($conn -> query($updateQuery))
    {
       ?>
    <script>
    alert("Updated");
    window.location="FeedbackUser.php";
        </script>
    <?php
    }
    }
}
?>
<?php
if(isset($_GET["did"]))
{
 
  $deleteQuery = "delete from tbl_feedback where feedback_id = '".$_GET["did"]."'";
 
  if($conn -> query($deleteQuery))
  {
    ?>
    <script>
    alert("Deleted");
    window.location="FeedbackUser.php";
        </script>
    <?php
    }
 
 
  }
?>
<?php
$uid="";
$econtent="";
if(isset($_GET["eid"]))
{
  $select = "select * from tbl_feedback where feedback_id='".$_GET["eid"]."'";
  $selRow = $conn -> query($select);
  if($selData = $selRow-> fetch_assoc())
  {
    $uid = $selData["feedback_id"];
    $econtent = $selData["feedback_condent"];
  }
 
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User::Feedback</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 50%, #6c5ce7 100%);
        min-height: 100vh;
        padding: 20px 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .page-header h1 {
        color: white;
        font-size: 2.8rem;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .page-header p {
        color: rgba(255,255,255,0.9);
        font-size: 1.2rem;
        margin-top: 10px;
    }

    .feedback-form {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        padding: 40px;
        margin-bottom: 40px;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    .feedback-form::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #74b9ff, #0984e3, #6c5ce7);
    }

    .form-header {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #f1f3f4;
    }

    .form-header .icon-wrapper {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 50%, #6c5ce7 100%);
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        font-size: 1.8rem;
        box-shadow: 0 5px 15px rgba(116, 185, 255, 0.4);
    }

    .form-header h2 {
        color: #2d3436;
        font-size: 1.8rem;
        font-weight: 700;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        color: #2d3436;
        font-weight: 600;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-control {
        width: 100%;
        padding: 15px 18px;
        border: 2px solid #ddd6fe;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fafafa;
        font-family: inherit;
        line-height: 1.5;
    }

    .form-control:focus {
        outline: none;
        border-color: #74b9ff;
        background: white;
        box-shadow: 0 0 0 4px rgba(116, 185, 255, 0.1);
        transform: translateY(-2px);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 140px;
    }

    .btn {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 50%, #6c5ce7 100%);
        color: white;
        border: none;
        padding: 18px 35px;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        overflow: hidden;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .btn:hover::before {
        left: 100%;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(116, 185, 255, 0.4);
    }

    .btn:active {
        transform: translateY(-1px);
    }

    .feedback-table {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        overflow: hidden;
        position: relative;
    }

    .feedback-table::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #74b9ff, #0984e3, #6c5ce7);
    }

    .table-header {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 50%, #6c5ce7 100%);
        color: white;
        padding: 25px 35px;
        display: flex;
        align-items: center;
    }

    .table-header i {
        margin-right: 15px;
        font-size: 1.6rem;
    }

    .table-header h2 {
        font-size: 1.6rem;
        margin: 0;
        font-weight: 600;
    }

    .table-container {
        overflow-x: auto;
        max-height: 500px;
        overflow-y: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 1rem;
    }

    th {
        background: #f8f9fa;
        color: #2d3436;
        font-weight: 700;
        padding: 18px 15px;
        text-align: left;
        border-bottom: 3px solid #e9ecef;
        position: sticky;
        top: 0;
        z-index: 10;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }

    td {
        padding: 18px 15px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: top;
    }

    tr:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
    }

    .content-cell {
        max-width: 300px;
        word-wrap: break-word;
        line-height: 1.6;
        color: #636e72;
    }

    .datetime-cell {
        font-size: 0.9rem;
        color: #636e72;
        white-space: nowrap;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-edit, .btn-delete {
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-edit {
        background: linear-gradient(135deg, #00b894, #00a085);
        color: white;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #00a085, #00b894);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 184, 148, 0.4);
    }

    .btn-delete {
        background: linear-gradient(135deg, #e17055, #d63031);
        color: white;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #d63031, #e17055);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(214, 48, 49, 0.4);
    }

    .no-feedback {
        text-align: center;
        padding: 50px;
        color: #636e72;
        background: #f8f9fa;
    }

    .no-feedback i {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
        opacity: 0.5;
        color: #74b9ff;
    }

    .feedback-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card i {
        font-size: 2.5rem;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #74b9ff, #6c5ce7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #636e72;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .container {
            padding: 0 10px;
        }
        
        .feedback-form {
            padding: 25px;
        }
        
        .page-header h1 {
            font-size: 2.2rem;
            flex-direction: column;
            gap: 10px;
        }
        
        .form-header {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .table-container {
            font-size: 0.85rem;
        }
        
        th, td {
            padding: 12px 8px;
        }
        
        .action-buttons {
            flex-direction: column;
        }

        .feedback-stats {
            grid-template-columns: 1fr;
        }
    }

    .form-subtitle {
        color: #636e72;
        font-size: 0.95rem;
        margin-bottom: 20px;
        font-style: italic;
    }
</style>
</head>
<body>
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-comments"></i>
            Feedback Center
        </h1>
        <p>Share your thoughts and help us improve our services</p>
    </div>

    <?php
    // Get feedback count for stats
    $countQuery = "SELECT COUNT(*) as total_feedback FROM tbl_feedback WHERE user_id = '".$_SESSION["uid"]."'";
    $countResult = $conn->query($countQuery);
    $totalFeedback = $countResult->fetch_assoc()['total_feedback'];
    ?>

    <div class="feedback-stats">
        <div class="stat-card">
            <i class="fas fa-comment-dots"></i>
            <div class="stat-number"><?php echo $totalFeedback; ?></div>
            <div class="stat-label">Total Feedback</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-heart"></i>
            <div class="stat-number">Your Voice</div>
            <div class="stat-label">Matters to Us</div>
        </div>
    </div>

    <div class="feedback-form">
        <div class="form-header">
            <div class="icon-wrapper">
                <i class="fas fa-pen-fancy"></i>
            </div>
            <div>
                <h2><?php echo ($uid != "") ? "Edit Your Feedback" : "Share Your Feedback"; ?></h2>
                <p class="form-subtitle">Your feedback helps us serve you better</p>
            </div>
        </div>

        <form id="form1" name="form1" method="post" action="">
            <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $uid?>"/>
            
            <div class="form-group">
                <label for="txt_condent">
                    <i class="fas fa-message"></i>
                    Your Feedback
                </label>
                <textarea name="txt_condent" id="txt_condent" class="form-control" required placeholder="Please share your thoughts, suggestions, or experiences with us..."><?php echo htmlspecialchars($econtent)?></textarea>
            </div>

            <div class="form-group" style="text-align: center;">
                <button type="submit" name="btn_submit" id="btn_submit" class="btn">
                    <i class="fas fa-paper-plane"></i> 
                    <?php echo ($uid != "") ? "Update Feedback" : "Submit Feedback"; ?>
                </button>
            </div>
        </form>
    </div>

    <div class="feedback-table">
        <div class="table-header">
            <i class="fas fa-history"></i>
            <h2>Your Feedback History</h2>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> S.No</th>
                        <th><i class="fas fa-comment"></i> Content</th>
                        <th><i class="fas fa-calendar-alt"></i> Date & Time</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $SelQry="select * from tbl_feedback where user_id = '".$_SESSION["uid"]."' ORDER BY feedback_datetime DESC";
                    $result=$conn->query($SelQry);
                    $i=0;
                    if($result->num_rows > 0) {
                        while($data = $result->fetch_assoc())
                        {
                            $i++;
                    ?>
                    <tr>
                        <td><strong><?php echo $i?></strong></td>
                        <td class="content-cell"><?php echo htmlspecialchars($data['feedback_condent'])?></td>
                        <td class="datetime-cell">
                            <i class="fas fa-clock"></i>
                            <?php echo date('M j, Y', strtotime($data['feedback_datetime']))?><br>
                            <small><?php echo date('g:i A', strtotime($data['feedback_datetime']))?></small>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="FeedbackUser.php?eid=<?php echo $data['feedback_id']?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="FeedbackUser.php?did=<?php echo $data['feedback_id']?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this feedback?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="4" class="no-feedback">
                            <i class="fas fa-comment-slash"></i>
                            <div style="font-size: 1.1rem; margin-top: 10px;">No feedback submitted yet.</div>
                            <div style="color: #74b9ff; margin-top: 5px;">Be the first to share your thoughts!</div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include("footer.php")?>
</body>
</html>