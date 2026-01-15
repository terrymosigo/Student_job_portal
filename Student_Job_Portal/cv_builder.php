<?php
// Start the session to store form data
session_start();

// Initialize variables
$errors = [];
$success_message = "";

// Define CV sections and their fields
$cv_sections = [
    'personal' => ['first_name', 'last_name', 'email', 'phone', 'address', 'profile_summary'],
    'education' => ['degree', 'institution', 'location', 'graduation_date', 'description'],
    'experience' => ['job_title', 'company', 'location', 'start_date', 'end_date', 'description'],
    'skills' => ['skill_name', 'proficiency'],
    'languages' => ['language', 'proficiency'],
    'references' => ['name', 'company', 'position', 'email', 'phone']
];

// Initialize session data if not set
if (!isset($_SESSION['cv_data'])) {
    $_SESSION['cv_data'] = [
        'personal' => [],
        'education' => [],
        'experience' => [],
        'skills' => [],
        'languages' => [],
        'references' => []
    ];
}

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check which form was submitted
    if (isset($_POST['section'])) {
        $section = $_POST['section'];
        
        // Validate required fields
        foreach ($cv_sections[$section] as $field) {
            if (empty($_POST[$field])) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . " is required";
            }
        }
        
        // If no errors, save the data
        if (empty($errors)) {
            $entry = [];
            foreach ($cv_sections[$section] as $field) {
                $entry[$field] = htmlspecialchars($_POST[$field]);
            }
            
            // For personal info, replace the data
            if ($section === 'personal') {
                $_SESSION['cv_data'][$section] = $entry;
            } else {
                // For other sections, add to array
                $_SESSION['cv_data'][$section][] = $entry;
            }
            
            $success_message = ucfirst($section) . " information saved successfully!";
        }
    }
    
    // Handle delete operations
    if (isset($_POST['delete_section']) && isset($_POST['delete_index'])) {
        $delete_section = $_POST['delete_section'];
        $delete_index = (int)$_POST['delete_index'];
        
        if (isset($_SESSION['cv_data'][$delete_section][$delete_index])) {
            unset($_SESSION['cv_data'][$delete_section][$delete_index]);
            // Reindex the array
            $_SESSION['cv_data'][$delete_section] = array_values($_SESSION['cv_data'][$delete_section]);
            $success_message = "Entry deleted successfully!";
        }
    }
    
    // Handle reset
    if (isset($_POST['reset_cv'])) {
        $_SESSION['cv_data'] = [
            'personal' => [],
            'education' => [],
            'experience' => [],
            'skills' => [],
            'languages' => [],
            'references' => []
        ];
        $success_message = "CV data has been reset!";
    }
    
    // Generate PDF (placeholder - would need a PDF library in a real implementation)
    if (isset($_POST['generate_pdf'])) {
        // This would be where you'd generate a PDF using a library like FPDF or TCPDF
        // For now, just show a success message
        $success_message = "PDF would be generated here in a complete implementation.";
    }
}

// Helper function to print form fields
function printFormFields($section, $fields, $data = []) {
    foreach ($fields as $field) {
        $label = ucfirst(str_replace('_', ' ', $field));
        $value = isset($data[$field]) ? $data[$field] : '';
        
        echo "<div class='form-group'>";
        echo "<label for='$field'>$label:</label>";
        
        if ($field === 'description' || $field === 'profile_summary') {
            echo "<textarea id='$field' name='$field' class='form-control' rows='4'>$value</textarea>";
        } else if ($field === 'proficiency') {
            echo "<select id='$field' name='$field' class='form-control'>";
            $levels = ['Beginner', 'Intermediate', 'Advanced', 'Expert', 'Native'];
            foreach ($levels as $level) {
                $selected = ($value === $level) ? 'selected' : '';
                echo "<option value='$level' $selected>$level</option>";
            }
            echo "</select>";
        } else {
            $type = ($field === 'email') ? 'email' : (
                   (strpos($field, 'date') !== false) ? 'date' : 'text');
            echo "<input type='$type' id='$field' name='$field' class='form-control' value='$value'>";
        }
        
        echo "</div>";
    }
}

