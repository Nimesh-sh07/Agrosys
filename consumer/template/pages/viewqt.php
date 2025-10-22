<?php 
include '../../../config.php';
$ad=new Admin();
$id=$_GET['id'];
$stmt=$ad->ret("SELECT * FROM `quotation` INNER JOIN `consumer` ON quotation.c_id=consumer.c_id WHERE quotation.q_id='$id'");
$row=$stmt->fetch(PDO::FETCH_ASSOC);

?>




<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Agrosys</title>
	<link rel="stylesheet" type="text/css" href="employee/bill.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	
	
	<!-- Font Awesome -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
  rel="stylesheet"
/>
<!-- Google Fonts -->
<link
  href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
  rel="stylesheet"
/>
<!-- MDB -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.3.1/mdb.min.css"
  rel="stylesheet"
/>
</head>
<body>
	<h1 style="text-align: left;margin-left: 70px;margin-top: 20px;margin-bottom: 20px;color: brown;">Quotation </h1>
	<div class="container">
<div class="row gutters">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body p-0">
					<div class="invoice-container">
						<div class="invoice-header">
							<!-- Row start -->
							<div class="row gutters">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
									<div class="custom-actions-btns mb-5" style="margin-top:20px;margin-left: 20px;">
										<a href="#" class="btn btn-primary" download="viewqt.html">
											<i class="icon-download"></i> Download
										</a>
										<a href="#" class="btn btn-secondary" onclick="window.print()">
											<i class="icon-printer"></i> Print
										</a>
									</div>
								</div>
							</div>
							<!-- Row end -->
							<!-- Row start -->
							<img src="../images/aglogo.png" width="100px" height="100px" style="margin-top:20px;margin-left: 20px;border: 1px;border-radius: 10px;">
							<div class="row gutters">

								<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6" style="margin-top:20px;margin-left: 20px;">
									<h3 style="color: brown;">Agrosys</h3>

									
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6" style="margin-top:-120px;margin-left: 660px;">
									<address class="text-right">
										<?php echo $row['c_address']; ?><br>
										<?php echo $row['c_email']; ?><br>
										<?php echo $row['c_phone']; ?>
									</address>
								</div>
							</div>
							<!-- Row end -->
							<!-- Row start -->
							<div class="row gutters" style="background-color:lightseagreen;margin-left: 10px;margin-right: 10px;">
								<div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
									<div class="invoice-details" style="margin-top:20px;">
										<address>
											Quotation To:
											<br>
											Admin<br>
											
											Shivanagara, kavoor, Mangalore 575015<br>
											admin@gmail.com<br>
											+91 7338328543
										</address>
									</div>
								</div>
								<div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
									<div class="invoice-details" style="margin-top:20px;">
										<div class="invoice-num">
											Quotation Details:
											<div>Quotation Number - <?php echo  $row['quote_no']; ?><br></div>
											<div>Valid Date From:<?php $ndate=$row['qdate'];
											$new=date('d-m-y',strtotime($ndate));
											echo $new; ?><br></div>
										</div>
									</div>	

								</div>
							</div>
							<p style="margin-top: 20px;margin-left: 20px;">This Quotation is Prepared By:	<?php echo $row['c_name']; ?></p>
							<!-- Row end -->
						</div>
						<div class="invoice-body" style="margin-left: 10px;margin-right: 10px;">
							<!-- Row start -->
							<div class="row gutters">
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="table-responsive">
										<table class="table custom-table m-0" style="">
											<thead style="background-color: lightseagreen;">
												<tr>
													<th>Item Description</th>
													<th>Quantity</th>
													<th>Unit Price</th>
													<th>Total</th>
												</tr>
											</thead>
											<tbody >
												<tr style="background-color: lightgray;">
													<td>
														<?php echo $row['item_desc']; ?>
														
														
													</td>
													<td><?php echo $row['qty']; ?></td>
													<td><?php echo $row['unit_price']; ?></td>
													<td><?php echo $row['total']; ?></td>
												</tr>
												<tr style="background-color:lightsteelblue;">
													<td>&nbsp;</td>
													<td colspan="2">
														<!-- <p>
															Subtotal<br>
															Shipping &amp; Handling<br>
															Tax<br>
														</p> -->
														<h5 class="text-success"><strong>Sub Total</strong></h5>
													</td>			
													<td>
														<!-- <p>
															$5000.00<br>
															$100.00<br>
															$49.00<br>
														</p> -->
														<h5 class="text-success"><strong><?php echo $row['total']; ?> </strong></h5>
													</td>
												</tr>
												<tr style="background-color:lightsteelblue;">
													<td>&nbsp;</td>
													<td colspan="2">
														<!-- <p>
															Subtotal<br>
															Shipping &amp; Handling<br>
															Tax<br>
														</p> -->
														<h5 class="text-success"><strong>GST</strong></h5>
													</td>			
													<td>
														<!-- <p>
															$5000.00<br>
															$100.00<br>
															$49.00<br>
														</p> -->
														<h5 class="text-success"><strong><?php echo $row['grand_total']; ?> </strong></h5>
													</td>
												</tr>
												
												
												<tr style="background-color:lightsteelblue;">
													<td>&nbsp;</td>
													<td colspan="2">
														<!-- <p>
															Subtotal<br>
															Shipping &amp; Handling<br>
															Tax<br>
														</p> -->
														<h5 class="text-success"><strong>Grand Total</strong></h5>
													</td>			
													<td>
														<!-- <p>
															$5000.00<br>
															$100.00<br>
															$49.00<br>
														</p> -->
														<h5 class="text-success"><strong><?php echo $row['grand_total']; ?> </strong></h5>
													</td>
												</tr>
											</tbody>
										</table>
										<div style="margin-top: 20px;">
							<h5 style="background-color:lightseagreen;">Terms And Conditions</h5>
							<p>1.Customer will be billed after indicating acceptence of this quote </p>
							<p>2.Payment will be due prior t0 delivery of service and goods</p>
							<p>To accept this quotation please sign here and return </p>
							<p>If you have quaries about this quotation. Contact <?php echo $row['c_phone']; ?> </p>
						</div>



									</div>

										<!-- <a style="margin-top:50px;" class="btn btn-outline-success" href="viewquote.php">Back</a> -->
								</div>

							</div>
							<!-- Row end -->
						</div>
						
						<div class="invoice-footer">
							Thank you for your Business.
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- MDB -->
<script
  type="text/javascript"
  src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.3.1/mdb.min.js"
></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>