<?php
// mikrotik.php - Universal Stateless RouterOS v7 & v6 Socket Driver, Isolir Multi-Mode & Extended Metadata
require_once __DIR__ . '/config.php';

class MikrotikAPI {
    private $socket = null;
    public $connected = false;
    public $activeRouterId = DEFAULT_ROUTER_ID;
    public $activeHost = DEFAULT_ROUTER_HOST;
    public $activePort = DEFAULT_ROUTER_PORT;
    private $ensuredProfiles = [];

    // -------------------------------------------------------------
    // KONEKSI & LOGIN ROUTEROS (v7.16+ CHR & v6.43+ COMPATIBLE)
    // -------------------------------------------------------------
    public function connectRouter($routerConfig = null) {
        if ($routerConfig === null) {
            $routerConfig = get_active_router();
        }

        $rawHost = $routerConfig['host'] ?? DEFAULT_ROUTER_HOST;
        $rawPort = $routerConfig['port'] ?? DEFAULT_ROUTER_PORT;
        $user    = $routerConfig['user'] ?? DEFAULT_ROUTER_USER;
        $pass    = $routerConfig['pass'] ?? DEFAULT_ROUTER_PASS;
        $this->activeRouterId = $routerConfig['id'] ?? DEFAULT_ROUTER_ID;

        $clean = sanitize_router_host($rawHost, $rawPort);
        return $this->connect($clean['host'], $clean['port'], $user, $pass);
    }

    public function connect($host, $port, $user, $pass) {
        $this->disconnect();
        $clean = sanitize_router_host($host, $port);
        $this->activeHost = $clean['host'];
        $this->activePort = $clean['port'];

        $this->socket = @fsockopen($this->activeHost, (int)$this->activePort, $errno, $errstr, 3);
        if (!$this->socket) {
            $this->connected = false;
            return false;
        }

        stream_set_timeout($this->socket, 3);

        // Percobaan Login Modern (RouterOS v7 & v6.43+)
        $this->write('/login');
        $this->write('=name=' . $user);
        $this->write('=password=' . $pass);
        $this->write('', true);

        $res = $this->read();
        $challenge = null;

        foreach ($res as $line) {
            if ($line === '!done') {
                $this->connected = true;
                return true;
            }
            if (strpos($line, '=ret=') === 0) {
                $challenge = substr($line, 5);
            }
        }

        // Fallback Login Challenge-Response (RouterOS Legacy < v6.43)
        if ($challenge) {
            $md5Pass = md5(chr(0) . $pass . pack('H*', $challenge));
            $this->write('/login');
            $this->write('=name=' . $user);
            $this->write('=response=00' . $md5Pass);
            $this->write('', true);

            $res2 = $this->read();
            foreach ($res2 as $l2) {
                if ($l2 === '!done') {
                    $this->connected = true;
                    return true;
                }
            }
        }

        $this->disconnect();
        return false;
    }

    private function write($str, $end = false) {
        if (!$this->socket) return;
        $len = strlen($str);
        if ($len < 0x80) {
            @fwrite($this->socket, chr($len));
        } elseif ($len < 0x4000) {
            $len |= 0x8000;
            @fwrite($this->socket, chr(($len >> 8) & 0xFF) . chr($len & 0xFF));
        }
        @fwrite($this->socket, $str);
        if ($end) @fwrite($this->socket, chr(0));
    }

    private function read() {
        $response = [];
        if (!$this->socket) return $response;

        while (true) {
            if (feof($this->socket)) break;

            $meta = stream_get_meta_data($this->socket);
            if (!empty($meta['timed_out'])) break;

            $byte = fread($this->socket, 1);
            if ($byte === false || strlen($byte) === 0) break;
            $len = ord($byte);
            if ($len === 0) continue;

            if ($len & 0x80) {
                $len = (($len & 0x7F) << 8) + ord(fread($this->socket, 1));
            }
            $word = fread($this->socket, $len);
            $response[] = $word;
            if ($word === '!done' || $word === '!fatal' || $word === '!trap') {
                @fread($this->socket, 1);
                break;
            }
        }
        return $response;
    }

    public function queryPrint($command, $params = []) {
        $this->write($command);
        foreach ($params as $p) {
            $this->write($p);
        }
        $this->write('', true);

        $raw = $this->read();
        $results = [];
        $current = null;

        foreach ($raw as $word) {
            if ($word === '!re') {
                if ($current !== null) {
                    $results[] = $current;
                }
                $current = [];
            } elseif ($word === '!done' || $word === '!trap' || $word === '!fatal') {
                if ($current !== null) {
                    $results[] = $current;
                    $current = null;
                }
            } elseif (strpos($word, '=') === 0) {
                $secondEqual = strpos($word, '=', 1);
                if ($secondEqual !== false) {
                    $key = substr($word, 1, $secondEqual - 1);
                    $val = substr($word, $secondEqual + 1);
                    if ($current !== null) {
                        $current[$key] = $val;
                    }
                }
            }
        }
        if ($current !== null) {
            $results[] = $current;
        }
        return $results;
    }

    public function findId($command, ...$queries) {
        $this->write($command . '/print');
        $validQueries = array_values(array_filter($queries, function($q) {
            return !empty($q);
        }));

        $count = count($validQueries);
        foreach ($validQueries as $q) {
            $this->write($q);
        }

        for ($i = 1; $i < $count; $i++) {
            $this->write('?#&');
        }

        $this->write('=.proplist=.id');
        $this->write('', true);

        $res = $this->read();
        foreach ($res as $line) {
            if (strpos($line, '=.id=') === 0) {
                return substr($line, 5);
            }
        }
        return null;
    }

