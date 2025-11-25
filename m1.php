<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>حجز موعد - صالون الحلاقة</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
            background-color: #f2f2f2;
            padding: 20px;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

    <h2 style="text-align:center;">📅 احجز موعدك الآن</h2>

    <form action="booking.php" method="post">
        <label for="name">الاسم الكامل:</label>
        <input type="text" id="name" name="name" required>

        <label for="phone">رقم الهاتف:</label>
        <input type="text" id="phone" name="phone" required>

        <label for="service">الخدمة المطلوبة:</label>
        <select id="service" name="service">
            <option value="قص شعر">قص شعر</option>
            <option value="حلاقة ذقن">حلاقة ذقن</option>
            <option value="تنظيف بشرة">تنظيف بشرة</option>
        </select>

        <label for="date">التاريخ:</label>
        <input type="date" id="date" name="date" required>

        <label for="time">الوقت:</label>
        <input type="time" id="time" name="time" required>

        <button type="submit">احجز الآن</button>
    </form>

</body>
</html>
