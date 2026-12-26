<style>
input[type="date"] { color-scheme: dark; cursor: pointer; }
input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; opacity: 0.95; }
</style>

<div class="form-wrap wide">
    <div class="form-card">
        <p class="eyebrow">Help reunite an item with its owner</p>
        <h1>Report an item</h1>

        <?php foreach ($errors as $error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="post" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled=true;this.querySelector('button[type=submit]').textContent='Submitting...';">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <label>
                Report type
                <select name="item_type" id="itemTypeSelect" onchange="document.getElementById('ownershipBox').style.display=this.value==='found'?'block':'none';">
                    <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>I lost an item</option>
                    <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>I found an item</option>
                </select>
            </label>

            <label>
                Item name
                <input name="title" maxlength="120" required value="<?= e($_POST['title'] ?? '') ?>" placeholder="Example: Black water bottle">
            </label>

            <label>
                Category
                <select name="category" required>
                    <option value="">Select category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= ($_POST['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Description
                <textarea name="description" rows="4" maxlength="3000" required placeholder="Mention colour, brand or identifying details."><?= e($_POST['description'] ?? '') ?></textarea>
            </label>

            <div id="ownershipBox" style="display: <?= $type === 'found' ? 'block' : 'none' ?>;">
                <label>
                    Secret Challenge Question (Hidden from public, asked during claim) *
                    <input name="secret_question" maxlength="255" value="<?= e($_POST['secret_question'] ?? '') ?>" placeholder="Example: What is the lock-screen wallpaper or unique mark inside?">
                </label>

                <label>
                    Correct Expected Answer (Used by system & Admin to verify owner) *
                    <input name="secret_answer_hint" maxlength="255" value="<?= e($_POST['secret_answer_hint'] ?? '') ?>" placeholder="Example: Golden retriever dog wallpaper">
                </label>
            </div>

            <div class="grid two">
                <label>
                    Campus location
                    <input name="location" list="campusLocations" maxlength="180" required value="<?= e($_POST['location'] ?? '') ?>" placeholder="Type or select campus location">
                    <datalist id="campusLocations">
                        <?php foreach ($campusLocations as $place): ?>
                            <option value="<?= e($place) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </label>

                <label>
                    📅 Date
                    <input type="date" name="event_date" required max="<?= date('Y-m-d') ?>" value="<?= e($_POST['event_date'] ?? date('Y-m-d')) ?>">
                </label>
            </div>

            <label>
                📷 Upload Photo (JPG, PNG, WEBP — max 2 MB)
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            </label>

            <button type="submit" class="btn" style="width:100%;margin-top:12px;">
                🚀 Submit Item Report
            </button>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>
<style>
input[type="date"] { color-scheme: dark; cursor: pointer; }
input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; opacity: 0.95; }
</style>

<div class="form-wrap wide">
    <div class="form-card">
        <p class="eyebrow">Help reunite an item with its owner</p>
        <h1>Report an item</h1>

        <?php foreach ($errors as $error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="post" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled=true;this.querySelector('button[type=submit]').textContent='Submitting...';">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <label>
                Report type
                <select name="item_type" id="itemTypeSelect" onchange="document.getElementById('ownershipBox').style.display=this.value==='found'?'block':'none';">
                    <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>I lost an item</option>
                    <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>I found an item</option>
                </select>
            </label>

            <label>
                Item name
                <input name="title" maxlength="120" required value="<?= e($_POST['title'] ?? '') ?>" placeholder="Example: Black water bottle">
            </label>

            <label>
                Category
                <select name="category" required>
                    <option value="">Select category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= ($_POST['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Description
                <textarea name="description" rows="4" maxlength="3000" required placeholder="Mention colour, brand or identifying details."><?= e($_POST['description'] ?? '') ?></textarea>
            </label>

            <div id="ownershipBox" style="display: <?= $type === 'found' ? 'block' : 'none' ?>;">
                <label>
                    Secret Challenge Question (Hidden from public, asked during claim) *
                    <input name="secret_question" maxlength="255" value="<?= e($_POST['secret_question'] ?? '') ?>" placeholder="Example: What is the lock-screen wallpaper or unique mark inside?">
                </label>

                <label>
                    Correct Expected Answer (Used by system & Admin to verify owner) *
                    <input name="secret_answer_hint" maxlength="255" value="<?= e($_POST['secret_answer_hint'] ?? '') ?>" placeholder="Example: Golden retriever dog wallpaper">
                </label>
            </div>

            <div class="grid two">
                <label>
                    Campus location
                    <input name="location" list="campusLocations" maxlength="180" required value="<?= e($_POST['location'] ?? '') ?>" placeholder="Type or select campus location">
                    <datalist id="campusLocations">
                        <?php foreach ($campusLocations as $place): ?>
                            <option value="<?= e($place) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </label>

                <label>
                    📅 Date
                    <input type="date" name="event_date" required max="<?= date('Y-m-d') ?>" value="<?= e($_POST['event_date'] ?? date('Y-m-d')) ?>">
                </label>
            </div>

            <label>
                📷 Upload Photo (JPG, PNG, WEBP — max 2 MB)
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            </label>

            <button type="submit" class="btn" style="width:100%;margin-top:12px;">
                🚀 Submit Item Report
            </button>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>



