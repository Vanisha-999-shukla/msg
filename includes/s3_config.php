<?php
/**
 * AWS S3 Configuration
 * Loads credentials from environment variables
 */

require_once __DIR__ . '/env_loader.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

// Get AWS credentials from environment
$awsAccessKey = getenv('AWS_ACCESS_KEY_ID') ?: ($_ENV['AWS_ACCESS_KEY_ID'] ?? '');
$awsSecretKey = getenv('AWS_SECRET_ACCESS_KEY') ?: ($_ENV['AWS_SECRET_ACCESS_KEY'] ?? '');
$awsRegion = getenv('AWS_REGION') ?: ($_ENV['AWS_REGION'] ?? 'ap-south-1');
$awsBucket = getenv('AWS_S3_BUCKET') ?: ($_ENV['AWS_S3_BUCKET'] ?? '');

if (empty($awsAccessKey) || empty($awsSecretKey)) {
    // S3 not configured - will use local storage as fallback
    $s3Enabled = false;
    $s3 = null;
} else {
    $s3Enabled = true;
    try {
        $s3 = new S3Client([
            'version' => 'latest',
            'region'  => $awsRegion,
            'credentials' => [
                'key'    => $awsAccessKey,
                'secret' => $awsSecretKey,
            ],
        ]);
    } catch (Exception $e) {
        $s3Enabled = false;
        $s3 = null;
        error_log("S3 Client initialization failed: " . $e->getMessage());
    }
}

/**
 * Upload file to S3
 * @param string $filePath Local file path
 * @param string $s3Key S3 object key (path in bucket)
 * @return string|false S3 URL on success, false on failure
 */
function uploadToS3($filePath, $s3Key) {
    global $s3, $s3Enabled, $awsBucket;
    
    if (!$s3Enabled || !$s3) {
        return false;
    }
    
    try {
        $result = $s3->putObject([
            'Bucket' => $awsBucket,
            'Key'    => $s3Key,
            'SourceFile' => $filePath,
            'ACL'    => 'public-read', // Make file publicly accessible
        ]);
        
        return $result['ObjectURL'];
    } catch (AwsException $e) {
        error_log("S3 Upload Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get S3 URL for a file
 * @param string $s3Key S3 object key
 * @return string S3 URL
 */
function getS3Url($s3Key) {
    global $awsBucket, $awsRegion;
    return "https://{$awsBucket}.s3.{$awsRegion}.amazonaws.com/{$s3Key}";
}

