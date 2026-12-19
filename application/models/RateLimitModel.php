<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Server-side rate limiting stored in the database, keyed by client IP (and optionally
 * a subject such as a username). Unlike session-based counters, it cannot be reset by
 * dropping the session cookie.
 *
 * Table `rate_limits` is created by migration 20261219000001_security_hardening.
 */
class RateLimitModel extends CI_Model {

    const TABLE = 'rate_limits';

    /**
     * Number of hits recorded for $bucket/$key within the last $windowSeconds.
     */
    public function hits($bucket, $key, $windowSeconds) {
        return (int)$this->db->where('bucket', $bucket)
                             ->where('rl_key', $this->_key($key))
                             ->where('created_at >=', date('Y-m-d H:i:s', time() - (int)$windowSeconds))
                             ->count_all_results(self::TABLE);
    }

    public function record($bucket, $key) {
        $this->db->insert(self::TABLE, [
            'bucket'     => $bucket,
            'rl_key'     => $this->_key($key),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        // Opportunistic cleanup of old rows (about 1 request in 50).
        if (random_int(1, 50) === 1) {
            $this->db->where('created_at <', date('Y-m-d H:i:s', time() - 86400))->delete(self::TABLE);
        }
    }

    public function clear($bucket, $key) {
        $this->db->where('bucket', $bucket)->where('rl_key', $this->_key($key))->delete(self::TABLE);
    }

    /**
     * Records a hit and returns true if the caller is still under $max hits in the window.
     */
    public function attempt($bucket, $key, $max, $windowSeconds) {
        if ($this->hits($bucket, $key, $windowSeconds) >= $max) {
            return false;
        }
        $this->record($bucket, $key);
        return true;
    }

    public function clientIp() {
        return (string)$this->input->ip_address();
    }

    private function _key($key) {
        // Hash so usernames/IPs are not stored in clear and the column length is fixed.
        return hash('sha256', strtolower(trim((string)$key)));
    }
}
