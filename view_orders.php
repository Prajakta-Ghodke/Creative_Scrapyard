<?php
session_start();

if(!isset($_SESSION['login_id'])){
    header("Location: login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include('header.php');
include("process/connection.php");

$login_id = $_SESSION['login_id'];
$count = 1;

// Query based on role
if($_SESSION['role_id'] == 0){
    $querry = "SELECT * FROM order_info";
} else {
    $querry = "SELECT * FROM order_info WHERE order_by='$login_id'";
}

$result = mysqli_query($conn, $querry);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}
?>

<main id="main" class="main">

<div class="pagetitle">
  <h1>View Orders</h1>
</div>

<section class="section">
<div class="row">
<div class="col-lg-12">

<div class="card">
<div class="card-body">
<h5 class="card-title">View Orders</h5>

<table class="table datatable">
<thead>
<tr>
<th>Sr.no</th>
<th>Product Name</th>
<th>Company Name</th>
<th>Product Price</th>
<th>Name</th>
<th>Mobile No</th>
<th>Address</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
if(mysqli_num_rows($result) == 0){
    echo "<tr><td colspan='8'>No Orders Found</td></tr>";
}

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $count; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['company_name']; ?></td>
<td><?php echo $row['product_price']; ?></td>
<td><?php echo $row['cust_name']; ?></td>
<td><?php echo $row['cust_mobile']; ?></td>
<td><?php echo $row['cust_address']; ?></td>

<td>
    <a href="edit_orders.php?id=<?php echo $row['id']; ?>">Edit</a>

    <?php if($_SESSION['role_id']==0){ ?>
        <button onclick="openModal(<?php echo $row['id']; ?>)">Status</button>
    <?php } ?>

    <a href="delete_orders.php?id=<?php echo $row['id']; ?>" 
       onclick="return confirm('Delete this order?')">Delete</a>
</td>

</tr>

<?php 
$count++; 
} 
?>

</tbody>
</table>

</div>
</div>

</div>
</div>
</section>

<?php mysqli_close($conn); ?>

</main>


<!-- Hidden input (ONLY ONCE) -->
<input type="hidden" id="cid">


<!-- Modal -->
<div class="modal fade" id="order_form">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5>Order Status</h5>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<select id="order_status" class="form-control"
onchange="if(this.value=='Rejected'){$('#r_div').show();}else{$('#r_div').hide();}">
<option>Select Status</option>
<option value="Approved">Approve</option>
<option value="Rejected">Reject</option>
</select>

<div id="r_div" style="display:none;">
<textarea id="message-text" class="form-control" placeholder="Reason"></textarea>
</div>

</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-dismiss="modal">Close</button>
<button class="btn btn-primary" onclick="getOrder()">Send</button>
</div>

</div>
</div>
</div>


<?php include('footer.php'); ?>


<!-- ✅ jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function openModal(id){
    $('#cid').val(id);
    $('#order_form').modal('show');
}

function getOrder(){
    let order_status = $("#order_status").val();
    let reason = $('#message-text').val();
    let cid = $('#cid').val();

    $.ajax({
        type: "POST",
        url: "ajax_call.php",
        data: {
            order_status: order_status,
            reason: reason,
            cid: cid
        },
        success: function(){
            alert("Order Updated Successfully");
            location.reload();
        }
    });
}
</script>