    // =============================================================
    // STATELESS METADATA COMMENT SERIALIZER (DATABASE-LESS)
    // Format Baku: RTRW#{nama}#{wa}#{harga}#{tempo}#{paket}#{alamat}#{komentar_lama}
    // =============================================================
    public function encodeCustomerComment($data) {
        $nama        = trim(str_replace(['#', '|'], ' ', $data['nama'] ?? 'Pelanggan'));
        $wa          = trim(str_replace(['#', '|', ' ', '-'], '', $data['whatsapp'] ?? ''));
        $harga       = (int)($data['harga'] ?? 150000);
        $tempo       = trim($data['jatuh_tempo'] ?? date('Y-m-d', strtotime('+30 days')));
        $paket       = trim(str_replace(['#', '|'], ' ', $data['paket'] ?? '10 Mbps'));
        $alamat      = trim(str_replace(['#', '|'], ' ', $data['alamat'] ?? ''));
        $oldComment  = trim(str_replace(['#', '|'], ' ', $data['komentar_lama'] ?? ($data['raw_comment'] ?? '')));

        return "RTRW#{$nama}#{$wa}#{$harga}#{$tempo}#{$paket}#{$alamat}#{$oldComment}";
    }

    public function decodeCustomerComment($comment, $fallbackUsername) {
        $comment = trim((string)$comment);

        if (strpos($comment, 'RTRW#') === 0 || strpos($comment, 'RTRW|') === 0) {
            $delim = (strpos($comment, 'RTRW#') === 0) ? '#' : '|';
            $p = explode($delim, $comment);
            return [
                'nama'          => !empty($p[1]) ? trim($p[1]) : ucwords(str_replace(['_', '-', '.'], ' ', $fallbackUsername)),
                'whatsapp'      => $p[2] ?? '',
                'harga'         => !empty($p[3]) ? (int)$p[3] : 150000,
                'jatuh_tempo'   => !empty($p[4]) ? trim($p[4]) : date('Y-m-d', strtotime('+30 days')),
                'paket'         => !empty($p[5]) ? trim($p[5]) : 'Paket Internet',
                'alamat'        => !empty($p[6]) ? trim($p[6]) : '',
                'komentar_lama' => !empty($p[7]) ? trim($p[7]) : '',
                'raw_comment'   => $comment,
                'needs_setup'   => false
            ];
        }

        // Akun Warisan / Belum Di-Setup Baku
        $nama = ucwords(str_replace(['_', '-', '.'], ' ', $fallbackUsername));
        $wa = '';
        if (!empty($comment)) {
            if (preg_match('/(08\d{8,12}|628\d{8,12})/', $comment, $m)) {
                $wa = $m[1];
                $clean = trim(str_replace($wa, '', $comment));
                $clean = trim(trim($clean, '-|:()'));
                if (!empty($clean)) $nama = $clean;
            } else {
                $nama = $comment;
            }
        }

        return [
            'nama'          => $nama,
            'whatsapp'      => $wa,
            'harga'         => 150000,
            'jatuh_tempo'   => date('Y-m-d', strtotime('+30 days')),
            'paket'         => 'Paket Internet',
            'alamat'        => '',
            'komentar_lama' => $comment,
            'raw_comment'   => $comment,
            'needs_setup'   => true
        ];
    }

