<?php

/**
 * Get the base image upload path for the current context.
 *
 * Tenant context:  images/tenants/{tenant_id}/{subfolder}
 * Super admin:     images/super/{subfolder}
 */
if (!function_exists('upload_path')) {
    function upload_path(string $subfolder = ''): string
    {
        if (function_exists('tenancy') && tenancy()->initialized && tenancy()->tenant) {
            $base = 'images/tenants/' . tenancy()->tenant->id;
        } else {
            $base = 'images/super';
        }

        return $subfolder ? $base . '/' . trim($subfolder, '/') : $base;
    }
}

/**
 * Get the absolute public path for uploads.
 */
if (!function_exists('upload_public_path')) {
    function upload_public_path(string $subfolder = ''): string
    {
        return public_path(upload_path($subfolder));
    }
}
