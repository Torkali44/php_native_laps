<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        .error { color: #d32f2f; background: #ffebee; padding: 10px; margin: 10px 0; border-radius: 4px; }
        .success { color: #388e3c; background: #e8f5e9; padding: 10px; margin: 10px 0; border-radius: 4px; }
        form { background: #f5f5f5; padding: 20px; border-radius: 4px; }
        .form-group { margin: 15px 0; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #1976d2; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #1565c0; }
        .back-link { margin-top: 20px; }
        a { color: #1976d2; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .current-image { margin: 10px 0; }
        img { max-width: 150px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update User Profile</h2>
        
        <?php if(!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if(!empty($success)): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if(isset($user)): ?>
        <form method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Username </label>
                <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">
            </div>

            <div class="form-group">
                <label>First Name *</label>
                <input type="text" name="fname" value="<?php echo htmlspecialchars($user['fname']); ?>" required>
            </div>

            <div class="form-group">
                <label>Last Name *</label>
                <input type="text" name="lname" value="<?php echo htmlspecialchars($user['lname']); ?>" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label>Country</label>
                <input type="text" name="country" value="<?php echo htmlspecialchars($user['country'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="">-- Select --</option>
                    <option value="Male" <?php echo ($user['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($user['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Department</label>
                <input type="text" name="department" value="<?php echo htmlspecialchars($user['department'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Profile Picture</label>
                <?php if(!empty($user['profile']) && file_exists("uploads/" . $user['profile'])): ?>
                    <div class="current-image">
                        <p>Current Image:</p>
                        <img src="uploads/<?php echo htmlspecialchars($user['profile']); ?>" alt="Profile">
                    </div>
                <?php endif; ?>
                <input type="file" name="profile" accept="image/jpeg,image/png">
            </div>

            <button type="submit" name="update">Update Profile</button>
        </form>

        <div class="back-link">
            <a href="view_all_users.php">← Back to Users List</a>
        </div>

        <?php else: ?>
            <p style="color: #d32f2f;">No user selected for update.</p>
            <div class="back-link">
                <a href="view_all_users.php">← Back to Users List</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