    // =============================================================
    // PULL DATA PELANGGAN (TARIK SEMUA AKUN DENGAN AMAN)
    // =============================================================
    public function pullAllRouterUsers($routerId = null) {
        $rId = $routerId ?: $this->activeRouterId;
        $customers = [];
        $isolirProfile = defined('PPP_ISOLIR_PROFILE') ? PPP_ISOLIR_PROFILE : 'ISOLIR';

        // 1. Tarik Peta Simple Queue
        $queues = $this->queryPrint('/queue/simple/print');
        $queueMap = [];
        foreach ($queues as $q) {
            $qName   = $q['name'] ?? '';
            $qTarget = explode('/', $q['target'] ?? '')[0];
            $qLimit  = $q['max-limit'] ?? '';
            if (!empty($qName))   $queueMap[$qName]   = $qLimit;
            if (!empty($qTarget)) $queueMap[$qTarget] = $qLimit;
        }

        $registeredUsers = [];

        // 2. Tarik Data PPPoE Secrets
        $secrets = $this->queryPrint('/ppp/secret/print');
        foreach ($secrets as $s) {
            $uName = $s['name'] ?? '';
            if (empty($uName)) continue;

            $prof       = $s['profile'] ?? 'default';
            $isDisabled = ($s['disabled'] ?? 'false') === 'true';
            $isIsolir   = $isDisabled || (strcasecmp($prof, $isolirProfile) === 0);

            $meta  = $this->decodeCustomerComment($s['comment'] ?? '', $uName);
            $limit = !empty($s['rate-limit']) ? $s['rate-limit'] : ($queueMap['QUEUE_' . $uName] ?? '2M/10M');

            $customers[] = [
                'id'            => 'PLG-' . strtoupper(substr(md5($rId . '_PPPOE_' . $uName), 0, 4)),
                'router_id'     => $rId,
                'tipe_layanan'  => 'PPPOE',
                'username'      => $uName,
                'password'      => $s['password'] ?? '123456',
                'profile'       => $prof,
                'rate_limit'    => $limit,
                'ip_target'     => '',
                'remote_ip'     => $s['remote-address'] ?? '',
                'mac_address'   => $s['caller-id'] ?? '',
                'nama'          => $meta['nama'],
                'whatsapp'      => $meta['whatsapp'],
                'paket'         => $meta['paket'],
                'harga'         => $meta['harga'],
                'jatuh_tempo'   => $meta['jatuh_tempo'],
                'alamat'        => $meta['alamat'],
                'komentar_lama' => $meta['komentar_lama'],
                'raw_comment'   => $meta['raw_comment'],
                'needs_setup'   => $meta['needs_setup'],
                'status'        => $isIsolir ? 'Isolir' : 'Aktif',
                'comment'       => $s['comment'] ?? ''
            ];
            $registeredUsers[strtolower($uName)] = true;
        }

        // 3. Tarik Data Hotspot Users
        $hotspots = $this->queryPrint('/ip/hotspot/user/print');
        foreach ($hotspots as $h) {
            $uName = $h['name'] ?? '';
            if (empty($uName) || $uName === 'default-trial') continue;
            if ($this->isVoucherPattern($h)) continue;

            $isDisabled = ($h['disabled'] ?? 'false') === 'true';
            $prof       = $h['profile'] ?? 'default';
            $meta       = $this->decodeCustomerComment($h['comment'] ?? '', $uName);
            $limit      = $queueMap['QUEUE_' . $uName] ?? '2M/10M';

            $customers[] = [
                'id'            => 'PLG-' . strtoupper(substr(md5($rId . '_HOTSPOT_' . $uName), 0, 4)),
                'router_id'     => $rId,
                'tipe_layanan'  => 'HOTSPOT',
                'username'      => $uName,
                'password'      => $h['password'] ?? '123456',
                'profile'       => $prof,
                'rate_limit'    => $limit,
                'ip_target'     => '',
                'remote_ip'     => '',
                'mac_address'   => $h['mac-address'] ?? '',
                'nama'          => $meta['nama'],
                'whatsapp'      => $meta['whatsapp'],
                'paket'         => $meta['paket'],
                'harga'         => $meta['harga'],
                'jatuh_tempo'   => $meta['jatuh_tempo'],
                'alamat'        => $meta['alamat'],
                'komentar_lama' => $meta['komentar_lama'],
                'raw_comment'   => $meta['raw_comment'],
                'needs_setup'   => $meta['needs_setup'],
                'status'        => $isDisabled ? 'Isolir' : 'Aktif',
                'comment'       => $h['comment'] ?? ''
            ];
            $registeredUsers[strtolower($uName)] = true;
        }

        // 4. Tarik Hotspot IP-Binding
        $bindings = $this->queryPrint('/ip/hotspot/ip-binding/print');
        foreach ($bindings as $b) {
            $mac = $b['mac-address'] ?? '';
            if (empty($mac)) continue;

            $type       = $b['type'] ?? 'bypassed';
            $isDisabled = ($b['disabled'] ?? 'false') === 'true';
            $isIsolir   = ($type === 'blocked') || $isDisabled;
            $ip         = $b['address'] ?? '';
            $uName      = !empty($b['comment']) ? preg_replace('/[^a-zA-Z0-9_]/', '', $b['comment']) : 'MAC_' . str_replace(':', '', substr($mac, -8));
            $meta       = $this->decodeCustomerComment($b['comment'] ?? '', $uName);
            $limit      = (!empty($ip) && isset($queueMap[$ip])) ? $queueMap[$ip] : '2M/10M';

            $customers[] = [
                'id'            => 'PLG-' . strtoupper(substr(md5($rId . '_BIND_' . $mac), 0, 4)),
                'router_id'     => $rId,
                'tipe_layanan'  => 'IP_BINDING',
                'username'      => $uName,
                'password'      => '123456',
                'profile'       => 'default',
                'rate_limit'    => $limit,
                'ip_target'     => $ip,
                'remote_ip'     => '',
                'mac_address'   => $mac,
                'nama'          => $meta['nama'],
                'whatsapp'      => $meta['whatsapp'],
                'paket'         => $meta['paket'],
                'harga'         => $meta['harga'],
                'jatuh_tempo'   => $meta['jatuh_tempo'],
                'alamat'        => $meta['alamat'],
                'komentar_lama' => $meta['komentar_lama'],
                'raw_comment'   => $meta['raw_comment'],
                'needs_setup'   => $meta['needs_setup'],
                'status'        => $isIsolir ? 'Isolir' : 'Aktif',
                'comment'       => $b['comment'] ?? ''
            ];
            $registeredUsers[strtolower($uName)] = true;
        }

        // 5. Tarik Data Pelanggan Static IP
        $isolirList = $this->queryPrint('/ip/firewall/address-list/print', ['?list=ISOLIR']);
        $isolirIpMap = [];
        foreach ($isolirList as $il) {
            $adr = explode('/', $il['address'] ?? '')[0];
            if (!empty($adr)) $isolirIpMap[$adr] = true;
        }

        foreach ($queues as $q) {
            $qName = $q['name'] ?? '';
            if (empty($qName)) continue;

            $uName = (strpos($qName, 'QUEUE_') === 0) ? substr($qName, 6) : $qName;
            if (isset($registeredUsers[strtolower($uName)])) continue;

            $rawTarget = explode('/', $q['target'] ?? '')[0];
            $comment   = $q['comment'] ?? '';

            if (strpos($qName, 'QUEUE_') !== 0 && strpos($comment, 'RTRW#') !== 0 && empty($comment)) {
                continue;
            }

            $meta     = $this->decodeCustomerComment($comment, $uName);
            $isIsolir = isset($isolirIpMap[$rawTarget]) || (($q['disabled'] ?? 'false') === 'true');
            $limit    = $q['max-limit'] ?? '2M/10M';

            $customers[] = [
                'id'            => 'PLG-' . strtoupper(substr(md5($rId . '_STATIC_' . $uName), 0, 4)),
                'router_id'     => $rId,
                'tipe_layanan'  => 'IP_ISOLIR',
                'username'      => $uName,
                'password'      => '123456',
                'profile'       => 'default',
                'rate_limit'    => $limit,
                'ip_target'     => $rawTarget,
                'remote_ip'     => '',
                'mac_address'   => '',
                'nama'          => $meta['nama'],
                'whatsapp'      => $meta['whatsapp'],
                'paket'         => $meta['paket'],
                'harga'         => $meta['harga'],
                'jatuh_tempo'   => $meta['jatuh_tempo'],
                'alamat'        => $meta['alamat'],
                'komentar_lama' => $meta['komentar_lama'],
                'raw_comment'   => $meta['raw_comment'],
                'needs_setup'   => $meta['needs_setup'],
                'status'        => $isIsolir ? 'Isolir' : 'Aktif',
                'comment'       => $comment
            ];
            $registeredUsers[strtolower($uName)] = true;
        }

        return $customers;
    }

