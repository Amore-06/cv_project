<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student CV Generator</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/form.css">
</head>
<body>

<div class="form-container">
    <h1>Create Your Personal CV</h1>

    <form action="views/displayInfo.php" method="POST" enctype="multipart/form-data">

        <label>Full Name</label>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="name" placeholder="Enter your full name" required>
        </div>

        <label>Email</label>
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Enter your email">
        </div>

        <label>Phone</label>
        <div class="input-group">
            <i class="fas fa-phone"></i>
            <input type="text" name="phone" placeholder="Enter your phone number">
        </div>

        <label>Location</label>
        <div class="input-group">
            <i class="fas fa-location-dot"></i>
            <input type="text" name="location" placeholder="Enter your city">
        </div>

        <label>Profile</label>
        <textarea name="profile" placeholder="Write a short profile"></textarea>

        <label>Job Title</label>
        <div class="input-group">
            <i class="fas fa-briefcase"></i>
            <input type="text" name="job_title" placeholder="Enter your job title or position">
        </div>

        <label>Job Experience</label>
        <textarea name="experience" placeholder="List your work experience, one per line"></textarea>

        <label>Education</label>
        <textarea name="education" placeholder="Your education details"></textarea>

        <label>Skills</label>
        <textarea name="skills" placeholder="List skills (one per line)"></textarea>

        <label>Projects</label>
        <textarea name="projects" placeholder="School projects"></textarea>

        <label>Certifications</label>
        <textarea name="certifications" placeholder="Certificates"></textarea>

        <label>Achievements (optional)</label>
        <textarea name="achievements" placeholder="Awards"></textarea>

        <label>Professional Photo</label>
        <input type="file" name="profile_pic">

        <input type="submit" value="Generate CV">

    </form>
</div>

</body>
</html>