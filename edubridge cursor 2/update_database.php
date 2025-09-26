<?php
require 'config/db.php';

echo "<h2>🔄 EduBridge Database Update</h2>";
echo "<p style='color: #666;'>This script will safely update your database schema. It can be run multiple times safely.</p>";

$errors = [];
$successes = [];

try {
    echo "<h3>📋 Checking and updating database schema...</h3>";
    
    // 1. Create student_sections table if it doesn't exist
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS student_sections (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            section_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE,
            UNIQUE KEY unique_student_section (student_id, section_id)
        )");
        $successes[] = "student_sections table ready";
        echo "<p style='color: green;'>✅ student_sections table ready</p>";
    } catch (Exception $e) {
        $errors[] = "Failed to create student_sections table: " . $e->getMessage();
        echo "<p style='color: red;'>❌ Failed to create student_sections table</p>";
    }
    
    // 2. Add created_by column to badges if it doesn't exist
    try {
        $columns = $pdo->query("SHOW COLUMNS FROM badges")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('created_by', $columns)) {
            $pdo->exec("ALTER TABLE badges ADD COLUMN created_by INT NOT NULL DEFAULT 1 AFTER level_id");
            $successes[] = "Added created_by column to badges";
            echo "<p style='color: green;'>✅ Added created_by column to badges</p>";
        } else {
            echo "<p style='color: blue;'>⏭️ created_by column already exists</p>";
        }
    } catch (Exception $e) {
        $errors[] = "Failed to add created_by column: " . $e->getMessage();
        echo "<p style='color: red;'>❌ Failed to add created_by column</p>";
    }
    
    // 3. Add created_at column to badges if it doesn't exist
    try {
        $columns = $pdo->query("SHOW COLUMNS FROM badges")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('created_at', $columns)) {
            $pdo->exec("ALTER TABLE badges ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER created_by");
            $successes[] = "Added created_at column to badges";
            echo "<p style='color: green;'>✅ Added created_at column to badges</p>";
        } else {
            echo "<p style='color: blue;'>⏭️ created_at column already exists</p>";
        }
    } catch (Exception $e) {
        $errors[] = "Failed to add created_at column: " . $e->getMessage();
        echo "<p style='color: red;'>❌ Failed to add created_at column</p>";
    }
    
    // 4. Remove section_id from users if it exists
    try {
        $user_columns = $pdo->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('section_id', $user_columns)) {
            // Migrate data first
            $migrated_count = $pdo->exec("INSERT IGNORE INTO student_sections (student_id, section_id) 
                        SELECT id, section_id FROM users 
                        WHERE role = 'student' AND section_id IS NOT NULL");
            if ($migrated_count > 0) {
                $successes[] = "Migrated $migrated_count student-section relationships";
                echo "<p style='color: green;'>✅ Migrated $migrated_count student-section relationships</p>";
            }
            
            // Remove the column
            $pdo->exec("ALTER TABLE users DROP COLUMN section_id");
            $successes[] = "Removed section_id from users table";
            echo "<p style='color: green;'>✅ Removed section_id from users table</p>";
        } else {
            echo "<p style='color: blue;'>⏭️ section_id column already removed</p>";
        }
    } catch (Exception $e) {
        $errors[] = "Failed to remove section_id column: " . $e->getMessage();
        echo "<p style='color: red;'>❌ Failed to remove section_id column</p>";
    }
    
    // 5. Update existing badges with created_by values
    try {
        $updated_count = $pdo->exec("UPDATE badges SET created_by = (SELECT id FROM users WHERE role IN ('teacher', 'admin') ORDER BY id LIMIT 1) 
                    WHERE created_by = 0 OR created_by IS NULL");
        if ($updated_count > 0) {
            $successes[] = "Updated $updated_count badges with created_by values";
            echo "<p style='color: green;'>✅ Updated $updated_count badges with created_by values</p>";
        } else {
            echo "<p style='color: blue;'>⏭️ All badges already have created_by values</p>";
        }
    } catch (Exception $e) {
        $errors[] = "Failed to update badges: " . $e->getMessage();
        echo "<p style='color: red;'>❌ Failed to update badges</p>";
    }
    
    // Summary
    echo "<hr>";
    if (empty($errors)) {
        echo "<h3 style='color: green;'>🎉 Database update completed successfully!</h3>";
        echo "<p>Your database is now up to date with the latest schema changes.</p>";
        echo "<ul>";
        foreach ($successes as $success) {
            echo "<li style='color: green;'>✅ $success</li>";
        }
        echo "</ul>";
    } else {
        echo "<h3 style='color: orange;'>⚠️ Database update completed with some issues</h3>";
        echo "<p>Some updates were successful, but there were some errors:</p>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color: red;'>❌ $error</li>";
        }
        echo "</ul>";
        echo "<p><strong>Recommendation:</strong> Check the errors above and try running this script again.</p>";
    }
    
    echo "<p><a href='index.php' style='background: #8E7DBE; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to EduBridge</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Critical Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}
?> 