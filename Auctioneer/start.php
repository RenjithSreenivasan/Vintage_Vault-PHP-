<?php
session_start();
include("../Assets/Connection/Connection.php");
$aid = $_GET['sauctionid'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auctioneer :: Start Auction</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, var(--accent), var(--secondary));
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }
        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(33, 150, 243, 0.4);
            text-decoration: none;
            color: white;
        }

        :root {
            --dark-bg: #121212;
            --dark-card: #1e1e1e;
            --dark-border: #333333;
            --primary: #1976D2;
            --secondary: #0D47A1;
            --accent: #2196F3;
            --success: #4CAF50;
            --warning: #FFA000;
            --danger: #D32F2F;
            --text-light: #E0E0E0;
            --text-muted: #9E9E9E;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a1a 100%);
            color: var(--text-light);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') center/cover no-repeat;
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
            color: var(--primary);
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        }
        
        .auction-header p {
            color: var(--text-muted);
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
            background: var(--dark-card);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            border: 1px solid var(--dark-border);
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
            text-align: center;
            margin-bottom: 30px;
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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .product-image img:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 20px rgba(25, 118, 210, 0.3);
        }
        
        .product-info h2 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .starting-price {
            font-size: 1.5rem;
            color: var(--accent);
            font-weight: 600;
        }
        
        .seller-info {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 10px;
        }
        
        .countdown-container {
            background: var(--dark-card);
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            text-align: center;
            border: 1px solid var(--dark-border);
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
            background: linear-gradient(145deg, #1a1a1a, #2d2d2d);
            border-radius: 10px;
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.3),
                        -3px -3px 10px rgba(255, 255, 255, 0.05);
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
            color: var(--text-muted);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .controls-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }
        
        .control-btn {
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .control-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .control-btn:hover::before {
            left: 100%;
        }
        
        .start-btn {
            background: linear-gradient(135deg, var(--success), #2E7D32);
            color: white;
        }
        
        .start-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.4);
        }
        
        .end-btn {
            background: linear-gradient(135deg, var(--danger), #B71C1C);
            color: white;
        }
        
        .end-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(211, 47, 47, 0.4);
        }
        
        .status-indicator {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            margin: 20px auto;
            max-width: 300px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .status-waiting {
            background: linear-gradient(135deg, #FFA000, #F57C00);
            color: white;
        }
        
        .status-running {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }
        
        .status-ended {
            background: linear-gradient(135deg, var(--danger), #B71C1C);
            color: white;
        }
        
        .bid-history {
            background: var(--dark-card);
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid var(--dark-border);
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
            background: #2d2d2d;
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
            color: var(--accent);
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .bidder {
            color: var(--text-muted);
            font-size: 0.9rem;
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
        
        .lottie-animation {
            position: absolute;
            z-index: -1;
            opacity: 0.3;
        }
        
        .animation-1 {
            top: 5%;
            left: 5%;
            width: 150px;
        }
        
        .animation-2 {
            top: 15%;
            right: 5%;
            width: 120px;
        }
        
        .animation-3 {
            bottom: 20%;
            left: 10%;
            width: 100px;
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
            
            .controls-container {
                flex-direction: column;
                align-items: center;
            }
            
            .animation-1, .animation-2, .animation-3 {
                display: none;
            }
        }
    </style>
</head>
<body>
   <a href="StartAuctionDetails.php?sauctionid=<?php echo $aid; ?>" class="back-btn">
    <i class="fas fa-arrow-left"></i> Go Back
</a>

    <!-- Lottie Animations -->
    <div id="lottie1" class="lottie-animation animation-1 floating"></div>
    <div id="lottie2" class="lottie-animation animation-2 floating" style="animation-delay: 1s;"></div>
    <div id="lottie3" class="lottie-animation animation-3 floating" style="animation-delay: 2s;"></div>

    <div class="auction-container">
        <div class="auction-header">
            <h1><i class="fas fa-gavel me-2"></i>Auctioneer Control Panel</h1>
            <p>Manage your auction and monitor bids in real-time</p>
        </div>
        
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="product-card">
                    <div class="product-image">
                        <?php
                        $selectquery = "SELECT * FROM tbl_auction a
                            INNER JOIN tbl_product p ON p.product_id = a.product_id
                            INNER JOIN tbl_seller s ON s.seller_id = p.seller_id
                            WHERE auction_id='" . $aid. "'";
                        $result = $conn->query($selectquery);
                        while ($data = $result->fetch_assoc()) {
                        ?>
                        <img src="../Assets/File/User/<?php echo $data['product_image']?>" alt="<?php echo $data['product_name']?>" />
                    </div>
                    <div class="product-info">
                        <h2><?php echo $data['product_name']?></h2>
                        <div class="starting-price">
                            <i class="fas fa-tag me-2"></i>Starting Price: ₹<?php echo $data['starting_price']?>
                        </div>
                        <div class="seller-info">
                            <i class="fas fa-store me-2"></i>Seller: <?php echo $data['seller_name']?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
                
                <div class="countdown-container">
                    <div class="countdown-title">Auction Time Remaining</div>
                    <div id='tiles'></div>
                    <div class="labels">
                        <li>Minutes</li>
                        <li>Seconds</li>
                    </div>
                </div>
                
                <div id="statusIndicator" class="status-indicator status-waiting">
                    <i class="fas fa-pause-circle me-2"></i>Auction Not Started
                </div>
                
                <div class="controls-container">
                    <button id="startButton" class="control-btn start-btn" onclick="startAuction()">
                        <i class="fas fa-play-circle me-2"></i>Start Auction
                    </button>
                    <button id="endButton" class="control-btn end-btn" onclick="endAuction()">
                        <i class="fas fa-stop-circle me-2"></i>Emergency End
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
        // Timer and polling variables
        let countdown;
        let bidInterval;
        const duration = 5 * 60 * 1000; // 5 minutes
        const aid = "<?php echo $aid; ?>";

        // Pad numbers for timer
        function pad(n) {
            return (n < 10 ? '0' : '') + n;
        }

        // Start countdown timer
        function startCountdown(endTime) {
            clearInterval(countdown);
            countdown = setInterval(function () {
                const now = new Date().getTime();
                let timeLeft = endTime - now;

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    stopBidPolling(); // Stop AJAX polling
                    document.getElementById("tiles").innerHTML = "<span>00</span><span>00</span>";
                    document.getElementById("statusIndicator").innerHTML = "<i class='fas fa-stop-circle me-2'></i>Auction Ended";
                    document.getElementById("statusIndicator").className = "status-indicator status-ended";
                    document.getElementById("startButton").disabled = true;
                    document.getElementById("endButton").disabled = true;

                    // Update status = 2 in DB
                    fetch(`../Assets/emergency_end.php?aid=${aid}`);
                    return;
                }

                const minutes = Math.floor((timeLeft / 1000) / 60);
                const seconds = Math.floor((timeLeft / 1000) % 60);

                document.getElementById("tiles").innerHTML = "<span>" + pad(minutes) + "</span><span>" + pad(seconds) + "</span>";
            }, 1000);
        }

        // Start auction and countdown
        function startAuction() {
            const endTime = new Date().getTime() + duration;
            fetch(`../Assets/set_end_time.php?endTime=${endTime}&aid=${aid}`)
                .then(res => res.text())
                .then(() => {
                    startCountdown(endTime);
                    document.getElementById("statusIndicator").innerHTML = "<i class='fas fa-play-circle me-2'></i>Auction Running";
                    document.getElementById("statusIndicator").className = "status-indicator status-running";
                    document.getElementById("startButton").disabled = true;
                    startBidPolling(); // Start AJAX polling
                });
        }

        // Emergency end auction
        function endAuction() {
            clearInterval(countdown);
            stopBidPolling(); // Stop AJAX polling
            document.getElementById("tiles").innerHTML = "<span>00</span><span>00</span>";
            document.getElementById("statusIndicator").innerHTML = "<i class='fas fa-stop-circle me-2'></i>Auction Ended";
            document.getElementById("statusIndicator").className = "status-indicator status-ended";
            document.getElementById("startButton").disabled = true;
            document.getElementById("endButton").disabled = true;

            fetch(`../Assets/emergency_end.php?aid=${aid}`)
                .then(res => res.text())
                .then(response => {
                    console.log("Auction forcibly ended:", response);
                });
        }

        // Load bids via AJAX
        function loadBids() {
            $.ajax({
                url: "../Assets/Ajaxpages/BidFetchajax.php?aid=<?php echo $aid; ?>",
                success: function(data) {
                    $("#bid-messages").html(data);
                }
            });
        }

        // Start polling for bids
        function startBidPolling() {
            if (!bidInterval) {
                bidInterval = setInterval(loadBids, 1000);
            }
        }

        // Stop polling for bids
        function stopBidPolling() {
            if (bidInterval) {
                clearInterval(bidInterval);
                bidInterval = null;
            }
        }

        // On window load, check auction status and start countdown if running
        window.onload = function () {
            fetch(`../Assets/get_end_time.php?aid=${aid}`)
                .then(res => res.text())
                .then(data => {
                    const endTime = parseInt(data);
                    if (!isNaN(endTime) && endTime > new Date().getTime()) {
                        startCountdown(endTime);
                        document.getElementById("statusIndicator").innerHTML = "<i class='fas fa-play-circle me-2'></i>Auction Running";
                        document.getElementById("statusIndicator").className = "status-indicator status-running";
                        document.getElementById("startButton").disabled = true;
                        startBidPolling(); // Start AJAX polling
                    }
                });
        };
    </script>

    <!-- Lottie Animations -->
    <lottie-player id="lottie1" src="https://assets1.lottiefiles.com/packages/lf20_ysrn2iwp.json" background="transparent" speed="1" loop autoplay></lottie-player>
    <lottie-player id="lottie2" src="https://assets8.lottiefiles.com/packages/lf20_sgn7zq.json" background="transparent" speed="1" loop autoplay></lottie-player>
    <lottie-player id="lottie3" src="https://assets1.lottiefiles.com/packages/lf20_mRCehB.json" background="transparent" speed="1" loop autoplay></lottie-player>
</body>
</html>