<?php 
include("../Assets/Connection/Connection.php"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User :: Auction Countdown</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #1976D2;
            --secondary: #0D47A1;
            --accent: #2196F3;
            --light-blue: #E3F2FD;
            --white: #FFFFFF;
            --light-gray: #F5F5F5;
            --text-dark: #333333;
            --text-light: #757575;
            --gold: #FFA000;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--light-blue) 0%, #E1F5FE 100%);
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1579546929662-711aa81148cf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') center/cover no-repeat;
            opacity: 0.03;
            z-index: -1;
        }
        
        .auction-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .auction-header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }
        
        .auction-header h1 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary);
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        
        .auction-header p {
            color: var(--text-light);
            font-size: 1.1rem;
        }
        
        .auction-header::after {
            content: '';
            display: block;
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            margin: 15px auto;
        }
        
        .product-card {
            background: var(--white);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(13, 71, 161, 0.1);
            border: 1px solid rgba(25, 118, 210, 0.1);
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(25, 118, 210, 0.05) 0%, transparent 70%);
            pointer-events: none;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(13, 71, 161, 0.15);
        }
        
        .product-image {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .product-image img {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 10px;
            border: 3px solid var(--primary);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .product-image img:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 20px rgba(25, 118, 210, 0.2);
        }
        
        .product-info h2 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary);
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .starting-price {
            font-size: 1.5rem;
            color: var(--primary);
            font-weight: 600;
        }
        
        .countdown-container {
            background: var(--white);
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
            box-shadow: 0 5px 20px rgba(13, 71, 161, 0.1);
            text-align: center;
            border: 1px solid rgba(25, 118, 210, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .countdown-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }
        
        .countdown-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        #tiles {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        #tiles > span {
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(145deg, #E3F2FD, #BBDEFB);
            border-radius: 10px;
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.08),
                        -3px -3px 10px rgba(255, 255, 255, 0.8);
            color: var(--primary);
            position: relative;
            overflow: hidden;
        }
        
        #tiles > span::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(25, 118, 210, 0.1) 0%, transparent 100%);
        }
        
        .labels {
            display: flex;
            justify-content: center;
            gap: 65px;
            margin-top: 10px;
        }
        
        .labels li {
            list-style: none;
            color: var(--text-light);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .bid-section {
            background: var(--white);
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            box-shadow: 0 5px 20px rgba(13, 71, 161, 0.1);
            text-align: center;
            border: 1px solid rgba(25, 118, 210, 0.1);
            position: relative;
        }
        
        .bid-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
        }
        
        .bid-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .bid-input {
            background: var(--light-gray);
            border: 1px solid rgba(25, 118, 210, 0.2);
            border-radius: 50px;
            padding: 15px 25px;
            color: var(--text-dark);
            font-size: 1.2rem;
            text-align: center;
            width: 100%;
            max-width: 300px;
            margin: 0 auto 20px;
            box-shadow: inset 3px 3px 7px rgba(0, 0, 0, 0.05),
                        inset -3px -3px 7px rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
        }
        
        .bid-input:focus {
            outline: none;
            box-shadow: inset 5px 5px 10px rgba(0, 0, 0, 0.07),
                        inset -5px -5px 10px rgba(255, 255, 255, 0.8),
                        0 0 15px rgba(25, 118, 210, 0.2);
            border-color: var(--primary);
        }
        
        .bid-btn {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(25, 118, 210, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .bid-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .bid-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(25, 118, 210, 0.4);
        }
        
        .bid-btn:hover::before {
            left: 100%;
        }
        
        .bid-btn:active {
            transform: translateY(0);
        }
        
        .bid-history {
            background: var(--white);
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            box-shadow: 0 5px 20px rgba(13, 71, 161, 0.1);
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid rgba(25, 118, 210, 0.1);
        }
        
        .bid-history-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: center;
        }
        
        .bid-item {
            background: var(--light-gray);
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: fadeIn 0.5s ease;
            border-left: 3px solid var(--primary);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .bid-amount {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .bidder {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .lottie-animation {
            position: absolute;
            z-index: -1;
        }
        
        .animation-1 {
            top: 5%;
            left: 5%;
            width: 150px;
            opacity: 0.5;
        }
        
        .animation-2 {
            top: 15%;
            right: 5%;
            width: 120px;
            opacity: 0.4;
        }
        
        .animation-3 {
            bottom: 20%;
            left: 10%;
            width: 100px;
            opacity: 0.6;
        }
        
        .gavel-icon {
            position: absolute;
            top: -20px;
            right: -20px;
            font-size: 3rem;
            color: var(--primary);
            transform: rotate(-30deg);
            opacity: 0.7;
        }
        
        .gold-accent {
            color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .auction-header h1 {
                font-size: 2rem;
            }
            
            #tiles > span {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }
            
            .labels {
                gap: 45px;
            }
            
            .animation-1, .animation-2, .animation-3 {
                display: none;
            }
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(25, 118, 210, 0.3); }
            70% { box-shadow: 0 0 0 15px rgba(25, 118, 210, 0); }
            100% { box-shadow: 0 0 0 0 rgba(25, 118, 210, 0); }
        }
        
        /* Custom scrollbar */
        .bid-history::-webkit-scrollbar {
            width: 8px;
        }
        
        .bid-history::-webkit-scrollbar-track {
            background: rgba(25, 118, 210, 0.05);
            border-radius: 10px;
        }
        
        .bid-history::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        
        .bid-history::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }
        
        .notification-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }
        
        /* Back Button Styles */
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: 500;
            box-shadow: 0 3px 10px rgba(25, 118, 210, 0.3);
            transition: all 0.3s ease;
            z-index: 10;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        
        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 118, 210, 0.4);
            color: white;
        }
        
        .back-button i {
            margin-right: 8px;
        }
        
        @media (max-width: 768px) {
            .back-button {
                top: 10px;
                left: 10px;
                padding: 8px 16px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Lottie Animations -->
    <div id="lottie1" class="lottie-animation animation-1 floating"></div>
    <div id="lottie2" class="lottie-animation animation-2 floating" style="animation-delay: 1s;"></div>
    <div id="lottie3" class="lottie-animation animation-3 floating" style="animation-delay: 2s;"></div>

    <!-- Go Back Button -->
    <a href="javascript:history.back()" class="back-button">
        <i class="fas fa-arrow-left"></i> Go Back
    </a>

    <div class="auction-container">
        <div class="auction-header">
            <h1><i class="fas fa-gavel me-2"></i>Premium Auction House</h1>
            <p>Bid on exclusive items before time runs out!</p>
        </div>
        
        <div class="row">
            <div class="col-lg-5">
                <div class="product-card">
                    <div class="product-image">
                        <?php
                        $aid = $_GET["aid"];
                        $selectquery = "SELECT * FROM tbl_auction s
                            INNER JOIN tbl_product p ON p.product_id = s.product_id
                            INNER JOIN tbl_seller d ON d.seller_id = p.seller_id
                            WHERE auction_id='" . $aid . "'";
                        $result = $conn->query($selectquery);
                        $i = 0;
                        while ($data = $result->fetch_assoc()) {
                            $i++;
                        ?>
                        <img src="../Assets/File/User/<?php echo $data['product_image']?>" alt="<?php echo $data['product_name']?>" />
                    </div>
                    <div class="product-info text-center">
                        <h2><?php echo $data['product_name']?></h2>
                        <div class="starting-price">
                            <i class="fas fa-tag me-2"></i>Starting Price: ₹<?php echo $data['starting_price']?>
                        </div>
                        <div class="mt-3">
                            <small class="text-light">Seller: <?php echo $data['seller_name']?></small>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="countdown-container">
                    <i class="fas fa-gavel gavel-icon"></i>
                    <div class="countdown-title">Auction Ends In</div>
                    <div id='tiles'></div>
                    <div class="labels">
                        <li>Minutes</li>
                        <li>Seconds</li>
                    </div>
                </div>
                
                <div class="bid-section">
                    <div class="bid-title">Place Your Bid</div>
                    <input type="number" class="bid-input" id="txt_bid" placeholder="Enter your bid amount" min="0" step="any">
                    <button type="button" onClick="getAddAuction('<?php echo $_GET["aid"]; ?>')" class="bid-btn pulse" id="btn_submit">
                        <i class="fas fa-hand-paper me-2"></i>Place Bid
                    </button>
                </div>
            </div>
        </div>
        
        <div class="bid-history">
            <div class="bid-history-title"><i class="fas fa-history me-2"></i>Live Bid Updates</div>
            <div id="bid-messages">
                <!-- Bid updates will load here -->
            </div>
        </div>
    </div>

    <!-- Bootstrap & jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Lottie Player -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-interactivity@latest/dist/lottie-interactivity.min.js"></script>
    
    <script>
        // Initialize Lottie animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animation 1: Clock
            LottieInteractivity.create({
                player: '#lottie1',
                mode: 'scroll',
                actions: [
                    {
                        visibility: [0, 1],
                        type: 'seek',
                        frames: [0, 100],
                    }
                ]
            });
            
            // Animation 2: Auction hammer
            LottieInteractivity.create({
                player: '#lottie2',
                mode: 'scroll',
                actions: [
                    {
                        visibility: [0, 1],
                        type: 'seek',
                        frames: [0, 100],
                    }
                ]
            });
            
            // Animation 3: Money
            LottieInteractivity.create({
                player: '#lottie3',
                mode: 'scroll',
                actions: [
                    {
                        visibility: [0, 1],
                        type: 'seek',
                        frames: [0, 100],
                    }
                ]
            });
        });

        // Original JavaScript code preserved
        let countdown;
        let lastEndTime = 0;

        function pad(n) {
            return (n < 10 ? '0' : '') + n;
        }

        function startCountdown(endTime) {
            clearInterval(countdown);
            countdown = setInterval(function () {
                const now = new Date().getTime();
                let timeLeft = endTime - now;
                console.log("wowTime",timeLeft);

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    document.getElementById("tiles").innerHTML = "<span>00</span><span>00</span>";
                    $("#btn_submit").prop("disabled", true);
                    $("#txt_bid").prop("disabled", true);
                    window.location.href = "StartAuctionDetails.php?sid=<?php echo $aid; ?>"; // Redirect to auctioneer start page
                    return;
                }

                const minutes = Math.floor((timeLeft / 1000) / 60);
                const seconds = Math.floor((timeLeft / 1000) % 60);

                document.getElementById("tiles").innerHTML = "<span>" + pad(minutes) + "</span><span>" + pad(seconds) + "</span>";
            }, 1000);
        }

        // Poll the server every second for auction end time
        setInterval(function () {
            fetch("../Assets/get_end_time.php?aid=<?php echo $_GET['aid']; ?>")
                .then(res => res.text())
                .then(data => {
                    const endTime = parseInt(data);
                    if (endTime > new Date().getTime()) {
                        if (endTime !== lastEndTime) {
                            lastEndTime = endTime;
                            startCountdown(endTime);
                            $("#btn_submit").prop("disabled", false);
                            $("#txt_bid").prop("disabled", false);
                        }
                    } else {
                        document.getElementById("tiles").innerHTML = "<span>00</span><span>00</span>";
                        clearInterval(countdown);
                        $("#btn_submit").prop("disabled", true);
                        $("#txt_bid").prop("disabled", true);
                    }
                });
        }, 1000);

        // Bid AJAX
        function getAddAuction(aid) {
            var amount = document.getElementById('txt_bid').value;
            if (!amount || amount <= 0) {
                showNotification('Please enter a valid bid amount', 'warning');
                return;
            }
            
            $.ajax({
                url:"../Assets/Ajaxpages/BidAjax.php?aid="+aid+"&amount="+amount,
                success: function(response){
                    console.log(response);
                    

                    showNotification(response, 'success');
                    console.log("Bid response:", response);
                    document.getElementById('txt_bid').value="";
                    loadBids(); // refresh bid list after successful bid
                },
                error: function() {
                    showNotification('Error placing bid. Please try again.', 'error');
                }
            });
        }

        // Show notification function
        function showNotification(message, type) {
            // Remove any existing notifications
            $('.notification-toast').remove();
            
            const icon = type === 'success' ? 'fa-check-circle' : 
                        type === 'warning' ? 'fa-exclamation-triangle' : 'fa-exclamation-circle';
            
            const toast = $(`
                <div class="notification-toast toast align-items-center text-white bg-${type} border-0 show" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas ${icon} me-2"></i> ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `);
            
            $('body').append(toast);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // Live bid updates
        function loadBids() {
            $.ajax({
                url: "../Assets/Ajaxpages/BidFetchajax.php?aid=<?php echo $_GET['aid']; ?>",
                success: function(data) {
                    $("#bid-messages").html(data);
                    
                    // Add animation to new bids
                    $("#bid-messages .bid-item").each(function() {
                        if (!$(this).hasClass('animated')) {
                            $(this).addClass('animated').hide().fadeIn(800);
                        }
                    });
                }
            });
        }
        
        // Load bids initially and set interval
        loadBids();
        setInterval(loadBids, 2000);

        // Input validation for bid amount
        document.getElementById('txt_bid').addEventListener('input', function(e) {
            const value = parseFloat(e.target.value);
            if (value <= 0) {
                e.target.setCustomValidity('Please enter a valid bid amount');
            } else {
                e.target.setCustomValidity('');
            }
        });
    </script>
    
    <!-- Lottie Animations -->
    <lottie-player id="lottie1" src="https://assets1.lottiefiles.com/packages/lf20_ysrn2iwp.json" background="transparent" speed="1" loop autoplay></lottie-player>
    <lottie-player id="lottie2" src="https://assets8.lottiefiles.com/packages/lf20_sgn7zq.json" background="transparent" speed="1" loop autoplay></lottie-player>
    <lottie-player id="lottie3" src="https://assets1.lottiefiles.com/packages/lf20_mRCehB.json" background="transparent" speed="1" loop autoplay></lottie-player>
<?php include("footer.php"); ?>