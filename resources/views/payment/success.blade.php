
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Successful</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #ecfdf5, #f0fdf4, #eff6ff);
            color: #1f2937;
        }

        .success-card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            padding: 45px 35px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.6s ease;
        }

        .success-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            font-size: 48px;
            font-weight: bold;
            box-shadow: 0 0 0 10px #f0fdf4;
        }

        h1 {
            font-size: 30px;
            margin-bottom: 15px;
            color: #14532d;
        }

        .subtitle {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .order-status {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 30px;
            color: #166534;
            font-size: 14px;
            line-height: 1.6;
        }

        .status-label {
            display: block;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px 20px;
            background: #16a34a;
            color: #ffffff;
            text-decoration: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s ease,
                        transform 0.3s ease,
                        box-shadow 0.3s ease;
        }

        .btn:hover {
            background: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.25);
        }

        .footer {
            margin-top: 25px;
            font-size: 12px;
            color: #9ca3af;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .success-card {
                padding: 35px 22px;
            }

            h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <main class="success-card">

        <div class="success-icon" aria-hidden="true">
            &#10003;
        </div>

        <h1>Payment Successful!</h1>

        <p class="subtitle">
            Thank you for your order! <br> We have Received Your Order. We will connect with you soon....<br>
            Your card payment will be verify.
        </p>

        <div class="order-status">
            <span class="status-label">
                &#10003; Order Confirmed
            </span>

            Your order has been saved successfully.
            We're excited to serve you!
        </div>

        <a href="{{ route('products') }}" class="btn">
            Continue Shopping &rarr;
        </a>
        <br>

         <a href="{{ route('index') }}" class="btn">
            Continue in the homepage &rarr;
        </a>

        <p class="footer">
            Thank you for shopping with us.
        </p>

    </main>

</body>
</html>
