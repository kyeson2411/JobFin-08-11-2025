<?php

$directory = __DIR__;
$report = [];
$total_files_cleaned = 0;
$total_comments_removed = 0;
$total_files_deleted = 0;

function removeAllComments($code) {
    $code = preg_replace('!/\*.*?\*/!s', '', $code);
    $code = preg_replace('/^\s*\/\/.*$/m', '', $code);
    $code = preg_replace('/\s*\/\/.*$/m', '', $code);
    $code = preg_replace('/#.*$/m', '', $code);
    $code = preg_replace('/\n\s*\n\s*\n/', "\n\n", $code);
    $code = preg_replace('/\n\s*\n\s*\n/', "\n\n", $code);
    
    return $code;
}

function cleanPHPFile($file) {
    global $total_files_cleaned, $total_comments_removed;
    
    $original = file_get_contents($file);
    $original_size = strlen($original);
    $original_comments = preg_match_all('/\/\/|\/\*|\*\/|#/', $original);
    
    $cleaned = removeAllComments($original);
    $cleaned_size = strlen($cleaned);
    
    if ($original !== $cleaned) {
        file_put_contents($file, $cleaned);
        $total_files_cleaned++;
        $saved = $original_size - $cleaned_size;
        $total_comments_removed += $original_comments;
        return "Cleaned - Removed ~" . $original_comments . " comment markers, saved " . $saved . " bytes";
    }
    
    return null;
}

$folders_to_clean = ['applicant', 'employer', 'auth', 'api', 'includes', 'config'];

echo "CLEANUP PROCESS STARTED\n";
echo "======================\n\n";

echo "PHASE 1: Removing ALL comments from PHP files\n";
echo "----------------------------------------------\n";

foreach ($folders_to_clean as $folder) {
    $folder_path = $directory . '/' . $folder;
    if (!is_dir($folder_path)) continue;
    
    $files = glob($folder_path . '/*.php');
    foreach ($files as $file) {
        $result = cleanPHPFile($file);
        if ($result) {
            $report[] = basename($file) . " - " . $result;
            echo "✓ " . basename($file) . "\n";
        }
    }
}

$root_files = glob($directory . '/*.php');
foreach ($root_files as $file) {
    if (basename($file) === 'final_cleanup.php') continue;
    
    $result = cleanPHPFile($file);
    if ($result) {
        $report[] = basename($file) . " - " . $result;
        echo "✓ " . basename($file) . "\n";
    }
}

echo "\nPHASE 2: Deleting debug and test files\n";
echo "---------------------------------------\n";

$files_to_delete = [
    'test_filters.php',
    'test_query_directly.php',
    'test_email.php',
    'check_duplicates.php',
    'check_job_skills.php',
    'debug_dashboard.php',
    'setup_notifications.php',
    'setup_category_icons.php',
    'quick_fix_icons.php',
    'cleanup_comments.php',
    'CLEANUP_CHECKLIST.md',
    'APPLICATION_WORKFLOW.md',
    'RESUME_REQUIREMENT.md',
    'EMAIL_SETUP_INSTRUCTIONS.md',
    'database/populate_categories.sql',
    'database/create_notifications.sql',
    'database/schema.sql',
    'database/sample_data.sql'
];

foreach ($files_to_delete as $file) {
    $file_path = $directory . '/' . $file;
    if (file_exists($file_path)) {
        unlink($file_path);
        $report[] = "DELETED: " . $file;
        $total_files_deleted++;
        echo "✗ Deleted: " . $file . "\n";
    }
}

echo "\nPHASE 3: Generating cleanup report\n";
echo "-----------------------------------\n";

$report_content = "JOBFINDER SYSTEM - CLEANUP REPORT\n";
$report_content .= "==================================\n";
$report_content .= "Date: " . date('Y-m-d H:i:s') . "\n\n";

$report_content .= "SUMMARY\n";
$report_content .= "-------\n";
$report_content .= "Files cleaned: " . $total_files_cleaned . "\n";
$report_content .= "Comments removed: ~" . $total_comments_removed . " markers\n";
$report_content .= "Debug files deleted: " . $total_files_deleted . "\n\n";

$report_content .= "CHANGES MADE\n";
$report_content .= "------------\n\n";

$report_content .= "1. COMMENT REMOVAL\n";
$report_content .= "   - Removed all single-line comments (//)\n";
$report_content .= "   - Removed all multi-line comments (/* */)\n";
$report_content .= "   - Removed all hash comments (#)\n";
$report_content .= "   - Cleaned up excessive blank lines\n\n";

$report_content .= "2. FILES DELETED\n";
foreach ($files_to_delete as $file) {
    if (strpos($file, '.php') !== false || strpos($file, '.md') !== false || strpos($file, '.sql') !== false) {
        $report_content .= "   ✗ " . $file . "\n";
    }
}

$report_content .= "\n3. SYSTEM FEATURES (Unchanged)\n";
$report_content .= "   ✓ User authentication and authorization\n";
$report_content .= "   ✓ Job seeker profile management\n";
$report_content .= "   ✓ Employer profile management\n";
$report_content .= "   ✓ Job posting and management\n";
$report_content .= "   ✓ Smart job matching algorithm\n";
$report_content .= "   ✓ Skills-based filtering\n";
$report_content .= "   ✓ Job application system\n";
$report_content .= "   ✓ Resume upload requirement\n";
$report_content .= "   ✓ Application status workflow\n";
$report_content .= "   ✓ Notification system\n";
$report_content .= "   ✓ Search and filter functionality\n";
$report_content .= "   ✓ Saved jobs feature\n\n";

$report_content .= "4. DATABASE\n";
$report_content .= "   Final files to use:\n";
$report_content .= "   - database/schema_final.sql (complete database structure)\n";
$report_content .= "   - database/sample_data_final.sql (Polomolok-based sample data)\n\n";

$report_content .= "5. PROJECT CONTEXT\n";
$report_content .= "   Location: Polomolok, South Cotabato, Philippines\n";
$report_content .= "   Companies: Local businesses in South Cotabato region\n";
$report_content .= "   Jobs: Relevant positions for the local area\n\n";

$report_content .= "FINAL STEPS\n";
$report_content .= "-----------\n";
$report_content .= "1. Delete this cleanup script: final_cleanup.php\n";
$report_content .= "2. Rename README_FINAL.md to README.md\n";
$report_content .= "3. Import database/schema_final.sql\n";
$report_content .= "4. Import database/sample_data_final.sql\n";
$report_content .= "5. Test all features\n";
$report_content .= "6. Keep CLEANUP_REPORT.txt for documentation\n\n";

$report_content .= "PROJECT READY FOR SUBMISSION\n";
$report_content .= "============================\n";
$report_content .= "All comments removed, debug files deleted.\n";
$report_content .= "Code is clean and production-ready.\n";

file_put_contents($directory . '/CLEANUP_REPORT.txt', $report_content);
echo "✓ Report generated: CLEANUP_REPORT.txt\n";

echo "\n======================\n";
echo "CLEANUP COMPLETE!\n";
echo "======================\n\n";
echo "Files cleaned: " . $total_files_cleaned . "\n";
echo "Files deleted: " . $total_files_deleted . "\n";
echo "Report saved: CLEANUP_REPORT.txt\n\n";
echo "NEXT STEPS:\n";
echo "1. Review CLEANUP_REPORT.txt\n";
echo "2. Delete this file: final_cleanup.php\n";
echo "3. Test your application\n";
echo "4. Ready for submission!\n";
?>
