<?php
$name = $_POST['name'] ?? '';
$job_title = $_POST['job_title'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$location = $_POST['location'] ?? '';
$profile = $_POST['profile'] ?? '';
$experience = $_POST['experience'] ?? '';
$education = $_POST['education'] ?? '';
$skills = $_POST['skills'] ?? '';
$projects = $_POST['projects'] ?? '';
$certifications = $_POST['certifications'] ?? '';
$achievements = $_POST['achievements'] ?? '';

$folder = '';
if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['name'] != ''){
    $folder = "../uploads/" . basename($_FILES['profile_pic']['name']);
    move_uploaded_file($_FILES['profile_pic']['tmp_name'], $folder);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CV GENERATOR</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="cv-container">

    <!-- HEADER -->
    <div class="header">
        <?php if($folder != ''): ?>
            <img src="<?php echo $folder; ?>" class="profile">
        <?php endif; ?>

        <div class="header-text">
            <h1><?php echo $name; ?></h1>
            <?php if(!empty($job_title)): ?>
                <h2><i class="fas fa-briefcase"></i> <?php echo $job_title; ?></h2>
            <?php else: ?>
                <h2>Student CV</h2>
            <?php endif; ?>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <!-- LEFT COLUMN -->
        <div class="left">
            <h3>CONTACT</h3>
            <p><i class="fas fa-envelope"></i> <?php echo $email; ?></p>
            <p><i class="fas fa-phone"></i> <?php echo $phone; ?></p>
            <p><i class="fas fa-location-dot"></i> <?php echo $location; ?></p>

            <h3>SKILLS</h3>
            <ul>
                <?php foreach(explode("\n", $skills) as $skill): ?>
                    <?php if(trim($skill) != ''): ?>
                        <li><?php echo $skill; ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>

            <!-- Certifications moved here -->
            <?php if(!empty($certifications)): ?>
                <h3>CERTIFICATIONS</h3>
                <ul>
                    <?php foreach(explode("\n", $certifications) as $cert): ?>
                        <?php if(trim($cert) != ''): ?>
                            <li><?php echo $cert; ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <h3>REFERENCE</h3>
            <p>Available upon request</p>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="right">

            <h3>PROFILE</h3>
            <p><?php echo nl2br($profile); ?></p>

            <?php if(!empty($experience)): ?>
            <h3><i class="fas fa-briefcase"></i> EXPERIENCE</h3>
            <ul>
                <?php foreach(explode("\n", $experience) as $exp): ?>
                    <?php if(trim($exp) != ''): ?>
                        <li><?php echo $exp; ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <h3>EDUCATION</h3>
            <p><?php echo nl2br($education); ?></p>

            <h3>PROJECTS</h3>
            <p><?php echo nl2br($projects); ?></p>

            <?php if(!empty($achievements)): ?>
            <h3>ACHIEVEMENTS</h3>
            <p><?php echo nl2br($achievements); ?></p>
            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>