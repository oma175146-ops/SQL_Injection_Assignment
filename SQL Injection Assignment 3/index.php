<?php
// 1. إعداد الاتصال بقاعدة البيانات
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "assignment_db";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$search_result = "";

// 2. معالجة طلب البحث عند الضغط على الزر [cite: 7]
if (isset($_POST['search'])) {
    $search_name = $_POST['search_query'];

    // 3. استخدام Prepared Statements لحل مشكلة SQL Injection 
    $stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $stmt->bind_param("s", $search_name); 
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $search_result .= "تم العثور على المستخدم: " . htmlspecialchars($row["username"]) . "<br>";
        }
    } else {
        $search_result = "لا يوجد نتائج مطابقة للبحث.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection Assignment 3</title>
</head>
<body>
    <h1> البحث الآمن</h1>
    
    <form method="POST" action="">
        <label for="search_query">ابحث عن اسم مستخدم:</label>
        <input type="text" id="search_query" name="search_query" placeholder="أدخل الاسم هنا..." required>
        
        <button type="submit" name="search">بحث</button>
    </form>

    <hr>

    <div id="results">
        <h3>نتائج البحث:</h3>
        <p><?php echo $search_result; ?></p>
    </div>
</body>
</html>