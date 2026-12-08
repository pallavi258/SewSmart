=<?php
session_start(); 

include 'connects.php';


//delete customer
if(isset($_GET['dlr']))
{
	$mysqli=connectdb();
	$dlr=test_input($_GET['dlr']);
	$query = "delete from customer where cust_id=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$dlr);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:view_all_customer.php");
}

//delete tailor
if(isset($_GET['tlr']))
{
	$mysqli=connectdb();
	$tlr=test_input($_GET['tlr']);
	$query = "delete from tailor where tailor_id=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$tlr);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:view_all_tailors.php");
}


//delete orders 
if(isset($_GET['fed']))
{
	$mysqli=connectdb();
	$fed=test_input($_GET['fed']);
	$query = "delete from feedback where f_id=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$fed);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:view_all_feedback.php");
}


if(isset($_GET['tai']))
{
	$mysqli=connectdb();
	$tai=test_input($_GET['tai']);
	$query = "delete from tailor where tailor_id=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$tai);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:manage_tailors.php");
}


if(isset($_GET['mde']))
{
	$mysqli=connectdb();
	$mde=test_input($_GET['mde']);
	$query = "delete from designs where design_id=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$mde);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:manage_designs.php");
}







if (isset($_GET['completeid'])) {
    $completeid = test_input($_GET['completeid']);
    $mysqli = connectdb();

    // Get the order date for the given order_id
    $orderQuery = "SELECT order_date FROM orders WHERE order_id = ?";
    $orderStmt = $mysqli->prepare($orderQuery);
    $orderStmt->bind_param('i', $completeid);
    $orderStmt->execute();
    $orderStmt->bind_result($order_date);
    $orderStmt->fetch();
    $orderStmt->close();

    // Check if it's overdue (more than 5 days past order_date)
    $isOverdue = false;
    if ($order_date) {
        $deadline = date('Y-m-d', strtotime($order_date . ' +5 days'));
        $today = date('Y-m-d');
        if ($today > $deadline) {
            $isOverdue = true;
        }
    }

    // Update status to 'Completed'
    $updateQuery = "UPDATE assigned SET status = 'Completed' WHERE order_id = ?";
    $updateStmt = $mysqli->prepare($updateQuery);
    $updateStmt->bind_param('i', $completeid);

    if (!$updateStmt->execute()) {
        die('Error: (' . $mysqli->errno . ') ' . $mysqli->error);
    }

    // Show alert and redirect
    if ($isOverdue) {
        echo "<script>
                alert('Warning: This order was completed after the deadline.');
                setTimeout(function() {
                    window.location.href = 'tailor_orders.php';
                }, 1000);
              </script>";
    } else {
        header("Location: tailor_orders.php");
        exit();
    }
}









if(isset($_GET['rno']))
{
	$mysqli=connectdb();
	$rno=test_input($_GET['rno']);
	$query = "delete from rentdetail where rno=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$rno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:viewBookedBikes.php");
}


if(isset($_GET['bno']))
{
	$mysqli=connectdb();
	$bno=test_input($_GET['bno']);
	$query = "delete from uploadbike where bno=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$bno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:viewallbike.php");
}

if(isset($_GET['rd']))
{
	$mysqli=connectdb();
	$rd=test_input($_GET['rd']);
	$query = "delete from rentdetail where rd=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$rd);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:viewallbooking.php");
}


//delete feedback
if(isset($_GET['slno']))
{
	$slno=test_input($_GET['slno']);
	$mysqli=connectdb();
	$query = "delete from feedback where slno=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('s',$slno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:user_feedback.php");
}


//deleting recievers
if(isset($_GET['recno']))
{
	$recno=test_input($_GET['recno']);
	$mysqli=connectdb();
	$query = "delete from registration where userid=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$recno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:viewreciever.php");
}

//deleting feedback 

if(isset($_GET['userid']))
{
	$fno=test_input($_GET['userid']);
	$mysqli=connectdb();
	$query = "delete from feedback where userid=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$userid);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:view_feedback.php");
}

//deleting donations

if(isset($_GET['ano']))
{
	$ano=test_input($_GET['ano']);
	$mysqli=connectdb();
	$query = "delete from donations where ano=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$ano);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:viewdonationsadmin.php");
}

//requesting
if(isset($_GET['d_id']))
{
	
	$d_id=test_input($_GET['d_id']);
	$r_date=date('yy-m-d');
	$r_time=date('h:i:sa');
	$mysqli=connectdb();
	
	$query=" INSERT INTO d_request(userid,d_id,r_date,r_time) VALUES(?,?,?,?) ";
	$statement = $mysqli->prepare($query);
	$statement->bind_param('siss',$_SESSION['USERID'],$d_id,$r_date,$r_time);
	if($statement->execute())
	{
		echo '<script type="text/javascript"> window.location="home_r.html"; </script>';
	}
	else
	{
		 echo '<script type="text/javascript"> alert("Error In Request"); </script>';
	}
	
	
}
	
//deleting requests by recievers
	
if(isset($_GET['rno']))
{
	$rno=test_input($_GET['rno']);
	$mysqli=connectdb();
	$query = "delete from d_request where rno=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$rno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:viewRequestedFood.php");
}
	
//deleting donated food

if(isset($_GET['did']))
{
	$d_id=test_input($_GET['did']);
	$mysqli=connectdb();
	$query = "delete from d_item where d_id=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$d_id);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:DonatedFood.php");
}
	
//deleting requests by donor
	
if(isset($_GET['rid']))
{
	$rno=test_input($_GET['rid']);
	$mysqli=connectdb();
	$query = "delete from d_request where rno=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$rno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:RequestedFood.php");
}

	
//granting requests by donor
	
if(isset($_GET['grantid']))
{
	$grantid=test_input($_GET['grantid']);
	$mysqli=connectdb();
	
	$query1 = "update d_item set  dstatus=1 where d_id='".$grantid."'";
	$statement1 = $mysqli->prepare($query1);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement1->execute();

	
	$query = "update d_request set comment='This item is granted to you! Congrats... Please collect it.', status=1 where rno=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$grantid);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:RequestedFood.php");
}


//denying requests by donor
	
if(isset($_GET['denyid']))
{
	
	$denyid=test_input($_GET['denyid']);
	$mysqli=connectdb();

	$query = "update d_request set comment='This item is not granted to you! Sorry!!!', status=2 where rno=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$denyid);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:RequestedFood.php");
}

//deleting subscribtion

if(isset($_GET['sno']))
{
	$sno=test_input($_GET['sno']);
	$mysqli=connectdb();
	$query = "delete from subscribe where sno=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$sno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:viewsubscribe.php");
}

//deleting other feedbacks

if(isset($_GET['no']))
{
	$no=test_input($_GET['no']);
	$mysqli=connectdb();
	$query = "delete from feedback where no=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$no);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->errno .') '. $mysqli->error);
	}
	header("location:viewsubscribe.php");
}


function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>