// Helper function to display saved entries
function displaySavedEntries($section, $entries) {
    if (empty($entries)) {
        echo "<p>No $section entries added yet.</p>";
        return;
    }
    
    foreach ($entries as $index => $entry) {
        echo "<div class='card mb-3'>";
        echo "<div class='card-body'>";
        
        switch ($section) {
            case 'education':
                echo "<h5 class='card-title'>{$entry['degree']} - {$entry['institution']}</h5>";
                echo "<h6 class='card-subtitle mb-2 text-muted'>{$entry['location']} | {$entry['graduation_date']}</h6>";
                echo "<p class='card-text'>{$entry['description']}</p>";
                break;
            case 'experience':
                echo "<h5 class='card-title'>{$entry['job_title']} at {$entry['company']}</h5>";
                echo "<h6 class='card-subtitle mb-2 text-muted'>{$entry['location']} | {$entry['start_date']} to {$entry['end_date']}</h6>";
                echo "<p class='card-text'>{$entry['description']}</p>";
                break;
            case 'skills':
                echo "<h5 class='card-title'>{$entry['skill_name']}</h5>";
                echo "<h6 class='card-subtitle mb-2 text-muted'>Proficiency: {$entry['proficiency']}</h6>";
                break;
            case 'languages':
                echo "<h5 class='card-title'>{$entry['language']}</h5>";
                echo "<h6 class='card-subtitle mb-2 text-muted'>Proficiency: {$entry['proficiency']}</h6>";
                break;
            case 'references':
                echo "<h5 class='card-title'>{$entry['name']} - {$entry['position']}</h5>";
                echo "<h6 class='card-subtitle mb-2 text-muted'>{$entry['company']}</h6>";
                echo "<p class='card-text'>Email: {$entry['email']} | Phone: {$entry['phone']}</p>";
                break;
        }
        
        echo "<form method='post'>";
        echo "<input type='hidden' name='delete_section' value='$section'>";
        echo "<input type='hidden' name='delete_index' value='$index'>";
        echo "<button type='submit' class='btn btn-sm btn-danger'>Delete</button>";
        echo "</form>";
        
        echo "</div>";
        echo "</div>";
    }
}

