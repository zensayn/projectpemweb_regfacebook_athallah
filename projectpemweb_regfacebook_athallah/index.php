<?php
$errors = [];
$firstName = $surname = $emailOrMobile = $gender = '';
$day = $month = $year = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = trim($_POST['firstname']);
    $surname = trim($_POST['lastname']);
    $emailOrMobile = trim($_POST['reg_email__']);
    $password = $_POST['reg_passwd__'];
    $day = $_POST['birthday_day'];
    $month = $_POST['birthday_month'];
    $year = $_POST['birthday_year'];
    $gender = isset($_POST['sex']) ? $_POST['sex'] : '';

    if (empty($firstName)) {
        $errors['firstname'] = "What's your name?";
    }
    if (empty($surname)) {
        $errors['lastname'] = "What's your name?";
    }

    if (empty($emailOrMobile)) {
        $errors['reg_email__'] = "You'll use this when you log in and if you ever need to reset your password.";
    } elseif (!filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL)) {
        if (!is_numeric($emailOrMobile)) {
             $errors['reg_email__'] = "Please enter a valid mobile number or email address.";
        }
    }

    if (empty($password)) {
        $errors['reg_passwd__'] = "Enter a combination of at least six numbers and letters.";
    } elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{6,}$/', $password)) {
        $errors['reg_passwd__'] = "Password must be at least 6 characters long and contain both letters and numbers.";
    }

    if (empty($day) || empty($month) || empty($year)) {
        $errors['birthday'] = "Please select your date of birth.";
    }

    if (empty($gender)) {
        $errors['gender'] = "Please choose a gender.";
    }

    if (empty($errors)) {
        header("Location: success.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up for Facebook | Facebook</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main-container">
        <div class="content-body">
            <div class="logo-container">
				<h1 class="logo">facebook</h1>
			</div>

            <div class="form-container">
                <div class="form-header">
                    <h2>Create a new account</h2>
                    <p>It's quick and easy.</p>
                </div>
                <hr>
                <div class="form-body">
                    <form action="index.php" method="POST" novalidate>
                        <div class="name-inputs">
                            <input type="text" name="firstname" placeholder="First name" value="<?php echo htmlspecialchars($firstName); ?>">
                            <input type="text" name="lastname" placeholder="Surname" value="<?php echo htmlspecialchars($surname); ?>">
                        </div>
                         <?php if (isset($errors['firstname']) || isset($errors['lastname'])): ?>
                            <p class="error-text">What's your name?</p>
                        <?php endif; ?>

                        <div class="info-section">
                            <label>Date of birth <a href="#" class="info-icon">?</a></label>
                            <div class="dob-selects">
                                <select name="birthday_day" title="Day">
                                    <?php for ($i = 1; $i <= 31; $i++) echo "<option value='$i' " . ($day == $i ? 'selected' : '') . ">$i</option>"; ?>
                                </select>
                                <select name="birthday_month" title="Month">
                                    <?php
                                    $months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                                    foreach ($months as $key => $m) {
                                        $monthNum = $key + 1;
                                        echo "<option value='$monthNum' " . ($month == $monthNum ? 'selected' : '') . ">$m</option>";
                                    }
                                    ?>
                                </select>
                                <select name="birthday_year" title="Year">
                                    <?php for ($i = date('Y'); $i >= 1905; $i--) echo "<option value='$i' " . ($year == $i ? 'selected' : '') . ">$i</option>"; ?>
                                </select>
                            </div>
                             <?php if (isset($errors['birthday'])): ?>
                                <p class="error-text"><?php echo $errors['birthday']; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="info-section">
                             <label>Gender <a href="#" class="info-icon">?</a></label>
                            <div class="gender-radios">
                               <span><label for="female">Female</label><input type="radio" name="sex" id="female" value="1" <?php echo ($gender == '1' ? 'checked' : ''); ?>></span>
                               <span><label for="male">Male</label><input type="radio" name="sex" id="male" value="2" <?php echo ($gender == '2' ? 'checked' : ''); ?>></span>
                               <span><label for="custom">Custom</label><input type="radio" name="sex" id="custom" value="3" <?php echo ($gender == '3' ? 'checked' : ''); ?>></span>
                            </div>
                            <?php if (isset($errors['gender'])): ?>
                                <p class="error-text"><?php echo $errors['gender']; ?></p>
                            <?php endif; ?>
                        </div>

                        <input type="text" name="reg_email__" placeholder="Mobile number or email address" value="<?php echo htmlspecialchars($emailOrMobile); ?>">
                        <?php if (isset($errors['reg_email__'])): ?>
                            <p class="error-text"><?php echo $errors['reg_email__']; ?></p>
                        <?php endif; ?>

                        <input type="password" name="reg_passwd__" placeholder="New password">
                         <?php if (isset($errors['reg_passwd__'])): ?>
                            <p class="error-text"><?php echo $errors['reg_passwd__']; ?></p>
                        <?php endif; ?>

                        <p class="terms">
                            People who use our service may have uploaded your contact information to Facebook. <a href="#">Learn more.</a>
                        </p>
                        <p class="terms">
                            By clicking Sign Up, you agree to our <a href="#">Terms</a>, <a href="#">Privacy Policy</a> and <a href="#">Cookies Policy</a>. You may receive SMS notifications from us and can opt out at any time.
                        </p>

                        <div class="button-wrapper">
                            <button type="submit" class="signup-btn">Sign Up</button>
                        </div>
                        <a href="#" class="already-account">Already have an account?</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="footer-content">
            <div class="languages">
                <span>English (UK)</span>
                <a href="#">Bahasa Indonesia</a>
                <a href="#">Basa Jawa</a>
                <a href="#">Bahasa Melayu</a>
                <a href="#">日本語</a>
                <a href="#">العربية</a>
                <a href="#">Français (France)</a>
                <a href="#">Español</a>
                <a href="#">한국어</a>
                <a href="#">Português (Brasil)</a>
                <a href="#">Deutsch</a>
                <a href="#" class="plus-button">+</a>
            </div>
            <hr class="footer-hr">
            <div class="links">
                <a href="#">Sign Up</a>
                <a href="#">Log in</a>
                <a href="#">Messenger</a>
                <a href="#">Facebook Lite</a>
                <a href="#">Video</a>
                <a href="#">Meta Pay</a>
                <a href="#">Meta Store</a>
                <a href="#">Meta Quest</a>
                <a href="#">Ray-Ban Meta</a>
                <a href="#">Meta AI</a>
                <a href="#">Meta AI more content</a>
                <a href="#">Instagram</a>
                <a href="#">Threads</a>
                <a href="#">Voting Information Centre</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Privacy Centre</a>
                <a href="#">Meta in Indonesia</a>
                <a href="#">About</a>
                <a href="#">Create ad</a>
                <a href="#">Create Page</a>
                <a href="#">Developers</a>
                <a href="#">Careers</a>
                <a href="#">Cookies</a>
                <a href="#">AdChoices</a>
                <a href="#">Terms</a>
                <a href="#">Help</a>
                <a href="#">Contact uploading and non-users</a>
            </div>
            <p class="copyright">Meta © 2025</p>
        </div>
    </footer>

</body>
</html>