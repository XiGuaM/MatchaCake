<?php

/**
 * 构建 PocketMine / GenisysPro PHAR
 * 用法: php -dphar.readonly=0 ci/server-phar.php
 */
require __DIR__ . "/../src/pocketmine/network/ProtocolManager.php";
require __DIR__ . "/../src/pocketmine/network/protocol/Info.php";


use pocketmine\network\ProtocolManager;
use pocketmine\network\protocol\Info;

$root = dirname(__DIR__);
$root = rtrim(str_replace("\\", "/", realpath($root)), "/") . "/";

if (!defined("pocketmine\\PATH")) {
    define("pocketmine\\PATH", $root);
}
if (!defined("pocketmine\\DATA")) {
    define("pocketmine\\DATA", $root);
}

$pocketMineFile = $root . "src/pocketmine/PocketMine.php";
$content = is_file($pocketMineFile) ? file_get_contents($pocketMineFile) : "";

function extractDefine(string $content, string $name): ?string {
    $quoted = preg_quote($name, "/");
    if (preg_match('/define\s*\(\s*[\'"]pocketmine\\\\\\\\' . $quoted . '[\'"]\s*,\s*[\'"]([^\'"]+)[\'"]/i', $content, $m)) {
        return $m[1];
    }
    if (preg_match('/const\s+' . $quoted . '\s*=\s*[\'"]([^\'"]+)[\'"]/i', $content, $m)) {
        return $m[1];
    }
    return null;
}

$serverName    = extractDefine($content, "NAME") ?? "PocketMine-MP";
$version       = extractDefine($content, "VERSION") ?? "unknown";
$apiVersion    = extractDefine($content, "API_VERSION") ?? "unknown";
$mcVersion     = extractDefine($content, "MINECRAFT_VERSION") ?? "unknown";

$pharName = "MatchaCake.phar";
$pharPath = $root . $pharName;

if (file_exists($pharPath)) {
    echo "Phar file already exists, overwriting..." . \PHP_EOL;
    @unlink($pharPath);
}

$phar = new \Phar($pharPath);
$phar->setMetadata([
    "name"         => $serverName,
    "version"      => $version,
    "api"          => $apiVersion,
    "minecraft"    => "v" . ProtocolManager::MINECRAFT_VERSION_NETWORK,
    "protocol"     => Info::CURRENT_PROTOCOL,
    "creationDate" => time(),
]);

$stub = '<?php define("pocketmine\\\\PATH", "phar://". __FILE__ ."/"); require_once("phar://". __FILE__ ."/src/pocketmine/PocketMine.php");  __HALT_COMPILER();';
$phar->setStub($stub);
$phar->setSignatureAlgorithm(\Phar::SHA1);
$phar->startBuffering();

$gitDir = $root . ".git";
if (is_dir($gitDir)) {
    $it = new \RecursiveIteratorIterator(
        new \RecursiveDirectoryIterator($gitDir, \FilesystemIterator::SKIP_DOTS)
    );
    foreach ($it as $file) {
        /** @var \SplFileInfo $file */
        if (!$file->isFile()) {
            continue;
        }
        $path = ltrim(str_replace(["\\", $root], ["/", ""], $file->getPathname()), "/");
        $keep = (strpos($path, ".git/HEAD") !== false)
            || (strpos($path, ".git/refs/heads") === 0);
        if (!$keep || strpos($path, "/.") !== false) {
            continue;
        }
        $phar->addFile($file->getPathname(), $path);
        echo "[Build] Adding {$path}" . \PHP_EOL;
    }
}

// 打包 src
$srcDir = $root . "src";
if (!is_dir($srcDir)) {
    fwrite(STDERR, "src directory not found: {$srcDir}" . \PHP_EOL);
    exit(1);
}

$it = new \RecursiveIteratorIterator(
    new \RecursiveDirectoryIterator($srcDir, \FilesystemIterator::SKIP_DOTS)
);
$count = 0;
foreach ($it as $file) {
    /** @var \SplFileInfo $file */
    if (!$file->isFile()) {
        continue;
    }
    $path = ltrim(str_replace(["\\", $root], ["/", ""], $file->getPathname()), "/");
    if ($path === "" || $path[0] === "." || strpos($path, "/.") !== false) {
        continue;
    }
    if (substr($path, 0, 4) !== "src/") {
        continue;
    }
    $phar->addFile($file->getPathname(), $path);
    $count++;
    echo "[Build] Adding {$path}" . \PHP_EOL;
}

if (!extension_loaded("zlib")) {
    fwrite(STDERR, "zlib extension is required for Phar::GZ compression\n");
    exit(1);
}
$phar->compressFiles(\Phar::GZ);
$phar->stopBuffering();

echo "[Script] {$serverName} {$version} Phar file has been created on {$pharPath}" . \PHP_EOL;
echo "[Script] Added {$count} files from src/" . \PHP_EOL;