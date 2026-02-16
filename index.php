<?php
// --- 1. การเชื่อมต่อ Database ---
$host = "localhost";
$user = "root";
$pass = ""; // ปกติ XAMPP จะเป็นค่าว่าง
$db   = "todo_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error); }
$conn->set_charset("utf8mb4");

// --- 2. PHP Logic (จัดการ Action ต่างๆ) ---

// เพิ่มงานใหม่
if (isset($_POST['add_task']) && !empty(trim($_POST['task_text']))) {
    $text = $conn->real_escape_string($_POST['task_text']);
    $conn->query("INSERT INTO tasks (task_text) VALUES ('$text')");
    header("Location: index.php");
}

// ติ๊กงานว่าเสร็จแล้ว/ยังไม่เสร็จ
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE tasks SET is_done = NOT is_done WHERE id = $id");
    header("Location: index.php");
}

// ลบงาน
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id = $id");
    header("Location: index.php");
}

// บันทึกคอมเมนต์
if (isset($_POST['save_comment'])) {
    $id = (int)$_POST['task_id'];
    $cmt = $conn->real_escape_string($_POST['comment_text']);
    $conn->query("UPDATE tasks SET comment_text = '$cmt' WHERE id = $id");
    header("Location: index.php");
}

// ดึงข้อมูลทั้งหมดมาโชว์
$result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>To-Do List Deluxe (PHP Edition)</title>
    <style>
        /* CSS จากต้นฉบับของคุณที่ปรับปรุงให้รองรับ PHP */
        body { margin: 0; font-family: "Poppins", sans-serif; background: linear-gradient(135deg, #4b2aff, #8e54e9); min-height: 100vh; display: flex; justify-content: center; align-items: flex-start; padding-top: 40px; color: #fff; }
        .container { width: 500px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(15px); border-radius: 25px; padding: 35px; box-shadow: 0 12px 35px rgba(0,0,0,0.35); animation: fadeIn 0.8s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        h1 { text-align: center; font-size: 28px; margin-bottom: 20px; text-shadow: 0 0 10px rgba(255,255,255,0.5); }
        .input-area { display: flex; gap: 10px; }
        input[type="text"], .comment-input { flex: 1; padding: 12px; border-radius: 12px; border: none; outline: none; font-size: 16px; background: rgba(255,255,255,0.8); color: #333; }
        button { padding: 10px 15px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; transition: 0.2s; }
        .add-btn { background: linear-gradient(135deg, #ff9a9e, #fad0c4); color: #333; }
        button:hover { transform: scale(1.07); }
        ul { list-style: none; padding: 0; margin-top: 20px; }
        li { background: rgba(255,255,255,0.2); padding: 15px; border-radius: 15px; margin-bottom: 12px; }
        .task-row { display: flex; justify-content: space-between; align-items: center; }
        .done { text-decoration: line-through; color: #d1ffd1; opacity: 0.7; }
        .btn-group { display: flex; gap: 6px; }
        .check-btn { background: #7dff7d; }
        .delete-btn { background: #ff6b6b; color: white; }
        .comment-btn { background: #ffe066; }
        .comment-box { margin-top: 12px; background: rgba(255,255,255,0.25); padding: 10px; border-radius: 10px; }
        .comment-text { margin-top: 8px; font-size: 14px; padding: 8px; background: rgba(255,255,255,0.2); border-radius: 10px; color: #eee; }
        a { text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h1>✨ To-Do List Deluxe ✨</h1>

    <form class="input-area" method="POST" action="index.php">
        <input type="text" name="task_text" placeholder="เพิ่มงานใหม่..." required>
        <button type="submit" name="add_task" class="add-btn">เพิ่ม</button>
    </form>

    <ul>
        <?php while($row = $result->fetch_assoc()): ?>
        <li>
            <div class="task-row">
                <span class="task-text <?php echo $row['is_done'] ? 'done' : ''; ?>">
                    <?php echo htmlspecialchars($row['task_text']); ?>
                </span>
                <div class="btn-group">
                    <a href="?toggle=<?php echo $row['id']; ?>"><button class="check-btn">✓</button></a>
                    <button class="comment-btn" onclick="toggleComment(<?php echo $row['id']; ?>)">💬</button>
                    <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('ยืนยันการลบ?')"><button class="delete-btn">ลบ</button></a>
                </div>
            </div>

            <div id="comment-area-<?php echo $row['id']; ?>" class="comment-box" style="display: <?php echo empty($row['comment_text']) ? 'none' : 'block'; ?>;">
                <form method="POST" style="display: flex; gap: 5px;">
                    <input type="hidden" name="task_id" value="<?php echo $row['id']; ?>">
                    <input type="text" name="comment_text" class="comment-input" placeholder="พิมพ์คอมเมนต์..." value="<?php echo htmlspecialchars($row['comment_text'] ?? ''); ?>">
                    <button type="submit" name="save_comment" class="check-btn">บันทึก</button>
                </form>
                <?php if(!empty($row['comment_text'])): ?>
                    <div class="comment-text">📌 <?php echo htmlspecialchars($row['comment_text']); ?></div>
                <?php endif; ?>
            </div>
        </li>
        <?php endwhile; ?>
    </ul>
</div>

<script>
    function toggleComment(id) {
        let el = document.getElementById('comment-area-' + id);
        el.style.display = (el.style.display === 'none') ? 'block' : 'none';
    }
</script>

</body>
</html>