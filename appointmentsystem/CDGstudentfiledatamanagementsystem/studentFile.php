<?php
include 'database.php';

$message = "";
$students = [];
$adminLoginError = "";
$adminUsername = "chavie_admin";
$adminPassword = "fakedeveloper123";
$wantsToViewStudents = isset($_GET['view_students']);
$showAdminLogin = $wantsToViewStudents;
$showStudents = false;

if (isset($_POST['save_student'])) {
    $student_id = trim($_POST['student_id']);
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name'] ?? '');
    $last_name  = trim($_POST['last_name']);
    $address = trim($_POST['address'] ?? '');
    $birthdate = trim($_POST['birthdate'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    $email_address = trim($_POST['email_address'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $year_level = trim($_POST['year_level'] ?? '');
    $citizenship = trim($_POST['citizenship'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $verification_method = $_POST['verification_method'] ?? 'upload';
    $target_dir = "uploads/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = '';
    $upload_success = false;

    if ($verification_method === 'scan' && !empty($_POST['face_scan_data'])) {
        $face_data = $_POST['face_scan_data'];
        if (preg_match('/^data:image\/(\w+);base64,/', $face_data, $type)) {
            $face_data = substr($face_data, strpos($face_data, ',') + 1);
            $type = strtolower($type[1]);
            $face_data = base64_decode($face_data);
            if ($face_data !== false) {
                $extension = $type === 'jpeg' ? 'jpg' : $type;
                $file_name = $student_id . "_scan." . $extension;
                $target_file = $target_dir . $file_name;
                $upload_success = file_put_contents($target_file, $face_data) !== false;
            }
        }
    } elseif (isset($_FILES['face_image']) && $_FILES['face_image']['error'] === UPLOAD_ERR_OK) {
        $file_name = $student_id . "_" . basename($_FILES['face_image']['name']);
        $target_file = $target_dir . $file_name;
        $upload_success = move_uploaded_file($_FILES['face_image']['tmp_name'], $target_file);
    }

    if ($upload_success && $target_file !== '') {
        $sql = "INSERT INTO students (student_id, first_name, middle_name, last_name, address, birthdate, contact_number, email_address, course, year_level, citizenship, gender, face_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$student_id, $first_name, $middle_name, $last_name, $address, $birthdate, $contact_number, $email_address, $course, $year_level, $citizenship, $gender, $target_file])) {
            $message = "Student Registered Successfully!";
        } else {
            $message = "Error saving student data.";
        }
    } else {
        $message = "Please upload a face image or use face scan to capture the face data.";
    }
}

if (isset($_POST['admin_login'])) {
    $username = trim($_POST['admin_username'] ?? '');
    $password = trim($_POST['admin_password'] ?? '');

    if ($username === $adminUsername && $password === $adminPassword) {
        $showStudents = true;
        $showAdminLogin = false;

        $stmt = $pdo->query("SELECT id, student_id, first_name, middle_name, last_name, address, birthdate, contact_number, email_address, course, year_level, citizenship, gender, face_path FROM students ORDER BY id DESC");
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $adminLoginError = "Invalid admin username or password.";
        $showAdminLogin = true;
    }
}

if ($showStudents) {
    $stmt = $pdo->query("SELECT id, student_id, first_name, middle_name, last_name, address, birthdate, contact_number, email_address, course, year_level, citizenship, gender, face_path FROM students ORDER BY id DESC");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>STUDENT FILES DATA SYSTEMS</title>  
</head>
<body>

<div class="header-wrapper">
    <div class="header">
        <div class="header-left">
            <img class="header-logo" src="../chavie1/download (26).jpg" alt="Logo" >
            <span class="school-name">Colegio de Getafe</span>
        </div>
        <div class="header-center">
            <h2>Student Admission</h2>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="index.php" class="btn-view">Home</a>
            <button type="button" id="view-students-btn" class="btn-view" onclick="toggleStudentsView()"><?php echo $showStudents ? 'Hide Students' : 'View Students'; ?></button>
        </div>
    </div>
</div>
<div id="student-form-wrapper" style="display: <?php echo ($showStudents || $showAdminLogin) ? 'none' : 'block'; ?>;">
<form method="POST" enctype="multipart/form-data" autocomplete="off">
    <div class="main-container">
        <div class="section">
            <h3>CDG Student Data Information</h3>
            <div class="input-group">
                <label>Student ID:</label>
                <input type="text" name="student_id" placeholder="Enter Student ID" required>
            </div>
            <div class="input-group">
                <label>First Name:</label>
                <input type="text" name="first_name" placeholder="Enter First Name" required>
            </div>
            <div class="input-group">
                <label>Middle Name:</label>
                <input type="text" name="middle_name" placeholder="Enter Middle Name">
            </div>
            <div class="input-group">
                <label>Last Name:</label>
                <input type="text" name="last_name" placeholder="Enter Last Name" required>
            </div>
            <div class="input-group">
                <label>Address:</label>
                <input type="text" name="address" placeholder="Enter Address">
            </div>
            <div class="input-group">
                <label>Birthdate:</label>
                <input type="date" name="birthdate">
            </div>
            <div class="input-group">
                <label>Contact Number:</label>
                <input type="text" name="contact_number" placeholder="Enter Contact Number">
            </div>
            <div class="input-group">
                <label>Email Address:</label>
                <input type="email" name="email_address" placeholder="Enter Email Address" autocomplete="off">
            </div>
            <div class="input-group">
                <label>Course:</label>
                <select name="course">
                     <option value="BSIS">BSIS (BACHELOR OF SCIENCE IN INFORMATION SYSTEMS)</option>
                      <option value="BAEL">BAEL (BACHELOR OF ARTS IN EDUCATION)</option>
                       <option value="BSCRIM">BSCRIM (BACHELOR OF SCIENCE IN CRIMINOLOGY)</option>
                        <option value="BSTM">BSTM (BACHELOR OF SCIENCE IN TOURISM MANAGEMENT)</option>
                      <option value="BSN">BSN (BACHELOR OF SCIENCE IN NURSING)</option>
                </select>
            </div>
            <div class="input-group">
                <label>Year Level:</label>
                <select name="year_level">
                    <option value="first_year">First Year</option>
                    <option value="second_year">Second Year</option>
                    <option value="third_year">Third Year</option>
                    <option value="fourth_year">Fourth Year</option>
                </select>
            </div>
            <div class="input-group">
                <label>Citizenship:</label>
                <select name="citizenship">
                    <option value="Filipino">Filipino</option>
                    <option value="American">American</option>
                    <option value="Canadian">Canadian</option>
                    <option value="Others">Others</option>
                </select>
            </div>
            <div class="input-group">
                <label>Gender:</label>
                <select name="gender">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>

        <div class="section">
            <h3>Face Verification</h3>
            <p style="font-size: 12px; color: #ccc;">Choose one method: upload a face image or capture one from the camera.</p>

            <div class="input-group radio-group">
                <label><input type="radio" name="verification_method" value="upload" checked onclick="switchMethod('upload')"> Upload File</label>
                <label><input type="radio" name="verification_method" value="scan" onclick="switchMethod('scan')"> Face Scan</label>
            </div>

            <div class="input-group" id="upload-group">
                <label>Upload Image</label>
                <input type="file" name="face_image" accept="image/*">
            </div>

            <div class="input-group" id="scan-group" style="display: none;">
                <label>Use Camera</label>
                <video id="video" autoplay muted playsinline style="border: 1px solid #444; border-radius: 4px;"></video>
                <button type="button" onclick="captureFace()">Capture Face</button>
                <canvas id="canvas" style="display: none;"></canvas>
                <input type="hidden" name="face_scan_data" id="face_scan_data">
                <div id="preview"></div>
            </div>

            <div class="btn-container">
                <button type="submit" name="save_student" class="btn-save">--SAVE--</button>
            </div>
            <p><?php echo $message; ?></p>
        </div>
    </div>
</form>
</div>

    <div id="admin-login-wrapper" class="section admin-login-wrapper" style="max-width: 520px; margin: 0 auto 20px; display: <?php echo $showAdminLogin ? 'block' : 'none'; ?>;">
        <h3>Admin Login Required</h3>
        <p>Please log in as admin to view student records.</p>
        <?php if (!empty($adminLoginError)): ?>
            <p class="admin-login-error"><?php echo htmlspecialchars($adminLoginError); ?></p>
        <?php endif; ?>
        <form method="POST" autocomplete="off">
            <div class="input-group">
                <label for="admin-username">Username</label>
                <input type="text" id="admin-username" name="admin_username" autocomplete="off" required>
            </div>
            <div class="input-group">
                <label for="admin-password">Password</label>
                <input type="password" id="admin-password" name="admin_password" autocomplete="new-password" required>
            </div>
            <div class="btn-container" style="display: flex; gap: 10px; justify-content: flex-end;">
                <a href="index.php" class="btn-view">Back to Main Page</a>
                <button type="submit" name="admin_login" class="btn-view">Login</button>
            </div>
        </form>
    </div>

    <div id="student-records" class="section" style="max-width: calc(100% - 40px); margin: 0 20px 20px; display: <?php echo $showStudents ? 'block' : 'none'; ?>;">
        <h3>Student Records</h3>
        <div style="margin-bottom: 12px;">
            <a href="index.php" class="btn-view">Back to Main Page</a>
        </div>
        <table class="students-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student ID</th>
                    <th>First Name</th>
                    <th> Name</th>
                    <th>Last Name</th>
                    <th>Address</th>
                    <th>Birthdate</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Citizenship</th>
                    <th>Gender</th>
                    <th>Face File</th>
                    <th>Preview</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $index => $student): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                            <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['middle_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['address']); ?></td>
                            <td><?php echo htmlspecialchars($student['birthdate']); ?></td>
                            <td><?php echo htmlspecialchars($student['contact_number']); ?></td>
                            <td><?php echo htmlspecialchars($student['email_address']); ?></td>
                            <td><?php echo htmlspecialchars($student['course']); ?></td>
                            <td><?php echo htmlspecialchars($student['year_level']); ?></td>
                            <td><?php echo htmlspecialchars($student['citizenship']); ?></td>
                            <td><?php echo htmlspecialchars($student['gender']); ?></td>
                            <td><?php echo htmlspecialchars($student['face_path']); ?></td>
                            <td>
                                <?php if ($student['face_path'] && file_exists($student['face_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($student['face_path']); ?>" alt="Face" class="preview-thumb" onclick="openZoom('<?php echo htmlspecialchars($student['face_path'], ENT_QUOTES); ?>')" />
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="15" style="text-align:center;">No student records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="zoom-overlay" class="zoom-overlay" onclick="closeZoom(event)">
        <div class="zoom-content">
            <button type="button" class="close-zoom-btn" onclick="closeZoom(event)">&times;</button>
            <img id="zoom-image" src="" alt="Zoomed Student Face">
        </div>
    </div>

<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const preview = document.getElementById('preview');
    let stream = null;

    function switchMethod(method) {
        const uploadGroup = document.getElementById('upload-group');
        const scanGroup = document.getElementById('scan-group');
        if (method === 'scan') {
            uploadGroup.style.display = 'none';
            scanGroup.style.display = 'block';
            startCamera();
        } else {
            uploadGroup.style.display = 'block';
            scanGroup.style.display = 'none';
            stopCamera();
        }
    }

    async function startCamera() {
        if (stream) return;
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
            video.srcObject = stream;
        } catch (error) {
            preview.innerHTML = '<span style="color: #ff6b6b;">Camera access is required for face scan.</span>';
        }
    }

    function stopCamera() {
        if (!stream) return;
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }

    function captureFace() {
        if (!stream) {
            preview.innerHTML = '<span style="color: #ff6b6b;">Start the camera first.</span>';
            return;
        }
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        const dataUrl = canvas.toDataURL('image/jpeg');
        document.getElementById('face_scan_data').value = dataUrl;
        preview.innerHTML = '<img src="' + dataUrl + '" alt="Face preview" style="width:100%; max-width:240px; border:1px solid #444; margin-top:10px;">';
    }

    function toggleStudentsView() {
        const records = document.getElementById('student-records');
        const formWrapper = document.getElementById('student-form-wrapper');
        const loginWrapper = document.getElementById('admin-login-wrapper');
        const button = document.getElementById('view-students-btn');
        if (!records || !button || !formWrapper || !loginWrapper) {
            return;
        }
        const recordsVisible = records.style.display === 'block';

        if (recordsVisible) {
            records.style.display = 'none';
            loginWrapper.style.display = 'none';
            formWrapper.style.display = 'block';
            button.innerText = 'View Students';
            return;
        }

        records.style.display = 'none';
        formWrapper.style.display = 'none';
        loginWrapper.style.display = 'block';
        button.innerText = 'View Students';
    }

    function openZoom(imageUrl) {
        const overlay = document.getElementById('zoom-overlay');
        const zoomImage = document.getElementById('zoom-image');
        zoomImage.src = imageUrl;
        overlay.classList.add('active');
    }

    function closeZoom(event) {
        if (event.target.id === 'zoom-overlay' || event.target.classList.contains('close-zoom-btn')) {
            const overlay = document.getElementById('zoom-overlay');
            overlay.classList.remove('active');
            document.getElementById('zoom-image').src = '';
        }
    }

    window.addEventListener('beforeunload', stopCamera);
</script>
</body>
</html>