    // =============================================================
    // PULL & MANAJEMEN VOUCHER MASSAL / INDIVIDUAL
    // =============================================================
    public function pullAllVouchers($routerId = null) {
        $rId = $routerId ?: $this->activeRouterId;
        $users = $this->queryPrint('/ip/hotspot/user/print');
        $vouchers = [];

        foreach ($users as $u) {
            $name = $u['name'] ?? '';
            if (empty($name) || $name === 'default-trial') continue;

            if ($this->isVoucherPattern($u)) {
                $comment = $u['comment'] ?? '';
                $batchId = 'VCH-DEFAULT';
                $harga   = 5000;

                if (preg_match('/BATCH:([A-Za-z0-9_-]+)/', $comment, $m)) {
                    $batchId = $m[1];
                }
                if (preg_match('/PRICE:(\d+)/', $comment, $mp)) {
                    $harga = (int)$mp[1];
                }

                $vouchers[] = [
                    'router_id'   => $rId,
                    'username'    => $name,
                    'password'    => $u['password'] ?? $name,
                    'profile'     => $u['profile'] ?? 'default',
                    'time_limit'  => $u['limit-uptime'] ?? '',
                    'uptime_used' => $u['uptime'] ?? '0s',
                    'bytes_in'    => (int)($u['bytes-in'] ?? 0),
                    'bytes_out'   => (int)($u['bytes-out'] ?? 0),
                    'comment'     => $comment,
                    'batch_id'    => $batchId,
                    'harga'       => $harga,
                    'disabled'    => ($u['disabled'] ?? 'false') === 'true'
                ];
            }
        }
        return $vouchers;
    }

    private function isVoucherPattern($u) {
        $comment     = $u['comment'] ?? '';
        $uptimeLimit = $u['limit-uptime'] ?? '';
        $name        = $u['name'] ?? '';
        $pass        = $u['password'] ?? '';

        if (stripos($comment, 'BATCH:') !== false || stripos($comment, 'VCH-') !== false || stripos($comment, 'mikhmon') !== false) {
            return true;
        }
        if (!empty($uptimeLimit)) {
            return true;
        }
        if ($name === $pass && strlen($name) <= 12) {
            return true;
        }
        return false;
    }

    public function batchCreateHotspotUsers($vouchers, $defaultProfile = 'default', $batchComment = '') {
        $successCount = 0;
        foreach ($vouchers as $v) {
            $uName    = $v['username'] ?? '';
            $pass     = $v['password'] ?? $uName;
            $profile  = !empty($v['profile']) ? $v['profile'] : $defaultProfile;
            $uptime   = $v['time_limit'] ?? '';
            $comment  = !empty($v['comment']) ? $v['comment'] : $batchComment;

            if (empty($uName)) continue;

            $this->write('/ip/hotspot/user/add');
            $this->write('=name=' . $uName);
            $this->write('=password=' . $pass);
            $this->write('=profile=' . $profile);
            if (!empty($uptime)) {
                $this->write('=limit-uptime=' . $uptime);
            }
            if (!empty($comment)) {
                $this->write('=comment=' . $comment);
            }
            $this->write('', true);
            $res = $this->read();

            $isDone = false;
            foreach ($res as $r) {
                if ($r === '!done') {
                    $isDone = true;
                    break;
                }
            }
            if ($isDone) $successCount++;
        }
        return $successCount;
    }

    public function removeHotspotVouchersByPattern($commentPattern) {
        if (empty($commentPattern)) return 0;
        $users = $this->queryPrint('/ip/hotspot/user/print');
        $deleted = 0;
        foreach ($users as $u) {
            $comment = $u['comment'] ?? '';
            if (stripos($comment, $commentPattern) !== false) {
                $id = $u['.id'] ?? '';
                if ($id) {
                    $this->write('/ip/hotspot/user/remove');
                    $this->write('=.id=' . $id);
                    $this->write('', true);
                    $this->read();
                    $deleted++;
                }
            }
        }
        return $deleted;
    }

    public function removeHotspotVoucherSingle($username) {
        $id = $this->findId('/ip/hotspot/user', '?name=' . $username);
        if (!$id) return false;
        $this->write('/ip/hotspot/user/remove');
        $this->write('=.id=' . $id);
        $this->write('', true);
        $this->read();
        $this->kickHotspotActive($username);
        return true;
    }

