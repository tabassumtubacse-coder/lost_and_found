<!DOCTYPE html>
<html>
<head>
    <title>Movie Uthsob Booking</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input:focus, select:focus {
            border-color: #667eea;
            outline: none;
        }

        #total {
            background-color: #f3f3f3;
            font-weight: bold;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #5a67d8;
        }

        .submit-btn {
            background: #28a745;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background: #218838;
        }
    </style>

    <script>
        
    </script>

</head>
<body>

<div class="container">

    <h2>🎬 Movie Ticket Booking</h2>

    <form action="insert.php" method="POST">
        
        <label>Booking Date:</label>
        <input type="date" name="date" required>

        <label>Ticket Type:</label>
        <select name="type" id="type" onclick="calculatePrice()">
            <option value="">Select</option>
            <option value="Normal">Normal (350 BDT)</option>
            <option value="Premium">Premium (500 BDT)</option>
        </select>

        <label>Quantity:</label>
        <input type="number" name="quantity" id="quantity" onkeyup="calculatePrice()" min="1" required>

        <label>Total Price:</label>
        <input type="text" name="total" id="total" readonly>

       
        <input type="submit" value="Book Ticket" class="submit-btn">

    </form>

</div>

</body>
</html>