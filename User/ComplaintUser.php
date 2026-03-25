<?php
include("header.php");
include("../Assets/Connection/Connection.php");
$user_id = $_SESSION["uid"];
if (isset($_POST["btn_submit"]))
{      
   
    $title = $_POST["txt_title"];
    $content = $_POST["txt_condent"];
  $hid=$_POST["txt_hidden"];
  if($hid =="")
  {
    $insertquery = "INSERT INTO tbl_complaint(complaint_title, complaint_content,user_id)
                    VALUES('" . $title . "', '" . $content . "', '" . $user_id . "')";
    if($conn -> query($insertquery))
  {
    ?>
    <script>
    alert("Inserted");
    window.location="ComplaintUser.php";
        </script>
    <?php
  }
  }
  else
  {
        $updateQuery = "update tbl_complaint set complaint_title = '".$title."' ,complaint_content = '".$content."', user_id = '".$user_id."' where complaint_id = '".$hid."'";
    if($conn -> query($updateQuery))
    {
       ?>
    <script>
    alert("Updated");
    window.location="ComplaintUser.php";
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
    window.location="ComplaintUser.php";
        </script>
    <?php
    }
 
 
  }
?>
<?php
$eid="";
$ename="";
$econtent="";
if(isset($_GET["eid"]))
{
  $select = "select * from tbl_complaint where complaint_id = '".$_GET["eid"]."'";
  $selRow = $conn -> query($select);
  if($selData = $selRow-> fetch_assoc())
  {
    $eid = $selData["complaint_id"];
    $ename = $selData["complaint_title"];
    $econtent = $selData["complaint_content"];
  }
 
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User::Complaint</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        font-size: 2.5rem;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .page-header p {
        color: rgba(255,255,255,0.9);
        font-size: 1.1rem;
    }

    .complaint-form {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        padding: 30px;
        margin-bottom: 30px;
        backdrop-filter: blur(10px);
    }

    .form-header {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .form-header i {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1.5rem;
    }

    .form-header h2 {
        color: #333;
        font-size: 1.5rem;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #555;
        font-weight: 600;
        font-size: 1rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e1e5e9;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fafafa;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    .btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn:active {
        transform: translateY(0);
    }

    .complaints-table {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        overflow: hidden;
    }

    .table-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 30px;
        display: flex;
        align-items: center;
    }

    .table-header i {
        margin-right: 15px;
        font-size: 1.5rem;
    }

    .table-header h2 {
        font-size: 1.5rem;
        margin: 0;
    }

    .table-container {
        overflow-x: auto;
        max-height: 600px;
        overflow-y: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
    }

    th {
        background: #f8f9fa;
        color: #555;
        font-weight: 600;
        padding: 15px 12px;
        text-align: left;
        border-bottom: 2px solid #e1e5e9;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    td {
        padding: 15px 12px;
        border-bottom: 1px solid #e1e5e9;
        vertical-align: top;
    }

    tr:hover {
        background: #f8f9fa;
    }

    .content-cell {
        max-width: 200px;
        word-wrap: break-word;
        line-height: 1.4;
    }

    .reply-cell {
        max-width: 250px;
        word-wrap: break-word;
        line-height: 1.4;
        color: #666;
        font-style: italic;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-edit, .btn-delete {
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-edit {
        background: #28a745;
        color: white;
    }

    .btn-edit:hover {
        background: #218838;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background: #c82333;
        transform: translateY(-1px);
    }

    .no-complaints {
        text-align: center;
        padding: 40px;
        color: #666;
        font-style: italic;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-replied {
        background: #d4edda;
        color: #155724;
    }

    @media (max-width: 768px) {
        .container {
            padding: 0 10px;
        }
        
        .complaint-form {
            padding: 20px;
        }
        
        .page-header h1 {
            font-size: 2rem;
        }
        
        .table-container {
            font-size: 0.85rem;
        }
        
        th, td {
            padding: 10px 8px;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }
</style>
</head>
<body>
<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-exclamation-triangle"></i> Complaint Management</h1>
        <p>Submit and track your complaints efficiently</p>
    </div>

    <div class="complaint-form">
        <div class="form-header">
            <i class="fas fa-edit"></i>
            <h2><?php echo ($eid != "") ? "Edit Complaint" : "Submit New Complaint"; ?></h2>
        </div>

        <form id="form1" name="form1" method="post" action="">
            <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $eid?>"/>
            
            <div class="form-group">
                <label for="txt_title"><i class="fas fa-heading"></i> Complaint Title</label>
                <input type="text" name="txt_title" id="txt_title" class="form-control" required value="<?php echo $ename?>" placeholder="Enter a descriptive title for your complaint" />
            </div>

            <div class="form-group">
                <label for="txt_condent"><i class="fas fa-align-left"></i> Complaint Details</label>
                <textarea name="txt_condent" id="txt_condent" class="form-control" required placeholder="Describe your complaint in detail..."><?php echo $econtent?></textarea>
            </div>

            <div class="form-group" style="text-align: center;">
                <button type="submit" name="btn_submit" id="btn_submit" class="btn">
                    <i class="fas fa-paper-plane"></i> 
                    <?php echo ($eid != "") ? "Update Complaint" : "Submit Complaint"; ?>
                </button>
            </div>
        </form>
    </div>

    <div class="complaints-table">
        <div class="table-header">
            <i class="fas fa-list"></i>
            <h2>Your Complaints History</h2>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> S.No</th>
                        <th><i class="fas fa-heading"></i> Title</th>
                        <th><i class="fas fa-align-left"></i> Content</th>
                        <th><i class="fas fa-reply"></i> Reply</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $SelQry="select * from tbl_complaint where user_id = '".$_SESSION["uid"]."'";
                    $result=$conn->query($SelQry);
                    $i=0;
                    if($result->num_rows > 0) {
                        while($data = $result->fetch_assoc())
                        {
                            $i++;
                    ?>
                    <tr>
                        <td><strong><?php echo $i?></strong></td>
                        <td><strong><?php echo htmlspecialchars($data['complaint_title'])?></strong></td>
                        <td class="content-cell"><?php echo htmlspecialchars($data['complaint_content'])?></td>
                        <td class="reply-cell">
                            <?php 
                            if(!empty($data['complaint_reply'])) {
                                echo '<span class="status-badge status-replied">Replied</span><br><br>';
                                echo htmlspecialchars($data['complaint_reply']);
                            } else {
                                echo '<span class="status-badge status-pending">Pending</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="ComplaintUser.php?eid=<?php echo $data['complaint_id']?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="ComplaintUser.php?did=<?php echo $data['complaint_id']?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this complaint?')">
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
                        <td colspan="5" class="no-complaints">
                            <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; display: block; opacity: 0.5;"></i>
                            No complaints found. Submit your first complaint above.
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