    public function addVoucherUptime($username, $additionalTime = '1h') {
        $user = $this->queryPrint('/ip/hotspot/user/print', ['?name=' . $username]);
        if (empty($user[0]['.id'])) return false;

        $id = $user[0]['.id'];
        $currentLimit = $user[0]['limit-uptime'] ?? '0s';

        // Konversi MikroTik duration ke detik
        $toSeconds = function($str) {
            $secs = 0;
            if (preg_match('/(\d+)w/', $str, $m)) $secs += (int)$m[1] * 7 * 86400;
            if (preg_match('/(\d+)d/', $str, $m)) $secs += (int)$m[1] * 86400;
            if (preg_match('/(\d+)h/', $str, $m)) $secs += (int)$m[1] * 3600;
            if (preg_match('/(\d+)m/', $str, $m)) $secs += (int)$m[1] * 60;
            if (preg_match('/(\d+)s/', $str, $m)) $secs += (int)$m[1];
            return $secs;
        };

        $totalSec = $toSeconds($currentLimit) + $toSeconds($additionalTime);
        if ($totalSec <= 0) $totalSec = 3600;

        // Format ulang ke MikroTik time string
        $d = floor($totalSec / 86400);
        $rem = $totalSec % 86400;
        $h = floor($rem / 3600);
        $rem %= 3600;
        $m = floor($rem / 60);
        $s = $rem % 60;

        $newUptime = '';
        if ($d > 0) $newUptime .= $d . 'd';
        if ($h > 0) $newUptime .= $h . 'h';
        if ($m > 0) $newUptime .= $m . 'm';
        if ($s > 0 || empty($newUptime)) $newUptime .= $s . 's';

        $this->write('/ip/hotspot/user/set');
        $this->write('=.id=' . $id);
        $this->write('=limit-uptime=' . $newUptime);
        $this->write('', true);
        $this->read();
        return $newUptime;
    }

    // =============================================================
    // SISTEM ISOLIR FIREWALL MULTI-MODE (DROP FILTER VS NAT REDIRECT PROXY)
    // =============================================================
    public function setupIsolirFirewallRules($mode = 'DROP', $proxyPort = 8080) {
        $mode = strtoupper($mode);

        if ($mode === 'DROP') {
            // Pasang Filter Rule DROP
            $filterId = $this->findId('/ip/firewall/filter', '?comment=RTRW_ISOLIR_DROP');
            if (!$filterId) {
                $this->write('/ip/firewall/filter/add');
                $this->write('=chain=forward');
                $this->write('=src-address-list=ISOLIR');
                $this->write('=action=drop');
                $this->write('=comment=RTRW_ISOLIR_DROP');
                $this->write('', true);
                $this->read();
            }

            // Nonaktifkan Rule NAT Redirect jika ada
            $natId = $this->findId('/ip/firewall/nat', '?comment=RTRW_ISOLIR_REDIRECT');
            if ($natId) {
                $this->write('/ip/firewall/nat/set');
                $this->write('=.id=' . $natId);
                $this->write('=disabled=yes');
                $this->write('', true);
                $this->read();
            }
        } elseif ($mode === 'PROXY') {
            // Aktifkan Web Proxy MikroTik internal
            $this->write('/ip/proxy/set');
            $this->write('=enabled=yes');
            $this->write('=port=' . (int)$proxyPort);
            $this->write('', true);
            $this->read();

            // Pasang NAT Redirect Port 80
            $natId = $this->findId('/ip/firewall/nat', '?comment=RTRW_ISOLIR_REDIRECT');
            if ($natId) {
                $this->write('/ip/firewall/nat/set');
                $this->write('=.id=' . $natId);
                $this->write('=disabled=no');
                $this->write('=to-ports=' . (int)$proxyPort);
                $this->write('', true);
                $this->read();
            } else {
                $this->write('/ip/firewall/nat/add');
                $this->write('=chain=dstnat');
                $this->write('=protocol=tcp');
                $this->write('=dst-port=80');
                $this->write('=src-address-list=ISOLIR');
                $this->write('=action=redirect');
                $this->write('=to-ports=' . (int)$proxyPort);
                $this->write('=comment=RTRW_ISOLIR_REDIRECT');
                $this->write('', true);
                $this->read();
            }

            // Nonaktifkan Filter Drop agar traffic port 80 sampai ke redirect
            $filterId = $this->findId('/ip/firewall/filter', '?comment=RTRW_ISOLIR_DROP');
            if ($filterId) {
                $this->write('/ip/firewall/filter/set');
                $this->write('=.id=' . $filterId);
                $this->write('=disabled=yes');
                $this->write('', true);
                $this->read();
            }
        }
        return true;
    }

    public function setIsolirIP($ip, $isolir = true) {
        if (empty($ip)) return false;

        $cleanIp = explode('/', $ip)[0];
        $allIsolir = $this->queryPrint('/ip/firewall/address-list/print', ['?list=ISOLIR']);

        if ($isolir) {
            $found = false;
            foreach ($allIsolir as $item) {
                $itemIp = explode('/', $item['address'] ?? '')[0];
                if ($itemIp === $cleanIp) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $this->write('/ip/firewall/address-list/add');
                $this->write('=list=ISOLIR');
                $this->write('=address=' . $cleanIp);
                $this->write('=comment=Tagihan_Belum_Bayar');
                $this->write('', true);
                $this->read();
            }
        } else {
            foreach ($allIsolir as $item) {
                $itemIp = explode('/', $item['address'] ?? '')[0];
                if ($itemIp === $cleanIp) {
                    $id = $item['.id'] ?? '';
                    if ($id) {
                        $this->write('/ip/firewall/address-list/remove');
                        $this->write('=.id=' . $id);
                        $this->write('', true);
                        $this->read();
                    }
                }
            }
        }
        return true;
    }

    // =============================================================
    // TARIK LOG SISTEM CEPAT
    // =============================================================
    public function pullRecentLogs($limit = 15) {
        $raw = $this->queryPrint('/log/print');
        if (empty($raw)) return [];
        return array_slice(array_reverse($raw), 0, (int)$limit);
    }

