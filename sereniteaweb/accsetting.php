<?php
session_start();
require 'connect.php';

// Check login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];

// Fetch user data
$query = mysqli_query($con, "SELECT * FROM user WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

// ================= UPDATE PROFILE =================
if (isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    $new_username = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);

    mysqli_query($con, "UPDATE user SET fullname='$fullname', username='$new_username', email='$email' WHERE username='$username'");
    $_SESSION['user'] = $new_username;

    echo "<script>alert('✅ Profile updated successfully!'); window.location='accsetting.php';</script>";
}

// ================= CHANGE PASSWORD =================
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!password_verify($current_password, $user['password'])) {
        echo "<script>alert('❌ Current password is incorrect!');</script>";
    } elseif ($new_password != $confirm_password) {
        echo "<script>alert('❌ New passwords do not match!');</script>";
    } else {
        $hashed_pass = password_hash($new_password, PASSWORD_DEFAULT);
        mysqli_query($con, "UPDATE user SET password='$hashed_pass' WHERE username='$username'");
        echo "<script>alert('✅ Password updated successfully!'); window.location='accsetting.php';</script>";
    }
}

require 'userdash.php';
?>

<div class="main-content">
    <h3>Account Settings</h3>
    <p>Select an option below to manage your account.</p>

    <!-- OPTION SELECTOR -->
    <div class="setting-choice">
        <div class="choice-card" onclick="showSection('profile-section')">
            <i class="bi bi-person-lines-fill"></i>
            <h4>Change Profile</h4>
        </div>
        <div class="choice-card" onclick="showSection('password-section')">
            <i class="bi bi-shield-lock-fill"></i>
            <h4>Change Password</h4>
        </div>
    </div>

    <!-- PROFILE FORM -->
    <form method="POST" id="profile-section" class="acc-form section" style="display:none;">
        <h2>Update Profile Information</h2>
        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="change fullname">

        <label>Username</label>
        <input type="text" name="username" placeholder="change username">

        <label>Email</label>
        <input type="email" name="email" placeholder="change email">


        <button type="submit" name="update_profile" class="save-btn">Save Changes</button>
    </form>

    <!-- PASSWORD FORM -->
    <form method="POST" id="password-section" class="acc-form section" style="display:none;">
        <h2>Change Password</h2>
        <label>Current Password</label>
        <input type="password" name="current_password" placeholder="current password">

        <label>New Password</label>
        <input type="password" name="new_password" placeholder="New password">

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm new password">


        <button type="submit" name="change_password" class="save-btn">Change Password</button>
    </form>
</div>
</div>
<?php require 'footer.php'; ?>

<style>
/* OPTION CARDS */
.setting-choice {
    display: flex;
    gap: 20px;
    margin: 25px 0;
    flex-wrap: wrap;
}
.choice-card {
    background: #fffaf3;
    padding: 20px;
    border-radius: 12px;
    cursor: pointer;
    width: 240px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: 0.3s;
    border: 1px solid #d4c7b3;
}
.choice-card:hover {
    background: #8e6d50;
    color: #fff;
    transform: translateY(-4px);
}
.choice-card i {
    font-size: 2rem;
    margin-bottom: 8px;
    color: #6c584c;
}
.choice-card:hover i { color: #fff; }

/* FORMS */
.acc-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-width: 500px;
    background: #fffaf3;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    margin-top: 20px;
}
.acc-form h4 {
    margin-bottom: 10px;
    color: #4a3c2a;
}
.acc-form label { font-weight: 600; color: #4a3c2a; }
.acc-form input, .acc-form textarea {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #d4c7b3;
    font-size: 1rem;
    width: 100%;
}
.acc-form textarea { min-height: 70px; resize: none; }
.save-btn {
    background: #8e6d50;
    color: #fff;
    padding: 12px;
    border-radius: 8px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: .3s;
    margin-top: 10px;
}
.save-btn:hover { background: #73563d; }

/* Responsive */
@media screen and (max-width: 600px) {
    .setting-choice { flex-direction: column; align-items: center; }
    .choice-card { width: 100%; }
    .acc-form { width: 100%; }
}
</style>

<script>
function showSection(sectionId) {
    document.querySelectorAll('.section').forEach(sec => sec.style.display = 'none');
    document.getElementById(sectionId).style.display = 'block';
    window.scrollTo({top: 0, behavior: 'smooth'});
}
</script>
