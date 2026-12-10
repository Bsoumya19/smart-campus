```<?php
require_once 'config.php';
require_once 'functions.php';
require_once 'location_intelligence.php';

require_login();

$errors = [];

$type = $_GET['type'] ?? ($_POST['item_type'] ?? 'lost');

if (!in_array($type, ['lost', 'found'], true)) {
    $type = 'lost';
}

$categories = [
    'Electronics',
    'Books & Notes',
    'ID Card',
    'Keys',
    'Wallet / Purse',
    'Clothing',
    'Accessories',
    'Other'
];

$campusLocations = [
    'Main Block',
    'Library',
    'Canteen',
    'Parking Area',
    'Computer Lab',
    'Classroom',
    'Playground',
    'Auditorium'
];


// =====================================
// REPORT SUBMISSION
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $type = $_POST['item_type'] ?? 'lost';

    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $event_date = $_POST['event_date'] ?? '';


    // =====================================
    // VALIDATION
    // =====================================

    if (!in_array($type, ['lost', 'found'], true)) {
        $errors[] = 'Invalid report type.';
    }

    if ($title === '' || strlen($title) > 120) {
        $errors[] = 'Enter an item title (maximum 120 characters).';
    }

    if (!in_array($category, $categories, true)) {
        $errors[] = 'Choose a valid category.';
    }

    if ($description === '' || strlen($description) > 3000) {
        $errors[] = 'Enter a description (maximum 3000 characters).';
    }

    if ($location === '' || strlen($location) > 180) {
        $errors[] = 'Enter a valid campus location.';
    }

    if ($event_date === '') {
        $errors[] = 'Select the date.';
    }


    // =====================================
    // IMAGE UPLOAD
    // =====================================

    $image_name = null;

    if (
        isset($_FILES['photo']) &&
        $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'Image upload failed.';

        } elseif ($_FILES['photo']['size'] > 3 * 1024 * 1024) {

            $errors[] = 'Image must be 3 MB or smaller.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($_FILES['photo']['tmp_name']);

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

            } else {

                $image_name = bin2hex(random_bytes(16))
                    . '.' . $allowed[$mime];

            }
        }
    }


    // =====================================
    // SAVE REPORT
    // =====================================

    if (!$errors) {

        if ($image_name !== null) {

            $upload_dir = __DIR__ . '/uploads';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            if (!move_uploaded_file(
                $_FILES['photo']['tmp_name'],
                $upload_dir . '/' . $image_name
            )) {

                $errors[] = 'Could not save uploaded image.';

            }
        }


        if (!$errors) {

            $uid = current_user_id();

            $stmt = $conn->prepare(
                'INSERT INTO items
                (user_id, item_type, title, category, description,
                 location, event_date, image_name)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );

            $stmt->bind_param(
                'isssssss',
                $uid,
                $type,
                $title,
                $category,
                $description,
                $location,
                $event_date,
                $image_name
            );


            if (!$stmt->execute()) {

                $errors[] = 'Could not submit your report.';

            } else {

                $newItemId = $conn->insert_id;

                $stmt->close();


                // =====================================
                // INSTANT SMART MATCHING ALERT SYSTEM
                // =====================================

                $oppositeType = ($type === 'lost')
                    ? 'found'
                    : 'lost';


                // Find opposite-type reports

                $matchQuery = $conn->prepare(
                    "SELECT id, user_id, title, category,
                            location, event_date
                     FROM items
                     WHERE item_type = ?
                     AND category = ?
                     AND status = 'active'
                     AND id != ?
                     AND user_id != ?
                     LIMIT 100"
                );

                $matchQuery->bind_param(
                    'ssii',
                    $oppositeType,
                    $category,
                    $newItemId,
                    $uid
                );

                $matchQuery->execute();

                $matchResults = $matchQuery->get_result();


                // =====================================
                // MATCH ALERT DATABASE QUERY
                // =====================================

                $alertQuery = $conn->prepare(
                    "INSERT IGNORE INTO match_alerts
                    (user_id, item_id, matched_item_id,
                     match_score, message)
                    VALUES (?, ?, ?, ?, ?)"
                );


                // =====================================
                // CHECK EACH MATCHING ITEM
                // =====================================

                while ($candidate = $matchResults->fetch_assoc()) {

                    $score = 0;


                    // =====================================
                    // 1. ITEM NAME MATCHING
                    // =====================================

                    similar_text(
                        strtolower($title),
                        strtolower($candidate['title']),
                        $similarity
                    );

                    $nameScore = ($similarity / 100) * 60;

                    $score += $nameScore;


                    // =====================================
                    // 2. LOCATION INTELLIGENCE
                    // =====================================

                    $locationScore = calculateLocationScore(
                        $location,
                        $candidate['location']
                    );

                    $score += $locationScore;


                    // =====================================
                    // 3. TIME-BASED MATCHING
                    // =====================================

                    $timeScore = 0;

                    try {

                        $date1 = new DateTime($event_date);

                        $date2 = new DateTime(
                            $candidate['event_date']
                        );

                        $daysDifference = abs(
                            $date1->diff($date2)->days
                        );

                        if ($daysDifference == 0) {

                            $timeScore = 15;

                        } elseif ($daysDifference <= 1) {

                            $timeScore = 14;

                        } elseif ($daysDifference <= 3) {

                            $timeScore = 12;

                        } elseif ($daysDifference <= 7) {

                            $timeScore = 9;

                        } elseif ($daysDifference <= 14) {

                            $timeScore = 5;

                        } elseif ($daysDifference <= 30) {

                            $timeScore = 2;

                        }

                    } catch (Exception $e) {

                        $timeScore = 0;

                    }

                    $score += $timeScore;


                    // =====================================
                    // 4. FINAL MATCH SCORE
                    // =====================================

                    $matchScore = min(100, round($score));


                    // =====================================
                    // 5. GENERATE INSTANT MATCH ALERTS
                    // =====================================

                    if ($matchScore >= 30) {

                        $candidateId = (int)$candidate['id'];

                        $candidateUserId = (int)$candidate['user_id'];


                        // =====================================
                        // ALERT FOR NEW REPORTING STUDENT
                        // =====================================

                        $message = 'A possible matching item was found! Match Score: '
                            . $matchScore . '%';

                        $recipientId = $uid;

                        $reportId = $newItemId;

                        $matchedItemId = $candidateId;

                        $alertQuery->bind_param(
                            'iiiis',
                            $recipientId,
                            $reportId,
                            $matchedItemId,
                            $matchScore,
                            $message
                        );

                        $alertQuery->execute();


                        // =====================================
                        // ALERT FOR PREVIOUS REPORTING STUDENT
                        // =====================================

                        $message = 'A new report matches your item! Match Score: '
                            . $matchScore . '%';

                        $recipientId = $candidateUserId;

                        $reportId = $candidateId;

                        $matchedItemId = $newItemId;

                        $alertQuery->bind_param(
                            'iiiis',
                            $recipientId,
                            $reportId,
                            $matchedItemId,
                            $matchScore,
                            $message
                        );

                        $alertQuery->execute();

                    }

                }


                // =====================================
                // CLOSE DATABASE QUERIES
                // =====================================

                $alertQuery->close();

                $matchQuery->close();


                // =====================================
                // SUCCESS MESSAGE
                // =====================================

                set_flash(
                    'Your item report has been submitted.'
                );

                redirect('item.php?id=' . $newItemId);

            }

        }
    }
}


// =====================================
// PAGE HEADER
// =====================================

$page_title = 'Report an Item';

require 'header.php';

?>


<!-- =====================================
     REPORT FORM
===================================== -->

<div class="form-wrap wide">

    <div class="form-card">

        <p class="eyebrow">
            Help reunite an item with its owner
        </p>

        <h1>Report an item</h1>


        <?php foreach ($errors as $error): ?>

            <div class="alert error">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>


        <form method="post" enctype="multipart/form-data">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >


            <label>
                Report type

                <select name="item_type">

                    <option value="lost"
                        <?= $type === 'lost' ? 'selected' : '' ?>>

                        I lost an item

                    </option>

                    <option value="found"
                        <?= $type === 'found' ? 'selected' : '' ?>>

                        I found an item

                    </option>

                </select>

            </label>


            <label>
                Item name

                <input
                    name="title"
                    maxlength="120"
                    required
                    value="<?= e($_POST['title'] ?? '') ?>"
                    placeholder="Example: Black water bottle"
                >

            </label>


            <label>
                Category

                <select name="category" required>

                    <option value="">
                        Select category
                    </option>

                    <?php foreach ($categories as $cat): ?>

                        <option
                            value="<?= e($cat) ?>"
                            <?= ($_POST['category'] ?? '') === $cat
                                ? 'selected' : '' ?>
                        >

                            <?= e($cat) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </label>


            <label>
                Description

                <textarea
                    name="description"
                    rows="4"
                    maxlength="3000"
                    required
                    placeholder="Mention colour, brand or identifying details."
                ><?= e($_POST['description'] ?? '') ?></textarea>

            </label>


            <div class="grid two">

                <label>
                    Campus location

                    <input
                        name="location"
                        list="campusLocations"
                        maxlength="180"
                        required
                        value="<?= e($_POST['location'] ?? '') ?>"
                        placeholder="Type or select campus location"
                    >

                    <datalist id="campusLocations">

                        <?php foreach ($campusLocations as $place): ?>

                            <option value="<?= e($place) ?>">

                        <?php endforeach; ?>

                    </datalist>

                    <small class="muted">
                        Choose a suggested location or enter your own.
                    </small>

                </label>


                <label>
                    Date

                    <input
                        type="date"
                        name="event_date"
                        required
                        max="<?= date('Y-m-d') ?>"
                        value="<?= e($_POST['event_date'] ?? date('Y-m-d')) ?>"
                    >

                </label>

            </div>


            <label>
                Photo (JPG, PNG or WEBP; max 3 MB)

                <input
                    type="file"
                    name="photo"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

            </label>


            <button class="btn">
                Submit Report
            </button>

        </form>

    </div>

</div>


<?php require 'footer.php'; ?>