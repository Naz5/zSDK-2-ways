<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Artisan;
use ZohoCrmSDK\Hooks\JobHook;

class ZohoSyncTest extends TestCase
{
    /**
     * Test that the webhook endpoint returns 401 Unauthorized if no token is provided.
     */
    public function test_webhook_requires_token(): void
    {
        $response = $this->postJson('/zoho/hook/AccountZoho/create', [
            'id' => '123456789012345',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test that the webhook endpoint returns 401 Unauthorized if an invalid token is provided.
     */
    public function test_webhook_rejects_invalid_token(): void
    {
        $response = $this->postJson('/zoho/hook/AccountZoho/create?token=wrong-token', [
            'id' => '123456789012345',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test that the webhook endpoint dispatches a JobHook job when the token is valid (using async mode).
     */
    public function test_webhook_dispatches_sync_job_successfully(): void
    {
        \Illuminate\Support\Facades\Bus::fake();

        // Configure webhook mode to async for testing the job dispatch
        config(['zoho-crm-sdk-v2.app.mode_hook' => 'async']);

        // Fetch the expected token from config
        $validToken = config('zoho-crm-sdk-v2.app.crm_verify_token');

        $recordId = '123456789012345';

        $response = $this->postJson("/zoho/hook/AccountZoho/create?token={$validToken}", [
            'id' => $recordId,
            'name' => 'Test Account',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'result' => 'success',
        ]);

        // Assert that the job was pushed to the queue via the Bus
        \Illuminate\Support\Facades\Bus::assertDispatched(JobHook::class, function ($job) use ($recordId) {
            // Use Reflection to inspect protected properties of JobHook
            $reflector = new \ReflectionClass($job);
            
            $modelProp = $reflector->getProperty('modelZoho');
            $methodProp = $reflector->getProperty('method');
            $idProp = $reflector->getProperty('recordId');
            
            $modelProp->setAccessible(true);
            $methodProp->setAccessible(true);
            $idProp->setAccessible(true);

            return $modelProp->getValue($job) === 'AccountZoho'
                && $methodProp->getValue($job) === 'create'
                && $idProp->getValue($job) === $recordId;
        });
    }

    /**
     * Test that the db-sync artisan command is registered.
     */
    public function test_db_sync_command_is_registered(): void
    {
        $this->assertArrayHasKey('zoho-crm-sdk:db-sync', Artisan::all());
    }
}
