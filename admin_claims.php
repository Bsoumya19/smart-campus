<?php
require_once 'config.php';
require_once 'functions.php';

require_admin();

// Fetch all claim requests
$sql = "SELECT id, item_id, claimant_id, message, status, created_at
        FROM claims
        ORDER BY created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Claim Verification</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
        }

        .claim {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        button {
            padding: 10px 18px;
            border: none;
            cursor: pointer;
            margin: 5px;
        }

        .approve {
            background: green;
            color: white;
        }

        .reject {
            background: red;
            color: white;
        }
    </style>
</head>

<body>

<h2>Admin - Claim Verification</h2>

<?php if ($result->num_rows > 0): ?>

    <?php while ($claim = $result->fetch_assoc()): ?>

        <div class="claim">

            <h3>Claim ID: <?= (int)$claim['id'] ?></h3>

            <p>
                Item ID:
                <?= (int)$claim['item_id'] ?>
            </p>

            <p>
                Student ID:
                <?= (int)$claim['claimant_id'] ?>
            </p>

            <p>
                Ownership Details:
                <?= e($claim['message']) ?>
            </p>

            <p>
                Submitted:
                <?= e($claim['created_at']) ?>
            </p>

            <p>
                Status:
                <strong><?= e($claim['status']) ?></strong>
            </p>

            <?php if ($claim['status'] === 'pending'): ?>

                <form method="POST" action="admin_claim_action.php">

                    <input type="hidden"
                           name="claim_id"
                           value="<?= (int)$claim['id'] ?>">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e(csrf_token()) ?>">

                    <button class="approve"
                            type="submit"
                            name="action"
                            value="approved">
                        Approve
                    </button>

                    <button class="reject"
                            type="submit"
                            name="action"
                            value="rejected">
                        Reject
                    </button>

                </form>

            <?php endif; ?>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No claim requests available.</p>

<?php endif; ?>

<br>

<a href="index.php">Back to Home</a>

</body>
</html>