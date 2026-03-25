<?php 
include("header.php");
include("../Assets/Connection/Connection.php");

$seller_id = $_SESSION["sid"];

if (isset($_POST["btn_submit"])) 
{      
    
    $content = $_POST["txt_condent"]; 
	$hid=$_POST["txt_hidden"];
	if($hid =="")
	{
    $insertquery = "INSERT INTO tbl_feedback(feedback_condent,feedback_datetime,seller_id) 
                    VALUES('" . $content . "',CURRENT_TIMESTAMP, '" . $seller_id . "')";

    if($conn -> query($insertquery))
	{
		?>
		<script>
		alert("Inserted");
		window.location="FeedbackSeller.php";
        </script>
		<?php
	}
	}
	else 
	{
        $updateQuery = "update tbl_feedback set feedback_datetime =CURRENT_TIMESTAMP,feedback_condent = '".$content."', seller_id = '".$seller_id."' where feedback_id = '".$hid."'";
		if($conn -> query($updateQuery))
		{
		   ?>
		<script>
		alert("Updated");
		window.location="FeedbackSeller.php";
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
		window.location="FeedbackSeller.php";
        </script>
		<?php
		}
	
	
	}

?>

<?php
$sid="";
$econtent="";
if(isset($_GET["eid"]))
{
	$select = "select * from tbl_feedback where feedback_id='".$_GET["eid"]."'";
	$selRow = $conn -> query($select);
	if($selData = $selRow-> fetch_assoc())
	{
		$sid = $selData["feedback_id"];
		$econtent = $selData["feedback_condent"];
	}
	
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Seller :: Feedback</title>
<style>
    :root {
        --dark-bg: #121212;
        --dark-surface: #1e1e1e;
        --dark-primary: #bb86fc;
        --dark-primary-variant: #3700b3;
        --dark-secondary: #03dac6;
        --dark-text: #e0e0e0;
        --dark-text-secondary: #a0a0a0;
        --dark-error: #cf6679;
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
        background-color: var(--dark-bg);
        color: var(--dark-text);
        min-height: 100vh;
        padding: 20px;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid #333;
    }
    
    .header h1 {
        color: var(--dark-primary);
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    
    .card {
        background-color: var(--dark-surface);
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        padding: 25px;
        margin-bottom: 30px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    label {
        display: block;
        margin-bottom: 8px;
        color: var(--dark-text-secondary);
    }
    
    textarea {
        width: 100%;
        padding: 12px;
        background-color: #2c2c2c;
        border: 1px solid #444;
        border-radius: 4px;
        color: var(--dark-text);
        font-size: 16px;
        resize: vertical;
        min-height: 120px;
    }
    
    textarea:focus {
        outline: none;
        border-color: var(--dark-primary);
    }
    
    .btn {
        background-color: var(--dark-primary);
        color: #121212;
        border: none;
        padding: 12px 24px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    
    .btn:hover {
        background-color: var(--dark-primary-variant);
    }
    
    .btn-center {
        display: block;
        margin: 0 auto;
    }
    
    .feedback-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    
    .feedback-table th, 
    .feedback-table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #333;
    }
    
    .feedback-table th {
        background-color: #1a1a1a;
        color: var(--dark-primary);
        font-weight: 600;
    }
    
    .feedback-table tr:hover {
        background-color: #252525;
    }
    
    .action-links a {
        color: var(--dark-secondary);
        text-decoration: none;
        margin-right: 15px;
        transition: color 0.3s;
    }
    
    .action-links a:hover {
        color: #00fff2;
        text-decoration: underline;
    }
    
    .empty-state {
        text-align: center;
        padding: 40px;
        color: var(--dark-text-secondary);
    }
</style>
</head>

<body>
<div class="container">
    <div class="header">
        <h1>Feedback Management</h1>
        <p>Share your thoughts and suggestions with us</p>
    </div>
    
    <div class="card">
        <form id="form1" name="form1" method="post" action="">
            <div class="form-group">
                <label for="txt_condent">Feedback Content</label>
                <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $sid?>"/>
                <textarea name="txt_condent" id="txt_condent" placeholder="Enter your feedback here..." required><?php echo $econtent?></textarea>
            </div>
            
            <div class="form-group" style="text-align: center;">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-center" />
            </div>
        </form>
    </div>
    
    <div class="card">
        <h2 style="margin-bottom: 20px; color: var(--dark-primary);">Your Feedback History</h2>
        
        <?php
        $SelQry = "select * from tbl_feedback where seller_id = '".$_SESSION["sid"]."'";
        $result = $conn->query($SelQry);
        
        if($result->num_rows > 0) {
        ?>
        <table class="feedback-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Content</th>
                    <th>Date & Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                while($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i?></td>
                    <td><?php echo $data['feedback_condent']?></td>
                    <td><?php echo $data['feedback_datetime']?></td>
                    <td class="action-links">
                        <a href="FeedbackSeller.php?eid=<?php echo $data['feedback_id']?>">Edit</a>
                        <a href="FeedbackSeller.php?did=<?php echo $data['feedback_id']?>" onclick="return confirm('Are you sure you want to delete this feedback?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
            <div class="empty-state">
                <p>You haven't submitted any feedback yet.</p>
            </div>
        <?php } ?>
    </div>
</div>

<script>
    // Add confirmation for delete action
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('.action-links a[href*="did="]');
        deleteLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this feedback?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
<?php include("footer.php"); ?>
</body>
</html>