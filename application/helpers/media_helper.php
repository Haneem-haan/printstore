<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('ps_resolve_image')) {
    /**
     * Return the first existing image URL from candidate relative paths,
     * falling back to a guaranteed existing asset.
     */
    function ps_resolve_image($candidates, $fallback = 'user_assets/images/custom/studio.png') {
        if (!is_array($candidates)) {
            $candidates = [$candidates];
        }
        foreach ($candidates as $relPath) {
            $relPath = ltrim((string)$relPath, '/\\');
            if ($relPath !== '' && is_file(FCPATH . $relPath)) {
                return base_url($relPath);
            }
        }
        return base_url(ltrim($fallback, '/\\'));
    }
}
