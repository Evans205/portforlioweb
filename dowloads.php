<?php
$documents = [
    ["name" => "Curriculum Vitae", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "A detailed summary of my academic background, work experience, and skills."],
    ["name" => "Leadership Certificate 1", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Certificate recognizing my leadership in school activities."],
    ["name" => "Leadership Certificate 2", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Awarded for demonstrating leadership during community projects."],
    ["name" => "Problem Solving Certificate 1", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Issued for excellence in analytical and problem-solving challenges."],
    ["name" => "Problem Solving Certificate 2", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Awarded for participation in innovation and problem-solving events."],
    ["name" => "Gender-Based Violence Awareness", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Certificate showing completion of GBV awareness training."],
    ["name" => "Environmental Club Certificate", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Issued for active membership and contributions to environmental sustainability."],
    ["name" => "SPSS Certificate", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Proof of training in SPSS statistical software."],
    ["name" => "STATA Certificate", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Demonstrates proficiency in data analysis using STATA."],
    ["name" => "Birth Certificate", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Official document confirming date and place of birth."],
    ["name" => "National ID", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Scanned copy of the Kenyan National Identification Card."],
    ["name" => "Result Slips", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Academic performance slips from recent examinations."],
    ["name" => "KCPE Certificate", "file" => "docs/Evans Nzomo cv updated.docx", "desc" => "Kenya Certificate of Primary Education award."],
];

// Hashed version of PIN 2005
$stored_hashed_pin = '$2y$10$OB3sCPgy1i91qWjnpAV2j.2yyWrRJShKFYxVoFzml7AcnsMskRCkC';

$authenticated = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entered_pin = $_POST["pin"] ?? '';
    if (password_verify($entered_pin, $stored_hashed_pin)) {
        $authenticated = true;
    } else {
        $error = "Invalid PIN. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Documents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4 text-center">Secure Document Downloads</h1>

    <?php if (!$authenticated): ?>
        <div class="card mx-auto" style="max-width: 400px;">
            <div class="card-body">
                <h5 class="card-title">Enter PIN to Access Downloads</h5>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label for="pin" class="form-label">PIN</label>
                        <input type="password" name="pin" id="pin" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Authenticate</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-success">Authenticated successfully. You can now download the documents.</div>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($documents as $doc): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($doc["name"]) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($doc["desc"]) ?></p>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <a href="<?= $doc["file"] ?>" class="btn btn-success w-100" download>Download</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
