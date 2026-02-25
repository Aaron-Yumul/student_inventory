<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("connect.php");

// Create table if it doesn't exist
$conn->query("CREATE TABLE IF NOT EXISTS student_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(100),
    first_name VARCHAR(100),
    middle_name VARCHAR(100),
    gender VARCHAR(20),
    academic_status VARCHAR(50),
    birth_date DATE,
    age INT,
    place_of_birth VARCHAR(150),
    year VARCHAR(20),
    lrn VARCHAR(30),
    address TEXT,
    nationality VARCHAR(100),
    religion VARCHAR(100),
    marital_status VARCHAR(50),
    num_children INT DEFAULT 0,
    num_brothers INT DEFAULT 0,
    num_sisters INT DEFAULT 0,
    num_siblings_employed INT DEFAULT 0,
    birth_order INT DEFAULT 0,
    financier VARCHAR(100),
    has_computer VARCHAR(5),
    has_internet VARCHAR(5),
    has_own_room VARCHAR(5),
    allergy_spec VARCHAR(200),
    vision_spec VARCHAR(200),
    hearing_spec VARCHAR(200),
    speech_spec VARCHAR(200),
    health_spec VARCHAR(200),
    medication VARCHAR(200),
    medication_spec VARCHAR(200),
    psych_spec VARCHAR(200),
    school_violations VARCHAR(200),
    other_concerns TEXT,
    emergency_name VARCHAR(150),
    emergency_relationship VARCHAR(100),
    emergency_address TEXT,
    emergency_contact VARCHAR(30),
    father_name VARCHAR(150),
    father_age INT,
    father_status VARCHAR(50),
    father_education VARCHAR(100),
    father_occupation VARCHAR(150),
    father_employer VARCHAR(150),
    father_employer_address TEXT,
    mother_name VARCHAR(150),
    mother_age INT,
    mother_status VARCHAR(50),
    mother_education VARCHAR(100),
    mother_occupation VARCHAR(150),
    mother_employer VARCHAR(150),
    mother_employer_address TEXT,
    guardian_name VARCHAR(150),
    guardian_age INT,
    guardian_education VARCHAR(100),
    guardian_occupation VARCHAR(150),
    guardian_employer VARCHAR(150),
    guardian_employer_address TEXT,
    guardian_status VARCHAR(50),
    family_income VARCHAR(100),
    has_allergy VARCHAR(5),
    has_vision VARCHAR(5),
    has_hearing VARCHAR(5),
    has_speech VARCHAR(5),
    has_health VARCHAR(5),
    has_medication VARCHAR(5),
    has_psych VARCHAR(5),
    has_violations VARCHAR(5),
    has_diagnosis VARCHAR(5),
    diagnosis_spec VARCHAR(200),
    mental_status VARCHAR(50),
    num_siblings INT DEFAULT 0,
    employed VARCHAR(5),
    has_computer2 VARCHAR(5),
    study_place VARCHAR(100),
    has_study_place VARCHAR(5),
    lives_with VARCHAR(100),
    general_health VARCHAR(200),
    has_prev_consult VARCHAR(5),
    prev_consult_spec TEXT,
    has_hospitalized VARCHAR(5),
    hospitalized_spec TEXT,
    has_operation VARCHAR(5),
    operation_spec TEXT,
    has_medicine VARCHAR(5),
    medicine_spec TEXT,
    has_dietary VARCHAR(5),
    dietary_spec TEXT,
    psych_background TEXT,
    prev_consultations TEXT,
    has_depression VARCHAR(5),
    has_anxiety VARCHAR(5),
    has_stress VARCHAR(5),
    has_phobia VARCHAR(5),
    has_addiction VARCHAR(5),
    has_trauma VARCHAR(5),
    has_relationship VARCHAR(5),
    has_academic VARCHAR(5),
    has_career VARCHAR(5),
    has_family VARCHAR(5),
    has_loss VARCHAR(5),
    fav_subject VARCHAR(150),
    least_subject VARCHAR(150),
    extra_curricular TEXT,
    org_joined TEXT,
    counselor VARCHAR(150),
    psych_counselor VARCHAR(150),
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect all fields
    $data = [
        'last_name'                  => trim($_POST['last_name'] ?? ''),
        'first_name'                 => trim($_POST['first_name'] ?? ''),
        'middle_name'                => trim($_POST['middle_name'] ?? ''),
        'gender'                     => $_POST['gender'] ?? '',
        'academic_status'            => $_POST['academic_status'] ?? '',
        'birth_date'                 => $_POST['birth_date'] ?? '',
        'age'                        => intval($_POST['age'] ?? 0),
        'place_of_birth'             => trim($_POST['place_of_birth'] ?? ''),
        'year'                       => $_POST['year'] ?? '',
        'lrn'                        => trim($_POST['lrn'] ?? ''),
        'address'                    => trim($_POST['address'] ?? ''),
        'nationality'                => trim($_POST['nationality'] ?? ''),
        'religion'                   => trim($_POST['religion'] ?? ''),
        'marital_status'             => $_POST['marital_status'] ?? '',
        'num_children'               => intval($_POST['num_children'] ?? 0),
        'num_brothers'               => intval($_POST['num_brothers'] ?? 0),
        'num_sisters'                => intval($_POST['num_sisters'] ?? 0),
        'num_siblings_employed'      => intval($_POST['num_siblings_employed'] ?? 0),
        'birth_order'                => intval($_POST['birth_order'] ?? 0),
        'financier'                  => $_POST['financier'] ?? '',
        'has_computer'               => $_POST['has_computer'] ?? 'No',
        'has_internet'               => $_POST['has_internet'] ?? 'No',
        'has_own_room'               => $_POST['has_own_room'] ?? 'No',
        'has_allergy'                => $_POST['has_allergy'] ?? 'No',
        'allergy_spec'               => trim($_POST['allergy_spec'] ?? ''),
        'has_vision'                 => $_POST['has_vision'] ?? 'No',
        'vision_spec'                => trim($_POST['vision_spec'] ?? ''),
        'has_hearing'                => $_POST['has_hearing'] ?? 'No',
        'hearing_spec'               => trim($_POST['hearing_spec'] ?? ''),
        'has_speech'                 => $_POST['has_speech'] ?? 'No',
        'speech_spec'                => trim($_POST['speech_spec'] ?? ''),
        'has_health'                 => $_POST['has_health'] ?? 'No',
        'health_spec'                => trim($_POST['health_spec'] ?? ''),
        'has_medication'             => $_POST['has_medication'] ?? 'No',
        'medication'                 => trim($_POST['medication'] ?? ''),
        'has_psych'                  => $_POST['has_psych'] ?? 'No',
        'psych_spec'                 => trim($_POST['psych_spec'] ?? ''),
        'has_violations'             => $_POST['has_violations'] ?? 'No',
        'school_violations'          => trim($_POST['school_violations'] ?? ''),
        'other_concerns'             => trim($_POST['other_concerns'] ?? ''),
        'emergency_name'             => trim($_POST['emergency_name'] ?? ''),
        'emergency_relationship'     => trim($_POST['emergency_relationship'] ?? ''),
        'emergency_address'          => trim($_POST['emergency_address'] ?? ''),
        'emergency_contact'          => trim($_POST['emergency_contact'] ?? ''),
        'father_name'                => trim($_POST['father_name'] ?? ''),
        'father_age'                 => intval($_POST['father_age'] ?? 0),
        'father_status'              => $_POST['father_status'] ?? '',
        'father_education'           => trim($_POST['father_education'] ?? ''),
        'father_occupation'          => trim($_POST['father_occupation'] ?? ''),
        'father_employer'            => trim($_POST['father_employer'] ?? ''),
        'father_employer_address'    => trim($_POST['father_employer_address'] ?? ''),
        'mother_name'                => trim($_POST['mother_name'] ?? ''),
        'mother_age'                 => intval($_POST['mother_age'] ?? 0),
        'mother_status'              => $_POST['mother_status'] ?? '',
        'mother_education'           => trim($_POST['mother_education'] ?? ''),
        'mother_occupation'          => trim($_POST['mother_occupation'] ?? ''),
        'mother_employer'            => trim($_POST['mother_employer'] ?? ''),
        'mother_employer_address'    => trim($_POST['mother_employer_address'] ?? ''),
        'guardian_name'              => trim($_POST['guardian_name'] ?? ''),
        'guardian_age'               => intval($_POST['guardian_age'] ?? 0),
        'guardian_status'            => $_POST['guardian_status'] ?? '',
        'guardian_education'         => trim($_POST['guardian_education'] ?? ''),
        'guardian_occupation'        => trim($_POST['guardian_occupation'] ?? ''),
        'guardian_employer'          => trim($_POST['guardian_employer'] ?? ''),
        'guardian_employer_address'  => trim($_POST['guardian_employer_address'] ?? ''),
        'family_income'              => trim($_POST['family_income'] ?? ''),
        'has_diagnosis'              => $_POST['has_diagnosis'] ?? 'No',
        'diagnosis_spec'             => trim($_POST['diagnosis_spec'] ?? ''),
        'general_health'             => trim($_POST['general_health'] ?? ''),
        'has_prev_consult'           => $_POST['has_prev_consult'] ?? 'No',
        'prev_consult_spec'          => trim($_POST['prev_consult_spec'] ?? ''),
        'has_hospitalized'           => $_POST['has_hospitalized'] ?? 'No',
        'hospitalized_spec'          => trim($_POST['hospitalized_spec'] ?? ''),
        'has_operation'              => $_POST['has_operation'] ?? 'No',
        'operation_spec'             => trim($_POST['operation_spec'] ?? ''),
        'has_medicine'               => $_POST['has_medicine'] ?? 'No',
        'medicine_spec'              => trim($_POST['medicine_spec'] ?? ''),
        'has_dietary'                => $_POST['has_dietary'] ?? 'No',
        'dietary_spec'               => trim($_POST['dietary_spec'] ?? ''),
        'psych_background'           => trim($_POST['psych_background'] ?? ''),
        'prev_consultations'         => trim($_POST['prev_consultations'] ?? ''),
        'has_depression'             => isset($_POST['concerns']['depression']) ? 'Yes' : 'No',
        'has_anxiety'                => isset($_POST['concerns']['anxiety']) ? 'Yes' : 'No',
        'has_stress'                 => isset($_POST['concerns']['stress']) ? 'Yes' : 'No',
        'has_phobia'                 => isset($_POST['concerns']['phobia']) ? 'Yes' : 'No',
        'has_addiction'              => isset($_POST['concerns']['addiction']) ? 'Yes' : 'No',
        'has_trauma'                 => isset($_POST['concerns']['trauma']) ? 'Yes' : 'No',
        'has_relationship'           => isset($_POST['concerns']['relationship']) ? 'Yes' : 'No',
        'has_academic'               => isset($_POST['concerns']['academic']) ? 'Yes' : 'No',
        'has_career'                 => isset($_POST['concerns']['career']) ? 'Yes' : 'No',
        'has_family'                 => isset($_POST['concerns']['family']) ? 'Yes' : 'No',
        'has_loss'                   => isset($_POST['concerns']['loss']) ? 'Yes' : 'No',
        'fav_subject'                => trim($_POST['fav_subject'] ?? ''),
        'least_subject'              => trim($_POST['least_subject'] ?? ''),
        'extra_curricular'           => trim($_POST['extra_curricular'] ?? ''),
        'org_joined'                 => trim(implode(', ', $_POST['org_joined'] ?? [])),
        'study_place'                => trim($_POST['study_place'] ?? ''),
        'lives_with'                 => trim($_POST['lives_with'] ?? ''),
        'counselor'                  => trim($_POST['counselor'] ?? ''),
        'psych_counselor'            => trim($_POST['psych_counselor'] ?? ''),
        'user_id'                    => $_SESSION['user_id'],
    ];

    if (empty($data['last_name']) || empty($data['first_name'])) {
        $error = 'Last name and first name are required.';
    } else {
        $stmt = $conn->prepare("INSERT INTO student_records (
            last_name, first_name, middle_name, gender, academic_status, birth_date, age, place_of_birth,
            year, lrn, address, nationality, religion, marital_status, num_children, num_brothers, num_sisters,
            num_siblings_employed, birth_order, financier, has_computer, has_internet, has_own_room,
            has_allergy, allergy_spec, has_vision, vision_spec, has_hearing, hearing_spec, has_speech,
            speech_spec, has_health, health_spec, has_medication, medication, has_psych, psych_spec,
            has_violations, school_violations, other_concerns, emergency_name, emergency_relationship,
            emergency_address, emergency_contact, father_name, father_age, father_status, father_education,
            father_occupation, father_employer, father_employer_address, mother_name, mother_age, mother_status,
            mother_education, mother_occupation, mother_employer, mother_employer_address, guardian_name,
            guardian_age, guardian_status, guardian_education, guardian_occupation, guardian_employer,
            guardian_employer_address, family_income, has_diagnosis, diagnosis_spec, general_health,
            has_prev_consult, prev_consult_spec, has_hospitalized, hospitalized_spec, has_operation,
            operation_spec, has_medicine, medicine_spec, has_dietary, dietary_spec, psych_background,
            prev_consultations, has_depression, has_anxiety, has_stress, has_phobia, has_addiction,
            has_trauma, has_relationship, has_academic, has_career, has_family, has_loss,
            fav_subject, least_subject, extra_curricular, org_joined, study_place, lives_with,
            counselor, psych_counselor, user_id
        ) VALUES (
            ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?
        )");

        $stmt->bind_param(
            "ssssssiissssssiiiiissssssssssssssssssssssssssiissssssssssiissssssssssssssssssssssssssssssssssssi",
            $data['last_name'], $data['first_name'], $data['middle_name'], $data['gender'],
            $data['academic_status'], $data['birth_date'], $data['age'], $data['place_of_birth'],
            $data['year'], $data['lrn'], $data['address'], $data['nationality'], $data['religion'],
            $data['marital_status'], $data['num_children'], $data['num_brothers'], $data['num_sisters'],
            $data['num_siblings_employed'], $data['birth_order'], $data['financier'],
            $data['has_computer'], $data['has_internet'], $data['has_own_room'],
            $data['has_allergy'], $data['allergy_spec'], $data['has_vision'], $data['vision_spec'],
            $data['has_hearing'], $data['hearing_spec'], $data['has_speech'], $data['speech_spec'],
            $data['has_health'], $data['health_spec'], $data['has_medication'], $data['medication'],
            $data['has_psych'], $data['psych_spec'], $data['has_violations'], $data['school_violations'],
            $data['other_concerns'], $data['emergency_name'], $data['emergency_relationship'],
            $data['emergency_address'], $data['emergency_contact'],
            $data['father_name'], $data['father_age'], $data['father_status'], $data['father_education'],
            $data['father_occupation'], $data['father_employer'], $data['father_employer_address'],
            $data['mother_name'], $data['mother_age'], $data['mother_status'], $data['mother_education'],
            $data['mother_occupation'], $data['mother_employer'], $data['mother_employer_address'],
            $data['guardian_name'], $data['guardian_age'], $data['guardian_status'],
            $data['guardian_education'], $data['guardian_occupation'], $data['guardian_employer'],
            $data['guardian_employer_address'], $data['family_income'],
            $data['has_diagnosis'], $data['diagnosis_spec'], $data['general_health'],
            $data['has_prev_consult'], $data['prev_consult_spec'], $data['has_hospitalized'],
            $data['hospitalized_spec'], $data['has_operation'], $data['operation_spec'],
            $data['has_medicine'], $data['medicine_spec'], $data['has_dietary'], $data['dietary_spec'],
            $data['psych_background'], $data['prev_consultations'],
            $data['has_depression'], $data['has_anxiety'], $data['has_stress'], $data['has_phobia'],
            $data['has_addiction'], $data['has_trauma'], $data['has_relationship'], $data['has_academic'],
            $data['has_career'], $data['has_family'], $data['has_loss'],
            $data['fav_subject'], $data['least_subject'], $data['extra_curricular'], $data['org_joined'],
            $data['study_place'], $data['lives_with'], $data['counselor'], $data['psych_counselor'],
            $data['user_id']
        );

        if ($stmt->execute()) {
            $success = 'Record saved successfully!';
        } else {
            $error = 'Error saving record: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Form — Student Inventory</title>
<style>
    :root {
        --blue:    #7ebde7;
        --dark:    #0f0fa1;
        --text:    #222;
        --card-bg: rgba(255,255,255,0.92);
        --border:  #c8d8eb;
        --radius:  10px;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        color: var(--text);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: url("PIXELPIC.jpg") center/cover no-repeat;
        filter: blur(4px) brightness(0.45);
        z-index: -1;
    }

    /* ── Navbar ── */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: var(--blue);
        padding: 14px 30px;
        color: #fff;
        border-bottom: 2px solid #71a1d8;
    }
    .navbar .logo {
        display: flex;
        align-items: center;
        gap: 14px;
        font-weight: bold;
        font-size: 1.1rem;
        color: #fff;
    }
    .navbar .logo img { height: 60px; width: auto; }
    .navbar .nav-links { display: flex; gap: 24px; list-style: none; margin: 0; padding: 0; }
    .navbar .nav-links a {
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
        transition: color .2s;
    }
    .navbar .nav-links a:hover,
    .navbar .nav-links a.active { color: #fff59d; }
    .navbar .nav-links a.logout { color: #ffcccc; }
    .navbar .nav-links a.logout:hover { color: #ff5252; }

    /* ── Page wrapper ── */
    .page-wrap {
        max-width: 860px;
        margin: 36px auto;
        padding: 0 16px 60px;
    }

    /* ── School header ── */
    .school-header {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 20px 24px;
        text-align: center;
        margin-bottom: 28px;
        box-shadow: 0 4px 14px rgba(0,0,0,.15);
    }
    .school-header p { margin: 2px 0; font-size: .9rem; color: #444; }
    .school-header .form-title {
        font-size: 1.05rem;
        font-weight: bold;
        color: var(--dark);
        margin-top: 8px;
    }
    .disclaimer {
        font-size: .82rem;
        color: #555;
        font-style: italic;
        margin-top: 6px;
    }

    /* ── Section cards ── */
    .section-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 24px 28px;
        margin-bottom: 22px;
        box-shadow: 0 4px 14px rgba(0,0,0,.12);
    }
    .section-title {
        font-size: 1rem;
        font-weight: bold;
        color: var(--dark);
        border-bottom: 2px solid var(--blue);
        padding-bottom: 6px;
        margin: 0 0 18px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    /* ── Grid helpers ── */
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }
    .col-span-2 { grid-column: span 2; }
    .col-span-3 { grid-column: span 3; }

    /* ── Form elements ── */
    .field { display: flex; flex-direction: column; gap: 4px; }
    label { font-size: .85rem; font-weight: 600; color: #444; }
    input[type="text"],
    input[type="number"],
    input[type="date"],
    select,
    textarea {
        padding: 8px 10px;
        border: 1px solid var(--border);
        border-radius: 6px;
        font-size: .9rem;
        background: #fff;
        transition: border-color .2s;
        width: 100%;
    }
    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: var(--blue);
    }
    textarea { resize: vertical; min-height: 70px; }

    /* Radio / checkbox rows */
    .radio-row, .check-row {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
        margin-top: 4px;
    }
    .radio-row label, .check-row label {
        font-weight: 400;
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }

    /* ── Alerts ── */
    .alert {
        padding: 12px 16px;
        border-radius: 6px;
        font-weight: 600;
        margin-bottom: 20px;
        font-size: .95rem;
    }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .alert-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

    /* ── Submit btn ── */
    .btn-submit {
        display: block;
        width: 100%;
        padding: 14px;
        background: var(--dark);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 1.05rem;
        font-weight: bold;
        cursor: pointer;
        transition: background .2s;
        letter-spacing: .5px;
    }
    .btn-submit:hover { background: #0a0a7a; }

    @media (max-width: 640px) {
        .grid-2, .grid-3 { grid-template-columns: 1fr; }
        .col-span-2, .col-span-3 { grid-column: span 1; }
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="logo">
        <img src="CMRICTHS1.jpg" alt="School Logo">
        <span>Claro M. Recto ICT High School</span>
    </div>
    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="records.php">Records</a></li>
        <li><a href="students.php" class="active">Fill Form</a></li>
        <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
</nav>

<div class="page-wrap">

    <!-- School Header -->
    <div class="school-header">
        <p><strong>Republic of the Philippines</strong></p>
        <p>Claro M. Recto ICT High School</p>
        <p>Dona Aurora St., Brgy. Claro M. Recto, Angeles City</p>
        <p class="form-title">STUDENT CUMULATIVE RECORD FORM</p>
        <p class="disclaimer">Kindly accomplish this form with honesty. Rest assured that all information will be treated with utmost confidentiality. <strong>PLEASE WRITE IN PRINT LEGIBLY.</strong></p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <!-- ── Personal Information ── -->
        <div class="section-card">
            <p class="section-title">I. Personal Information</p>
            <div class="grid-3">
                <div class="field">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label>First Name *</label>
                    <input type="text" name="first_name" value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" value="<?= htmlspecialchars($_POST['middle_name'] ?? '') ?>">
                </div>

                <div class="field">
                    <label>Gender</label>
                    <div class="radio-row">
                        <label><input type="radio" name="gender" value="Male" <?= ($_POST['gender'] ?? '') === 'Male' ? 'checked' : '' ?>> Male</label>
                        <label><input type="radio" name="gender" value="Female" <?= ($_POST['gender'] ?? '') === 'Female' ? 'checked' : '' ?>> Female</label>
                    </div>
                </div>
                <div class="field">
                    <label>Academic Status</label>
                    <select name="academic_status">
                        <?php foreach (['Regular','Irregular','Transferee','Returnee','Others'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($_POST['academic_status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Year / Grade Level</label>
                    <select name="year">
                        <?php foreach (['Grade 7','Grade 8','Grade 9','Grade 10','Grade 11','Grade 12'] as $y): ?>
                            <option value="<?= $y ?>" <?= ($_POST['year'] ?? '') === $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Birth Date</label>
                    <input type="date" name="birth_date" value="<?= htmlspecialchars($_POST['birth_date'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Age</label>
                    <input type="number" name="age" min="1" max="99" value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>LRN</label>
                    <input type="text" name="lrn" value="<?= htmlspecialchars($_POST['lrn'] ?? '') ?>">
                </div>

                <div class="field col-span-3">
                    <label>Place of Birth</label>
                    <input type="text" name="place_of_birth" value="<?= htmlspecialchars($_POST['place_of_birth'] ?? '') ?>">
                </div>
                <div class="field col-span-3">
                    <label>Home Address</label>
                    <textarea name="address"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                </div>

                <div class="field">
                    <label>Nationality</label>
                    <input type="text" name="nationality" value="<?= htmlspecialchars($_POST['nationality'] ?? 'Filipino') ?>">
                </div>
                <div class="field">
                    <label>Religion</label>
                    <input type="text" name="religion" value="<?= htmlspecialchars($_POST['religion'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Marital Status</label>
                    <select name="marital_status">
                        <?php foreach (['Single','Married','Separated','Widowed'] as $ms): ?>
                            <option value="<?= $ms ?>" <?= ($_POST['marital_status'] ?? 'Single') === $ms ? 'selected' : '' ?>><?= $ms ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>No. of Children</label>
                    <input type="number" name="num_children" min="0" value="<?= htmlspecialchars($_POST['num_children'] ?? 0) ?>">
                </div>
                <div class="field">
                    <label>No. of Brothers</label>
                    <input type="number" name="num_brothers" min="0" value="<?= htmlspecialchars($_POST['num_brothers'] ?? 0) ?>">
                </div>
                <div class="field">
                    <label>No. of Sisters</label>
                    <input type="number" name="num_sisters" min="0" value="<?= htmlspecialchars($_POST['num_sisters'] ?? 0) ?>">
                </div>

                <div class="field">
                    <label>No. of Siblings Employed</label>
                    <input type="number" name="num_siblings_employed" min="0" value="<?= htmlspecialchars($_POST['num_siblings_employed'] ?? 0) ?>">
                </div>
                <div class="field">
                    <label>Birth Order</label>
                    <input type="number" name="birth_order" min="1" value="<?= htmlspecialchars($_POST['birth_order'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Financier / Who pays for your studies?</label>
                    <select name="financier">
                        <?php foreach (['Parents','Scholarship','Self','Guardian','Others'] as $f): ?>
                            <option value="<?= $f ?>" <?= ($_POST['financier'] ?? '') === $f ? 'selected' : '' ?>><?= $f ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Has Computer?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_computer" value="Yes" <?= ($_POST['has_computer'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_computer" value="No" <?= ($_POST['has_computer'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                </div>
                <div class="field">
                    <label>Has Internet?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_internet" value="Yes" <?= ($_POST['has_internet'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_internet" value="No" <?= ($_POST['has_internet'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                </div>
                <div class="field">
                    <label>Has Own Room?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_own_room" value="Yes" <?= ($_POST['has_own_room'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_own_room" value="No" <?= ($_POST['has_own_room'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                </div>

                <div class="field">
                    <label>Study Place</label>
                    <input type="text" name="study_place" value="<?= htmlspecialchars($_POST['study_place'] ?? '') ?>" placeholder="e.g. bedroom, library">
                </div>
                <div class="field">
                    <label>Lives With</label>
                    <input type="text" name="lives_with" value="<?= htmlspecialchars($_POST['lives_with'] ?? '') ?>" placeholder="e.g. both parents, guardian">
                </div>
            </div>
        </div>

        <!-- ── Family Background ── -->
        <div class="section-card">
            <p class="section-title">II. Family Background</p>

            <p style="font-weight:bold;margin-bottom:10px;color:#333;">Father's Information</p>
            <div class="grid-3">
                <div class="field col-span-2">
                    <label>Father's Name</label>
                    <input type="text" name="father_name" value="<?= htmlspecialchars($_POST['father_name'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Age</label>
                    <input type="number" name="father_age" min="0" value="<?= htmlspecialchars($_POST['father_age'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Status</label>
                    <select name="father_status">
                        <?php foreach (['Living','Deceased'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($_POST['father_status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Educational Attainment</label>
                    <input type="text" name="father_education" value="<?= htmlspecialchars($_POST['father_education'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Occupation</label>
                    <input type="text" name="father_occupation" value="<?= htmlspecialchars($_POST['father_occupation'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Name of Company</label>
                    <input type="text" name="father_employer" value="<?= htmlspecialchars($_POST['father_employer'] ?? '') ?>">
                </div>
                <div class="field col-span-2">
                    <label>Address of Employer</label>
                    <input type="text" name="father_employer_address" value="<?= htmlspecialchars($_POST['father_employer_address'] ?? '') ?>">
                </div>
            </div>

            <p style="font-weight:bold;margin:20px 0 10px;color:#333;">Mother's Information</p>
            <div class="grid-3">
                <div class="field col-span-2">
                    <label>Mother's Name</label>
                    <input type="text" name="mother_name" value="<?= htmlspecialchars($_POST['mother_name'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Age</label>
                    <input type="number" name="mother_age" min="0" value="<?= htmlspecialchars($_POST['mother_age'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Status</label>
                    <select name="mother_status">
                        <?php foreach (['Living','Deceased'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($_POST['mother_status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Educational Attainment</label>
                    <input type="text" name="mother_education" value="<?= htmlspecialchars($_POST['mother_education'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Occupation</label>
                    <input type="text" name="mother_occupation" value="<?= htmlspecialchars($_POST['mother_occupation'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Name of Company</label>
                    <input type="text" name="mother_employer" value="<?= htmlspecialchars($_POST['mother_employer'] ?? '') ?>">
                </div>
                <div class="field col-span-2">
                    <label>Address of Employer</label>
                    <input type="text" name="mother_employer_address" value="<?= htmlspecialchars($_POST['mother_employer_address'] ?? '') ?>">
                </div>
            </div>

            <p style="font-weight:bold;margin:20px 0 10px;color:#333;">Guardian's Information (if applicable)</p>
            <div class="grid-3">
                <div class="field col-span-2">
                    <label>Guardian's Name</label>
                    <input type="text" name="guardian_name" value="<?= htmlspecialchars($_POST['guardian_name'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Age</label>
                    <input type="number" name="guardian_age" min="0" value="<?= htmlspecialchars($_POST['guardian_age'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Status</label>
                    <select name="guardian_status">
                        <?php foreach (['Living','Deceased','N/A'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($_POST['guardian_status'] ?? 'N/A') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Educational Attainment</label>
                    <input type="text" name="guardian_education" value="<?= htmlspecialchars($_POST['guardian_education'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Occupation</label>
                    <input type="text" name="guardian_occupation" value="<?= htmlspecialchars($_POST['guardian_occupation'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Name of Company</label>
                    <input type="text" name="guardian_employer" value="<?= htmlspecialchars($_POST['guardian_employer'] ?? '') ?>">
                </div>
                <div class="field col-span-2">
                    <label>Address of Employer</label>
                    <input type="text" name="guardian_employer_address" value="<?= htmlspecialchars($_POST['guardian_employer_address'] ?? '') ?>">
                </div>
                <div class="field col-span-3">
                    <label>Monthly Family Income</label>
                    <input type="text" name="family_income" value="<?= htmlspecialchars($_POST['family_income'] ?? '') ?>" placeholder="e.g. ₱10,000 – ₱20,000">
                </div>
            </div>
        </div>

        <!-- ── Emergency Contact ── -->
        <div class="section-card">
            <p class="section-title">III. Emergency Contact</p>
            <div class="grid-2">
                <div class="field">
                    <label>Contact Person</label>
                    <input type="text" name="emergency_name" value="<?= htmlspecialchars($_POST['emergency_name'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Relationship</label>
                    <input type="text" name="emergency_relationship" value="<?= htmlspecialchars($_POST['emergency_relationship'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Contact Number</label>
                    <input type="text" name="emergency_contact" value="<?= htmlspecialchars($_POST['emergency_contact'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Address</label>
                    <input type="text" name="emergency_address" value="<?= htmlspecialchars($_POST['emergency_address'] ?? '') ?>">
                </div>
            </div>
        </div>

        <!-- ── Health Information ── -->
        <div class="section-card">
            <p class="section-title">IV. Health Information</p>
            <div class="grid-2">

                <?php
                $healthFields = [
                    ['has_allergy','allergy_spec','Allergy','Specify allergy'],
                    ['has_vision','vision_spec','Vision Problem','Specify vision problem'],
                    ['has_hearing','hearing_spec','Hearing Problem','Specify hearing problem'],
                    ['has_speech','speech_spec','Speech Problem','Specify speech problem'],
                    ['has_health','health_spec','Other Health Problem','Specify health problem'],
                    ['has_medication','medication','Taking Medication','Specify medication'],
                ];
                foreach ($healthFields as [$flag, $spec, $label, $placeholder]):
                    $val = $_POST[$flag] ?? 'No';
                ?>
                <div class="field">
                    <label><?= $label ?></label>
                    <div class="radio-row">
                        <label><input type="radio" name="<?= $flag ?>" value="Yes" <?= $val === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="<?= $flag ?>" value="No" <?= $val !== 'Yes' ? 'checked' : '' ?>> No</label>
                    </div>
                    <input type="text" name="<?= $spec ?>" placeholder="<?= $placeholder ?>" value="<?= htmlspecialchars($_POST[$spec] ?? '') ?>" style="margin-top:6px;">
                </div>
                <?php endforeach; ?>

                <div class="field">
                    <label>Has been diagnosed with any condition?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_diagnosis" value="Yes" <?= ($_POST['has_diagnosis'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_diagnosis" value="No" <?= ($_POST['has_diagnosis'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                    <input type="text" name="diagnosis_spec" placeholder="If yes, specify diagnosis" value="<?= htmlspecialchars($_POST['diagnosis_spec'] ?? '') ?>" style="margin-top:6px;">
                </div>

                <div class="field">
                    <label>General Health Condition</label>
                    <input type="text" name="general_health" value="<?= htmlspecialchars($_POST['general_health'] ?? '') ?>" placeholder="Describe your general health">
                </div>

                <div class="field">
                    <label>Previous Consultation?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_prev_consult" value="Yes" <?= ($_POST['has_prev_consult'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_prev_consult" value="No" <?= ($_POST['has_prev_consult'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                    <input type="text" name="prev_consult_spec" placeholder="If yes, please specify" value="<?= htmlspecialchars($_POST['prev_consult_spec'] ?? '') ?>" style="margin-top:6px;">
                </div>

                <div class="field">
                    <label>Hospitalized before?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_hospitalized" value="Yes" <?= ($_POST['has_hospitalized'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_hospitalized" value="No" <?= ($_POST['has_hospitalized'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                    <input type="text" name="hospitalized_spec" placeholder="If yes, please specify" value="<?= htmlspecialchars($_POST['hospitalized_spec'] ?? '') ?>" style="margin-top:6px;">
                </div>

                <div class="field">
                    <label>Had operation before?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_operation" value="Yes" <?= ($_POST['has_operation'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_operation" value="No" <?= ($_POST['has_operation'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                    <input type="text" name="operation_spec" placeholder="If yes, please specify" value="<?= htmlspecialchars($_POST['operation_spec'] ?? '') ?>" style="margin-top:6px;">
                </div>

                <div class="field">
                    <label>Taking prescribed medicine?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_medicine" value="Yes" <?= ($_POST['has_medicine'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_medicine" value="No" <?= ($_POST['has_medicine'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                    <input type="text" name="medicine_spec" placeholder="If yes, please specify" value="<?= htmlspecialchars($_POST['medicine_spec'] ?? '') ?>" style="margin-top:6px;">
                </div>

                <div class="field">
                    <label>On dietary restrictions?</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_dietary" value="Yes" <?= ($_POST['has_dietary'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_dietary" value="No" <?= ($_POST['has_dietary'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                    <input type="text" name="dietary_spec" placeholder="If yes, please specify" value="<?= htmlspecialchars($_POST['dietary_spec'] ?? '') ?>" style="margin-top:6px;">
                </div>

                <div class="field col-span-2">
                    <label>School Violations / Disciplinary Records</label>
                    <div class="radio-row">
                        <label><input type="radio" name="has_violations" value="Yes" <?= ($_POST['has_violations'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                        <label><input type="radio" name="has_violations" value="No" <?= ($_POST['has_violations'] ?? 'No') === 'No' ? 'checked' : '' ?>> No</label>
                    </div>
                    <input type="text" name="school_violations" placeholder="If yes, please specify" value="<?= htmlspecialchars($_POST['school_violations'] ?? '') ?>" style="margin-top:6px;">
                </div>

                <div class="field col-span-2">
                    <label>Other Concerns</label>
                    <textarea name="other_concerns"><?= htmlspecialchars($_POST['other_concerns'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- ── Psychological Background ── -->
        <div class="section-card">
            <p class="section-title">V. Psychological Background</p>
            <div class="grid-2">
                <div class="field col-span-2">
                    <label>Previous Psychological Consultations / Therapy</label>
                    <textarea name="prev_consultations"><?= htmlspecialchars($_POST['prev_consultations'] ?? '') ?></textarea>
                </div>

                <div class="field col-span-2">
                    <label>Do you have any history of the following? (Check all that apply)</label>
                    <div class="check-row" style="margin-top:8px;flex-wrap:wrap;gap:12px;">
                        <?php
                        $concerns = ['depression'=>'Depression','anxiety'=>'Anxiety','stress'=>'Stress/Burnout',
                            'phobia'=>'Phobia','addiction'=>'Addiction','trauma'=>'Trauma/PTSD',
                            'relationship'=>'Relationship Issues','academic'=>'Academic Concerns',
                            'career'=>'Career Confusion','family'=>'Family Conflict','loss'=>'Grief/Loss'];
                        foreach ($concerns as $key => $label):
                        ?>
                            <label><input type="checkbox" name="concerns[<?= $key ?>]" value="1" <?= isset($_POST['concerns'][$key]) ? 'checked' : '' ?>> <?= $label ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="field col-span-2">
                    <label>Psychological Background / Notes</label>
                    <textarea name="psych_background"><?= htmlspecialchars($_POST['psych_background'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- ── Academic Background ── -->
        <div class="section-card">
            <p class="section-title">VI. Academic &amp; Co-Curricular</p>
            <div class="grid-2">
                <div class="field">
                    <label>Favorite Subject</label>
                    <input type="text" name="fav_subject" value="<?= htmlspecialchars($_POST['fav_subject'] ?? '') ?>" placeholder="e.g. Mathematics, Science">
                </div>
                <div class="field">
                    <label>Least Favorite Subject</label>
                    <input type="text" name="least_subject" value="<?= htmlspecialchars($_POST['least_subject'] ?? '') ?>" placeholder="e.g. Filipino">
                </div>
                <div class="field col-span-2">
                    <label>Extra-Curricular Activities</label>
                    <input type="text" name="extra_curricular" value="<?= htmlspecialchars($_POST['extra_curricular'] ?? '') ?>" placeholder="List activities you are involved in">
                </div>
                <div class="field col-span-2">
                    <label>Organizations Joined (check all that apply)</label>
                    <div class="check-row" style="margin-top:8px;flex-wrap:wrap;gap:12px;">
                        <?php
                        $orgs = ['Student Council','Journalism','Scouting','YES-O Activities','Campus School Organization',
                                 'ICT/Inventive Projects','Dance Club','Others'];
                        $joined = $_POST['org_joined'] ?? [];
                        foreach ($orgs as $org):
                        ?>
                            <label><input type="checkbox" name="org_joined[]" value="<?= $org ?>" <?= in_array($org, $joined) ? 'checked' : '' ?>> <?= $org ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Counselor Info ── -->
        <div class="section-card">
            <p class="section-title">VII. Counselor Information</p>
            <div class="grid-2">
                <div class="field">
                    <label>Counselor</label>
                    <input type="text" name="counselor" value="<?= htmlspecialchars($_POST['counselor'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Psychologist / Counselor</label>
                    <input type="text" name="psych_counselor" value="<?= htmlspecialchars($_POST['psych_counselor'] ?? '') ?>">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-submit">💾 Save Record</button>
    </form>
</div>

</body>
</html>