    // =============================================================
    // ⚡ DIRECT TARGET SHOT (< 0.1 DETIK TANPA SCANNING)
    // =============================================================
    public function toggleUserDirect($username, $serviceType = 'PPPOE', $targetStatus = null) {
        $serviceType   = strtoupper($serviceType);
        $isolirProfile = defined('PPP_ISOLIR_PROFILE') ? PPP_ISOLIR_PROFILE : 'ISOLIR';

        switch ($serviceType) {
            case 'PPPOE':
                $sec = $this->queryPrint('/ppp/secret/print', ['?name=' . $username]);
                if (empty($sec[0]['.id'])) return false;

                $currentProf = $sec[0]['profile'] ?? 'default';
                $isCurrentlyIsolir = (strcasecmp($currentProf, $isolirProfile) === 0);
                $newIsAktif = ($targetStatus !== null) ? ($targetStatus === 'Aktif') : $isCurrentlyIsolir;

                $targetProf = $newIsAktif ? 'default' : $isolirProfile;
                if (!$newIsAktif) {
                    $this->ensurePppProfile($isolirProfile, '128k/128k');
                }

                $this->write('/ppp/secret/set');
                $this->write('=.id=' . $sec[0]['.id']);
                $this->write('=profile=' . $targetProf);
                $this->write('=disabled=no');
                $this->write('', true);
                $this->read();

                $this->kickPppActive($username);
                return $newIsAktif ? 'Aktif' : 'Isolir';

            case 'HOTSPOT':
                $hs = $this->queryPrint('/ip/hotspot/user/print', ['?name=' . $username]);
                if (empty($hs[0]['.id'])) return false;

                $isDisabled = ($hs[0]['disabled'] ?? 'false') === 'true';
                $newIsAktif = ($targetStatus !== null) ? ($targetStatus === 'Aktif') : $isDisabled;

                $this->write('/ip/hotspot/user/set');
                $this->write('=.id=' . $hs[0]['.id']);
                $this->write('=disabled=' . ($newIsAktif ? 'no' : 'yes'));
                $this->write('', true);
                $this->read();

                $this->kickHotspotActive($username);
                return $newIsAktif ? 'Aktif' : 'Isolir';

            case 'IP_ISOLIR':
            case 'IP_BINDING':
                return null;
        }
        return null;
    }

    // =============================================================
    // PROFILE BANDWIDTH GENERATOR & KICK ACTIVE CONTROLLER
    // =============================================================
    public function ensurePppProfile($profileName, $rateLimit = '', $localAddress = '', $remoteAddress = '') {
        if (empty($profileName) || $profileName === 'default') return true;
        if (isset($this->ensuredProfiles['PPP_' . $profileName])) return true;

        $id = $this->findId('/ppp/profile', '?name=' . $profileName);
        if ($id) {
            if (!empty($rateLimit) || !empty($localAddress) || !empty($remoteAddress)) {
                $this->write('/ppp/profile/set');
                $this->write('=.id=' . $id);
                if (!empty($rateLimit))     $this->write('=rate-limit=' . $rateLimit);
                if (!empty($localAddress))  $this->write('=local-address=' . $localAddress);
                if (!empty($remoteAddress)) $this->write('=remote-address=' . $remoteAddress);
                $this->write('', true);
                $this->read();
            }
        } else {
            $this->write('/ppp/profile/add');
            $this->write('=name=' . $profileName);
            if (!empty($rateLimit))     $this->write('=rate-limit=' . $rateLimit);
            if (!empty($localAddress))  $this->write('=local-address=' . $localAddress);
            if (!empty($remoteAddress)) $this->write('=remote-address=' . $remoteAddress);
            $this->write('', true);
            $this->read();
        }

        $this->ensuredProfiles['PPP_' . $profileName] = true;
        return true;
    }

    public function ensureHotspotProfile($profileName, $rateLimit = '') {
        if (empty($profileName) || $profileName === 'default') return true;
        if (isset($this->ensuredProfiles['HS_' . $profileName])) return true;

        $id = $this->findId('/ip/hotspot/user/profile', '?name=' . $profileName);
        if ($id) {
            if (!empty($rateLimit)) {
                $this->write('/ip/hotspot/user/profile/set');
                $this->write('=.id=' . $id);
                $this->write('=rate-limit=' . $rateLimit);
                $this->write('', true);
                $this->read();
            }
        } else {
            $this->write('/ip/hotspot/user/profile/add');
            $this->write('=name=' . $profileName);
            if (!empty($rateLimit)) $this->write('=rate-limit=' . $rateLimit);
            $this->write('', true);
            $this->read();
        }

        $this->ensuredProfiles['HS_' . $profileName] = true;
        return true;
    }

    public function kickPppActive($username) {
        $actives = $this->queryPrint('/ppp/active/print', ['?name=' . $username]);
        foreach ($actives as $act) {
            $actId = $act['.id'] ?? '';
            if ($actId) {
                $this->write('/ppp/active/remove');
                $this->write('=.id=' . $actId);
                $this->write('', true);
                $this->read();
            }
        }
        return true;
    }

    public function kickHotspotActive($username) {
        $actives = $this->queryPrint('/ip/hotspot/active/print', ['?user=' . $username]);
        foreach ($actives as $act) {
            $actId = $act['.id'] ?? '';
            if ($actId) {
                $this->write('/ip/hotspot/active/remove');
                $this->write('=.id=' . $actId);
                $this->write('', true);
                $this->read();
            }
        }
        return true;
    }

