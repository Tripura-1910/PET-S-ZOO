<?php
include("../db/config.php");
?>
<option>..select subcategory..</option>
<?php
$SelQry = "Select *from categories where category_id='" . $_GET['did'] . "'";
$result = $conn->query($SelQry);
while ($row = $result->fetch_assoc()) {
	?>
	<option value="<?php echo $row["category_id"] ?>">
		<?php echo $row["category_name"] ?>
	</option>
	<?php
}
?>