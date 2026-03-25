<?php
// success.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0d6efd;
            --secondary-blue: #0dcaf0;
            --dark-blue: #052c65;
            --light-blue: #cfe2ff;
            --success-blue: #198754;
        }
        
        body {
            background: linear-gradient(135deg, var(--light-blue) 0%, #e6f7ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .success-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.2);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .success-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--secondary-blue), var(--primary-blue));
        }
        .success-icon {
            color: var(--primary-blue);
            font-size: 5rem;
            margin-bottom: 20px;
            text-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        .lottie-container {
            height: 200px;
            margin: 20px 0;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.4);
            background: linear-gradient(135deg, #0b5ed7, #0dcaf0);
        }
        .btn-outline-primary {
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 10px 28px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-blue);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        .order-details {
            background-color: rgba(207, 226, 255, 0.3);
            border-radius: 15px;
            padding: 25px;
            margin: 25px 0;
            border: 1px solid rgba(13, 110, 253, 0.2);
        }
        .celebrate-text {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 15px 0;
            text-shadow: 0 2px 10px rgba(13, 110, 253, 0.1);
        }
        .confetti {
            position: fixed;
            width: 12px;
            height: 12px;
            opacity: 0.8;
            border-radius: 0;
            z-index: -1;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-25px);}
            60% {transform: translateY(-15px);}
        }
        .bounce {
            animation: bounce 1.5s;
        }
        @keyframes float {
            0% {transform: translateY(0px);}
            50% {transform: translateY(-10px);}
            100% {transform: translateY(0px);}
        }
        .float {
            animation: float 4s ease-in-out infinite;
        }
        .wave-divider {
            margin: 30px 0;
            color: var(--primary-blue);
            opacity: 0.7;
        }
        .detail-item {
            padding: 8px 0;
            border-bottom: 1px dashed rgba(13, 110, 253, 0.2);
        }
        .detail-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="container success-container">
        <div class="row">
            <div class="col-12">
                <!-- Lottie Animation -->
                <lottie-player 
                    src="https://assets2.lottiefiles.com/packages/lf20_ukaaq8qj.json" 
                    background="transparent" 
                    speed="1" 
                    loop 
                    autoplay
                    class="lottie-container float">
                </lottie-player>
                
                <div class="celebrate-text">Payment Successful!</div>
                
                <div class="success-icon bounce">
                    <i class="fas fa-check-circle"></i>
                </div>
                
                <h2 class="mb-3 text-dark">Thank You For Your Payment</h2>
                <p class="lead text-muted">Your transaction was completed successfully. Thank you for participating in our auction</p>
                
                <!-- Wave divider -->
                <div class="wave-divider">
                    <i class="fas fa-wave-square fa-2x"></i>
                </div>
                
                <!-- Order Details -->
                <div class="order-details">
                    <h4 class="mb-4"><i class="fas fa-receipt me-2 text-primary"></i>Order Details</h4>
                    <div class="row text-start mt-4">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <strong class="text-primary">Transaction ID:</strong><br>
                                <?php echo uniqid('TRX_'); ?>
                            </div>
                            <div class="detail-item">
                                <strong class="text-primary">Payment Date:</strong><br>
                                <?php echo date('F j, Y'); ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <strong class="text-primary">Payment Method:</strong><br>
                                Credit Card
                            </div>
                            <div class="detail-item">
                                <strong class="text-primary">Status:</strong><br>
                                <span class="badge bg-primary">Completed</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 mb-4">
                    <p class="text-muted">You will receive an email confirmation shortly at your registered email address.</p>
                </div>
                
                <div class="mt-5">
                    <a href="../User/HomePage.php" class="btn btn-primary me-3"><i class="fas fa-home me-2"></i>Go to Homepage</a>
                    <a href="../User/PaymentList.php" class="btn btn-outline-primary"><i class="fas fa-list me-2"></i>View Payment</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Lottie Player -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    
    <script>
        // Create blue-themed confetti effect
        function createConfetti() {
            const blueColors = ['#0d6efd', '#0dcaf0', '#084298', '#3d8bfd', '#6ea8fe'];
            
            for (let i = 0; i < 80; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.top = -10 + 'px';
                confetti.style.backgroundColor = blueColors[Math.floor(Math.random() * blueColors.length)];
                confetti.style.transform = 'rotate(' + Math.random() * 360 + 'deg)';
                document.body.appendChild(confetti);
                
                // Animate confetti
                const animationDuration = Math.random() * 3 + 2;
                confetti.animate([
                    { top: '-10px', left: confetti.style.left },
                    { top: Math.random() * 50 + 50 + 'vh', left: parseFloat(confetti.style.left) + (Math.random() - 0.5) * 100 + 'vw' }
                ], {
                    duration: animationDuration * 1000,
                    fill: 'forwards'
                });
                
                // Remove confetti after animation
                setTimeout(() => {
                    confetti.remove();
                }, animationDuration * 1000);
            }
        }
        
        // Create confetti on page load
        document.addEventListener('DOMContentLoaded', function() {
            createConfetti();
            // Repeat confetti every 4 seconds
            setInterval(createConfetti, 4000);
        });
    </script>
</body>
</html>