    // =============================================================
    // CRUD INDIVIDUAL PELANGGAN MULTI-SERVICE
    // =============================================================
    public function syncPppSecret($username, $password, $profile = 'default', $rateLimit = '', $remoteIp = '', $comment = '', $disabled = 'no') {
        if (!empty($profile) && $profile !== 'default') {
            $this->ensurePppProfile($profile, $rateLimit);
        }

        $id = $this->findId('/ppp/secret', '?name=' . $username);
        if ($id) {
            $this->write('/ppp/secret/set');
            $this->write('=.id=' . $id);
            $this->write('=password=' . $password);
            $this->write('=profile=' . (!empty($profile) ? $profile : 'default'));
            if (!empty($remoteIp))  $this->write('=remote-address=' . $remoteIp);
            if (!empty($comment))   $this->write('=comment=' . $comment);
            $this->write('=disabled=' . $disabled);
            $this->write('', true);
            $this->read();
        } else {
            $this->write('/ppp/secret/add');
            $this->write('=name=' . $username);
            $this->write('=password=' . $password);
            $this->write('=service=pppoe');
            $this->write('=profile=' . (!empty($profile) ? $profile : 'default'));
            if (!empty($remoteIp))  $this->write('=remote-address=' . $remoteIp);
            if (!empty($comment))   $this->write('=comment=' . $comment);
            $this->write('=disabled=' . $disabled);
            $this->write('', true);
            $this->read();
        }
        return true;
    }

    public function setStatusPppSecret($username, $aktif = true, $normalProfile = 'default', $isolirProfile = 'ISOLIR', $newComment = '') {
        $id = $this->findId('/ppp/secret', '?name=' . $username);
        if (!$id) return false;

        if ($aktif) {
            if (empty($normalProfile) || strcasecmp($normalProfile, $isolirProfile) === 0) {
                $normalProfile = 'default';
            }
            if ($normalProfile !== 'default') {
                $this->ensurePppProfile($normalProfile);
            }
            $targetProfile = $normalProfile;
        } else {
            $this->ensurePppProfile($isolirProfile, '128k/128k');
            $targetProfile = $isolirProfile;
        }

        $this->write('/ppp/secret/set');
        $this->write('=.id=' . $id);
        $this->write('=profile=' . $targetProfile);
        $this->write('=disabled=no');
        if (!empty($newComment)) {
            $this->write('=comment=' . $newComment);
        }

        $this->write('', true);
        $this->read();

        $this->kickPppActive($username);
        return true;
    }

    public function removePppSecret($username) {
        $id = $this->findId('/ppp/secret', '?name=' . $username);
        if (!$id) return false;
        $this->write('/ppp/secret/remove');
        $this->write('=.id=' . $id);
        $this->write('', true);
        $this->read();
        $this->kickPppActive($username);
        return true;
    }

    public function syncHotspotUser($username, $password, $profile = 'default', $rateLimit = '', $comment = '', $disabled = 'no') {
        if (!empty($profile) && $profile !== 'default') {
            $this->ensureHotspotProfile($profile, $rateLimit);
        }

        $id = $this->findId('/ip/hotspot/user', '?name=' . $username);
        if ($id) {
            $this->write('/ip/hotspot/user/set');
            $this->write('=.id=' . $id);
            $this->write('=password=' . $password);
            $this->write('=profile=' . (!empty($profile) ? $profile : 'default'));
            if (!empty($comment)) $this->write('=comment=' . $comment);
            $this->write('=disabled=' . $disabled);
            $this->write('', true);
            $this->read();
        } else {
            $this->write('/ip/hotspot/user/add');
            $this->write('=name=' . $username);
            $this->write('=password=' . $password);
            $this->write('=profile=' . (!empty($profile) ? $profile : 'default'));
            if (!empty($comment)) $this->write('=comment=' . $comment);
            $this->write('=disabled=' . $disabled);
            $this->write('', true);
            $this->read();
        }
        return true;
    }

    public function setStatusHotspot($username, $aktif = true, $newComment = '') {
        $id = $this->findId('/ip/hotspot/user', '?name=' . $username);
        if (!$id) return false;

        $this->write('/ip/hotspot/user/set');
        $this->write('=.id=' . $id);
        $this->write('=disabled=' . ($aktif ? 'no' : 'yes'));
        if (!empty($newComment)) {
            $this->write('=comment=' . $newComment);
        }
        $this->write('', true);
        $this->read();

        $this->kickHotspotActive($username);
        return true;
    }

    public function removeHotspotUser($username) {
        $id = $this->findId('/ip/hotspot/user', '?name=' . $username);
        if (!$id) return false;
        $this->write('/ip/hotspot/user/remove');
        $this->write('=.id=' . $id);
        $this->write('', true);
        $this->read();
        $this->kickHotspotActive($username);
        return true;
    }

    public function syncSimpleQueue($name, $targetIp, $rateLimit = '2M/10M', $comment = '', $disabled = 'no') {
        if (empty($targetIp)) return false;

        $queueName = (strpos($name, 'QUEUE_') === 0) ? $name : 'QUEUE_' . $name;
        $id = $this->findId('/queue/simple', '?name=' . $queueName);

        if ($id) {
            $this->write('/queue/simple/set');
            $this->write('=.id=' . $id);
            $this->write('=target=' . $targetIp);
            if (!empty($rateLimit)) $this->write('=max-limit=' . $rateLimit);
            if (!empty($comment))   $this->write('=comment=' . $comment);
            $this->write('=disabled=' . $disabled);
            $this->write('', true);
            $this->read();
        } else {
            $this->write('/queue/simple/add');
            $this->write('=name=' . $queueName);
            $this->write('=target=' . $targetIp);
            if (!empty($rateLimit)) $this->write('=max-limit=' . $rateLimit);
            if (!empty($comment))   $this->write('=comment=' . $comment);
            $this->write('=disabled=' . $disabled);
            $this->write('', true);
            $this->read();
        }
        return true;
    }

