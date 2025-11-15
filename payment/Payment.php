<?php
ob_start(); // Start output buffering
include("../includes/db/config.php"); // Include the database connection file
session_start();

$total_amount = $_SESSION['total_amount'];


$selQry = "SELECT * FROM user_orders WHERE order_id = '" . $_SESSION['order_id'] . "'";
$selRes = $conn->query($selQry);
$selRow = $selRes->fetch_assoc();
if (isset($_POST['btn_pay'])) {
    $myQry = "UPDATE order_items SET payment_status  = 'Paid via Card' WHERE order_id = '" . $_SESSION['order_id'] . "'";
    $newQry = "UPDATE order_items SET delivery_status  = 'Pending' WHERE order_id = '" . $_SESSION['order_id'] . "'";
    $upQry = "UPDATE user_orders SET payment_status  = 'Paid' WHERE order_id = '" . $_SESSION['order_id'] . "'";
    $upRes = $conn->query($upQry);
    $myQry = $conn->query($myQry);
    $newQry = $conn->query($newQry);
    $product_id = intval($_POST['product_id']);
    if ($upRes) {
        echo "<script>alert('Payment Successful'); window.location='load.php';</script>";
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petszoo-Payment Gateway</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="card.css">
</head>

<body>
    <div class="payment-container">

        <div class="payment-card">
            <div class="card-header">
                <h3>Pet's zoo secure payment</h3>
                <p>Complete your purchase with our secure payment system</p>
            </div>

            <div class="card-body">
                <div class="card p-4 mb-4 border-0 shadow-sm">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-shield-alt text-success fs-3"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 fs-6 fw-bold">Secure Payment</h5>
                            <p class="mb-0 small text-muted">Your payment information is encrypted and secure.
                                We never store your full card details.</p>
                        </div>
                    </div>
                </div>

                <div class="card p-4 border-0 shadow-sm">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-check-circle text-primary fs-3"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 fs-6 fw-bold">Purchase Protection</h5>
                            <p class="mb-0 small text-muted">Your transaction is protected. If there's an issue
                                with your order, we've got you covered.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-7">
                        <form id="payment-form" action="Payment.php" method="POST">
                            <!-- Hidden input for booking ID -->
                            <input type="hidden" name="order_id"
                                value="<?php echo isset($_SESSION['order_id']) ? $_SESSION['order_id'] : ''; ?>">
                            <!-- Amount Display -->
                            <div class="amount-display">
                                <div class="amount-title">Total Amount</div>
                                <div class="amount-value">Rs.<span
                                        id="payment-amount"><?php echo $selRow['total_amount'] ?></span></div>
                            </div>

                            <!-- Payment Methods -->
                            <div class="payment-methods">
                                <div class="payment-method active" data-type="visa">
                                    <img src="https://cdn-icons-png.flaticon.com/512/196/196578.png" alt="Visa">
                                </div>
                                <div class="payment-method" data-type="mastercard">
                                    <img src="https://cdn-icons-png.flaticon.com/512/196/196561.png" alt="MasterCard">
                                </div>
                                <div class="payment-method" data-type="amex">
                                    <img src="https://cdn-icons-png.flaticon.com/512/196/196539.png"
                                        alt="American Express">
                                </div>
                                <div class="payment-method" data-type="discover">
                                    <img src="https://cdn-icons-png.flaticon.com/512/196/196565.png" alt="Discover">
                                </div>
                            </div>

                            <!-- Card Holder Name -->
                            <div class="mb-3">
                                <label for="cardHolder" class="form-label">Card Holder Name</label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" id="cardHolder" name="cardHolder"
                                        placeholder="Enter Your Name" required>
                                    <i class="fas fa-user card-icon"></i>
                                </div>
                                <div class="invalid-feedback">Please enter the name on your card</div>
                            </div>

                            <!-- Card Number -->
                            <div class="mb-3">
                                <label for="cardNumber" class="form-label">Card Number</label>
                                <div class="card-number-wrapper">
                                    <input type="text" class="form-control" id="cardNumber" name="cardNumber"
                                        placeholder="1234 5678 9012 3456" maxlength="19" required>
                                    <div class="card-type">
                                        <i class="fab fa-cc-visa" id="card-type-icon"></i>
                                    </div>
                                </div>
                                <div class="form-text">Enter the 16-digit card number on the card</div>
                                <div class="invalid-feedback">Please enter a valid card number</div>
                            </div>

                            <div class="row">
                                <!-- Expiration Date -->
                                <div class="col-md-6 mb-3">
                                    <label for="expiryDate" class="form-label">Expiry Date</label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control" id="expiryDate" name="expiryDate"
                                            placeholder="MM/YY" maxlength="5" required>
                                        <i class="fas fa-calendar-alt card-icon"></i>
                                    </div>
                                    <div class="form-text">Enter the expiration date of the card</div>
                                    <div class="invalid-feedback">Please enter a valid expiry date (MM/YY)</div>
                                </div>

                                <!-- CVV -->
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123"
                                            maxlength="4" required>
                                        <i class="fas fa-lock card-icon"></i>
                                    </div>
                                    <div class="form-text">Enter the 3 or 4 digit number on the card</div>
                                    <div class="invalid-feedback">Please enter a valid CVV</div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn-pay mt-4" name="btn_pay">
                                Pay Rs.<span class="payment-amount-btn"><?php echo $selRow['total_amount'] ?></span>
                                <i class="fas fa-lock"></i>
                            </button>

                            <div class="secure-badge">
                                <i class="fas fa-shield-alt"></i>
                                <span>Your payment information is secure and encrypted</span>
                            </div>
                        </form>
                    </div>


                    <div class="col-lg-5">
                        <div class="card p-4 border-0 shadow-sm" style="margin-top:20px;">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-check-circle text-primary fs-3"></i>
                                </div>
                                <div>

                                    <p class="mb-0 small text-muted"><a href="" style="text-decoration:none;">Use any
                                            UPI</a></p>
                                </div>
                            </div>
                        </div>

                        <div class="card p-4 border-0 shadow-sm" style="margin-top:30px;">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-check-circle text-primary fs-3"></i>
                                </div>
                                <div>

                                    <p class="mb-0 small text-muted"><a href="" style="text-decoration:none;">Credit
                                            Card</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="card p-4 border-0 shadow-sm" style="margin-top:30px;">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-check-circle text-primary fs-3"></i>
                                </div>
                                <div>

                                    <p class="mb-0 small text-muted"><a href="" style="text-decoration:none;">Cash On
                                            Delivery(COD)</a></p>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Card flip functionality
            const cvvInput = document.getElementById('cvv');
            const creditCard = document.getElementById('credit-card');

            cvvInput.addEventListener('focus', function () {
                creditCard.style.transform = 'rotateY(180deg)';
            });

            cvvInput.addEventListener('blur', function () {
                creditCard.style.transform = 'rotateY(0deg)';
            });

            // Payment method selection
            const paymentMethods = document.querySelectorAll('.payment-method');
            const cardTypeIcon = document.getElementById('card-type-icon');
            const displayCardBrand = document.getElementById('display-card-brand');

            paymentMethods.forEach(method => {
                method.addEventListener('click', function () {
                    // Remove active class from all methods
                    paymentMethods.forEach(m => m.classList.remove('active'));
                    // Add active class to clicked method
                    this.classList.add('active');

                    // Get card type
                    const cardType = this.getAttribute('data-type');

                    // Change card brand icon
                    cardTypeIcon.className = 'fab fa-cc-' + cardType;
                    displayCardBrand.className = 'fab fa-cc-' + cardType;
                });
            });

            // Card number formatting and validation
            const cardNumberInput = document.getElementById('cardNumber');
            const displayCardNumber = document.getElementById('display-card-number');

            cardNumberInput.addEventListener('input', function (e) {
                // Remove all non-digit characters
                let value = this.value.replace(/\D/g, '');

                // Add space after every 4 digits
                value = value.replace(/(\d{4})(?=\d)/g, '$1 ');

                // Update input value
                this.value = value;

                // Update card display
                if (value === '') {
                    displayCardNumber.textContent = '•••• •••• •••• ••••';
                } else {
                    // Show first 4 digits and mask the rest
                    const visibleDigits = value.substring(0, 4);
                    const maskedDigits = value.substring(4).replace(/\d/g, '•');
                    displayCardNumber.textContent = visibleDigits + maskedDigits;
                }

                // Detect card type
                detectCardType(value.replace(/\s/g, ''));
            });

            // Card holder name update
            const cardHolderInput = document.getElementById('cardHolder');
            const displayCardHolder = document.getElementById('display-card-holder');

            cardHolderInput.addEventListener('input', function () {
                displayCardHolder.textContent = this.value.toUpperCase() || 'JOHN DOE';
            });

            // Expiry date formatting
            const expiryDateInput = document.getElementById('expiryDate');
            const displayExpiry = document.getElementById('display-expiry');

            expiryDateInput.addEventListener('input', function (e) {
                let value = this.value;

                // Remove all non-digit characters
                value = value.replace(/\D/g, '');

                // Add slash after 2 digits
                if (value.length > 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2);
                }

                // Limit to 5 characters (MM/YY)
                if (value.length > 5) {
                    value = value.substring(0, 5);
                }

                this.value = value;
                displayExpiry.textContent = value || 'MM/YY';
            });

            // CVV display update
            const cvvDisplay = document.getElementById('display-cvv');

            cvvInput.addEventListener('input', function () {
                cvvDisplay.textContent = this.value.replace(/\d/g, '•') || '•••';
            });

            // Form validation
            const form = document.getElementById('payment-form');

            form.addEventListener('submit', function (e) {
                let isValid = true;

                // Validate card holder name
                if (!cardHolderInput.value.trim()) {
                    cardHolderInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    cardHolderInput.classList.remove('is-invalid');
                }

                // Validate card number (basic validation)
                const cardNumber = cardNumberInput.value.replace(/\s/g, '');
                if (!cardNumber || cardNumber.length < 16 || !/^\d+$/.test(cardNumber)) {
                    cardNumberInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    cardNumberInput.classList.remove('is-invalid');
                }

                // Validate expiry date (basic validation)
                const expiryDate = expiryDateInput.value;
                if (!expiryDate || !/^\d{2}\/\d{2}$/.test(expiryDate)) {
                    expiryDateInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    expiryDateInput.classList.remove('is-invalid');
                }

                // Validate CVV (basic validation)
                const cvv = cvvInput.value;
                if (!cvv || !/^\d{3,4}$/.test(cvv)) {
                    cvvInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    cvvInput.classList.remove('is-invalid');
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Helper function to detect card type
            function detectCardType(cardNumber) {
                // Visa
                if (/^4/.test(cardNumber)) {
                    cardTypeIcon.className = 'fab fa-cc-visa';
                    displayCardBrand.className = 'fab fa-cc-visa';
                    return;
                }

                // Mastercard
                if (/^5[1-5]/.test(cardNumber)) {
                    cardTypeIcon.className = 'fab fa-cc-mastercard';
                    displayCardBrand.className = 'fab fa-cc-mastercard';
                    return;
                }

                // American Express
                if (/^3[47]/.test(cardNumber)) {
                    cardTypeIcon.className = 'fab fa-cc-amex';
                    displayCardBrand.className = 'fab fa-cc-amex';
                    return;
                }

                // Discover
                if (/^6(?:011|5)/.test(cardNumber)) {
                    cardTypeIcon.className = 'fab fa-cc-discover';
                    displayCardBrand.className = 'fab fa-cc-discover';
                    return;
                }

                // Default to generic
                cardTypeIcon.className = 'far fa-credit-card';
                displayCardBrand.className = 'far fa-credit-card';
            }
        });
    </script>

    <?php
    ob_flush();
    ?>
</body>

</html>