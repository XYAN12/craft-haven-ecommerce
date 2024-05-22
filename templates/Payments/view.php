<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <style>

        .shipping-information .information-item:first-child {
            padding-top: 1.25rem;
        }

        .align-self-center {

            align-self: center !important;
        }

        .shipping-information .sub-heading {
            font-family: pandora text, Arial, sans-serif;
            font-size: .875rem;
            line-height: 1.5;
            margin: .0390625rem 0 .1875rem;
        }

        .shipping-information .sub-text {
            color: #71706c;
            font-size: .75rem;
            margin-bottom: .625rem;
        }

        .left-icon {
            margin-right: 20px;  /* Adjust the space as needed */
        }

        .input-group {
            width: 100%;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid #ced4da;
        }



        .input-group .form-control {
            border: none;
            box-shadow: none;
            text-align: center;
            font-size: 16px;
            height: 38px;
        }


        .input-group .btn-outline-secondary {
            background-color: #fff;
            border: none;
            color: #495057;
            padding: 0 15px;
            height: 38px;
        }

        .input-group .btn-outline-secondary:hover,
        .input-group .btn-outline-secondary:focus {
            color: #fff;
            background-color: #28a745;
            outline: none;
            box-shadow: none;
        }

        .input-group-prepend, .input-group-append {
            border-radius: 0;
        }

        .input-group-prepend {
            margin-right: -1px;
            height: 38px;
        }

        .input-group-append {
            margin-left: -1px;
            height: 38px;
        }

        .checkOut-btn {
            background-color: #edf6d2;
            border: none;
            color: black;
        }

        .checkOut-btn:hover {
            background-color: #28a745;
        }

        .payment-options {
            margin-top: 20px;
        }

        .payment-option {
            display: none;
        }

        .selected-option {
            display: block;
        }

        .form-group.cvv {
            margin-bottom: 1rem;
        }

        /* Datepicker style */
        .datepicker-container {
            position: relative;
        }

        .datepicker-container input {
            padding-right: 30px; /* Space for calendar icon */
        }

        .datepicker-container .calendar-icon {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .btn-group .btn.active {
            background-color: #28a745;
            color: #fff;
        }
        #paypal-login-link {
            color: blue;
            text-decoration: underline;
            cursor: pointer;
        }
    </style>