    public function removeSimpleQueue($name) {
        $queueName = (strpos($name, 'QUEUE_') === 0) ? $name : 'QUEUE_' . $name;
        $id = $this->findId('/queue/simple', '?name=' . $queueName);
        if (!$id) return false;

        $this->write('/queue/simple/remove');
        $this->write('=.id=' . $id);
        $this->write('', true);
        $this->read();
        return true;
    }

    public function syncIpBinding($mac, $ip = '', $type = 'bypassed', $comment = '') {
        if (empty($mac)) return false;

        $id = $this->findId('/ip/hotspot/ip-binding', '?mac-address=' . $mac);
        if ($id) {
            $this->write('/ip/hotspot/ip-binding/set');
            $this->write('=.id=' . $id);
            if (!empty($ip))      $this->write('=address=' . $ip);
            $this->write('=type=' . $type);
            $this->write('=disabled=no');
            if (!empty($comment)) $this->write('=comment=' . $comment);
            $this->write('', true);
            $this->read();
        } else {
            $this->write('/ip/hotspot/ip-binding/add');
            $this->write('=mac-address=' . $mac);
            if (!empty($ip))      $this->write('=address=' . $ip);
            $this->write('=type=' . $type);
            $this->write('=disabled=no');
            if (!empty($comment)) $this->write('=comment=' . $comment);
            $this->write('', true);
            $this->read();
        }
        return true;
    }

    public function setStatusIpBinding($mac, $aktif = true, $newComment = '') {
        if (empty($mac)) return false;

        $id = $this->findId('/ip/hotspot/ip-binding', '?mac-address=' . $mac);
        if (!$id) return false;

        $type = $aktif ? 'bypassed' : 'blocked';
        $this->write('/ip/hotspot/ip-binding/set');
        $this->write('=.id=' . $id);
        $this->write('=type=' . $type);
        $this->write('=disabled=no');
        if (!empty($newComment)) {
            $this->write('=comment=' . $newComment);
        }
        $this->write('', true);
        $this->read();
        return true;
    }

    public function removeIpBinding($mac) {
        if (empty($mac)) return false;

        $id = $this->findId('/ip/hotspot/ip-binding', '?mac-address=' . $mac);
        if (!$id) return false;

        $this->write('/ip/hotspot/ip-binding/remove');
        $this->write('=.id=' . $id);
        $this->write('', true);
        $this->read();
        return true;
    }

    // =============================================================
    // UNIFIED SYNCHRONIZER
    // =============================================================
    public function syncCustomerRouter($serviceType, $action, $data) {
        $username      = $data['username'] ?? '';
        $password      = $data['password'] ?? '123456';
        $profile       = $data['profile'] ?? 'default';
        $rateLimit     = $data['rate_limit'] ?? '2M/10M';
        $ip            = !empty($data['ip_target']) ? $data['ip_target'] : ($data['remote_ip'] ?? '');
        $remoteIp      = $data['remote_ip'] ?? '';
        $mac           = $data['mac_address'] ?? '';
        $isAktif       = ($data['status'] ?? 'Aktif') === 'Aktif';
        $isolirProfile = defined('PPP_ISOLIR_PROFILE') ? PPP_ISOLIR_PROFILE : 'ISOLIR';
        $metaComment   = $this->encodeCustomerComment($data);

        switch (strtoupper($serviceType)) {
            case 'PPPOE':
                if ($action === 'save') {
                    return $this->syncPppSecret($username, $password, $profile, $rateLimit, $remoteIp, $metaComment, $isAktif ? 'no' : 'yes');
                } elseif ($action === 'toggle') {
                    if ($isAktif && (empty($profile) || strcasecmp($profile, $isolirProfile) === 0)) {
                        $profile = 'default';
                    }
                    return $this->setStatusPppSecret($username, $isAktif, $profile, $isolirProfile, $metaComment);
                } elseif ($action === 'delete') {
                    return $this->removePppSecret($username);
                }
                break;

            case 'HOTSPOT':
                if ($action === 'save') {
                    return $this->syncHotspotUser($username, $password, $profile, $rateLimit, $metaComment, $isAktif ? 'no' : 'yes');
                } elseif ($action === 'toggle') {
                    return $this->setStatusHotspot($username, $isAktif, $metaComment);
                } elseif ($action === 'delete') {
                    return $this->removeHotspotUser($username);
                }
                break;

            case 'IP_ISOLIR':
                if ($action === 'save' || $action === 'toggle') {
                    if (!empty($ip)) {
                        $this->setIsolirIP($ip, !$isAktif);
                        $this->syncSimpleQueue($username, $ip, $rateLimit, $metaComment, 'no');
                    }
                    return true;
                } elseif ($action === 'delete') {
                    if (!empty($ip)) {
                        $this->setIsolirIP($ip, false);
                    }
                    $this->removeSimpleQueue($username);
                    return true;
                }
                break;

            case 'IP_BINDING':
                if ($action === 'save') {
                    $this->syncIpBinding($mac, $ip, $isAktif ? 'bypassed' : 'blocked', $metaComment);
                    if (!empty($ip)) {
                        $this->syncSimpleQueue($username, $ip, $rateLimit, $metaComment, 'no');
                    }
                    return true;
                } elseif ($action === 'toggle') {
                    $this->setStatusIpBinding($mac, $isAktif, $metaComment);
                    if (!empty($ip)) {
                        $this->syncSimpleQueue($username, $ip, $rateLimit, $metaComment, 'no');
                    }
                    return true;
                } elseif ($action === 'delete') {
                    $this->removeIpBinding($mac);
                    $this->removeSimpleQueue($username);
                    return true;
                }
                break;
        }
        return false;
    }

    public function disconnect() {
        if ($this->socket) {
            @fclose($this->socket);
            $this->socket = null;
        }
        $this->connected = false;
    }
}