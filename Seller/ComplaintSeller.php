<?php 
include("header.php");
include("../Assets/Connection/Connection.php");

$seller_id = $_SESSION["sid"];

if (isset($_POST["btn_submit"])) 
{      
    
    $title = $_POST["txt_title"];
    $content = $_POST["txt_condent"]; 
	$hid=$_POST["txt_hidden"];
	if($hid =="")
	{
    $insertquery = "INSERT INTO tbl_complaint(complaint_title, complaint_content,seller_id) 
                    VALUES('" . $title . "', '" . $content . "', '" . $seller_id . "')";

    if($conn -> query($insertquery))
	{
		?>
		<script>
		alert("Inserted");
		window.location="ComplaintSeller.php";
        </script>
		<?php
	}
	}
	else 
	{
        $updateQuery = "update tbl_complaint set complaint_title = '".$title."' ,complaint_content = '".$content."', seller_id = '".$seller_id."' where complaint_id = '".$hid."'";
		if($conn -> query($updateQuery))
		{
		   ?>
		<script>
		alert("Updated");
		window.location="ComplaintSeller.php";
        </script>
		<?php
		}
    }
}
?>

<?php 

if(isset($_GET["did"]))
{
	
	$deleteQuery = "delete from tbl_complaint where complaint_id = '".$_GET["did"]."'";
	
	if($conn -> query($deleteQuery))
	{
		?>
		<script>
		alert("Deleted");
		window.location="ComplaintSeller.php";
        </script>
		<?php
		}
	
	
	}

?>

<?php
$sid="";
$ename="";
$econtent="";
if(isset($_GET["eid"]))
{
	$select = "select * from tbl_complaint where complaint_id = '".$_GET["eid"]."'";
	$selRow = $conn -> query($select);
	if($selData = $selRow-> fetch_assoc())
	{
		$sid = $selData["complaint_id"];
		$ename = $selData["complaint_title"];
		$econtent = $selData["complaint_content"];
	}
	
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title>Seller::Complaint</title>
    <style>
        :root {
            --bg-primary: #121212;
            --bg-secondary: #1e1e1e;
            --bg-tertiary: #2d2d2d;
            --text-primary: #e0e0e0;
            --text-secondary: #a0a0a0;
            --accent-color: #7e57c2;
            --accent-hover: #9575cd;
            --danger-color: #cf6679;
            --success-color: #03dac6;
            --border-color: #424242;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .page-title {
            text-align: center;
            margin-bottom: 30px;
            color: var(--text-primary);
            font-size: 2.2rem;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .card {
            background-color: var(--bg-secondary);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .form-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .form-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .form-table tr:last-child td {
            border-bottom: none;
        }
        
        input[type="text"], 
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            background-color: var(--bg-tertiary);
            color: var(--text-primary);
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus, 
        textarea:focus {
            outline: none;
            border-color: var(--accent-color);
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.2s;
        }
        
        .btn-primary {
            background-color: var(--accent-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background-color: var(--danger-color);
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-edit {
            background-color: var(--accent-color);
            color: white;
            padding: 8px 16px;
            font-size: 14px;
            margin-right: 8px;
        }
        
        .complaints-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: var(--bg-secondary);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .complaints-table th, 
        .complaints-table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        
        .complaints-table th {
            background-color: var(--bg-tertiary);
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .complaints-table tr:last-child td {
            border-bottom: none;
        }
        
        .complaints-table tr:hover {
            background-color: var(--bg-tertiary);
        }
        
        .action-cell {
            display: flex;
            gap: 10px;
        }
        
        .no-complaints {
            text-align: center;
            padding: 30px;
            color: var(--text-secondary);
            font-style: italic;
        }
        
        .reply-content {
            color: var(--success-color);
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .complaints-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-cell {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="page-title">Complaint Management</h1>
        
        <div class="card">
            <form id="form1" name="form1" method="post" action="">
                <table class="form-table">
                    <tr>
                        <td width="120">Title</td>
                        <td>
                            <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $sid?>"/>
                            <input type="text" name="txt_title" id="txt_title" required value="<?php echo $ename?>" placeholder="Enter complaint title" />
                        </td>
                    </tr>
                    <tr>
                        <td>Content</td>
                        <td>
                            <textarea name="txt_condent" id="txt_condent" required placeholder="Describe your complaint in detail"><?php echo $econtent?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;">
                            <input type="submit" class="btn btn-primary" name="btn_submit" id="btn_submit" value="<?php echo ($sid ? 'Update' : 'Submit') ?>" />
                        </td>
                    </tr>
                </table>
            </form>
        </div>
        
        <div class="card">
            <h2 style="margin-bottom: 20px;">Your Complaints</h2>
            
            <?php
            $SelQry = "select * from tbl_complaint where seller_id = '".$_SESSION["sid"]."'";
            $result = $conn->query($SelQry);
            
            if ($result->num_rows > 0) {
            ?>
            <table class="complaints-table">
                <tr>
                    <th>SI No</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Reply</th>
                    <th>Action</th>
                </tr>
                
                <?php
                $i = 0;
                while($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i?></td>
                    <td><?php echo htmlspecialchars($data['complaint_title'])?></td>
                    <td><?php echo htmlspecialchars($data['complaint_content'])?></td>
                    <td class="reply-content"><?php echo $data['complaint_reply'] ? htmlspecialchars($data['complaint_reply']) : 'No reply yet'?></td>
                    <td class="action-cell">
                        <a href="ComplaintSeller.php?eid=<?php echo $data['complaint_id']?>" class="btn btn-edit">Edit</a>
                        <a href="ComplaintSeller.php?did=<?php echo $data['complaint_id']?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this complaint?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
            <?php } else { ?>
                <p class="no-complaints">You haven't submitted any complaints yet.</p>
            <?php } ?>
        </div>
    </div>
    <?php include("footer.php"); ?>