</head>
<body>
<h1>Payment Details</h1>
<section>
    <div class="container py-5">
        <div class="row d-flex justify-content-center my-4">
            <div class="col-md-7">
                <!-- Added the form element with id="payment-form" -->
                <form id="payment-form">
                    <div class="card mb-4">
                        <div class="card-header py-3">
                            <h5 class="mb-0">Payment Method</h5>
                        </div>
                        <div class="card-body">
                            <!-- Payment method selection buttons -->
                            <div class="btn-group mb-3" role="group" aria-label="Payment methods">
                                <button type="button" class="btn btn-secondary payment-method" data-target="credit-card">Credit Card</button>
                            </div>

                            <!-- Payment method content -->
                            <div id="credit-card-content" class="payment-content">
                                <!-- Existing form-group for Card Number -->
                                <div class="form-group">
                                    <label for="card-number">Card Number</label>
                                    <input type="text" class="form-control" id="card-number" name="card-number">
                                </div>
                                <!-- New form-group for CVV2 -->
                                <div class="form-group cvv">
                                    <label for="cvv">CVV2</label>
                                    <input type="text" class="form-control" id="cvv" name="cvv" maxlength="3">
                                </div>
                                <!-- Add calendar icon for datepicker -->
                                <div class="form-group">
                                    <label for="expiry-date-picker">Expiry Date (MM/YY)</label>
                                    <div class="input-group date" id="expiry-date-picker" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#expiry-date-picker" name="expiry-date-picker"/>
                                        <div class="input-group-append" data-target="#expiry-date-picker" data-toggle="datepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Other credit card fields as needed -->
                            </div>

                            <div id="paypal-content" class="payment-content">
                                <p>Login to your <a href="#" id="paypal-login-link">PayPal account</a> to complete the payment.</p>
                                <!-- PayPal login button can be added here (not functional) -->
                            </div>

                            <div class="btn-group mb-3" role="group" aria-label="Delivery methods">
                                <button type="button" class="btn btn-secondary delivery-method active" data-target="delivery">Delivery</button>
                                <button type="button" class="btn btn-secondary delivery-method" data-target="pickup">Pick Up</button>
                            </div>

                            <!-- Delivery address container -->
                            <div id="delivery-address-container" class="mb-3" style="display: none;">
                                <p id="delivery-address-text"><?= h($userAddress) ?></p>
                            </div>
                            <div id="original-address-container" class="mb-3" style="display: none;">
                                <p id="delivery-address-text"><?= h($userAddress) ?></p>
                            </div>

                            <div class="modal fade" id="addressModal" tabindex="-1" role="dialog" aria-labelledby="addressModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addressModalLabel">Enter New Address</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="newAddressForm">
                                                <div class="form-group">
                                                    <label for="newAddress">New Address</label>
                                                    <input type="text" class="form-control" id="newAddress" name="newAddress">
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <button type="button" class="btn btn-primary" id="saveNewAddress">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Pickup address container -->
                            <div id="pickup-address-container" class="mb-3" style="display: none;">
                                <p>Our address: 123 Example Street, Melbourne VIC 3000</p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Second Part-->
            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header py-3">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                                Subtotal
                                <span>$<?= h(number_format($totalPrice, 2)) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                                My Cart
                                <span><?= h($totalQuantity) ?> items </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                                <?php if (!empty($cart->cart_items)) : ?>
                                <?php foreach ($cart->cart_items as $cartItem) : ?>
                                <!-- Single item -->
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                                        <!-- Image -->
                                        <div class="bg-image hover-overlay hover-zoom ripple rounded" data-mdb-ripple-color="light">
                                            <?= $this->Html->link(
                                                $this->Html->image('product-img/' . h($cartItem->product->image1), ['alt' => 'Product Image', 'class' => 'w-100']),
                                                ['controller' => 'Products', 'action' => 'view', $cartItem->product->id],
                                                ['escape' => false]
                                            ) ?>
                                        </div>
                                        <!-- Image -->
                                    </div>
                                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                                        <!-- Price -->
                                        <p class="text-right">
                                            <strong>$<?= h($cartItem->price) ?></strong>
                                        </p>
                                        <!-- Price -->
                                    </div>
                                    <?= $this->Form->postLink(__('Remove'), ['controller' => 'CartItems', 'action' => 'delete', $cartItem->id]) ?>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <?php
                                            $identity = $this->request->getAttribute('identity');
                                            echo $this->Form->create(null, [
                                                'url' => ['controller' => 'Payments', 'action' => 'minusQuantity', $cartItem->id, $identity->id]
                                            ]);
                                            echo $this->Form->button('-', [
                                                'type' => 'submit',
                                                'class' => 'btn btn-outline-secondary',
                                                'id' => 'button-minus',
                                                $cartItem->quantity <= 1 ? 'disabled' : ''
                                            ]);
                                            echo $this->Form->end();
                                            ?>
                                        </div>
                                        <input type="text" class="form-control text-center" value="<?= h($cartItem->quantity) ?>" id="quantity" name="quantity">
                                        <div class="input-group-append">
                                            <?php
                                            $identity = $this->request->getAttribute('identity');
                                            echo $this->Form->create(null, [
                                                'url' => ['controller' => 'Payments', 'action' => 'addQuantity', $cartItem->id, $identity->id]
                                            ]);
                                            echo $this->Form->button('+', [
                                                'type' => 'submit',
                                                'class' => 'btn btn-outline-secondary',
                                                'id' => 'button-plus'
                                            ]);
                                            echo $this->Form->end();
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <!-- Single item -->
                            <hr class="my-4" />
                            <?php endforeach; ?>
                            <?php endif; ?>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                                <div>
                                    <strong>Total amount</strong>
                                    <strong>
                                        <p class="mb-0">(including GST)</p>
                                    </strong>
                                </div>
                                <span><strong>$<?= h(number_format($totalPrice, 2)) ?></strong></span>
                            </li>
                        </ul>

                        <button type="button" onclick="redirectToPaymentPage()" class="btn btn-primary btn-lg btn-block checkOut-btn">
                            Pay Order
                        </button>
                    </div>
                </div>

                <?= $this->Html->image('icon/payment.jpg', ['alt' => 'Payments Icon', 'class' => 'me-2', 'style' => 'max-width:100%; height:auto;']) ?>

                <br>
                <hr>
                <div class="content-asset">
                    <div class="shipping-information">
                        <div class="information-item d-flex">
                            <div class="left-icon align-self-center"><span><i class="fas fa-shopping-cart"></i></span></div>
                            <div>
                                <div class="sub-heading">Shipping Options</div>
                                <p class="sub-text"><strong>Express</strong>: Free on orders over $200.</p>
                                <p class="sub-text"><strong>Click &amp; Collect</strong>: Free on all orders. Ready for pickup within 2 hours when ordered before 1pm.</p>
                            </div>
                        </div>
                        <hr>
                        <div class="information-item d-flex">
                            <div class="left-icon align-self-center"><span><i class="fas fa-exchange-alt"></i></span></div>
                            <div>
                                <div class="sub-heading">Free and Easy Returns</div>
                                <p class="sub-text">If you are not satisfied with your purchase, you may return unused items in original condition within 30 days.</p>
                            </div>
                        </div>
                        <hr>
                        <div class="information-item d-flex">
                            <div class="left-icon align-self-center"><span> <i class="fas fa-comment-dots"></i></span></div>
                            <div>
                                <div class="sub-heading">Need help?</div>
                                <p class="sub-text">
                                    <?= $this->Html->link('Contact us', ['controller' => 'Contactus', 'action' => 'index']) ?>
                                    if you have any questions or concerns.
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
<div class="modal fade" id="paymentStatusModal" tabindex="-1" aria-labelledby="paymentStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentStatusModalLabel">Payment Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="paymentStatusMessage">
                <!-- Payment status message will be displayed here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="confirmRedirectBtn">Confirm and Proceed</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="paypalLoginModal" tabindex="-1" aria-labelledby="paypalLoginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paypalLoginModalLabel">PayPal Login</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="https://www.paypalobjects.com/webstatic/mktg/logo-center/PP_Acceptance_Marks_for_LogoCenter_76x48.png" alt="PayPal Login" class="img-fluid">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="paypalLoginBtn">Login</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.en-AU.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {
        $('#expiry-date-picker').datepicker({
            format: 'mm/yy',
            viewMode: 'years',
            minViewMode: 'months',
            startDate: 'today',
            autoclose: true,
        });

        $('.payment-method').click(function() {
            const target = $(this).data('target');
            if (target === 'credit-card') {
                // 显示"Card Number"、"CVV2"和"Expiry Date (MM/YY)"输入框
                $('#credit-card-content').show();

                // 清空PayPal登录成功消息
                $('#paypal-content').html('<p>Login to your <a href="#" id="paypal-login-link">PayPal account</a> to complete the payment.</p>');
            }
        });

        $('#paypal-login-link').click(function(e) {
            e.preventDefault();
            $('#paypalLoginModal').modal('show');
        });

// 当关闭弹窗按钮被点击时隐藏弹窗
        $('#paypalLoginModal .close').click(function() {
            $('#paypalLoginModal').modal('hide');
        });

// 当关闭按钮被点击时隐藏弹窗
        $('#paypalLoginModal .btn-secondary').click(function() {
            $('#paypalLoginModal').modal('hide');
        });

// Handle PayPal login button click
        $('#paypalLoginBtn').click(function() {
            // Hide credit card fields
            $('#credit-card-content').hide();

            // Show PayPal login success message
            $('#paypal-content').html('<p>Login PayPal successful!</p>');

            // Hide modal
            $('#paypalLoginModal').modal('hide');
        });



        // Handle "Pay Order" button click
        $('#payOrderBtn').click(function() {
            redirectToPaymentPage();
        });

        $('.delivery-method').click(function() {
            $('.delivery-method').removeClass('active');
            $(this).addClass('active');

            const target = $(this).data('target');
            if (target === 'pickup') {
                $('#delivery-address-container').hide();
                $('#pickup-address-container').show();
                $('#original-address-container').hide();
            } else {
                $('#pickup-address-container').hide();
                $('#original-address-container').show();

                setTimeout(function() {
                    const confirmUpdate = confirm('Do you want to update your delivery address?');
                    if (confirmUpdate) {
                        $('#addressModal').modal('show');
                    }
                }, 1000);
            }
        });



        $('#saveNewAddress').click(function() {
            const newAddress = $('#newAddress').val();
            if (newAddress) {
                $('#delivery-address-text').text(newAddress);
                $('#addressModal').modal('hide');

                // 隐藏原有地址容器,显示新地址容器
                $('#original-address-container').hide();
                $('#delivery-address-container').show();
            } else {
                alert('Please enter a new address.');
            }
        });

        $('#addressModal .close').click(function() {
            $('#addressModal').modal('hide');
        });

        // 当关闭按钮被点击时隐藏弹窗
        $('#addressModal .btn-secondary').click(function() {
            $('#newAddress').val(''); // 清空新地址输入框
            $('#addressModal').modal('hide');
        });
    });

    function redirectToPaymentPage() {
        // Initialize payment success flag
        let paymentSuccess = false;

        // Check if either delivery or pickup text is visible
        const isDeliveryTextVisible = $('#delivery-address-container').is(':visible');
        const isPickupTextVisible = $('#pickup-address-container').is(':visible');

        if (!isDeliveryTextVisible && !isPickupTextVisible) {
            alert('Please select either Delivery or Pick Up.');
            return;
        }

        // Check if credit card fields are visible
        const isCreditCardVisible = $('#credit-card-content').is(':visible');

        if (isCreditCardVisible) {
            // Credit card fields are visible, validate them
            const cardNumber = $('#card-number').val().trim();
            if (cardNumber.length !== 16) {
                alert('Please enter a valid 16-digit card number.');
            } else {
                const cvv = $('#cvv').val().trim();
                if (cvv.length !== 3) {
                    alert('Please enter a valid 3-digit CVV.');
                } else {
                    // If all validations pass, set payment success flag to true
                    paymentSuccess = true;
                }
            }
        } else {
            // Credit card fields are hidden, assume PayPal login was successful
            paymentSuccess = true;
        }

        if (paymentSuccess) {
            $('#paymentStatusMessage').text('Payment successful!'); // Update the modal message
            $('#paymentStatusModal').modal('show');

            // Add click event for the "Confirm and Proceed" button
            $('#confirmRedirectBtn').click(function() {
                window.location.href = '<?= $this->Url->build(['controller' => 'Products', 'action' => 'home', $cart->id]) ?>';
            });
        }
    }
</script>
</body>
</html>
