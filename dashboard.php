<?php
session_start();

if (!isset($_SESSION['donors'])) {
    $_SESSION['donors'] = [
        1 => ['name'=>'Sadnan Khan','blood'=>'O-','health'=>'Excellent','decision'=>'Pending','date'=>'Oct 24, 2026','age'=>'28 Years / 72kg','last'=>'3 months ago','hb'=>'14.2 g/dL (Normal)','notes'=>'Patient displays optimal vital signs. Normal pulse and blood pressure recorded. Eligible for whole blood donation.'],
        2 => ['name'=>'Rifat Hasan Siam','blood'=>'B+','health'=>'Slightly Low BP','decision'=>'Approved','date'=>'Oct 24, 2026','age'=>'25 Years / 68kg','last'=>'4 months ago','hb'=>'13.8 g/dL (Normal)','notes'=>'Blood pressure should be monitored before the next donation.'],
        3 => ['name'=>'Sanjida hossain','blood'=>'AB+','health'=>'Low Hemoglobin','decision'=>'Rejected','date'=>'Oct 23, 2026','age'=>'24 Years / 55kg','last'=>'2 months ago','hb'=>'10.5 g/dL (Low)','notes'=>'Low hemoglobin level. Donor is not eligible at this time.'],
        4 => ['name'=>'Tahmina akhter','blood'=>'A+','health'=>'Healthy','decision'=>'Approved','date'=>'Oct 23, 2026','age'=>'26 Years / 60kg','last'=>'5 months ago','hb'=>'13.5 g/dL (Normal)','notes'=>'Donor is healthy and eligible for donation.'],
        5 => ['name'=>'Jamil hasan','blood'=>'O+','health'=>'Excellent','decision'=>'Approved','date'=>'Aug 14, 2026','age'=>'29 Years / 70kg','last'=>'6 months ago','hb'=>'14.0 g/dL (Normal)','notes'=>'Donor is healthy and eligible for donation.']
    ];
    $_SESSION['selected_donor'] = 1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['donor_id'], $_POST['decision'])) {
    $id = (int)$_POST['donor_id'];
    $decision = $_POST['decision'];
    if (isset($_SESSION['donors'][$id]) && in_array($decision, ['Approved','Rejected'], true)) {
        if ($_SESSION['donors'][$id]['decision'] === 'Pending') {
            $_SESSION['donors'][$id]['decision'] = $decision;
            $_SESSION['donors'][$id]['date'] = date('M d, Y');
        }
        $_SESSION['selected_donor'] = $id;
    }
    header('Location: dashboard.php');
    exit;
}

if (isset($_GET['select'])) {
    $id = (int)$_GET['select'];
    if (isset($_SESSION['donors'][$id])) $_SESSION['selected_donor'] = $id;
    header('Location: dashboard.php');
    exit;
}

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
}

$donors = $_SESSION['donors'];
$selectedId = (int)($_SESSION['selected_donor'] ?? 1);
$selected = $donors[$selectedId];
$pending = count(array_filter($donors, fn($d) => $d['decision'] === 'Pending'));
$approved = count(array_filter($donors, fn($d) => $d['decision'] === 'Approved'));
$rejected = count(array_filter($donors, fn($d) => $d['decision'] === 'Rejected'));
function esc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Officer Dashboard</title>
    <link rel="stylesheet" href="../dashboard.css">
    <script src="../script.js" defer></script>
</head>
<body>
<div class="navbar">
    <h3>Blood Bank System</h3>
    <div class="menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="#reviews">Donor Reviews</a>
        <a href="#health-review">Medical Records</a>
        <a href="#health-review">Eligibility</a>
        <a href="index.php?logout=1" id="logoutLink">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Medical Officer Dashboard</h2>
    <p class="welcome">Welcome, Dr. Tasfia Moli | Department: Eligibility &amp; Screening</p>

    <div class="cards">
        <div class="card"><h5>PENDING REVIEWS</h5><h2><?= $pending ?></h2></div>
        <div class="card"><h5>APPROVED TODAY</h5><h2><?= $approved ?></h2></div>
        <div class="card"><h5>REJECTED TODAY</h5><h2><?= $rejected ?></h2></div>
    </div>

    <div class="content">
        <div class="reviews" id="reviews">
            <h3>Recent Reviews</h3>
            <table>
                <tr><th>Donor Name</th><th>Blood Type</th><th>Health Status</th><th>Decision</th><th>Date</th></tr>
                <?php foreach ($donors as $id => $donor): ?>
                <tr>
                    <td><a href="dashboard.php?select=<?= $id ?>" style="color:inherit;text-decoration:none"><?= esc($donor['name']) ?></a></td>
                    <td><?= esc($donor['blood']) ?></td>
                    <td><?= esc($donor['health']) ?></td>
                    <td class="<?= strtolower(esc($donor['decision'])) ?>"><?= esc($donor['decision']) ?></td>
                    <td><?= esc($donor['date']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="health" id="health-review">
            <h3>Donor Health Review</h3>
            <hr>
            <div class="details">
                <p>Donor Name: <b><?= esc($selected['name']) ?></b></p>
                <p>Age / Weight: <b><?= esc($selected['age']) ?></b></p>
                <p>Blood Type: <b class="red"><?= esc($selected['blood']) ?></b></p>
                <p>Last Donation: <b><?= esc($selected['last']) ?></b></p>
                <p>Hemoglobin Level: <b class="green"><?= esc($selected['hb']) ?></b></p>
            </div>
            <hr>
            <h4>Medical Officer Notes / Observations</h4>
            <textarea readonly><?= esc($selected['notes']) ?></textarea>

            <form class="buttons" method="POST" action="dashboard.php">
                <input type="hidden" name="donor_id" value="<?= $selectedId ?>">
                <button type="submit" name="decision" value="Approved" class="approve">Approve Donor</button>
                <button type="submit" name="decision" value="Rejected" class="reject">Reject Donor</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
