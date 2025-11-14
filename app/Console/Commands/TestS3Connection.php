<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class TestS3Connection extends Command
{
    protected $signature = 'test:s3';
    protected $description = 'Test S3 connection and upload functionality';

    public function handle()
    {
        $this->info('Testing S3 connection...');
        
        try {
            // Test basic connection
            $disk = Storage::disk('s3');
            
            // Create a test file
            $testContent = 'This is a test file created at ' . now();
            $testPath = 'test/connection-test.txt';
            
            $this->info('Uploading test file...');
            $disk->put($testPath, $testContent);
            
            $this->info('Checking if file exists...');
            if ($disk->exists($testPath)) {
                $this->info('✅ File uploaded successfully!');
                
                $this->info('Getting file URL...');
                $url = $disk->url($testPath);
                $this->info("File URL: {$url}");
                
                $this->info('✅ Test file kept in S3 for verification!');
                $this->info('🎉 S3 connection test passed!');
                $this->info('Check your S3 bucket for: ' . $testPath);
            } else {
                $this->error('❌ File upload failed!');
                return 1;
            }
            
        } catch (\Exception $e) {
            $this->error('❌ S3 connection failed: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}