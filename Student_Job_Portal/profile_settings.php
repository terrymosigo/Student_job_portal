<?php
session_start();
require_once "includes/config.php";

if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['employer_id'];
$success_message = $error_message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company_name = trim($_POST['company_name']);
    $industry = $_POST['industry'] ?? '';
    $company_type = $_POST['company_type'] ?? '';
    $address = trim($_POST['address']);
    $county = $_POST['county'] ?? '';
    $phone = trim($_POST['phone']);
    $num_employees = $_POST['num_employees'] ?? null; // Updated to match form field name
    $website = trim($_POST['website']);
    $description = trim($_POST['description']);

    // Validate required fields
    if (!empty($company_name) && !empty($industry) && !empty($company_type) && !empty($county) && !empty($phone)) {
        // Prepare SQL query
        $sql = "UPDATE users SET company_name=?, industry=?, company_type=?, address=?, county=?, phone=?, num_employees=?, website=?, description=? WHERE id=?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("SQL Error: " . $conn->error); // Output error if prepare fails
        }

        // Bind parameters and execute
        $stmt->bind_param("sssssssssi", $company_name, $industry, $company_type, $address, $county, $phone, $num_employees, $website, $description, $employer_id);
        if ($stmt->execute()) {
            $success_message = "Profile updated successfully!";
            $_SESSION['employer_name'] = $company_name;
        } else {
            $error_message = "Failed to update profile.";
        }
        $stmt->close();
    } else {
        $error_message = "Please fill out all required fields.";
    }
}

// Fetch employer data
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result = $stmt->get_result();
$employer = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Company Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
        }
        .settings-container {
            max-width: 900px;
            margin: 50px auto;
            background: #ffffff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .form-label {
            font-weight: 600;
        }
        .btn-primary {
            width: 100%;
        }
    </style>
</head>
<body>

<div class="settings-container">
    <h4 style="color: #ff7f00; font-weight: 600;">Update Company Profile</h4>

    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php elseif ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Company Name *</label>
            <input type="text" name="company_name" class="form-control" value="<?php echo htmlspecialchars($employer['company_name']); ?>" required>
        </div>

        <!-- Industry Dropdown -->
<div class="mb-3">
    <label class="form-label">Industry *</label>
    <select name="industry" class="form-control" required>
        <option>- Select company industry -</option>
        <option <?= ($employer['industry'] ?? '') == 'Engineering / Technical' ? 'selected' : '' ?>>Engineering / Technical</option>
        <option <?= ($employer['industry'] ?? '') == 'Healthcare / Medical' ? 'selected' : '' ?>>Healthcare / Medical</option>
        <option <?= ($employer['industry'] ?? '') == 'Creative / Arts' ? 'selected' : '' ?>>Creative / Arts</option>
        <option <?= ($employer['industry'] ?? '') == 'Education / Teaching' ? 'selected' : '' ?>>Education / Teaching</option>
        <option <?= ($employer['industry'] ?? '') == 'Oil and Gas / Marine' ? 'selected' : '' ?>>Oil and Gas / Marine</option>
        <option <?= ($employer['industry'] ?? '') == 'Manufacturing / Production / FMCG' ? 'selected' : '' ?>>Manufacturing / Production / FMCG</option>
        <option <?= ($employer['industry'] ?? '') == 'Media / Radio / TV' ? 'selected' : '' ?>>Media / Radio / TV</option>
        <option <?= ($employer['industry'] ?? '') == 'Agriculture / Agro-Allied' ? 'selected' : '' ?>>Agriculture / Agro-Allied</option>
        <option <?= ($employer['industry'] ?? '') == 'NGO / Non-Profit Associations' ? 'selected' : '' ?>>NGO / Non-Profit Associations</option>
        <option <?= ($employer['industry'] ?? '') == 'Government' ? 'selected' : '' ?>>Government</option>
        <option <?= ($employer['industry'] ?? '') == 'Building / Construction' ? 'selected' : '' ?>>Building / Construction</option>
        <option <?= ($employer['industry'] ?? '') == 'Hospitality' ? 'selected' : '' ?>>Hospitality</option>
        <option <?= ($employer['industry'] ?? '') == 'Insurance' ? 'selected' : '' ?>>Insurance</option>
        <option <?= ($employer['industry'] ?? '') == 'Law / Legal' ? 'selected' : '' ?>>Law / Legal</option>
        <option <?= ($employer['industry'] ?? '') == 'Consulting' ? 'selected' : '' ?>>Consulting</option>
        <option <?= ($employer['industry'] ?? '') == 'Banking / Financial Services' ? 'selected' : '' ?>>Banking / Financial Services</option>
        <option <?= ($employer['industry'] ?? '') == 'Food Services' ? 'selected' : '' ?>>Food Services</option>
    </select>
</div>

        <!-- Company Type Dropdown -->
<div class="mb-3">
    <label class="form-label">Company Type *</label>
    <select name="company_type" class="form-control" required>
        <option>- Select Company Type -</option>
        <option <?= ($employer['company_type'] ?? '') == 'Direct Employer' ? 'selected' : '' ?>>Direct Employer</option>
        <option <?= ($employer['company_type'] ?? '') == 'Recruiting Firm' ? 'selected' : '' ?>>Recruiting Firm</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($employer['address'] ?? ''); ?>">
</div>


        <div class="mb-3">
            <label class="form-label">Counties *</label>
            <select name="county" class="form-control" required>
                <option value="">- Select company location -</option>
                <?php
                $counties = ["Nairobi", "Mombasa", "Baringo", "Bomet", "Bungoma", "Busia", "Chuka", "Eldoret", "Elgeyo Marakwet", "Embu", "Garissa", "Homa Bay", "Isiolo", "Kajiado", "Kakamega", "Karatina", "Kericho"];
                foreach ($counties as $county) {
                    echo '<option '. ($employer['county'] == $county ? 'selected' : '') .'>'.$county.'</option>';
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone Number *</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($employer['phone']); ?>" required>
        </div>

        <!-- Number of Employees Dropdown -->
<div class="mb-3">
    <label class="form-label">Number of Employees *</label>
    <select name="employees" class="form-control" required>
        <option>- No of Employees -</option>
        <option <?= ($employer['employees'] ?? '') == '1-5' ? 'selected' : '' ?>>1-5</option>
        <option <?= ($employer['employees'] ?? '') == '6-10' ? 'selected' : '' ?>>6-10</option>
        <option <?= ($employer['employees'] ?? '') == '11-20' ? 'selected' : '' ?>>11-20</option>
        <option <?= ($employer['employees'] ?? '') == '21-50' ? 'selected' : '' ?>>21-50</option>
        <option <?= ($employer['employees'] ?? '') == '51-100' ? 'selected' : '' ?>>51-100</option>
        <option <?= ($employer['employees'] ?? '') == '101-500' ? 'selected' : '' ?>>101-500</option>
        <option <?= ($employer['employees'] ?? '') == '501-5000' ? 'selected' : '' ?>>501-5000</option>
        <option <?= ($employer['employees'] ?? '') == '5001+' ? 'selected' : '' ?>>5001+</option>
    </select>
</div>

        <div class="mb-3">
            <label class="form-label">Website</label>
            <input type="text" name="website" class="form-control" value="<?php echo htmlspecialchars($employer['website']); ?>">
        </div>

        <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="4" class="form-control"><?php echo htmlspecialchars($employer['description'] ?? ''); ?></textarea>
</div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
</div>

</body>
</html>
