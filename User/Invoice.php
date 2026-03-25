<?php include("../Assets/Connection/Connection.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Invoice | Vintage Vault</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2a3d66;
            --secondary: #d4af37;
            --accent: #c19b76;
            --light: #f8f5f0;
            --dark: #1a1a1a;
            --success: #28a745;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .invoice-wrapper {
            max-width: 850px;
            margin: 30px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            position: relative;
        }
        
        .gold-border {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--secondary), #f4e4a6, var(--secondary));
        }
        
        .invoice-header {
            background: linear-gradient(135deg, var(--primary) 0%, #3a518d 100%);
            color: white;
            padding: 35px 40px 25px;
            position: relative;
            overflow: hidden;
        }
        
        .header-pattern {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .company-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 800;
            color: white;
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            margin-right: 12px;
            color: var(--secondary);
            font-size: 32px;
        }
        
        .invoice-title {
            text-align: right;
        }
        
        .invoice-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 700;
            margin: 0;
            color: white;
            letter-spacing: 1px;
        }
        
        .invoice-title p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 15px;
        }
        
        .invoice-body {
            padding: 40px;
        }
        
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .info-card {
            background: var(--light);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border-left: 4px solid var(--secondary);
        }
        
        .info-card h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 18px;
            color: var(--primary);
            display: flex;
            align-items: center;
        }
        
        .info-card h3 i {
            margin-right: 10px;
            color: var(--secondary);
        }
        
        .info-card p {
            margin-bottom: 8px;
            font-size: 15px;
        }
        
        .info-card .name {
            font-weight: 600;
            font-size: 18px;
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #e0e0e0, transparent);
            margin: 35px 0;
        }
        
        .amount-details {
            background: var(--light);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .amount-details::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 120px;
            height: 120px;
            background: var(--secondary);
            opacity: 0.08;
            border-radius: 0 0 0 100%;
        }
        
        .amount-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }
        
        .amount-title i {
            margin-right: 12px;
            color: var(--secondary);
        }
        
        .amount-table {
            width: 100%;
            max-width: 400px;
            margin-left: auto;
        }
        
        .amount-table tr {
            border-bottom: 1px dashed #e0e0e0;
        }
        
        .amount-table td {
            padding: 12px 5px;
            font-size: 16px;
        }
        
        .amount-table tr:last-child {
            border-bottom: none;
        }
        
        .amount-table .value {
            text-align: right;
            font-weight: 500;
        }
        
        .grand-total {
            font-size: 22px !important;
            font-weight: 700 !important;
            color: var(--primary) !important;
            padding-top: 15px !important;
        }
        
        .grand-total .value {
            color: var(--success);
        }
        
        .payment-section {
            text-align: center;
            padding: 20px 0 10px;
        }
        
        .payment-btn {
            background: linear-gradient(135deg, var(--primary) 0%, #3a518d 100%);
            color: white;
            border: none;
            padding: 16px 45px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(42, 61, 102, 0.25);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .payment-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(42, 61, 102, 0.35);
        }
        
        .payment-btn i {
            margin-right: 10px;
        }
        
        .invoice-footer {
            background: var(--light);
            padding: 25px 40px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        
        .footer-note {
            margin-bottom: 15px;
            font-style: italic;
        }
        
        .company-info {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        
        .company-info div {
            display: flex;
            align-items: center;
        }
        
        .company-info i {
            margin-right: 8px;
            color: var(--secondary);
        }
        
        .copyright {
            margin: 0;
            font-size: 13px;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate {
            animation: fadeIn 0.6s ease forwards;
        }
        
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
        
        /* Print styles */
        @media print {
            body { background: none; }
            .invoice-wrapper { box-shadow: none; margin: 0; }
            .payment-btn { display: none; }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .info-section {
                grid-template-columns: 1fr;
            }
            
            .invoice-header {
                padding: 25px;
            }
            
            .invoice-body {
                padding: 25px;
            }
            
            .company-brand {
                flex-direction: column;
                text-align: center;
            }
            
            .logo {
                margin-bottom: 15px;
                justify-content: center;
            }
            
            .invoice-title {
                text-align: center;
            }
            
            .amount-table {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-wrapper">
        <div class="gold-border"></div>
        
        <div class="invoice-header">
            <div class="header-pattern"></div>
            
            <div class="company-brand">
                <div class="logo">
                    <i class="fas fa-gem logo-icon"></i>
                    VINTAGE VAULT
                </div>
                <div class="invoice-title">
                    <h1>INVOICE</h1>
                    <?php
                    $aid = intval($_GET["aid"]);
                    $selectquery = "SELECT * 
                    FROM tbl_auction a 
                    INNER JOIN tbl_product p ON p.product_id = a.product_id 
                    INNER JOIN tbl_user u ON u.user_id = a.user_id 
                    WHERE a.auction_id = $aid";
                    $row=$conn->query($selectquery);
                    if($data=$row->fetch_assoc()) {
                    ?>
                    <p>Issued on: <?php echo $data["auction_date_time"] ?></p>
                </div>
            </div>
        </div>
        
        <div class="invoice-body">
            <div class="info-section">
                <div class="info-card animate">
                    <h3><i class="fas fa-user-circle"></i> Bill To</h3>
                    <p class="name"><?php echo $data["user_name"] ?></p>
                    <p><?php echo $data["user_address"] ?></p>
                    <p><i class="fas fa-envelope me-2"></i> <?php echo $data["user_email"] ?></p>
                    <p><i class="fas fa-phone me-2"></i> <?php echo $data["user_contact"] ?></p>
                </div>
                <?php } ?>
                
                <div class="info-card animate delay-1">
                    <h3><i class="fas fa-store"></i> From</h3>
                    <p class="name">Vintage Vault</p>
                    <p>Perumbavoor, Eranakulam</p>
                    <p>Kerala, 683547</p>
                    <p><i class="fas fa-envelope me-2"></i> vintagevault369@gmail.com</p>
                    <p><i class="fas fa-phone me-2"></i> 8606217184</p>
                </div>
            </div>
            
            <div class="divider"></div>
            
            <div class="amount-details animate delay-2">
                <h2 class="amount-title"><i class="fas fa-receipt"></i> Payment Details</h2>
                
                <?php 
                $wbid = $data["total_amound"];
                $taxPercent = 18; 
                $convPercent = 5;
                $tax = ($wbid * $taxPercent) / 100;
                $convFee = ($wbid * $convPercent) / 100;
                $grandTotal = $wbid + $tax + $convFee;

                // ✅ Update grand_total in tbl_auction (only if not set already)
                if (empty($data["grand_total"])) {
                    $updateQuery = "UPDATE tbl_auction 
                                    SET grand_total = '$grandTotal' 
                                    WHERE auction_id = '$aid'";
                    $conn->query($updateQuery);
                }
                ?>
                
                <table class="amount-table">
                    <tr>
                        <td>Winning Bid:</td>
                        <td class="value">₹<?php echo number_format($wbid, 2); ?></td>
                    </tr>
                    <tr>
                        <td>Tax (<?php echo $taxPercent; ?>%):</td>
                        <td class="value">₹<?php echo number_format($tax, 2); ?></td>
                    </tr>
                    <tr>
                        <td>Convenience Fee (<?php echo $convPercent; ?>%):</td>
                        <td class="value">₹<?php echo number_format($convFee, 2); ?></td>
                    </tr>
                    <tr>
                        <td class="grand-total">Total Amount:</td>
                        <td class="value grand-total">₹<?php echo number_format($grandTotal, 2); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="payment-section">
                <button class="payment-btn animate delay-3" onclick="window.location.href='payment.php?aid=<?php echo $data['auction_id']; ?>'">
                    <i class="fas fa-lock"></i> Proceed to Payment
                </button>
            </div>
        </div>
        
        <div class="invoice-footer">
            <p class="footer-note">Thank you for choosing Vintage Vault. We appreciate your business!</p>
            
            <div class="company-info">
                <div><i class="fas fa-envelope"></i> vintagevault369@gmail.com</div>
                <div><i class="fas fa-phone"></i> 8606217184</div>
                <div><i class="fas fa-map-marker-alt"></i> Perumbavoor, Eranakulam, Kerala</div>
            </div>
            
            <p class="copyright">© 2025 Vintage Vault. All rights reserved.</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation classes to elements
            const elementsToAnimate = document.querySelectorAll('.animate');
            elementsToAnimate.forEach(element => {
                element.style.opacity = '0';
            });
            
            setTimeout(() => {
                elementsToAnimate.forEach(element => {
                    element.style.opacity = '1';
                });
            }, 100);
        });
    </script>
</body>
</html>