// Function to preview the CV
function previewCV($cv_data) {
    echo "<div class='cv-preview'>";
    
    // Personal information
    if (!empty($cv_data['personal'])) {
        $personal = $cv_data['personal'];
        echo "<div class='cv-section'>";
        echo "<h2>{$personal['first_name']} {$personal['last_name']}</h2>";
        echo "<p>{$personal['email']} | {$personal['phone']} | {$personal['address']}</p>";
        echo "<div class='profile-summary'>{$personal['profile_summary']}</div>";
        echo "</div>";
    }
    
    // Education
    if (!empty($cv_data['education'])) {
        echo "<div class='cv-section'>";
        echo "<h3>Education</h3>";
        foreach ($cv_data['education'] as $edu) {
            echo "<div class='cv-item'>";
            echo "<h4>{$edu['degree']} - {$edu['institution']}</h4>";
            echo "<p>{$edu['location']} | {$edu['graduation_date']}</p>";
            echo "<div class='description'>{$edu['description']}</div>";
            echo "</div>";
        }
        echo "</div>";
    }
    
    // Experience
    if (!empty($cv_data['experience'])) {
        echo "<div class='cv-section'>";
        echo "<h3>Work Experience</h3>";
        foreach ($cv_data['experience'] as $exp) {
            echo "<div class='cv-item'>";
            echo "<h4>{$exp['job_title']} at {$exp['company']}</h4>";
            echo "<p>{$exp['location']} | {$exp['start_date']} to {$exp['end_date']}</p>";
            echo "<div class='description'>{$exp['description']}</div>";
            echo "</div>";
        }
        echo "</div>";
    }
    
    // Skills
    if (!empty($cv_data['skills'])) {
        echo "<div class='cv-section'>";
        echo "<h3>Skills</h3>";
        echo "<ul>";
        foreach ($cv_data['skills'] as $skill) {
            echo "<li>{$skill['skill_name']} - {$skill['proficiency']}</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
    
    // Languages
    if (!empty($cv_data['languages'])) {
        echo "<div class='cv-section'>";
        echo "<h3>Languages</h3>";
        echo "<ul>";
        foreach ($cv_data['languages'] as $lang) {
            echo "<li>{$lang['language']} - {$lang['proficiency']}</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
    
    // References
    if (!empty($cv_data['references'])) {
        echo "<div class='cv-section'>";
        echo "<h3>References</h3>";
        foreach ($cv_data['references'] as $ref) {
            echo "<div class='cv-item'>";
            echo "<h4>{$ref['name']} - {$ref['position']}</h4>";
            echo "<p>{$ref['company']}</p>";
            echo "<p>Email: {$ref['email']} | Phone: {$ref['phone']}</p>";
            echo "</div>";
        }
        echo "</div>";
    }
    
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Builder</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .tab-content {
            padding: 20px;
            border: 1px solid #dee2e6;
            border-top: none;
        }
        .cv-preview {
            padding: 20px;
            border: 1px solid #dee2e6;
            margin-top: 20px;
        }
        .cv-section {
            margin-bottom: 20px;
        }
        .cv-item {
            margin-bottom: 15px;
        }
        .profile-summary {
            margin: 15px 0;
        }
        .description {
            font-size: 0.9rem;
        }
        
/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #007bff;
    padding: 15px 50px;
    color: white;
}
.navbar-brand img {
    height: 40px; /* Keep navbar height unchanged */
    width: auto;
    transform: scale(2.9); /* Increase logo size */
    display: block; /* Prevent extra spacing */
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
}

.nav-links li {
    display: inline;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 18px;
}

.nav-buttons {
    display: flex;
    gap: 15px;
}
    </style>
</head>
<body>
       <!-- Navigation Bar -->
       <nav class="navbar">
       <a class="navbar-brand" href="index.php">
            <img src="images/logo.png" alt="Logo">
        </a></div>
        <ul class="nav-links">
            <li><a href="cv_builder.php">CV Builder</a></li>
            <li><a href="#">Employers</a></li>
            <li><a href="#">Job Seekers</a></li>
        </ul>
        <div class="nav-buttons">
            <a href="register.php" class="btn signup">Sign Up</a>
            <a href="login.php" class="btn login">Login</a>
        </div>
    </nav>
    <div class="container">
        <h1 class="text-center mb-4">CV Builder</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <ul class="nav nav-tabs" id="cvTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="personal-tab" data-toggle="tab" href="#personal" role="tab">Personal Info</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="education-tab" data-toggle="tab" href="#education" role="tab">Education</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="experience-tab" data-toggle="tab" href="#experience" role="tab">Experience</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="skills-tab" data-toggle="tab" href="#skills" role="tab">Skills</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="languages-tab" data-toggle="tab" href="#languages" role="tab">Languages</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="references-tab" data-toggle="tab" href="#references" role="tab">References</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="preview-tab" data-toggle="tab" href="#preview" role="tab">Preview</a>
            </li>
        </ul>
        
        <div class="tab-content" id="cvTabsContent">
            <!-- Personal Information Tab -->
            <div class="tab-pane fade show active" id="personal" role="tabpanel">
                <h3>Personal Information</h3>
                <form method="post">
                    <input type="hidden" name="section" value="personal">
                    <?php printFormFields('personal', $cv_sections['personal'], isset($_SESSION['cv_data']['personal']) ? $_SESSION['cv_data']['personal'] : []); ?>
                    <button type="submit" class="btn btn-primary">Save Personal Information</button>
                </form>
            </div>
            
            <!-- Education Tab -->
            <div class="tab-pane fade" id="education" role="tabpanel">
                <h3>Education</h3>
                <form method="post">
                    <input type="hidden" name="section" value="education">
                    <?php printFormFields('education', $cv_sections['education']); ?>
                    <button type="submit" class="btn btn-primary">Add Education</button>
                </form>
                
                <hr>
                <h4>Saved Education</h4>
                <?php displaySavedEntries('education', $_SESSION['cv_data']['education']); ?>
            </div>
            
            <!-- Experience Tab -->
            <div class="tab-pane fade" id="experience" role="tabpanel">
                <h3>Work Experience</h3>
                <form method="post">
                    <input type="hidden" name="section" value="experience">
                    <?php printFormFields('experience', $cv_sections['experience']); ?>
                    <button type="submit" class="btn btn-primary">Add Experience</button>
                </form>
                
                <hr>
                <h4>Saved Experience</h4>
                <?php displaySavedEntries('experience', $_SESSION['cv_data']['experience']); ?>
            </div>
            
            <!-- Skills Tab -->
            <div class="tab-pane fade" id="skills" role="tabpanel">
                <h3>Skills</h3>
                <form method="post">
                    <input type="hidden" name="section" value="skills">
                    <?php printFormFields('skills', $cv_sections['skills']); ?>
                    <button type="submit" class="btn btn-primary">Add Skill</button>
                </form>
                
                <hr>
                <h4>Saved Skills</h4>
                <?php displaySavedEntries('skills', $_SESSION['cv_data']['skills']); ?>
            </div>
            
            <!-- Languages Tab -->
            <div class="tab-pane fade" id="languages" role="tabpanel">
                <h3>Languages</h3>
                <form method="post">
                    <input type="hidden" name="section" value="languages">
                    <?php printFormFields('languages', $cv_sections['languages']); ?>
                    <button type="submit" class="btn btn-primary">Add Language</button>
                </form>
                
                <hr>
                <h4>Saved Languages</h4>
                <?php displaySavedEntries('languages', $_SESSION['cv_data']['languages']); ?>
            </div>
            
            <!-- References Tab -->
            <div class="tab-pane fade" id="references" role="tabpanel">
                <h3>References</h3>
                <form method="post">
                    <input type="hidden" name="section" value="references">
                    <?php printFormFields('references', $cv_sections['references']); ?>
                    <button type="submit" class="btn btn-primary">Add Reference</button>
                </form>
                
                <hr>
                <h4>Saved References</h4>
                <?php displaySavedEntries('references', $_SESSION['cv_data']['references']); ?>
            </div>
            
            <!-- Preview Tab -->
            <div class="tab-pane fade" id="preview" role="tabpanel">
                <h3>CV Preview</h3>
                <?php previewCV($_SESSION['cv_data']); ?>
                
                <div class="mt-4">
                    <form method="post" class="d-inline">
                        <input type="hidden" name="generate_pdf" value="1">
                        <button type="submit" class="btn btn-success">Generate PDF</button>
                    </form>
                    
                    <form method="post" class="d-inline ml-2">
                        <input type="hidden" name="reset_cv" value="1">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to reset all CV data?')">Reset CV</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>